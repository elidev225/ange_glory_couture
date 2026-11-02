@props(['url', 'title' => ''])
@php($embed = \App\Support\Video::embedUrl($url))
@if ($embed)
    <iframe src="{{ $embed }}" title="{{ $title }}" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen {{ $attributes->merge(['class' => 'aspect-video w-full']) }}></iframe>
@elseif (\App\Support\Video::isFile($url))
    <video src="{{ $url }}" controls playsinline preload="metadata" {{ $attributes->merge(['class' => 'aspect-video w-full bg-navy']) }}></video>
@endif
