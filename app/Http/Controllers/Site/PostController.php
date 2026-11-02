<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('site.posts.index', [
            'posts' => Post::query()->published()->latestFirst()->paginate(9),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published, 404);

        return view('site.posts.show', [
            'post' => $post->load('images'),
            'others' => Post::query()->published()->whereKeyNot($post->id)->latestFirst()->limit(3)->get(),
        ]);
    }
}
