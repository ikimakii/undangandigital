<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Invitation;
use App\Models\Rsvp;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $rsvpBreakdown = Rsvp::query()
            ->selectRaw("
                COUNT(*) as total_rsvps,
                SUM(CASE WHEN status = 'attending' THEN 1 ELSE 0 END) as attending_rsvps,
                SUM(CASE WHEN status = 'not_attending' THEN 1 ELSE 0 END) as not_attending_rsvps,
                SUM(CASE WHEN status = 'uncertain' THEN 1 ELSE 0 END) as uncertain_rsvps,
                COALESCE(SUM(CASE WHEN status = 'attending' THEN total_guests ELSE 0 END), 0) as attending_guests_sum
            ")
            ->first();

        $invSummary = Invitation::query()
            ->selectRaw("
                COUNT(*) as total_invitations,
                SUM(CASE WHEN delivery_status = 'sent' THEN 1 ELSE 0 END) as sent_invitations,
                SUM(CASE WHEN opened_at IS NOT NULL THEN 1 ELSE 0 END) as opened_invitations
            ")
            ->first();

        $stats = [
            'total_events' => Event::query()->count(),
            'active_events' => Event::query()->where('is_active', true)->count(),
            'total_invitations' => (int) ($invSummary->total_invitations ?? 0),
            'sent_invitations' => (int) ($invSummary->sent_invitations ?? 0),
            'opened_invitations' => (int) ($invSummary->opened_invitations ?? 0),
            'total_rsvps' => (int) ($rsvpBreakdown->total_rsvps ?? 0),
            'attending_rsvps' => (int) ($rsvpBreakdown->attending_rsvps ?? 0),
            'not_attending_rsvps' => (int) ($rsvpBreakdown->not_attending_rsvps ?? 0),
            'uncertain_rsvps' => (int) ($rsvpBreakdown->uncertain_rsvps ?? 0),
            'attending_guests_sum' => (int) ($rsvpBreakdown->attending_guests_sum ?? 0),
        ];

        $activeEvents = Event::query()
            ->with('template')
            ->withCount([
                'invitations',
                'invitations as sent_count' => fn ($q) => $q->where('delivery_status', 'sent'),
                'invitations as opened_count' => fn ($q) => $q->whereNotNull('opened_at'),
                'rsvps',
            ])
            ->where('is_active', true)
            ->orderBy('event_date')
            ->limit(6)
            ->get();

        $recentRsvps = Rsvp::query()
            ->with(['event', 'invitation.guest'])
            ->latest('confirmed_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'activeEvents', 'recentRsvps'));
    }
}
