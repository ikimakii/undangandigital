<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Invitation extends Model
{
    protected $fillable = [
        'event_id',
        'guest_id',
        'unique_code',
        'delivery_status',
        'sent_at',
        'is_active',
        'opened_at',
        'last_opened_at',
        'visit_count',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'is_active' => 'boolean',
            'opened_at' => 'datetime',
            'last_opened_at' => 'datetime',
            'visit_count' => 'integer',
        ];
    }

    public function getPersonalUrlAttribute(): string
    {
        return route('invitation.show', ['code' => $this->unique_code]);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function rsvp(): HasOne
    {
        return $this->hasOne(Rsvp::class);
    }

    public function guestMessages(): HasMany
    {
        return $this->hasMany(GuestMessage::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(InvitationView::class);
    }
}
