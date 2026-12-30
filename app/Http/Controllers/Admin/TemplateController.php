<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\InvitationTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        $templates = InvitationTemplate::query()
            ->withCount('events')
            ->orderBy('id')
            ->get();

        $events = Event::query()
            ->select(['id', 'event_name', 'invitation_template_id', 'event_date'])
            ->latest('event_date')
            ->get();

        return view('admin.templates.index', compact('templates', 'events'));
    }

    public function applyToEvent(Request $request, InvitationTemplate $template): RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
        ]);

        $event = Event::query()->findOrFail($validated['event_id']);
        $event->update(['invitation_template_id' => $template->id]);

        return redirect()
            ->route('admin.events.show', $event)
            ->with('status', "Tema undangan acara diperbarui ke {$template->name}.");
    }
}
