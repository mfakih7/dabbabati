<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $startOfToday = now()->startOfDay();
        $endOfToday = now()->endOfDay();

        $todaysPostsCount = Post::query()
            ->whereBetween('created_at', [$startOfToday, $endOfToday])
            ->count();

        $todaysLikesCount = Like::query()
            ->whereBetween('created_at', [$startOfToday, $endOfToday])
            ->count();

        $todaysCommentsCount = Comment::query()
            ->whereBetween('created_at', [$startOfToday, $endOfToday])
            ->count();

        $latestPosts = Post::query()
            ->with(['user.profile'])
            ->withCount(['likes', 'comments'])
            ->latest()
            ->take(12)
            ->get();

        $trendingPosts = Post::query()
            ->with(['user.profile'])
            ->withCount(['likes', 'comments'])
            ->orderByDesc('likes_count')
            ->orderByDesc('comments_count')
            ->latest()
            ->take(12)
            ->get();

        return view('home', [
            'todaysPostsCount' => $todaysPostsCount,
            'todaysLikesCount' => $todaysLikesCount,
            'todaysCommentsCount' => $todaysCommentsCount,
            'latestPosts' => $latestPosts,
            'trendingPosts' => $trendingPosts,
        ]);
    }
}
