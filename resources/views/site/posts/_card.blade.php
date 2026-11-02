<article @class(['group flex flex-col gap-4', 'w-full' => $grid ?? false, 'w-[270px] shrink-0 snap-start md:w-auto' => ! ($grid ?? false)])>
    <a href="{{ route('posts.show', $post) }}" class="block overflow-hidden">
        <x-site.media :src="$post->cover_path ? Storage::disk('public')->url($post->cover_path) : null" :alt="$post->tr('title')" :label="__('Photo · Événement')" class="h-[220px] w-full transition duration-700 group-hover:scale-[1.03] md:h-[300px]" />
    </a>
    <span class="text-[11px] tracking-[0.22em] text-gold-dark uppercase">
        {{ $post->event_date?->locale(app()->getLocale())->isoFormat('LL') }}@if ($post->location) · {{ $post->location }}@endif
    </span>
    <h3 class="font-serif text-[22px] leading-[1.2] font-medium sm:text-[26px]"><a href="{{ route('posts.show', $post) }}" class="hover:text-gold-dark">{{ $post->tr('title') }}</a></h3>
    <a href="{{ route('posts.show', $post) }}" class="text-xs tracking-[0.2em] uppercase hover:text-gold-dark">{{ __('Lire la suite') }} →</a>
</article>
