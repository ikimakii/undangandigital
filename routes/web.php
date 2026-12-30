<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\GuestMessageAdminController;
use App\Http\Controllers\Admin\InvitationActionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicInvitationController;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $templates = Schema::hasTable('invitation_templates')
        ? InvitationTemplate::query()->where('is_active', true)->get()
        : collect();
    $sampleInvitations = Schema::hasTable('invitations')
        ? Invitation::query()
            ->with(['guest', 'event.template'])
            ->where('is_active', true)
            ->whereHas('event', fn ($q) => $q->where('is_active', true))
            ->limit(3)
            ->get()
        : collect();

    return view('welcome', compact('templates', 'sampleInvitations'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/events/{event}/preview', [EventController::class, 'preview'])->name('events.preview');
    Route::delete('/events/{event}/galleries/{gallery}', [EventController::class, 'destroyGallery'])->name('events.galleries.destroy');
    Route::post('/events/{event}/guests/import', [GuestController::class, 'import'])->name('events.guests.import');
    Route::get('/events/{event}/guests/export', [GuestController::class, 'export'])->name('events.guests.export');
    Route::resource('events', EventController::class);

    Route::get('/guests/template-excel', [GuestController::class, 'downloadTemplate'])->name('guests.template-excel');
    Route::resource('guests', GuestController::class)->except(['create', 'show']);

    Route::post('/invitations/bulk-mark-sent', [InvitationActionController::class, 'bulkMarkSent'])->name('invitations.bulk-mark-sent');
    Route::patch('/invitations/{invitation}/toggle-active', [InvitationActionController::class, 'toggleActive'])->name('invitations.toggle-active');
    Route::patch('/invitations/{invitation}/toggle-sent', [InvitationActionController::class, 'toggleSent'])->name('invitations.toggle-sent');
    Route::patch('/invitations/{invitation}/regenerate-code', [InvitationActionController::class, 'regenerateCode'])->name('invitations.regenerate-code');

    Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::post('/templates/{template}/apply', [TemplateController::class, 'applyToEvent'])->name('templates.apply');

    Route::patch('/messages/{guestMessage}/toggle', [GuestMessageAdminController::class, 'toggle'])->name('messages.toggle');
    Route::delete('/messages/{guestMessage}', [GuestMessageAdminController::class, 'destroy'])->name('messages.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
});

Route::get('/invitation/{code}', [PublicInvitationController::class, 'show'])->name('invitation.show');
Route::get('/invitation/{code}/calendar.ics', [PublicInvitationController::class, 'downloadIcs'])->name('invitation.ics');
Route::post('/invitation/{code}/rsvp', [PublicInvitationController::class, 'submitRsvp'])->middleware('throttle:15,1')->name('invitation.rsvp');
Route::post('/invitation/{code}/messages', [PublicInvitationController::class, 'submitMessage'])->middleware('throttle:15,1')->name('invitation.messages.store');
