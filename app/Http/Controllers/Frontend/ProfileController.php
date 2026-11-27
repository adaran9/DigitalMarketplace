<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Media\ImageStorageInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadCount(['orders', 'products']);

        return view('frontend.dashboard.profile.index', [
            'user' => $user,
            'products' => $user->isAuthor() ? $user->products()->published()->latest()->limit(6)->get() : collect(),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('frontend.dashboard.profile.edit', ['user' => $request->user()]);
    }

    public function update(ProfileUpdateRequest $request, ImageStorageInterface $images): RedirectResponse
    {
        $user = $request->user();
        $attributes = $request->safe()->except('avatar');

        if ($request->hasFile('avatar')) {
            $images->delete($user->avatar);
            $attributes['avatar'] = $images->store($request->file('avatar'), 'avatars');
        }
        $user->update($attributes);

        return redirect()->route('profile.edit')->with('toast', __('Profile updated successfully.'));
    }
}
