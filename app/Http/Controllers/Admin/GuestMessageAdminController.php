<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestMessage;
use Illuminate\Http\RedirectResponse;

class GuestMessageAdminController extends Controller
{
    public function toggle(GuestMessage $guestMessage): RedirectResponse
    {
        $guestMessage->update([
            'is_visible' => ! $guestMessage->is_visible,
        ]);

        return back()->with('status', 'Status tampilan ucapan buku tamu berhasil diperbarui.');
    }

    public function destroy(GuestMessage $guestMessage): RedirectResponse
    {
        $guestMessage->delete();

        return back()->with('status', 'Ucapan buku tamu telah dihapus.');
    }
}
