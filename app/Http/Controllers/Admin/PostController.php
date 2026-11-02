<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Models\PostImage;
use App\Support\ActivityLogger;
use App\Support\Translatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::query()->withCount('images')->latestFirst()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post(['is_published' => true, 'event_date' => now()])]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $post = Post::query()->create($this->attributes($request));
        $this->storeGallery($request, $post);

        ActivityLogger::log('created', 'Actualité créée : '.$post->tr('title', 'fr'), $post);

        return redirect()->route('admin.posts.edit', $post)->with('status', 'L’actualité a été créée.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post->load('images')]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->update($this->attributes($request, $post));
        $this->storeGallery($request, $post);

        ActivityLogger::log('updated', 'Actualité modifiée : '.$post->tr('title', 'fr'), $post);

        return redirect()->route('admin.posts.edit', $post)->with('status', 'L’actualité a été enregistrée.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Storage::disk('public')->delete(array_filter([$post->cover_path, ...$post->images()->pluck('path')->all()]));
        $title = $post->tr('title', 'fr');
        $post->delete();

        ActivityLogger::log('deleted', 'Actualité supprimée : '.$title);

        return redirect()->route('admin.posts.index')->with('status', 'L’actualité a été supprimée.');
    }

    public function destroyImage(Post $post, PostImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('status', 'La photo a été supprimée.');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(PostRequest $request, ?Post $post = null): array
    {
        $title = Translatable::clean($request->validated('title'));
        $attributes = [
            'title' => $title,
            'slug' => $post?->slug ?? Translatable::uniqueSlug(Post::class, $title),
            'excerpt' => Translatable::clean($request->validated('excerpt')),
            'body' => Translatable::clean($request->validated('body')),
            'event_date' => $request->validated('event_date'),
            'location' => $request->validated('location'),
            'video_url' => $request->validated('video_url'),
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('cover')) {
            if ($post?->cover_path) {
                Storage::disk('public')->delete($post->cover_path);
            }

            $attributes['cover_path'] = $request->file('cover')->store('posts', 'public');
        }

        return $attributes;
    }

    private function storeGallery(PostRequest $request, Post $post): void
    {
        $nextOrder = (int) $post->images()->max('sort_order');

        foreach ($request->file('gallery', []) as $file) {
            $post->images()->create(['path' => $file->store('posts', 'public'), 'sort_order' => ++$nextOrder]);
        }
    }
}
