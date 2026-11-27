<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AdminProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends AdminController
{
    public function edit(): View
    {
        return view('admin.profile.index', [
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function update(AdminProfileUpdateRequest $request): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        $validated = $request->validated();

        $admin->update($validated);

        return redirect()->route('admin.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
