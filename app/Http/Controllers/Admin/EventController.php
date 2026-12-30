<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEventRequest;
use App\Http\Requests\Admin\UpdateEventRequest;
use App\Models\Event;
use App\Models\EventGallery;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Services\CalendarLinkService;
use App\Services\MapsEmbedSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->with('template')
            ->withCount([
                'guests',
                'invitations',
                'invitations as sent_count' => fn ($q) => $q->where('delivery_status', 'sent'),
                'invitations as opened_count' => fn ($q) => $q->whereNotNull('opened_at'),
                'rsvps',
            ])
            ->when($request->filled('type'), fn ($q) => $q->where('event_type', $request->string('type')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->string('q') . '%';
                $q->where(fn ($sub) => $sub->where('event_name', 'like', $term)->orWhere('organizer_name', 'like', $term));
            })
            ->latest('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        $templates = InvitationTemplate::query()->where('is_active', true)->get();
        $eventTypes = Event::EVENT_TYPES;

        return view('admin.events.create', compact('templates', 'eventTypes'));
    }

    public function store(StoreEventRequest $request, MapsEmbedSanitizer $sanitizer): RedirectResponse
    {
        $data = $this->extractEventData($request, $sanitizer);
        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->generateUniqueSlug($data['event_name']);

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('events/covers', 'public');
        }

        $event = Event::query()->create($data);

        $this->storeGalleryFiles($request, $event);

        return redirect()
            ->route('admin.events.show', $event)
            ->with('status', 'Acara berhasil dibuat. Silakan tambahkan penerima atau lihat preview undangan.');
    }

    public function show(Request $request, Event $event): View
    {
        $event->load(['template', 'galleries']);
        $templates = InvitationTemplate::query()->where('is_active', true)->get();

        $guests = $event->guests()
            ->with(['invitation.rsvp'])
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
            ->paginate(15)
            ->withQueryString();

        $messages = $event->guestMessages()->latest()->limit(20)->get();

        $eventStats = [
            'guests' => $event->guests()->count(),
            'sent' => $event->invitations()->where('delivery_status', 'sent')->count(),
            'opened' => $event->invitations()->whereNotNull('opened_at')->count(),
            'rsvps' => $event->rsvps()->count(),
            'attending_pax' => (int) $event->rsvps()->where('status', 'attending')->sum('total_guests'),
        ];

        $categories = $event->guests()->select('category')->distinct()->pluck('category');

        return view('admin.events.show', compact('event', 'templates', 'guests', 'messages', 'eventStats', 'categories'));
    }

    public function edit(Event $event): View
    {
        $event->load('galleries');
        $templates = InvitationTemplate::query()->where('is_active', true)->get();
        $eventTypes = Event::EVENT_TYPES;

        return view('admin.events.edit', compact('event', 'templates', 'eventTypes'));
    }

    public function update(UpdateEventRequest $request, Event $event, MapsEmbedSanitizer $sanitizer): RedirectResponse
    {
        $data = $this->extractEventData($request, $sanitizer);

        if ($request->hasFile('main_image')) {
            if ($event->main_image) {
                Storage::disk('public')->delete($event->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('events/covers', 'public');
        }

        $event->update($data);
        $this->storeGalleryFiles($request, $event);

        return redirect()
            ->route('admin.events.show', $event)
            ->with('status', 'Informasi acara berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->main_image) {
            Storage::disk('public')->delete($event->main_image);
        }
        foreach ($event->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Acara beserta daftar undangannya telah dihapus.');
    }

    public function destroyGallery(Event $event, EventGallery $gallery): RedirectResponse
    {
        abort_unless($gallery->event_id === $event->id, 404);
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();

        return back()->with('status', 'Foto galeri berhasil dihapus.');
    }

    public function preview(Request $request, Event $event): View
    {
        $event->load(['template', 'galleries']);

        $template = $event->template;
        if ($request->filled('template')) {
            $override = InvitationTemplate::query()
                ->where('slug', $request->string('template'))
                ->first();
            if ($override) {
                $template = $override;
            }
        }

        $guest = new Guest([
            'name' => 'Bpk. Kemas H. Arif Budiman & Keluarga',
            'category' => 'Tamu Kehormatan (Preview)',
            'address_or_institution' => 'Palembang, Sumatera Selatan',
            'allocated_pax' => 2,
        ]);

        $invitation = new Invitation([
            'unique_code' => 'PREVIEW-MODE',
            'delivery_status' => 'sent',
            'is_active' => true,
        ]);
        $invitation->setRelation('guest', $guest);
        $invitation->setRelation('event', $event);
        $invitation->setRelation('rsvp', null);

        $messages = $event->guestMessages()->where('is_visible', true)->latest()->limit(15)->get();
        $googleCalendarUrl = class_exists(CalendarLinkService::class)
            ? app(CalendarLinkService::class)->googleCalendarUrl($event)
            : '#';

        $viewName = view()->exists($template->view_name)
            ? $template->view_name
            : 'invitation.preview-stub';

        return view($viewName, [
            'event' => $event,
            'template' => $template,
            'guest' => $guest,
            'invitation' => $invitation,
            'messages' => $messages,
            'googleCalendarUrl' => $googleCalendarUrl,
            'isPreview' => true,
        ]);
    }

    private function extractEventData(StoreEventRequest $request, MapsEmbedSanitizer $sanitizer): array
    {
        $validated = $request->safe()->except(['main_image', 'galleries', 'rundown', 'google_maps_embed']);

        $rundown = collect($request->input('rundown', []))
            ->map(fn ($item) => [
                'time' => trim((string) ($item['time'] ?? '')),
                'title' => trim((string) ($item['title'] ?? '')),
                'description' => trim((string) ($item['description'] ?? '')),
            ])
            ->filter(fn (array $item) => $item['time'] !== '' || $item['title'] !== '')
            ->values()
            ->all();

        $validated['google_maps_embed'] = $sanitizer->sanitize($request->input('google_maps_embed'));
        $validated['enable_palembang_adat'] = $request->boolean('enable_palembang_adat');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['rundown'] = $rundown;

        return $validated;
    }

    private function storeGalleryFiles(StoreEventRequest $request, Event $event): void
    {
        if (! $request->hasFile('galleries')) {
            return;
        }

        $nextOrder = (int) $event->galleries()->max('sort_order') + 1;

        foreach ($request->file('galleries') as $file) {
            $path = $file->store('events/galleries', 'public');
            $event->galleries()->create([
                'image_path' => $path,
                'sort_order' => $nextOrder++,
            ]);
        }
    }

    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'acara-sriwijaya';
        $slug = $base;
        $counter = 2;

        while (Event::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
