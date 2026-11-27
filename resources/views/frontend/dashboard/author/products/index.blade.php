@extends('frontend.dashboard.layouts.master')

@section('title', __('My Products'))

@section('content')
    <div class="dash-card">
        <div class="dash-card__title">
            <h5>{{ __('My Products') }}</h5>
            <div class="d-flex flex-wrap gap-2">
                @foreach (['' => __('All'), 'approved' => __('approved'), 'pending' => __('pending'), 'rejected' => __('rejected')] as $key => $label)
                    <a href="{{ route('author.products.index', array_filter(['status' => $key])) }}"
                        class="btn btn-sm {{ request('status', '') === $key ? 'btn-main' : 'btn-outline-light' }} text-capitalize">{{ $label }}</a>
                @endforeach
                <a href="{{ route('author.products.create') }}" class="btn btn-sm btn-main"><i class="ti ti-plus"></i> {{ __('Upload Product') }}</a>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="text-center py-5">
                <i class="ti ti-package font-48 text-body"></i>
                <p class="text-body mt-2">{{ __('No products here yet.') }}</p>
                <a href="{{ route('author.products.create') }}" class="btn btn-main">{{ __('Upload your first product') }}</a>
            </div>
        @else
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Sales') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="dash-table__main" data-label="">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $product->thumbnailUrl() }}" class="dash-thumb" alt="">
                                    <span class="text-heading fw-500">{{ $product->title }}</span>
                                </div>
                            </td>
                            <td data-label="{{ __('Category') }}">{{ $product->category->name }}</td>
                            <td data-label="{{ __('Price') }}">${{ number_format($product->currentPrice(), 2) }}</td>
                            <td data-label="{{ __('Sales') }}">{{ number_format($product->sales_count) }}</td>
                            <td data-label="{{ __('Status') }}"><span class="status-badge status-badge--{{ $product->status }}">{{ __($product->status) }}</span></td>
                            <td data-label="">
                                <div class="row-actions">
                                    @if ($product->status === 'approved')
                                        <a href="{{ route('products.show', $product) }}" class="row-action" target="_blank" rel="noopener" title="{{ __('View') }}">
                                            <i class="ti ti-eye"></i><span>{{ __('View') }}</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('author.products.edit', $product) }}" class="row-action row-action--primary" title="{{ __('Edit') }}">
                                        <i class="ti ti-edit"></i><span>{{ __('Edit') }}</span>
                                    </a>
                                    <form method="POST" action="{{ route('author.products.destroy', $product) }}" onsubmit="return confirm('{{ __('Delete this product?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="row-action row-action--danger" title="{{ __('Delete') }}"><i class="ti ti-trash"></i><span>{{ __('Delete') }}</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $products->links('frontend.partials.pagination') }}</div>
        @endif
    </div>
@endsection
