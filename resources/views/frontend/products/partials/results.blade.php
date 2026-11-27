{{-- Product listing results: toolbar + grid + pagination. Re-rendered on AJAX filter changes. --}}
<div class="products-toolbar mb-4">
    <span class="font-16 text-body">
        Showing <strong class="text-heading">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong>
        of <strong class="text-heading">{{ number_format($products->total()) }}</strong> items
    </span>
    {{-- Phones: compact select instead of a clipped row of pills. --}}
    <label class="products-sort-select ms-auto">
        <span class="visually-hidden">Sort by</span>
        <select class="common-input common-input--sm border-gray-five" data-sort-select aria-label="Sort by">
            @foreach ($sorts as $key => $label)
                <option value="{{ $key }}" @selected(($filters['sort'] ?? 'latest') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <ul class="nav common-tab nav-pills mb-0 gap-lg-2 gap-1 ms-lg-auto products-sort-tabs">
        @foreach ($sorts as $key => $label)
            <li class="nav-item">
                <a href="{{ request()->fullUrlWithQuery(['sort' => $key, 'page' => null]) }}" data-sort="{{ $key }}"
                    class="nav-link {{ ($filters['sort'] ?? 'latest') === $key ? 'active' : '' }}">{{ $label }}</a>
            </li>
        @endforeach
    </ul>
</div>

<div class="row gy-4">
    @forelse ($products as $product)
        <div class="col-lg-6 col-xl-4 col-sm-6">
            @include('frontend.partials.product-card')
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="ti ti-mood-empty font-48 text-body"></i>
                <h5 class="mt-3">No products found</h5>
                <p class="text-body">Try a different search or remove some filters.</p>
                <a href="{{ route('products.index') }}" class="btn btn-main mt-2" data-reset-filters>Clear all filters</a>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-5" data-pagination>
    {{ $products->links('frontend.partials.pagination') }}
</div>
