@props(['kicker' => null, 'title'])
<section class="border-b border-line bg-sand">
    <div class="container-site flex flex-col items-center gap-4 py-16 text-center sm:py-24">
        @if ($kicker)
            <span class="kicker">{{ $kicker }}</span>
        @endif
        <h1 class="max-w-3xl font-serif text-5xl leading-[1.05] font-normal sm:text-6xl lg:text-7xl">{{ $title }}</h1>
        @if ($slot->isNotEmpty())
            <div class="max-w-2xl text-lg leading-relaxed text-ink">{{ $slot }}</div>
        @endif
    </div>
</section>
