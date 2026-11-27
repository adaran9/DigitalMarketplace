<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserType;
use App\Http\Requests\Admin\UpdateUserTypeRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends AdminController
{
    public function index(Request $request): View
    {
        return view('admin.users.index', [
            'users' => User::withCount(['orders', 'products'])
                ->when($request->query('type'), fn ($q, $t) => $q->where('user_type', $t))
                ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")))
                ->latest()->paginate(20)->withQueryString(),
        ]);
    }

    /** Manual override of the author role (normally granted through applications). */
    public function updateType(UpdateUserTypeRequest $request, User $user): RedirectResponse
    {
        $type = UserType::from($request->validated('user_type'));
        $user->update(['user_type' => $type->value]);

        return $this->backWithSuccess(__(':name is now :type.', ['name' => $user->name, 'type' => $type === UserType::Author ? __('Author') : __('Customer')]));
    }
}
