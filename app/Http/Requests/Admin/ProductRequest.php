<?php

namespace App\Http\Requests\Admin;

use App\Support\Translatable;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...Translatable::rules('name', max: 160),
            ...Translatable::rules('description', required: false, max: 5000),
            ...Translatable::rules('fabrics', required: false),
            ...Translatable::rules('colors', required: false),
            ...Translatable::rules('lead_time', required: false),
            'video_url' => ['nullable', 'url', 'max:255'],
            'is_published' => ['boolean'],
            'is_featured' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'collections' => ['nullable', 'array'],
            'collections.*' => ['integer', 'exists:collections,id'],
            'images' => ['nullable', 'array', 'max:12'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'primary_image_id' => ['nullable', 'integer'],
            'return_collection' => ['nullable', 'integer'],
        ];
    }
}
