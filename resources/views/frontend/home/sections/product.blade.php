<section class="arrival-product padding-y-120 position-relative z-index-1">
    <div class="container container-two">

        <div class="section-heading">
            <h3 class="section-heading__title">Recently Arrived New Items</h3>
        </div>

        <ul class="nav common-tab justify-content-center nav-pills mb-48" id="pills-tab" role="tablist">
            @foreach ($tabs as $tab)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="pills-{{ $tab['key'] }}-tab"
                        data-bs-toggle="pill" data-bs-target="#pills-{{ $tab['key'] }}" type="button" role="tab"
                        aria-controls="pills-{{ $tab['key'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                        {{ $tab['label'] }}
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content" id="pills-tabContent">
            @foreach ($tabs as $tab)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pills-{{ $tab['key'] }}"
                    role="tabpanel" aria-labelledby="pills-{{ $tab['key'] }}-tab" tabindex="0">
                    <div class="row gy-4">
                        @forelse ($tab['products'] as $product)
                            <div class="col-xl-3 col-lg-4 col-sm-6">
                                @include('frontend.partials.product-card')
                            </div>
                        @empty
                            <div class="col-12 text-center text-body py-5">No products in this category yet.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-64">
            <a href="{{ route('products.index') }}" class="btn btn-main btn-lg pill fw-300">View All Items</a>
        </div>
    </div>
</section>
