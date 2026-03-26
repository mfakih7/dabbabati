<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Post;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request, Post $post): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        if ($post->status !== 'approved') {
            abort(404);
        }

        $data = $request->validated();

        $exists = Report::query()
            ->where('user_id', $request->user()->id)
            ->where('post_id', $post->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already reported this post. Thanks for keeping the community clean.');
        }

        Report::create([
            'user_id' => $request->user()->id,
            'post_id' => $post->id,
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
        ]);

        return back()->with('success', 'Report submitted. Thanks!');
    }

    private function ensureUserIsActive(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->is_active) {
            abort(403, 'Your account is suspended.');
        }
    }
}
