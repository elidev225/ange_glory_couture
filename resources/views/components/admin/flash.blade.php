@if (session('status'))
    <div role="status" class="flex items-center gap-3 rounded-2xl bg-mint-wash px-5 py-3.5 font-medium text-mint-ink">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        {{ session('status') }}
    </div>
@endif
@if ($errors->any())
    <div role="alert" class="rounded-2xl bg-red-50 px-5 py-3.5 font-medium text-red-700">
        {{ $errors->count() > 1 ? 'Certains champs sont à corriger.' : $errors->first() }}
    </div>
@endif
