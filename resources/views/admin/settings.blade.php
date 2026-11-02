@extends('layouts.admin')

@section('title', 'Paramètres du site')

@section('content')
    @php
        $tabs = [...array_map(fn ($group) => $group['label'], $groups), 'process' => 'Processus & FAQ', 'seo' => 'Référencement (SEO)'];
        $active = array_key_exists(request('onglet'), $tabs) ? request('onglet') : array_key_first($tabs);
        $steps = array_pad($steps, 4, ['title' => [], 'text' => []]);
        $faq = array_pad($faq, \App\Support\SettingsSchema::MAX_FAQ, ['q' => [], 'a' => []]);
    @endphp

    <x-admin.page-header title="Paramètres du site" subtitle="Tout ce qui est modifié ici apparaît directement sur le site." />

    <nav aria-label="Sections des paramètres" class="flex gap-2 overflow-x-auto pb-1">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('admin.settings.edit', ['onglet' => $key]) }}" @if ($active === $key) aria-current="page" @endif @class(['a-btn shrink-0', 'bg-navy text-white' => $active === $key, 'bg-white text-navy' => $active !== $key])>{{ $label }}</a>
        @endforeach
    </nav>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
        @csrf
        @method('PUT')
        <input type="hidden" name="tab" value="{{ $active }}">

        @foreach ($groups as $groupKey => $group)
            <section @class(['card flex flex-col gap-5', 'hidden' => $active !== $groupKey])>
                <h2 class="text-lg font-semibold">{{ $group['label'] }}</h2>
                @foreach ($group['fields'] as $key => $field)
                    @php($input = \App\Support\SettingsSchema::input($key))
                    @switch($field['type'])
                        @case('translatable')
                        @case('translatable_long')
                            <x-admin.translatable :name="$input" :label="$field['label']" :value="$settings->get($key)" :long="$field['type'] === 'translatable_long'" :help="$field['help'] ?? null" />
                            @break
                        @case('image')
                        @case('video')
                            <div>
                                <label for="{{ $input }}" class="a-label">{{ $field['label'] }}</label>
                                @if ($path = $settings->get($key))
                                    <div class="mb-3 flex items-center gap-4">
                                        @if ($field['type'] === 'image')
                                            <img src="{{ Storage::disk('public')->url($path) }}" alt="" class="h-28 rounded-2xl object-cover">
                                        @else
                                            <video src="{{ Storage::disk('public')->url($path) }}" class="h-28 rounded-2xl" muted></video>
                                        @endif
                                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $input }}_remove" value="1" class="size-4 accent-navy"> Retirer</label>
                                    </div>
                                @endif
                                <input id="{{ $input }}" type="file" name="{{ $input }}" accept="{{ $field['type'] === 'image' ? 'image/jpeg,image/png,image/webp' : 'video/mp4,video/webm' }}" class="a-input">
                                @error($input)<p class="a-error">{{ $message }}</p>@enderror
                            </div>
                            @break
                        @default
                            <div>
                                <label for="{{ $input }}" class="a-label">{{ $field['label'] }}</label>
                                <input id="{{ $input }}" type="{{ $field['type'] === 'url' ? 'url' : ($field['type'] === 'email' ? 'email' : 'text') }}" name="{{ $input }}" value="{{ old($input, $settings->get($key)) }}" @if ($field['type'] === 'url') placeholder="https://" @endif class="a-input">
                                @if (! empty($field['help']))<p class="mt-1 text-xs text-muted">{{ $field['help'] }}</p>@endif
                                @error($input)<p class="a-error">{{ $message }}</p>@enderror
                            </div>
                    @endswitch
                @endforeach
            </section>
        @endforeach

        <section @class(['card flex flex-col gap-6', 'hidden' => $active !== 'process'])>
            <h2 class="text-lg font-semibold">Étapes du processus</h2>
            @foreach ($steps as $index => $step)
                <div class="flex flex-col gap-3 rounded-[22px] bg-panel p-4">
                    <span class="text-sm font-semibold">Étape {{ $index + 1 }}</span>
                    <x-admin.translatable :name="'steps['.$index.'][title]'" label="Titre" :value="$step['title']" />
                    <x-admin.translatable :name="'steps['.$index.'][text]'" label="Texte" :value="$step['text']" long :rows="2" />
                </div>
            @endforeach

            <h2 class="pt-4 text-lg font-semibold">Questions fréquentes</h2>
            <p class="-mt-4 text-sm text-muted">Laissez une question vide pour la masquer.</p>
            @foreach ($faq as $index => $item)
                <div class="flex flex-col gap-3 rounded-[22px] bg-panel p-4">
                    <span class="text-sm font-semibold">Question {{ $index + 1 }}</span>
                    <x-admin.translatable :name="'faq['.$index.'][q]'" label="Question" :value="$item['q']" />
                    <x-admin.translatable :name="'faq['.$index.'][a]'" label="Réponse" :value="$item['a']" long :rows="3" />
                </div>
            @endforeach
        </section>

        <section @class(['card flex flex-col gap-6', 'hidden' => $active !== 'seo'])>
            <div>
                <h2 class="text-lg font-semibold">Référencement Google</h2>
                <p class="text-sm text-muted">Titre (60 caractères max.) et description (160 max.) affichés dans les résultats de recherche. Vide = valeur automatique.</p>
            </div>
            @foreach (\App\Support\SettingsSchema::SEO_PAGES as $page => $label)
                <div class="flex flex-col gap-3 rounded-[22px] bg-panel p-4">
                    <span class="text-sm font-semibold">{{ $label }}</span>
                    <x-admin.translatable :name="'seo['.$page.'][title]'" label="Titre" :value="$seo[$page]['title'] ?? []" />
                    <x-admin.translatable :name="'seo['.$page.'][description]'" label="Description" :value="$seo[$page]['description'] ?? []" long :rows="2" />
                </div>
            @endforeach
        </section>

        <div class="sticky bottom-4 z-10 flex justify-end">
            <button type="submit" class="a-btn-primary shadow-[0_10px_30px_rgba(14,3,56,0.25)]">Enregistrer les paramètres</button>
        </div>
    </form>
@endsection
