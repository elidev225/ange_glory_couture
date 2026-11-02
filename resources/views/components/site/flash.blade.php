@if (session('status'))
    <div role="status" {{ $attributes->merge(['class' => 'flex items-start gap-3 border border-gold/40 bg-white px-5 py-4 text-ink']) }}>
        <x-site.icon name="check" class="mt-0.5 shrink-0 text-gold-dark" />
        <p>{{ session('status') }}</p>
    </div>
@endif
