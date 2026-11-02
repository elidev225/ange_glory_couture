<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CollectionRequest;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Support\ActivityLogger;
use App\Support\Translatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(): View
    {
        return view('admin.collections.index', [
            'collections' => ProductCollection::query()->withCount('products')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.collections.form', ['collection' => new ProductCollection(['is_published' => true])]);
    }

    public function store(CollectionRequest $request): RedirectResponse
    {
        $collection = ProductCollection::query()->create($this->attributes($request));
        $this->highlightOnly($collection);

        ActivityLogger::log('created', 'Collection créée : '.$collection->tr('name', 'fr'), $collection);

        return redirect()->route('admin.collections.show', $collection)->with('status', 'La collection a été créée. Ajoutez-y maintenant des modèles.');
    }

    public function show(ProductCollection $collection): View
    {
        return view('admin.collections.show', [
            'collection' => $collection,
            'products' => $collection->products()->with('primaryImage')->withCount(['orders', 'whatsappClicks'])->orderByPivot('sort_order')->ordered()->get(),
            'availableProducts' => Product::query()
                ->whereDoesntHave('collections', fn ($query) => $query->whereKey($collection->id))
                ->with('primaryImage')
                ->ordered()
                ->get(),
        ]);
    }

    /**
     * Save the order in which the models appear in this collection on the site.
     */
    public function reorder(Request $request, ProductCollection $collection): RedirectResponse
    {
        $validated = $request->validate([
            'products' => ['required', 'array'],
            'products.*' => ['integer'],
        ]);

        $productIds = $collection->products()->pluck('products.id');

        DB::transaction(function () use ($validated, $productIds, $collection): void {
            foreach (array_values(array_intersect($validated['products'], $productIds->all())) as $position => $productId) {
                $collection->products()->updateExistingPivot($productId, ['sort_order' => $position + 1]);
            }
        });

        ActivityLogger::log('updated', 'Ordre des modèles modifié : '.$collection->tr('name', 'fr'), $collection);

        return back()->with('status', 'L’ordre des modèles a été enregistré.');
    }

    public function attachProducts(Request $request, ProductCollection $collection): RedirectResponse
    {
        $validated = $request->validate([
            'products' => ['required', 'array'],
            'products.*' => ['integer', 'exists:products,id'],
        ]);

        $position = $collection->nextProductPosition();

        foreach ($validated['products'] as $productId) {
            $collection->products()->syncWithoutDetaching([$productId => ['sort_order' => $position++]]);
        }

        return back()->with('status', 'Les modèles ont été ajoutés à la collection.');
    }

    public function detachProduct(ProductCollection $collection, Product $product): RedirectResponse
    {
        $collection->products()->detach($product->id);

        return back()->with('status', 'Le modèle a été retiré de la collection (il n’est pas supprimé).');
    }

    public function edit(ProductCollection $collection): View
    {
        return view('admin.collections.form', ['collection' => $collection]);
    }

    public function update(CollectionRequest $request, ProductCollection $collection): RedirectResponse
    {
        $collection->update($this->attributes($request, $collection));
        $this->highlightOnly($collection);

        ActivityLogger::log('updated', 'Collection modifiée : '.$collection->tr('name', 'fr'), $collection);

        return redirect()->route('admin.collections.show', $collection)->with('status', 'La collection a été enregistrée.');
    }

    public function destroy(ProductCollection $collection): RedirectResponse
    {
        if ($collection->cover_path) {
            Storage::disk('public')->delete($collection->cover_path);
        }

        $name = $collection->tr('name', 'fr');
        $collection->delete();

        ActivityLogger::log('deleted', 'Collection supprimée : '.$name);

        return redirect()->route('admin.collections.index')->with('status', 'La collection a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(CollectionRequest $request, ?ProductCollection $collection = null): array
    {
        $name = Translatable::clean($request->validated('name'));
        $attributes = [
            'name' => $name,
            'slug' => $collection?->slug ?? Translatable::uniqueSlug(ProductCollection::class, $name),
            'description' => Translatable::clean($request->validated('description')),
            'video_url' => $request->validated('video_url'),
            'is_published' => $request->boolean('is_published'),
            'is_highlighted' => $request->boolean('is_highlighted'),
            'sort_order' => (int) $request->validated('sort_order'),
        ];

        if ($request->hasFile('cover')) {
            if ($collection?->cover_path) {
                Storage::disk('public')->delete($collection->cover_path);
            }

            $attributes['cover_path'] = $request->file('cover')->store('collections', 'public');
        }

        return $attributes;
    }

    /**
     * Only one collection is shown in the "New collections" block of the home page.
     */
    private function highlightOnly(ProductCollection $collection): void
    {
        if ($collection->is_highlighted) {
            ProductCollection::query()->whereKeyNot($collection->id)->update(['is_highlighted' => false]);
        }
    }
}
