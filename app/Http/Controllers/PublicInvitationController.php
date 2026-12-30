<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationView;
use App\Services\CalendarLinkService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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

    private function recordVisitIfEligible(Request $request, Invitation $invitation): void
    {
        $sessionKey = "inv_viewed_{$invitation->id}";
        $lastViewedTs = (int) $request->session()->get($sessionKey, 0);
        $nowTs = now()->timestamp;

        if ($lastViewedTs > 0 && ($nowTs - $lastViewedTs) < self::VIEW_DEBOUNCE_SECONDS) {
            return;
        }

        $now = now();
        $invitation->update([
            'opened_at' => $invitation->opened_at ?? $now,
            'last_opened_at' => $now,
            'visit_count' => $invitation->visit_count + 1,
        ]);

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
