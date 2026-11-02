<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCollection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $term = trim((string) $request->string('q'));
        $results = ['products' => collect(), 'collections' => collect(), 'posts' => collect()];

        if (mb_strlen($term) >= 2) {
            $results = [
                'products' => Product::query()->published()
                    ->whereTranslationLike(['name', 'description'], $term)
                    ->with('primaryImage')->ordered()->limit(24)->get(),
                'collections' => ProductCollection::query()->published()
                    ->whereTranslationLike(['name', 'description'], $term)
                    ->ordered()->limit(8)->get(),
                'posts' => Post::query()->published()
                    ->whereTranslationLike(['title', 'excerpt', 'location'], $term)
                    ->latestFirst()->limit(8)->get(),
            ];
        }

        return view('site.search', ['term' => $term, 'results' => $results]);
    }
}
