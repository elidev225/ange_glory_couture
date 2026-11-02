<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $highlightedCollection = ProductCollection::query()
            ->published()
            ->where('is_highlighted', true)
            ->with(['products' => fn ($query) => $query->published()->orderByPivot('sort_order')->ordered()->with('primaryImage')->limit(2)])
            ->ordered()
            ->first();

        return view('site.home', [
            'highlightedCollection' => $highlightedCollection,
            'collections' => ProductCollection::query()->published()->ordered()->withCount(['products' => fn ($query) => $query->published()])->limit(4)->get(),
            'featuredProducts' => Product::query()->published()->where('is_featured', true)->ordered()->with(['primaryImage', 'collections'])->limit(4)->get(),
            'testimonials' => Testimonial::query()->published()->limit(3)->get(),
            'posts' => Post::query()->published()->latestFirst()->limit(3)->get(),
        ]);
    }
}
