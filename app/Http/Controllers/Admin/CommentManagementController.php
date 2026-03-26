<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentManagementController extends Controller
{
    public function index(): View
    {
        $comments = Comment::query()
            ->with(['user.profile', 'post'])
            ->latest()
            ->paginate(30);

        return view('admin.comments.index', [
            'comments' => $comments,
        ]);
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
