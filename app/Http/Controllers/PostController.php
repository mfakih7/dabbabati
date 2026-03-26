<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::query()
            ->with(['user.profile'])
            ->withCount(['likes', 'comments'])
            ->latest();

        if ($request->filled('q')) {
            $q = trim((string) $request->string('q'));
            $query->where('title', 'like', '%'.$q.'%');
        }

        $posts = $query->paginate(12)->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->where('slug', $slug)
            ->with([
                'user.profile',
                'comments.user.profile',
                'likes',
            ])
            ->firstOrFail();

        return view('posts.show', [
            'post' => $post,
            'liked' => auth()->check()
                ? $post->likes->contains('user_id', auth()->id())
                : false,
        ]);
    }

    public function myPosts(Request $request): View
    {
        $user = $request->user();

        $posts = Post::query()
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);

        return view('posts.my-posts', [
            'posts' => $posts,
        ]);
    }

    public function create(Request $request): View
    {
        $this->ensureUserIsActive($request);

        return view('posts.create');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        $data = $request->validated();

        $imagePath = $request->file('image')->store('posts', 'public');

        $post = Post::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'slug' => $this->makeUniqueSlug($data['title']),
            'description' => $data['description'],
            'image_path' => $imagePath,
            'event_date' => $data['event_date'],
            'location_text' => $data['location_text'] ?? null,
            'status' => 'approved',
        ]);

        return redirect()
            ->to('/my-posts')
            ->with('success', 'Your post was published.');
    }

    public function edit(Request $request, Post $post): View
    {
        $this->ensureUserIsActive($request);

        $this->authorize('update', $post);

        return view('posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        $this->authorize('update', $post);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }

            $post->image_path = $request->file('image')->store('posts', 'public');
        }

        $post->title = $data['title'];
        $post->description = $data['description'];
        $post->event_date = $data['event_date'];
        $post->location_text = $data['location_text'] ?? null;

        if ($post->isDirty('title')) {
            $post->slug = $this->makeUniqueSlug($data['title'], $post->id);
        }

        $post->save();

        return redirect()
            ->to('/my-posts')
            ->with('success', 'Post updated.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        $this->authorize('delete', $post);

        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();

        return redirect()
            ->to('/my-posts')
            ->with('success', 'Post deleted.');
    }

    private function ensureUserIsActive(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->is_active) {
            abort(403, 'Your account is suspended.');
        }
    }

    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;

        while (
            Post::query()
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
