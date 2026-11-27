{{-- Usage: @include('frontend.partials.star-rating', ['rating' => 4.5, 'count' => 16]) --}}
@php($rounded = (int) round($rating ?? 0))
<div class="d-flex align-items-center gap-1">
    <ul class="star-rating">
        @for ($i = 1; $i <= 5; $i++)
            <li class="star-rating__item font-11"><i class="{{ $i <= $rounded ? 'fas' : 'far' }} fa-star"></i></li>
        @endfor
    </ul>
    @isset($count)
        <span class="star-rating__text text-heading fw-500 font-14">({{ number_format($count) }})</span>
    @endisset
</div>
