@extends('frontend.layouts.master')

@section('title', 'Blog')

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Latest Blogs And Articles', 'items' => ['Blog' => null]])

    <section class="blog padding-y-120 position-relative z-index-1">
        <div class="container container-two">
            <div class="row gy-4">
                @forelse ($posts as $post)
                    <div class="col-lg-4 col-sm-6">
                        <article class="post-item shadow-sm">
                            <div class="post-item__thumb">
                                <a href="{{ route('blog.show', $post) }}" class="link">
                                    <img src="{{ $post->thumbnailUrl() }}" class="cover-img" alt="{{ $post->title }}" loading="lazy">
                                </a>
                            </div>
                            <div class="post-item__content">
                                <div class="post-item__top flx-align">
                                    @if ($post->tag)
                                        <span class="post-item__tag pill font-14 text-heading fw-500">{{ $post->tag }}</span>
                                    @endif
                                    <div class="post-item__date font-14 flx-align gap-2 font-14 text-heading fw-500">
                                        <span class="icon"><i class="ti ti-calendar"></i></span>
                                        <span class="text">{{ $post->published_at->format('M j, Y') }}</span>
                                    </div>
                                </div>
                                <h5 class="post-item__title">
                                    <a href="{{ route('blog.show', $post) }}" class="link">{{ $post->title }}</a>
                                </h5>
                                <a href="{{ route('blog.show', $post) }}" class="btn btn-outline-light pill fw-600">Read More</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center text-body py-5">No articles published yet.</div>
                @endforelse
            </div>

            <div class="mt-5">
                {{ $posts->links('frontend.partials.pagination') }}
            </div>
        </div>
    </section>
@endsection
