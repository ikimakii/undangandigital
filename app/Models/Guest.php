<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Guest extends Model
{
    public const DEFAULT_CATEGORIES = [
        'VIP',
        'Keluarga',
        'Instansi',
        'Rekan Kerja',
        'Sahabat',
        'Umum',
    ];

    protected $fillable = [
        'event_id',
        'name',
        'whatsapp',
        'category',
        'address_or_institution',
        'allocated_pax',
    ];

    protected function casts(): array
    {
        return [
            'allocated_pax' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function invitation(): HasOne
    {
        return $this->hasOne(Invitation::class);
    }
}
