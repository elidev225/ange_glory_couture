@extends('layouts.admin')

@section('title', $testimonial->exists ? 'Modifier le témoignage' : 'Nouveau témoignage')

@section('content')
    <x-admin.page-header :title="$testimonial->exists ? 'Témoignage de '.$testimonial->name : 'Nouveau témoignage'">
        <x-slot:actions><a href="{{ route('admin.testimonials.index') }}" class="a-btn-light">Retour</a></x-slot:actions>
    </x-admin.page-header>

    <form action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-start gap-5">
        @csrf
        @if ($testimonial->exists) @method('PUT') @endif
        <section class="card flex min-w-0 flex-[2_1_520px] flex-col gap-5">
            <div>
                <label for="name" class="a-label">Prénom (ou prénom + initiale) *</label>
                <input id="name" name="name" value="{{ old('name', $testimonial->name) }}" required class="a-input">
                @error('name')<p class="a-error">{{ $message }}</p>@enderror
            </div>
            <x-admin.translatable name="occasion" label="Occasion (Mariage, Soirée de gala…)" :value="$testimonial->occasion" />
            <x-admin.translatable name="quote" label="Témoignage" :value="$testimonial->quote" long :rows="5" required />
        </section>
        <div class="flex min-w-0 flex-[1_1_280px] flex-col gap-5">
            <section class="card flex flex-col gap-4">
                <x-admin.toggle name="is_published" label="Publié sur le site" :checked="$testimonial->is_published" />
                <div>
                    <label for="rating" class="a-label">Note</label>
                    <select id="rating" name="rating" class="a-input">
                        @foreach ([5, 4, 3, 2, 1] as $rating)
                            <option value="{{ $rating }}" @selected(old('rating', $testimonial->rating) == $rating)>{{ str_repeat('★', $rating) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="photo" class="a-label">Photo (facultatif)</label>
                    @if ($testimonial->photo_path)<img src="{{ Storage::disk('public')->url($testimonial->photo_path) }}" alt="" class="mb-3 size-20 rounded-full object-cover">@endif
                    <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="a-input">
                    @error('photo')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="sort_order" class="a-label">Ordre d’affichage</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="a-input">
                </div>
            </section>
            <button type="submit" class="a-btn-primary">Enregistrer</button>
        </div>
    </form>

    @if ($testimonial->exists)
        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" data-confirm="Supprimer ce témoignage ?" class="self-start">
            @csrf
            @method('DELETE')
            <button type="submit" class="a-btn-danger"><x-admin.icon name="trash" :size="16" />Supprimer</button>
        </form>
    @endif
@endsection
