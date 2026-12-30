<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    public const EVENT_TYPES = [
        'wedding' => 'Pernikahan',
        'birthday' => 'Ulang Tahun',
        'official' => 'Acara Resmi Instansi',
        'seminar' => 'Seminar',
        'graduation' => 'Wisuda',
        'thanksgiving' => 'Syukuran',
        'family' => 'Acara Keluarga',
    ];

    protected $fillable = [
        'user_id',
        'invitation_template_id',
        'event_type',
        'event_name',
        'organizer_name',
        'invitation_title',
        'slug',
        'event_date',
        'event_end_date',
        'location_name',
        'location_address',
        'google_maps_url',
        'google_maps_embed',
        'description',
        'main_image',
        'dress_code',
        'contact_name',
        'contact_phone',
        'opening_greeting',
        'enable_palembang_adat',
        'palembang_greeting',
        'palembang_pantun',
        'closing_greeting',
        'rundown',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'event_end_date' => 'datetime',
            'enable_palembang_adat' => 'boolean',
            'rundown' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function getEventTypeLabelAttribute(): string
    {
        return self::EVENT_TYPES[$this->event_type] ?? ucfirst($this->event_type);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(InvitationTemplate::class, 'invitation_template_id');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(EventGallery::class)->orderBy('sort_order')->orderBy('id');
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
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
