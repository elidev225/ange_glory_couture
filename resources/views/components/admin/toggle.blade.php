@props(['name', 'label', 'checked' => false, 'help' => null])
<label class="flex cursor-pointer items-start gap-3 rounded-2xl bg-panel p-4">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) class="mt-0.5 size-5 accent-navy">
    <span class="flex flex-col">
        <span class="font-semibold">{{ $label }}</span>
        @if ($help)<span class="text-xs text-muted">{{ $help }}</span>@endif
    </span>
</label>
