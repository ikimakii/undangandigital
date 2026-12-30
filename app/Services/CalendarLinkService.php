<?php

namespace App\Services;

use App\Models\Event;

class CalendarLinkService
{
    public function googleCalendarUrl(Event $event): string
    {
        $start = $event->event_date->copy()->utc()->format('Ymd\THis\Z');
        $end = ($event->event_end_date ?? $event->event_date->copy()->addHours(3))->copy()->utc()->format('Ymd\THis\Z');

        $query = http_build_query([
            'action' => 'TEMPLATE',
            'text' => $event->event_name,
            'dates' => "{$start}/{$end}",
            'details' => trim(($event->invitation_title ? $event->invitation_title . ' — ' : '') . ($event->description ?? '')),
            'location' => trim($event->location_name . ', ' . $event->location_address),
        ]);

        return "https://calendar.google.com/calendar/render?{$query}";
    }

    public function icsContent(Event $event): string
    {
        $uid = "event-{$event->id}@sriwijayainvite.id";
        $dtStamp = now()->utc()->format('Ymd\THis\Z');
        $dtStart = $event->event_date->copy()->utc()->format('Ymd\THis\Z');
        $dtEnd = ($event->event_end_date ?? $event->event_date->copy()->addHours(3))->copy()->utc()->format('Ymd\THis\Z');

        $summary = $this->escapeIcs($event->event_name);
        $location = $this->escapeIcs($event->location_name . ', ' . $event->location_address);
        $description = $this->escapeIcs($event->description ?? $event->invitation_title);

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Sriwijaya Invite//Palembang Digital Invitation//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            "UID:{$uid}",
            "DTSTAMP:{$dtStamp}",
            "DTSTART:{$dtStart}",
            "DTEND:{$dtEnd}",
            "SUMMARY:{$summary}",
            "LOCATION:{$location}",
            "DESCRIPTION:{$description}",
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", $lines) . "\r\n";
    }

    private function escapeIcs(string $value): string
    {
        $clean = str_replace(["\r\n", "\r", "\n"], '\\n', $value);

        return addcslashes($clean, ',;');
    }
}
