<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ProductCollection;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(): View
    {
        return view('site.collections.index', [
            'collections' => ProductCollection::query()
                ->published()
                ->ordered()
                ->withCount(['products' => fn ($query) => $query->published()])
                ->get(),
        ]);
    }

    public function show(ProductCollection $collection): View
    {
        abort_unless($collection->is_published, 404);

        return view('site.collections.show', [
            'collection' => $collection,
            'products' => $collection->products()->published()->orderByPivot('sort_order')->ordered()->with('primaryImage')->paginate(12),
        ]);
    }
}
