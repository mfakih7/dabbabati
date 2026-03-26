<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostModerationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::query()
            ->with(['user.profile'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', (string) $request->string('status'));
        }

        return view('admin.posts.index', [
            'posts' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function approve(Request $request, Post $post): RedirectResponse
    {
        $request->validate([
            'moderation_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $post->status = 'approved';
        $post->moderation_note = $request->input('moderation_note');
        $post->save();

        return back()->with('success', 'Post approved.');
    }

    public function reject(Request $request, Post $post): RedirectResponse
    {
        $request->validate([
            'moderation_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $post->status = 'rejected';
        $post->moderation_note = $request->input('moderation_note');
        $post->save();

        return back()->with('success', 'Post rejected.');
    }
}
