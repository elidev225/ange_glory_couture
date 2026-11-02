@props(['tone' => 'gray'])
<span {{ $attributes->merge(['class' => 'badge-'.$tone]) }}><span aria-hidden="true" class="size-1.5 rounded-full bg-current"></span>{{ $slot }}</span>
