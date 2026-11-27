@extends('admin.layouts.master')

@section('title', __('Users'))

@section('content')
    @include('admin.partials.filters', ['route' => 'admin.users.index', 'param' => 'type', 'tabs' => ['' => __('All'), 'user' => __('Customers'), 'author' => __('Authors')]])
    <div class="card">
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead><tr><th>{{ __('User') }}</th><th>{{ __('Type') }}</th><th>{{ __('Orders') }}</th><th>{{ __('Products') }}</th><th>{{ __('Sales') }}</th><th>{{ __('Joined') }}</th><th class="w-1"></th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar avatar-sm" style="background-image: url({{ $user->avatarUrl() }})"></span>
                                    <div>{{ $user->name }}<div class="small text-secondary">{{ $user->email }}</div></div>
                                </div>
                            </td>
                            <td><span class="badge {{ $user->isAuthor() ? 'bg-purple-lt' : 'bg-secondary-lt' }}">{{ $user->isAuthor() ? __('Author') : __('Customer') }}</span></td>
                            <td>{{ $user->orders_count }}</td>
                            <td>{{ $user->products_count }}</td>
                            <td>{{ number_format($user->total_sales) }}</td>
                            <td class="text-nowrap">{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.type', $user) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="user_type" value="{{ $user->isAuthor() ? 'user' : 'author' }}">
                                    <button class="btn btn-sm btn-outline-secondary text-nowrap">{{ $user->isAuthor() ? __('Make customer') : __('Make author') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('No users found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $users->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
