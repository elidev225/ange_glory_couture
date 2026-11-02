<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\ActivityLogger;
use App\Support\Translatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::query()->orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['is_published' => true, 'rating' => 5])]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $testimonial = Testimonial::query()->create($this->attributes($request));

        ActivityLogger::log('created', 'Témoignage ajouté : '.$testimonial->name, $testimonial);

        return redirect()->route('admin.testimonials.index')->with('status', 'Le témoignage a été ajouté.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', ['testimonial' => $testimonial]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($this->attributes($request, $testimonial));

        ActivityLogger::log('updated', 'Témoignage modifié : '.$testimonial->name, $testimonial);

        return redirect()->route('admin.testimonials.index')->with('status', 'Le témoignage a été enregistré.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        if ($testimonial->photo_path) {
            Storage::disk('public')->delete($testimonial->photo_path);
        }

        $testimonial->delete();
        ActivityLogger::log('deleted', 'Témoignage supprimé : '.$testimonial->name);

        return redirect()->route('admin.testimonials.index')->with('status', 'Le témoignage a été supprimé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(TestimonialRequest $request, ?Testimonial $testimonial = null): array
    {
        $attributes = [
            'name' => $request->validated('name'),
            'occasion' => Translatable::clean($request->validated('occasion')),
            'quote' => Translatable::clean($request->validated('quote')),
            'rating' => (int) $request->validated('rating'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) $request->validated('sort_order'),
        ];

        if ($request->hasFile('photo')) {
            if ($testimonial?->photo_path) {
                Storage::disk('public')->delete($testimonial->photo_path);
            }

            $attributes['photo_path'] = $request->file('photo')->store('testimonials', 'public');
        }

        return $attributes;
    }
}
