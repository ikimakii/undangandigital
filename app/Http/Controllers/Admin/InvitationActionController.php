<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\InvitationCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvitationActionController extends Controller
{
    public function toggleActive(Invitation $invitation): RedirectResponse
    {
        $invitation->update([
            'is_active' => ! $invitation->is_active,
        ]);

        $label = $invitation->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('status', "Link undangan {$invitation->unique_code} telah {$label}.");
    }

    public function toggleSent(Invitation $invitation): RedirectResponse
    {
        $isNowSent = $invitation->delivery_status !== 'sent';

        $invitation->update([
            'delivery_status' => $isNowSent ? 'sent' : 'pending',
            'sent_at' => $isNowSent ? now() : null,
        ]);

        $label = $isNowSent ? 'ditandai Sudah Dikirim' : 'dikembalikan ke Belum Dikirim';

        return back()->with('status', "Status undangan {$invitation->unique_code} {$label}.");
    }

    public function regenerateCode(Invitation $invitation, InvitationCodeGenerator $codeGenerator): RedirectResponse
    {
        $invitation->loadMissing('guest');
        $newCode = $codeGenerator->generate($invitation->guest?->name ?? 'PLBG');

        $invitation->update([
            'unique_code' => $newCode,
        ]);

        return back()->with('status', "Kode unik berhasil diperbarui menjadi {$newCode}.");
    }

    public function bulkMarkSent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invitation_ids' => ['required', 'array', 'min:1'],
            'invitation_ids.*' => ['integer', 'exists:invitations,id'],
        ]);

        $count = Invitation::query()
            ->whereIn('id', $validated['invitation_ids'])
            ->update([
                'delivery_status' => 'sent',
                'sent_at' => now(),
            ]);

        return back()->with('status', "{$count} undangan berhasil ditandai Sudah Dikirim.");
    }
}
