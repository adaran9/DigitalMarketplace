    <!-- ============================ Sale Offer Start =========================== -->
        <div class="sale-offer ">
            <div class="container container-full ">
                <div class="sale-offer__content flx-between position-relative">
                    <div class="sale-offer__countdown">

                        <div class="countdown" data-date="31-12-2026" data-time="23:59">
                            <div class="day"><span class="num"></span><span class="word"></span></div>
                            <div class="hour"><span class="num"></span><span class="word"></span></div>
                            <div class="min"><span class="num"></span><span class="word"></span></div>
                            <div class="sec"><span class="num"></span><span class="word"></span></div>
                        </div>

                    </div>
                    <div class="sale-offer__discount flx-align gap-2">
                        <span class="sale-offer__text text-heading text-capitalize">New Year Flash Sale Offer</span>
                        <strong class="sale-offer__qty text-heading font-heading">45% OFF</strong>
                        <a href="{{ route('products.index', ['sort' => 'best-selling']) }}" class="btn btn-sm btn-white fw-500">Shop Now</a>
                    </div>
                    <div class="sale-offer__button">
                        <button type="submit" class="sale-offer__close text-heading"><i
                                class="las la-times"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================ Sale Offer End =========================== -->

        <!-- ==================== Header Start Here ==================== -->
        <header class="header">
            <div class="container container-full">
                <nav class="header-inner flx-between">
                    <!-- Logo Start -->
                    <div class="logo">
                        <a href="{{ route('home') }}" class="link white-version">
                            <img src="{{ asset('assets/frontend/images/logo/logo-two.png') }}" alt="Logo">
                        </a>
                        <a href="{{ route('home') }}" class="link dark-version">
                            <img src="{{ asset('assets/frontend/images/logo/white-logo.png') }}" alt="Logo">
                        </a>
                    </div>
                    <!-- Logo End  -->

                    <!-- Menu Start  -->
                    <div class="header-menu d-lg-block d-none">
                        <ul class="nav-menu flx-align ">
                            @include('frontend.layouts.nav-menu')
                            <li class="nav-menu__item">
                                <a href="{{ route('register') }}" class="nav-menu__link">{{ __('Start Selling') }}</a>
                            </li>
                        </ul>
                    </div>
                    <!-- Menu End  -->

                    <!-- Header Right start -->
                    <div class="header-right flx-align">
                        <a href="{{ route('cart.index') }}" class="header-right__button cart-btn position-relative" aria-label="Cart">
                            <i class="ti ti-basket"></i>
                            <span class="qty-badge font-12" data-sync="cart-count">{{ $cartCount }}</span>
                        </a>

                        <div class="header-right__inner gap-3 flx-align d-lg-flex d-none">
                            @include('frontend.partials.language-switcher')
                            <div class="dropdown">
                                <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <img src="{{ asset('assets/frontend/images/icons/user.svg') }}" alt="">
                                </button>
                                <ul class="dropdown-menu">
                                    @include('frontend.layouts.account-menu')
                                </ul>
                            </div>
                        </div>
                        <button type="button" class="toggle-mobileMenu d-lg-none"> <i class="las la-bars"></i> </button>
                    </div>
                    <!-- Header Right End  -->
                </nav>
            </div>
        </header>
        <!-- ==================== Header End Here ==================== -->

        <!-- ==================== Category Menu Start ==================== -->
        <section class="category_menu_area d-none d-lg-block">
            <div class="container container-full">
                <ul class="category_menu">
                    @foreach ($menuCategories as $root)
                        <li class="category_menu_list {{ $root->children->isNotEmpty() ? 'has-submenu' : '' }}">
                            <a class="category_menu_link" href="{{ route('products.index', ['category' => $root->slug]) }}">{{ $root->name }}</a>
                            @if ($root->children->isNotEmpty())
                                <ul class="nav-submenu">
                                    @foreach ($root->children as $child)
                                        <li class="nav-submenu__item">
                                            <a href="{{ route('products.index', ['category' => $child->slug]) }}" class="nav-submenu__link">{{ $child->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
        <!-- ==================== Category Menu End ==================== -->