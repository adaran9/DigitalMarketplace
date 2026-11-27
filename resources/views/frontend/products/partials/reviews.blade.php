<div class="reviews" id="reviews">
    <div class="reviews-summary">
        <div class="reviews-summary__score">
            <strong>{{ number_format($product->rating, 1) }}</strong>
            @include('frontend.partials.star-rating', ['rating' => $product->rating])
            <span class="text-body font-14">{{ $product->rating_count }} {{ __('reviews') }}</span>
        </div>
        <div class="reviews-summary__bars">
            @for ($star = 5; $star >= 1; $star--)
                @php($n = $breakdown[$star] ?? 0)
                <div class="reviews-bar">
                    <span>{{ $star }} <i class="fas fa-star"></i></span>
                    <div class="reviews-bar__track"><div class="reviews-bar__fill" style="width: {{ $product->rating_count ? round($n / $product->rating_count * 100) : 0 }}%"></div></div>
                    <span class="text-body">{{ $n }}</span>
                </div>
            @endfor
        </div>
    </div>

    @auth
        @if ($canReview)
            <form method="POST" action="{{ route('reviews.store', $product) }}" class="review-form" data-swap>
                @csrf
                <h5 class="mb-3">{{ $myReview ? __('Update your review') : __('Write a review') }}</h5>
                <fieldset class="star-input mb-3">
                    <legend class="font-14 text-body mb-1">{{ __('Your rating') }}</legend>
                    @for ($star = 5; $star >= 1; $star--)
                        <input type="radio" id="star{{ $star }}" name="rating" value="{{ $star }}" @checked(old('rating', $myReview?->rating ?? 5) == $star) required>
                        <label for="star{{ $star }}" title="{{ $star }}/5"><i class="fas fa-star"></i></label>
                    @endfor
                </fieldset>
                @error('rating')<small class="text-danger d-block">{{ $message }}</small>@enderror
                <label class="font-14 text-body" for="review-comment">{{ __('Comment (optional)') }}</label>
                <textarea id="review-comment" name="comment" rows="3" class="common-input mb-3" maxlength="2000">{{ old('comment', $myReview?->comment) }}</textarea>
                <button type="submit" class="btn btn-main">{{ __('Submit review') }}</button>
            </form>
        @else
            <p class="text-body font-14 mb-4"><i class="ti ti-info-circle"></i> {{ __('Buy this product to leave a review.') }}</p>
        @endif
    @else
        <p class="text-body font-14 mb-4"><a href="{{ route('login') }}" class="text-main">{{ __('Log in') }}</a> · {{ __('Buy this product to leave a review.') }}</p>
    @endauth

    @forelse ($reviews as $review)
        <div class="review-item">
            <img src="{{ $review->user->avatarUrl() }}" alt="" class="review-item__avatar">
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <strong class="text-heading">{{ $review->user->name }}</strong>
                    <span class="review-item__badge"><i class="ti ti-circle-check"></i> {{ __('Verified purchase') }}</span>
                    <span class="text-body font-13 ms-auto">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                @include('frontend.partials.star-rating', ['rating' => $review->rating])
                @if ($review->comment)<p class="mb-0 mt-1">{{ $review->comment }}</p>@endif
            </div>
        </div>
    @empty
        <p class="text-body">{{ __('No reviews yet.') }}</p>
    @endforelse
</div>
