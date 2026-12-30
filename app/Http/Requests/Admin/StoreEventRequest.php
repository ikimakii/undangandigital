<?php

namespace App\Http\Requests\Admin;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'invitation_template_id' => ['required', 'exists:invitation_templates,id'],
            'event_type' => ['required', Rule::in(array_keys(Event::EVENT_TYPES))],
            'event_name' => ['required', 'string', 'max:255'],
            'organizer_name' => ['required', 'string', 'max:255'],
            'invitation_title' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'event_end_date' => ['nullable', 'date', 'after_or_equal:event_date'],
            'location_name' => ['required', 'string', 'max:255'],
            'location_address' => ['required', 'string', 'max:1500'],
            'google_maps_url' => ['nullable', 'url', 'max:1000'],
            'google_maps_embed' => ['nullable', 'string', 'max:3000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'dress_code' => ['nullable', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'opening_greeting' => ['nullable', 'string', 'max:2000'],
            'enable_palembang_adat' => ['nullable', 'boolean'],
            'palembang_greeting' => ['nullable', 'string', 'max:2000'],
            'palembang_pantun' => ['nullable', 'string', 'max:2000'],
            'closing_greeting' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
            'rundown' => ['nullable', 'array', 'max:20'],
            'rundown.*.time' => ['nullable', 'string', 'max:80'],
            'rundown.*.title' => ['nullable', 'string', 'max:180'],
            'rundown.*.description' => ['nullable', 'string', 'max:500'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'galleries' => ['nullable', 'array', 'max:12'],
            'galleries.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
