<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\ProductImage;
use App\Support\ActivityLogger;
use App\Support\Translatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $products = Product::query()
            ->with(['primaryImage', 'collections'])
            ->withCount(['orders', 'whatsappClicks'])
            ->when($search !== '', fn ($query) => $query->whereTranslationLike(['name'], $search))
            ->when($request->filled('collection'), fn ($query) => $query->whereHas('collections', fn ($inner) => $inner->whereKey($request->integer('collection'))))
            ->when($request->string('status')->toString() === 'published', fn ($query) => $query->where('is_published', true))
            ->when($request->string('status')->toString() === 'draft', fn ($query) => $query->where('is_published', false))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'collections' => ProductCollection::query()->ordered()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $fromCollection = $request->filled('collection') ? ProductCollection::query()->find($request->integer('collection')) : null;

        return view('admin.products.form', [
            'product' => new Product(['is_published' => true]),
            'collections' => ProductCollection::query()->ordered()->get(),
            'fromCollection' => $fromCollection,
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = DB::transaction(function () use ($request): Product {
            $product = Product::query()->create($this->attributes($request));
            $this->syncRelations($request, $product);

            return $product;
        });

        ActivityLogger::log('created', 'Modèle créé : '.$product->tr('name', 'fr'), $product);

        if ($collection = $this->returnCollection($request)) {
            return redirect()->route('admin.collections.show', $collection)->with('status', 'Le modèle a été créé et ajouté à la collection.');
        }

        return redirect()->route('admin.products.edit', $product)->with('status', 'Le modèle a été créé.');
    }

    public function edit(Request $request, Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product->load(['images', 'collections']),
            'collections' => ProductCollection::query()->ordered()->get(),
            'fromCollection' => $request->filled('collection') ? ProductCollection::query()->find($request->integer('collection')) : null,
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product): void {
            $product->update($this->attributes($request, $product));
            $this->syncRelations($request, $product);
        });

        ActivityLogger::log('updated', 'Modèle modifié : '.$product->tr('name', 'fr'), $product);

        if ($collection = $this->returnCollection($request)) {
            return redirect()->route('admin.collections.show', $collection)->with('status', 'Le modèle a été enregistré.');
        }

        return redirect()->route('admin.products.edit', $product)->with('status', 'Le modèle a été enregistré.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $paths = $product->images()->pluck('path');
        $name = $product->tr('name', 'fr');

        $product->delete();
        Storage::disk('public')->delete($paths->all());

        ActivityLogger::log('deleted', 'Modèle supprimé : '.$name);

        return redirect()->route('admin.products.index')->with('status', 'Le modèle a été supprimé.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        if (! $product->images()->where('is_primary', true)->exists()) {
            $product->images()->first()?->update(['is_primary' => true]);
        }

        return back()->with('status', 'La photo a été supprimée.');
    }

    /**
     * The collection page to go back to after saving, when the form was opened from a collection.
     */
    private function returnCollection(Request $request): ?ProductCollection
    {
        return $request->filled('return_collection') ? ProductCollection::query()->find($request->integer('return_collection')) : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(ProductRequest $request, ?Product $product = null): array
    {
        $name = Translatable::clean($request->validated('name'));

        return [
            'name' => $name,
            'slug' => $product?->slug ?? Translatable::uniqueSlug(Product::class, $name),
            'description' => Translatable::clean($request->validated('description')),
            'fabrics' => Translatable::clean($request->validated('fabrics')),
            'colors' => Translatable::clean($request->validated('colors')),
            'lead_time' => Translatable::clean($request->validated('lead_time')),
            'video_url' => $request->validated('video_url'),
            'is_published' => $request->boolean('is_published'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) $request->validated('sort_order'),
        ];
    }

    private function syncRelations(ProductRequest $request, Product $product): void
    {
        $changes = $product->collections()->sync($request->validated('collections', []));

        foreach ($changes['attached'] as $collectionId) {
            $collection = ProductCollection::query()->find($collectionId);
            $product->collections()->updateExistingPivot($collectionId, ['sort_order' => $collection->nextProductPosition()]);
        }

        $nextOrder = (int) $product->images()->max('sort_order');

        foreach ($request->file('images', []) as $file) {
            $product->images()->create([
                'path' => $file->store('products', 'public'),
                'sort_order' => ++$nextOrder,
            ]);
        }

        $primaryId = $request->integer('primary_image_id') ?: $product->images()->where('is_primary', true)->value('id') ?: $product->images()->value('id');

        if ($primaryId) {
            $product->images()->update(['is_primary' => false]);
            $product->images()->whereKey($primaryId)->update(['is_primary' => true]);
        }
    }
}
