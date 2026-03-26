<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Post $post): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        $userId = $request->user()->id;

        $existing = Like::query()
            ->where('user_id', $userId)
            ->where('post_id', $post->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Like removed.');
        }

        Like::create([
            'user_id' => $userId,
            'post_id' => $post->id,
        ]);

        return back()->with('success', 'Thanks for liking!');
    }

    private function ensureUserIsActive(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->is_active) {
            abort(403, 'Your account is suspended.');
        }
    }
}
