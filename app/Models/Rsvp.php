<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rsvp extends Model
{
    public const STATUS_LABELS = [
        'attending' => 'Hadir',
        'not_attending' => 'Tidak Hadir',
        'uncertain' => 'Belum Bisa Memastikan',
    ];

    protected $fillable = [
        'event_id',
        'invitation_id',
        'guest_name',
        'status',
        'total_guests',
        'notes',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'total_guests' => 'integer',
            'confirmed_at' => 'datetime',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
