<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalPosts' => Post::count(),
            'pendingPosts' => Post::where('status', 'pending')->count(),
            'approvedPosts' => Post::where('status', 'approved')->count(),
            'rejectedPosts' => Post::where('status', 'rejected')->count(),
            'totalComments' => Comment::count(),
            'totalReports' => Report::count(),
        ]);
    }
}
