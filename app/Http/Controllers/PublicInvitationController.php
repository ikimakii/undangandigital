<?php

namespace App\Http\Controllers;

use App\Http\Requests\Public\SubmitGuestMessageRequest;
use App\Http\Requests\Public\SubmitRsvpRequest;
use App\Models\GuestMessage;
use App\Models\Invitation;
use App\Models\InvitationView;
use App\Models\Rsvp;
use App\Services\CalendarLinkService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicInvitationController extends Controller
{
    private const VIEW_DEBOUNCE_SECONDS = 900;

    public function show(Request $request, string $code, CalendarLinkService $calendarService): View|Response
    {
        $invitation = Invitation::query()
            ->with(['guest', 'rsvp', 'event.template', 'event.galleries'])
            ->where('unique_code', $code)
            ->firstOrFail();

        $event = $invitation->event;

        if (! $invitation->is_active || ! $event || ! $event->is_active) {
            return response()->view('invitation.inactive', [
                'invitation' => $invitation,
                'event' => $event,
            ], 403);
        }

        $this->recordVisitIfEligible($request, $invitation);

        $template = $event->template;
        $messages = $event->guestMessages()
            ->where('is_visible', true)
            ->latest()
            ->limit(30)
            ->get();

        $viewName = view()->exists($template->view_name)
            ? $template->view_name
            : 'invitation.templates.palembang-royal-songket';

        return view($viewName, [
            'event' => $event,
            'template' => $template,
            'guest' => $invitation->guest,
            'invitation' => $invitation,
            'messages' => $messages,
            'googleCalendarUrl' => $calendarService->googleCalendarUrl($event),
            'isPreview' => false,
        ]);
    }

    public function downloadIcs(string $code, CalendarLinkService $calendarService): Response
    {
        $invitation = Invitation::query()
            ->with('event')
            ->where('unique_code', $code)
            ->firstOrFail();

        if (! $invitation->is_active || ! $invitation->event?->is_active) {
            abort(403, 'Tautan undangan tidak aktif.');
        }

        $ics = $calendarService->icsContent($invitation->event);
        $filename = $invitation->event->slug . '.ics';

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function submitRsvp(SubmitRsvpRequest $request, string $code): JsonResponse
    {
        $invitation = Invitation::query()
            ->with('event')
            ->where('unique_code', $code)
            ->firstOrFail();

        if (! $invitation->is_active || ! $invitation->event?->is_active) {
            return response()->json([
                'ok' => false,
                'message' => 'Tautan undangan sudah tidak aktif.',
            ], 403);
        }

        $validated = $request->validated();
        $status = $validated['status'];
        $totalGuests = $status === 'attending' ? (int) ($validated['total_guests'] ?? 1) : 0;
        $messageText = trim((string) ($validated['message'] ?? ''));

        [$rsvp, $createdMessage] = DB::transaction(function () use ($invitation, $validated, $status, $totalGuests, $messageText): array {
            $attributes = [
                'event_id' => $invitation->event_id,
                'guest_name' => $validated['guest_name'],
                'status' => $status,
                'total_guests' => $totalGuests,
                'confirmed_at' => now(),
            ];
            if ($messageText !== '') {
                $attributes['notes'] = $messageText;
            }

            $rsvp = Rsvp::query()->updateOrCreate(
                ['invitation_id' => $invitation->id],
                $attributes
            );

            $guestMessage = null;
            if ($messageText !== '') {
                $guestMessage = GuestMessage::query()->create([
                    'event_id' => $invitation->event_id,
                    'invitation_id' => $invitation->id,
                    'sender_name' => $validated['guest_name'],
                    'message' => $messageText,
                    'is_visible' => true,
                ]);
            }

            return [$rsvp, $guestMessage];
        });

        $payload = [
            'ok' => true,
            'message' => 'Terima kasih, konfirmasi kehadiran (RSVP) Anda berhasil disimpan.',
            'rsvp' => [
                'guest_name' => $rsvp->guest_name,
                'status' => $rsvp->status,
                'status_label' => $rsvp->status_label,
                'total_guests' => $rsvp->total_guests,
            ],
        ];

        if ($createdMessage) {
            $payload['guest_message'] = [
                'id' => $createdMessage->id,
                'sender_name' => $createdMessage->sender_name,
                'message' => $createdMessage->message,
                'time' => 'Baru saja',
            ];
        }

        return response()->json($payload);
    }

    public function submitMessage(SubmitGuestMessageRequest $request, string $code): JsonResponse
    {
        $invitation = Invitation::query()
            ->with('event')
            ->where('unique_code', $code)
            ->firstOrFail();

        if (! $invitation->is_active || ! $invitation->event?->is_active) {
            return response()->json([
                'ok' => false,
                'message' => 'Tautan undangan sudah tidak aktif.',
            ], 403);
        }

        $validated = $request->validated();

        $guestMessage = GuestMessage::query()->create([
            'event_id' => $invitation->event_id,
            'invitation_id' => $invitation->id,
            'sender_name' => $validated['sender_name'],
            'message' => trim($validated['message']),
            'is_visible' => true,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Terima kasih atas ucapan dan doa restu Anda.',
            'guest_message' => [
                'id' => $guestMessage->id,
                'sender_name' => $guestMessage->sender_name,
                'message' => $guestMessage->message,
                'time' => 'Baru saja',
            ],
        ]);
    }

    private function recordVisitIfEligible(Request $request, Invitation $invitation): void
    {
        $sessionKey = "inv_viewed_{$invitation->id}";
        $lastViewedTs = (int) $request->session()->get($sessionKey, 0);
        $nowTs = now()->timestamp;

        if ($lastViewedTs > 0 && ($nowTs - $lastViewedTs) < self::VIEW_DEBOUNCE_SECONDS) {
            return;
        }

        $now = now();
        Invitation::query()
            ->whereKey($invitation->id)
            ->update([
                'opened_at' => $invitation->opened_at ?? $now,
                'last_opened_at' => $now,
                'visit_count' => DB::raw('visit_count + 1'),
            ]);
        $invitation->refresh();

        InvitationView::query()->create([
            'event_id' => $invitation->event_id,
            'invitation_id' => $invitation->id,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'viewed_at' => $now,
        ]);

        $request->session()->put($sessionKey, $nowTs);
    }
}
