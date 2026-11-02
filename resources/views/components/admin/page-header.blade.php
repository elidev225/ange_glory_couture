@props(['title', 'subtitle' => null])
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-semibold tracking-[-0.01em] sm:text-[34px]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-muted">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap gap-2.5">{{ $actions }}</div>
    @endisset
</div>
