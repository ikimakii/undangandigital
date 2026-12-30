<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitRsvpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isAttending = $this->input('status') === 'attending';

        return [
            'guest_name' => ['required', 'string', 'max:180'],
            'status' => ['required', Rule::in(['attending', 'not_attending', 'uncertain'])],
            'total_guests' => $isAttending
                ? ['required', 'integer', 'min:1', 'max:20']
                : ['nullable', 'integer', 'min:0', 'max:20'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
