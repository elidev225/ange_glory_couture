<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomRequestRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'occasion' => ['nullable', 'string', 'max:120'],
            'event_date' => ['nullable', 'date', 'after_or_equal:today'],
            'description' => ['required', 'string', 'max:5000'],
            'inspirations' => ['nullable', 'array', 'max:5'],
            'inspirations.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'website' => ['prohibited'],
        ];
    }
}
