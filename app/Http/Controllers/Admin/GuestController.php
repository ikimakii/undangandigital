<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportGuestsRequest;
use App\Http\Requests\Admin\StoreGuestRequest;
use App\Http\Requests\Admin\UpdateGuestRequest;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Services\GuestSpreadsheetService;
use App\Services\InvitationCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Exception as SpreadsheetException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()->orderByDesc('event_date')->get(['id', 'event_name']);

        $guests = Guest::query()
            ->with(['event:id,event_name,slug', 'invitation.rsvp'])
            ->when($request->filled('event_id'), fn ($q) => $q->where('event_id', $request->integer('event_id')))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('delivery'), function ($q) use ($request) {
                $q->whereHas('invitation', fn ($iq) => $iq->where('delivery_status', $request->string('delivery')));
            })
            ->when($request->filled('rsvp'), function ($q) use ($request) {
                $status = (string) $request->string('rsvp');
                if ($status === 'unconfirmed') {
                    $q->whereDoesntHave('invitation.rsvp');
                } else {
                    $q->whereHas('invitation.rsvp', fn ($rq) => $rq->where('status', $status));
                }
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->string('search') . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('address_or_institution', 'like', $term)
                        ->orWhereHas('invitation', fn ($iq) => $iq->where('unique_code', 'like', $term));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = Guest::query()->select('category')->distinct()->pluck('category');

        return view('admin.guests.index', compact('events', 'guests', 'categories'));
    }

    public function store(StoreGuestRequest $request, InvitationCodeGenerator $codeGenerator): RedirectResponse
    {
        $validated = $request->validated();

        $guest = DB::transaction(function () use ($validated, $codeGenerator): Guest {
            $guest = Guest::query()->create([
                'event_id' => $validated['event_id'],
                'name' => $validated['name'],
                'whatsapp' => GuestSpreadsheetService::normalizeWhatsapp($validated['whatsapp'] ?? null),
                'category' => trim((string) ($validated['category'] ?? '')) ?: 'Umum',
                'address_or_institution' => $validated['address_or_institution'] ?? null,
                'allocated_pax' => (int) ($validated['allocated_pax'] ?? 2),
            ]);

            Invitation::query()->create([
                'event_id' => $guest->event_id,
                'guest_id' => $guest->id,
                'unique_code' => $codeGenerator->generate($guest->name),
                'delivery_status' => 'pending',
                'is_active' => true,
            ]);

            return $guest->load('invitation');
        });

        return back()->with('status', "Penerima {$guest->name} berhasil ditambahkan dengan kode unik {$guest->invitation->unique_code}.");
    }

    public function edit(Guest $guest): View
    {
        $guest->load(['event', 'invitation']);
        $events = Event::query()->orderByDesc('event_date')->get(['id', 'event_name']);

        return view('admin.guests.edit', compact('guest', 'events'));
    }

    public function update(UpdateGuestRequest $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validated();
        $newEventId = (int) $validated['event_id'];

        DB::transaction(function () use ($guest, $validated, $newEventId): void {
            $oldEventId = (int) $guest->event_id;

            $guest->update([
                'event_id' => $newEventId,
                'name' => $validated['name'],
                'whatsapp' => GuestSpreadsheetService::normalizeWhatsapp($validated['whatsapp'] ?? null),
                'category' => trim((string) ($validated['category'] ?? '')) ?: 'Umum',
                'address_or_institution' => $validated['address_or_institution'] ?? null,
                'allocated_pax' => (int) ($validated['allocated_pax'] ?? 2),
            ]);

            $invitation = $guest->invitation;
            if ($invitation && $oldEventId !== $newEventId) {
                $invitation->update(['event_id' => $newEventId]);
                $invitation->rsvp()->update(['event_id' => $newEventId]);
                $invitation->guestMessages()->update(['event_id' => $newEventId]);
                $invitation->views()->update(['event_id' => $newEventId]);
            }
        });

        return redirect()
            ->route('admin.events.show', $newEventId)
            ->with('status', "Data penerima {$guest->name} berhasil diperbarui.");
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $name = $guest->name;
        $guest->delete();

        return back()->with('status', "Penerima {$name} beserta tautan undangannya telah dihapus.");
    }

    public function import(ImportGuestsRequest $request, Event $event, GuestSpreadsheetService $service): RedirectResponse
    {
        try {
            $result = $service->import($event, $request->file('file'));
        } catch (SpreadsheetException) {
            return back()->withErrors([
                'file' => 'File tidak dapat dibaca sebagai spreadsheet Excel/CSV yang valid.',
            ]);
        }

        return back()->with(
            'status',
            "Import selesai: {$result['imported']} penerima ditambahkan dengan kode unik baru ({$result['skipped']} baris kosong dilewati)."
        );
    }

    public function downloadTemplate(GuestSpreadsheetService $service): StreamedResponse
    {
        return $service->downloadTemplate();
    }

    public function export(Event $event, GuestSpreadsheetService $service): StreamedResponse
    {
        return $service->exportGuests($event);
    }
}
