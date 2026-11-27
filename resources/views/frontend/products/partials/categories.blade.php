{{-- Category filter list. Links work without JS; with JS they only set the "category" filter. --}}
<ul class="filter-sidebar-list">
    <li class="filter-sidebar-list__item">
        <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}" data-category=""
            class="filter-sidebar-list__text {{ $category ? '' : 'text-main fw-600' }}">
            All Categories <span class="qty">{{ number_format($totalCount) }}</span>
        </a>
    </li>
    @foreach ($sidebarCategories as $root)
        <li class="filter-sidebar-list__item">
            <a href="{{ request()->fullUrlWithQuery(['category' => $root->slug, 'page' => null]) }}" data-category="{{ $root->slug }}"
                class="filter-sidebar-list__text {{ $category?->is($root) ? 'text-main fw-600' : '' }}">
                {{ $root->name }} <span class="qty">{{ number_format($root->products_count + $root->children->sum('products_count')) }}</span>
            </a>
        </li>
        @foreach ($root->children as $child)
            <li class="filter-sidebar-list__item ps-3">
                <a href="{{ request()->fullUrlWithQuery(['category' => $child->slug, 'page' => null]) }}" data-category="{{ $child->slug }}"
                    class="filter-sidebar-list__text {{ $category?->is($child) ? 'text-main fw-600' : '' }}">
                    {{ $child->name }} <span class="qty">{{ number_format($child->products_count) }}</span>
                </a>
            </li>
        @endforeach
    @endforeach
</ul>
