<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        $data = $request->validated();

        Comment::create([
            'user_id' => $request->user()->id,
            'post_id' => $post->id,
            'content' => $data['content'],
        ]);

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }

    private function ensureUserIsActive(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->is_active) {
            abort(403, 'Your account is suspended.');
        }
    }
}
