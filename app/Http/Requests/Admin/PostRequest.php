<?php

namespace App\Http\Requests\Admin;

use App\Support\Translatable;
use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...Translatable::rules('title', max: 160),
            ...Translatable::rules('excerpt', required: false, max: 400),
            ...Translatable::rules('body', required: false, max: 20000),
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:160'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'gallery' => ['nullable', 'array', 'max:20'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'is_published' => ['boolean'],
        ];
    }
}
