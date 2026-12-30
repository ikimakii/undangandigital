<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:35'],
            'category' => ['nullable', 'string', 'max:60'],
            'address_or_institution' => ['nullable', 'string', 'max:255'],
            'allocated_pax' => ['nullable', 'integer', 'min:1', 'max:20'],
        ];
    }
}
