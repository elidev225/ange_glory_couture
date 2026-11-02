<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_published, 404);

        $product->increment('views_count');
        $request->attributes->set('visit_product_id', $product->id);

        $product->load(['images', 'collections' => fn ($query) => $query->published()]);

        $related = Product::query()
            ->published()
            ->whereKeyNot($product->id)
            ->whereHas('collections', fn ($query) => $query->whereIn('collections.id', $product->collections->modelKeys()))
            ->with('primaryImage')
            ->ordered()
            ->limit(4)
            ->get();

        return view('site.products.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
