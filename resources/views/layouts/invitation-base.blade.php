@php
    $mappedMessages = $messages->map(fn ($m) => [
        'id' => $m->id,
        'sender_name' => $m->sender_name,
        'message' => $m->message,
        'time' => $m->created_at?->diffForHumans() ?? 'Baru saja',
    ])->values();

    $experienceConfig = [
        'autoOpen' => (bool) request()->boolean('open'),
        'isPreview' => (bool) ($isPreview ?? false),
        'eventDateIso' => $event->event_date->toIso8601String(),
        'initialGuestName' => $invitation->rsvp?->guest_name ?? $guest->name,
        'initialRsvpStatus' => $invitation->rsvp?->status ?? 'attending',
        'initialTotalGuests' => $invitation->rsvp?->total_guests ?: min(2, max(1, (int) $guest->allocated_pax)),
        'initialMessages' => $mappedMessages,
        'rsvpUrl' => ($isPreview ?? false) ? '' : url("/invitation/{$invitation->unique_code}/rsvp"),
        'wishUrl' => ($isPreview ?? false) ? '' : url("/invitation/{$invitation->unique_code}/messages"),
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $event->invitation_title }} — {{ $event->event_name }}</title>
    <meta name="description" content="Undangan Digital {{ $event->event_name }} khusus untuk {{ $guest->name }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-template="{{ $template->slug }}"
      class="min-h-screen antialiased selection:bg-songket-gold/30"
      x-data="invitationExperience({{ Js::from($experienceConfig) }})"
      :class="!opened ? 'overflow-hidden h-screen' : ''">

    @if ($isPreview ?? false)
        <div class="fixed top-3 left-1/2 -translate-x-1/2 z-60 rounded-full bg-songket-brown/95 text-songket-ivory border border-songket-gold/60 px-4 py-1.5 text-xs shadow-lg flex items-center gap-3">
            <span class="font-semibold text-songket-gold-light">Mode Preview Admin</span>
            <span class="text-songket-cream/80">{{ $template->name }}</span>
        </div>
    @endif

    @yield('invitation_body')
</body>
</html>
