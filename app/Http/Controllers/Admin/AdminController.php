<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;

/** Base for back-office controllers (routes are guarded by auth:admin). */
abstract class AdminController extends Controller
{
    protected function admin(): Admin
    {
        return auth('admin')->user();
    }

    /** Status filter where the tab "All" sends status="" and no param means the default tab. */
    protected function statusFilter(string $default): ?string
    {
        return request()->has('status') ? (request()->query('status') ?: null) : $default;
    }

    protected function backWithSuccess(string $message): RedirectResponse
    {
        return back()->with('success', $message);
    }
}
