@extends('admin.layouts.master')

@section('title', __('Products'))

@section('content')
    @include('admin.partials.filters', [
        'route' => 'admin.products.index', 'param' => 'status',
        'tabs' => ['' => __('All'), 'pending' => __('pending').' ('.($counts['pending'] ?? 0).')', 'approved' => __('approved').' ('.($counts['approved'] ?? 0).')', 'rejected' => __('rejected').' ('.($counts['rejected'] ?? 0).')'],
    ])
    <div class="card">
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead><tr><th>{{ __('Product') }}</th><th>{{ __('Author') }}</th><th>{{ __('Category') }}</th><th>{{ __('Price') }}</th><th>{{ __('Sales') }}</th><th>{{ __('Status') }}</th><th class="w-1"></th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $product->thumbnailUrl() }}" class="table-thumb" alt="">
                                    <div>
                                        @if ($product->status === 'approved')
                                            <a href="{{ route('products.show', $product) }}" target="_blank" rel="noopener">{{ $product->title }}</a>
                                        @else
                                            {{ $product->title }}
                                        @endif
                                        @if ($product->is_featured)<span class="badge bg-azure-lt ms-1">{{ __('featured') }}</span>@endif
                                        <div class="small text-secondary">{{ $product->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->author?->name }}</td>
                            <td>{{ $product->category?->name }}</td>
                            <td class="text-nowrap">${{ number_format($product->currentPrice(), 2) }}</td>
                            <td>{{ number_format($product->sales_count) }}</td>
                            <td>@include('admin.partials.status', ['status' => $product->status])</td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    @include('admin.products.partials.moderate')
                                    <form method="POST" action="{{ route('admin.products.featured', $product) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-secondary" title="{{ __('Toggle featured') }}"><i class="ti {{ $product->is_featured ? 'ti-star-filled' : 'ti-star' }}"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('{{ __('Delete this product?') }}')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}"><i class="ti ti-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-4">{{ __('No products found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $products->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
