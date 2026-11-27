@extends('frontend.layouts.master')

@section('title', $pageTitle)
@section('page', 'products')

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => $pageTitle,
        'items' => $category
            ? ['Products' => route('products.index'), $category->name => null]
            : ['Products' => null],
    ])

    <section class="all-product padding-y-120">
        <div class="container container-two">
            <div class="row">
                <div class="col-xl-3 col-lg-4">
                    <button type="button" class="btn btn-outline-light pill filters-toggle mb-3" data-toggle-filters aria-controls="product-filters" aria-expanded="false">
                        <i class="ti ti-filter"></i> <span class="fw-500">Filters &amp; Search</span>
                    </button>
                    {{-- Single source of truth for all filters. products-filter.js submits it via AJAX. --}}
                    <form method="GET" action="{{ route('products.index') }}" class="filter-sidebar" id="product-filters">
                        <input type="hidden" name="category" value="{{ $category?->slug }}">
                        <input type="hidden" name="sort" value="{{ $filters['sort'] ?? '' }}">

                        <div class="filter-sidebar__item">
                            <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Search</button>
                            <div class="filter-sidebar__content">
                                <div class="position-relative">
                                    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" autocomplete="off"
                                        class="common-input border-gray-five common-input--withLeftIcon" placeholder="Search by name or tag...">
                                    <span class="input-icon input-icon--left"><img src="{{ asset('assets/frontend/images/icons/search-two.svg') }}" alt=""></span>
                                </div>
                            </div>
                        </div>

                        <div class="filter-sidebar__item">
                            <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Category</button>
                            <div class="filter-sidebar__content" data-categories>
                                @include('frontend.products.partials.categories')
                            </div>
                        </div>

                        <div class="filter-sidebar__item">
                            <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Rating</button>
                            <div class="filter-sidebar__content">
                                <ul class="filter-sidebar-list">
                                    @foreach ([5, 4, 3, 2, 1] as $stars)
                                        <li class="filter-sidebar-list__item">
                                            <div class="filter-sidebar-list__text">
                                                <div class="common-check common-radio">
                                                    <input class="form-check-input" type="radio" name="rating" value="{{ $stars }}"
                                                        id="rating{{ $stars }}" @checked(($filters['rating'] ?? null) == $stars)>
                                                    <label class="form-check-label" for="rating{{ $stars }}">
                                                        @for ($i = 0; $i < $stars; $i++)<i class="ti ti-star-filled text-warning"></i>@endfor
                                                        <span class="font-14 text-body ms-1">{{ $stars < 5 ? '& up' : '' }}</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="filter-sidebar__item">
                            <button type="button" class="filter-sidebar__button font-16 text-capitalize fw-500">Price</button>
                            <div class="filter-sidebar__content">
                                <div class="d-flex gap-2">
                                    <input type="number" min="0" name="min_price" value="{{ $filters['min_price'] ?? '' }}" class="common-input border-gray-five" placeholder="Min $">
                                    <input type="number" min="0" name="max_price" value="{{ $filters['max_price'] ?? '' }}" class="common-input border-gray-five" placeholder="Max $">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-main w-100">Apply Filters</button>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-light flex-shrink-0" data-reset-filters>Reset</a>
                        </div>
                    </form>
                </div>

                <div class="col-xl-9 col-lg-8">
                    <div id="product-results" class="position-relative" aria-live="polite">
                        @include('frontend.products.partials.results')
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('page-scripts')
    <script src="{{ asset('assets/frontend/js/products-filter.js') }}"></script>
@endpush
