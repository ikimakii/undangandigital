<?php

namespace App\Services;

use App\Models\Invitation;
use Illuminate\Support\Str;

class InvitationCodeGenerator
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private const HONORIFICS = [
        'BPK', 'BAPAK', 'IBU', 'SDR', 'SDRI', 'TN', 'NY',
        'DR', 'DRS', 'DRA', 'IR', 'PROF', 'H', 'HJ', 'KH',
        'RADEN', 'RM', 'RA', 'KEMAS', 'KMS', 'NYIMAS', 'NYM', 'MASAGUS', 'MGS',
    ];

    public function generate(string $guestName): string
    {
        $prefix = $this->extractPrefix($guestName);
        $maxIndex = strlen(self::ALPHABET) - 1;

        do {
            $token = '';
            for ($i = 0; $i < 6; $i++) {
                $token .= self::ALPHABET[random_int(0, $maxIndex)];
            }
            $code = "{$prefix}-{$token}";
        } while (Invitation::query()->where('unique_code', $code)->exists());

        return $code;
    }

    private function extractPrefix(string $guestName): string
    {
        $ascii = Str::upper(Str::ascii($guestName));
        preg_match_all('/[A-Z]+/', $ascii, $matches);
        $words = $matches[0] ?? [];

        $meaningful = array_values(array_filter(
            $words,
            fn (string $w): bool => ! in_array($w, self::HONORIFICS, true) && strlen($w) >= 2
        ));

        $chosen = $meaningful[0] ?? ($words[0] ?? 'PLBG');
        $prefix = substr($chosen, 0, 4);

        return strlen($prefix) >= 2 ? $prefix : 'PLBG';
    }
}
