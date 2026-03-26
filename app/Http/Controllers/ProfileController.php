<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\Like;
use App\Models\Post;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's public profile.
     */
    public function show(Request $request): View
    {
        $user = $request->user()->loadMissing('profile');

        $profile = $user->profile;

        $posts = Post::query()
            ->where('user_id', $user->id)
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(12);

        $totalLikesReceived = Like::query()
            ->whereIn('post_id', Post::query()->where('user_id', $user->id)->select('id'))
            ->count();

        return view('profile.show', [
            'user' => $user,
            'profile' => $profile,
            'posts' => $posts,
            'totalLikesReceived' => $totalLikesReceived,
        ]);
    }

    /**
     * Display the profile edit form.
     */
    public function edit(Request $request): View
    {
        $this->ensureUserIsActive($request);

        $user = $request->user();

        $profile = Profile::firstOrCreate(
            ['user_id' => $user->id],
            ['display_name' => $user->name]
        );

        return view('profile.edit', [
            'user' => auth()->user(),
            'profile' => $profile,
        ]);
    }

    /**
     * Update the profile.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        $data = $request->validated();

        $user = $request->user();
        $user->name = $data['name'];

        if ($user->email !== $data['email']) {
            $user->email = $data['email'];
            $user->email_verified_at = null;
        }

        $user->save();

        $profile = Profile::firstOrCreate(
            ['user_id' => $user->id],
            ['display_name' => $user->name]
        );

        if ($request->hasFile('avatar')) {
            if ($profile->avatar) {
                Storage::disk('public')->delete($profile->avatar);
            }

            $profile->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if (array_key_exists('display_name', $data)) {
            $profile->display_name = $data['display_name'];
        }

        if (array_key_exists('bio', $data)) {
            $profile->bio = $data['bio'];
        }

        if (array_key_exists('country', $data)) {
            $profile->country = $data['country'];
        }

        $profile->save();

        return back()->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $this->ensureUserIsActive($request);

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Account deleted.');
    }

    private function ensureUserIsActive(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->is_active) {
            abort(403, 'Your account is suspended.');
        }
    }
}
