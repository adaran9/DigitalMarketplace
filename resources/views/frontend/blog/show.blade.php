@extends('frontend.layouts.master')

@section('title', $post->title)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Blog Details', 'items' => ['Blog' => route('blog.index'), 'Details' => null]])

    <section class="blog-details padding-y-120 position-relative overflow-hidden">
        <div class="container container-two">
            <div class="blog-details-top mx-auto text-center mb-5">
                @if ($post->tag)
                    <span class="post-item__tag pill font-14 text-heading fw-500 d-inline-block mb-3">{{ $post->tag }}</span>
                @endif
                <h2 class="blog-details-top__title mb-4">{{ $post->title }}</h2>
                @if ($post->excerpt)
                    <p class="blog-details-top__desc mx-auto font-18 text-body">{{ $post->excerpt }}</p>
                @endif
                <div class="flx-align justify-content-center gap-4 mt-4 font-14 text-heading">
                    <span class="flx-align gap-2"><i class="ti ti-user"></i> {{ $post->author?->name ?? 'DigiMart Team' }}</span>
                    <span class="flx-align gap-2"><i class="ti ti-calendar"></i> {{ $post->published_at->format('F j, Y') }}</span>
                    <span class="flx-align gap-2"><i class="ti ti-clock"></i> {{ $post->readingTime() }} min read</span>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="blog-details-content__thumb mb-5">
                        <img src="{{ $post->thumbnailUrl() }}" alt="{{ $post->title }}">
                    </div>
                    {{-- Body is authored by admins (trusted HTML). --}}
                    <div class="blog-details-content font-18 text-body">
                        {!! $post->body !!}
                    </div>
                </div>
            </div>

            @if ($recent->isNotEmpty())
                <div class="mt-5 pt-5 border-top">
                    <div class="section-heading style-left mb-4">
                        <h4 class="section-heading__title">Recent Articles</h4>
                    </div>
                    <div class="row gy-4">
                        @foreach ($recent as $item)
                            <div class="col-lg-4 col-sm-6">
                                <article class="post-item shadow-sm">
                                    <div class="post-item__thumb">
                                        <a href="{{ route('blog.show', $item) }}" class="link">
                                            <img src="{{ $item->thumbnailUrl() }}" class="cover-img" alt="{{ $item->title }}" loading="lazy">
                                        </a>
                                    </div>
                                    <div class="post-item__content">
                                        <span class="font-14 text-body">{{ $item->published_at->format('M j, Y') }}</span>
                                        <h6 class="post-item__title mt-2 mb-0">
                                            <a href="{{ route('blog.show', $item) }}" class="link">{{ $item->title }}</a>
                                        </h6>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
