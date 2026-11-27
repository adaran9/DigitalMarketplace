@extends('frontend.layouts.master')

@section('title', $product->title)

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => $product->title,
        'items' => array_filter([
            'Products' => route('products.index'),
            $product->category->parent?->name => $product->category->parent ? route('products.index', ['category' => $product->category->parent->slug]) : null,
            $product->category->name => route('products.index', ['category' => $product->category->slug]),
        ], fn ($url, $label) => $label !== '', ARRAY_FILTER_USE_BOTH),
    ])

    <section class="wsus__product_details padding-y-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    {{-- Small images are shown at their real size over a blurred copy instead of being upscaled. --}}
                    <div class="product-hero" style="--hero-bg: url('{{ $product->thumbnailUrl() }}')">
                        <img src="{{ $product->thumbnailUrl() }}" alt="{{ $product->title }}" class="product-hero__img">
                    </div>
                    <div class="d-lg-none mb-4">@include('frontend.products.partials.buy-box')</div>
                    <div class="wsus__product_details_text">
                        <ul class="nav nav-pills" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-description" type="button" role="tab"><i class="ti ti-layers-intersect"></i> {{ __('Description') }}</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="reviews-tab" data-bs-toggle="pill" data-bs-target="#tab-reviews" type="button" role="tab"><i class="far fa-star"></i> {{ __('Reviews') }} ({{ $product->rating_count }})</button>
                            </li>
                        </ul>
                        <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-description" role="tabpanel">
                        <div class="wsus__pro_description">
                            <h4>Item Description</h4>
                            @if ($product->short_description)
                                <p class="fw-500 text-heading">{{ $product->short_description }}</p>
                            @endif
                            @foreach (preg_split('/\n\s*\n/', (string) $product->description) as $paragraph)
                                @if (trim($paragraph) !== '')
                                    <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                                @endif
                            @endforeach

                            @if (! empty($product->features))
                                <div class="wsus__pro_det_pearure">
                                    <h4>Features:</h4>
                                    <ul>
                                        @foreach ($product->features as $feature)
                                            <li>{{ $feature }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <div class="wsus__pro_det_note">
                            <p><span>Note:</span> Demo images are for preview purposes only and are not included in the downloadable files.</p>
                        </div>
                        </div>
                        <div class="tab-pane fade" id="tab-reviews" role="tabpanel">
                            @include('frontend.products.partials.reviews')
                        </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-5">
                    <div class="wsus__sidebar pl_30 xs_pl_0" id="sticky_sidebar">
                        <div class="d-none d-lg-block">@include('frontend.products.partials.buy-box')</div>
                        <div class="wsus__sidebar_author_info mt-4">
                            <h3>Author Profile</h3>
                            <div class="wsus__sidebar_author_text">
                                <div class="img">
                                    <img src="{{ $product->author->avatarUrl() }}" alt="{{ $product->author->name }}" class="img-fluid w-100">
                                </div>
                                <div class="text">
                                    <h4>{{ $product->author->name }}</h4>
                                    <p>Member since {{ $product->author->created_at?->format('F Y') }}</p>
                                </div>
                            </div>
                            <ul class="d-flex flex-wrap justify-content-center">
                                <li>
                                    <h4>{{ number_format($product->author->products_count) }}</h4>
                                    <p>products</p>
                                </li>
                                <li>
                                    <h4>{{ number_format($product->author->total_sales) }}</h4>
                                    <p>sales</p>
                                </li>
                            </ul>
                        </div>

                        <div class="wsus__sidebar_pro_info mt-4">
                            <h3>Product Info</h3>
                            <ul>
                                <li><span>Released</span> {{ $product->created_at->format('F j, Y') }}</li>
                                <li><span>Updated</span> {{ $product->updated_at->format('F j, Y') }}</li>
                                <li><span>Category</span> {{ $product->category->name }}</li>
                                @if ($product->file_type)
                                    <li><span>File Type</span> {{ $product->file_type }}</li>
                                @endif
                                @if ($product->file_size)
                                    <li><span>File Size</span> {{ $product->file_size }}</li>
                                @endif
                                @if (! empty($product->tags))
                                    <li><span>Tags</span>
                                        <p>
                                            @foreach ($product->tags as $tag)
                                                <a href="{{ route('products.index', ['q' => $tag]) }}">{{ $tag }}</a>{{ $loop->last ? '' : ',' }}
                                            @endforeach
                                        </p>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-5 pt-4">
                    <div class="section-heading style-left mb-4">
                        <h4 class="section-heading__title">More from {{ $product->category->name }}</h4>
                    </div>
                    <div class="row gy-4">
                        @foreach ($related as $item)
                            <div class="col-xl-3 col-lg-4 col-sm-6">
                                @include('frontend.partials.product-card', ['product' => $item])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
