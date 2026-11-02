@props(['name', 'label', 'value' => [], 'long' => false, 'rows' => 4, 'required' => false, 'help' => null])
@php
    $value = is_array($value) ? $value : [];
    $flags = ['fr' => 'FR', 'en' => 'EN'];
    $errorKeys = collect(config('app.supported_locales'))->map(fn ($locale) => $name.'.'.$locale)->push($name)->all();
@endphp
<div class="flex flex-col gap-1.5" data-translate-field>
    <span class="a-label">{{ $label }}@if ($required) <span class="text-gold-dark">*</span>@endif</span>
    <div class="grid gap-3 md:grid-cols-2">
        @foreach (config('app.supported_locales') as $locale)
            @php($id = str_replace(['.', '[', ']'], '-', $name).'-'.$locale)
            <div class="flex flex-col gap-1">
                <label for="{{ $id }}" class="flex items-center justify-between gap-2 text-[11px] font-semibold text-muted">
                    <span class="rounded-full bg-canvas px-2 py-0.5 text-navy">{{ $flags[$locale] ?? strtoupper($locale) }}</span>
                    <span data-translate-status="{{ $locale }}" class="translate-status text-[11px] font-medium text-gold-dark" aria-live="polite"></span>
                </label>
                @if ($long)
                    <textarea id="{{ $id }}" name="{{ $name }}[{{ $locale }}]" rows="{{ $rows }}" data-translate-group="{{ $name }}" data-lang="{{ $locale }}" class="a-input">{{ old($name.'.'.$locale, $value[$locale] ?? '') }}</textarea>
                @else
                    <input id="{{ $id }}" type="text" name="{{ $name }}[{{ $locale }}]" value="{{ old($name.'.'.$locale, $value[$locale] ?? '') }}" data-translate-group="{{ $name }}" data-lang="{{ $locale }}" class="a-input">
                @endif
            </div>
        @endforeach
    </div>
    @if ($help)
        <p class="text-xs text-muted">{{ $help }}</p>
    @endif
    @foreach ($errorKeys as $key)
        @error($key)<p class="a-error">{{ $message }}</p>@enderror
    @endforeach
</div>
