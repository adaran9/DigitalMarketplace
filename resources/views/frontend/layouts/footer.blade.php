<!-- ==================== Footer Start Here ==================== -->
     <footer class="footer-section " style="background: url({{ asset('assets/frontend/images/shapes/footer-bg.png') }});">
            <div class="container">
                <div class="subscription pt_55 pb_45" style="background: url({{ asset('assets/frontend/images/thumbs/subscrib_bg.jpg') }});">
                    <div class="row align-items-center">
                        <div class="col-xl-6 col-lg-6 wow fadeInLeft"
                            style="visibility: visible; animation-name: fadeInLeft;">
                            <div class="subscription_text ">
                                <h2>Have a project? Create your website now.</h2>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 wow fadeInRight"
                            style="visibility: visible; animation-name: fadeInRight;">
                            <div class="subscription_right">
                                <form method="POST" action="{{ route('newsletter.subscribe') }}" data-newsletter-form novalidate>
                                    @csrf
                                    <label for="newsletter-email" class="visually-hidden">{{ __('Email address') }}</label>
                                    <input type="email" id="newsletter-email" name="email" placeholder="{{ __('Enter your email') }}" autocomplete="email" required>
                                    <button class="btn btn-main btn-lg" type="submit">{{ __('Subscribe') }}</button>
                                </form>
                                <p class="newsletter-feedback" data-newsletter-feedback role="status" aria-live="polite"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container container-two">
                <div class="row gy-5">
                    <div class="col-xl-3 col-sm-6">
                        <div class="footer-widget">
                            <div class="footer-widget__logo">
                                <a href="{{ route('home') }}"> <img src="{{ asset('assets/frontend/images/logo/white-logo.png') }}" alt=""></a>
                            </div>
                            <p class="footer-widget__desc">Lorem consultancy elitsed do eiusmod tempor inci didunt ut
                                labore dolore magna aliqua sed do eiusmod.</p>
                            <div class="footer-widget__social">
                                <ul class="social-icon-list">
                                    <li class="social-icon-list__item">
                                        <a href="https://www.facebook.com" class="social-icon-list__link flx-center"><i
                                                class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li class="social-icon-list__item">
                                        <a href="https://www.twitter.com" class="social-icon-list__link flx-center"> <i
                                                class="fab fa-twitter"></i></a>
                                    </li>
                                    <li class="social-icon-list__item">
                                        <a href="https://www.linkedin.com" class="social-icon-list__link flx-center"> <i
                                                class="fab fa-linkedin-in"></i></a>
                                    </li>
                                    <li class="social-icon-list__item">
                                        <a href="https://www.pinterest.com" class="social-icon-list__link flx-center">
                                            <i class="fab fa-pinterest-p"></i></a>
                                    </li>
                                    <li class="social-icon-list__item">
                                        <a href="https://www.pinterest.com" class="social-icon-list__link flx-center">
                                            <i class="fab fa-youtube"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-sm-6 col-xs-6">
                        <div class="footer-widget">
                            <h5 class="footer-widget__title text-white">Useful Link</h5>
                            <ul class="footer-lists">
                                <li class="footer-lists__item"><a href="{{ route('products.index') }}" class="footer-lists__link">All Products</a></li>
                                <li class="footer-lists__item"><a href="{{ route('products.index', ['sort' => 'best-selling']) }}" class="footer-lists__link">Best Selling</a></li>
                                <li class="footer-lists__item"><a href="{{ route('products.index', ['sort' => 'best-rating']) }}" class="footer-lists__link">Top Rated</a></li>
                                <li class="footer-lists__item"><a href="{{ route('blog.index') }}" class="footer-lists__link">Blog</a></li>
                                <li class="footer-lists__item"><a href="{{ route('contact') }}" class="footer-lists__link">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-xs-6 ps-xl-5">
                        <div class="footer-widget">
                            <h5 class="footer-widget__title text-white">Quick Links</h5>
                            <ul class="footer-lists">
                                <li class="footer-lists__item"><a href="{{ route('dashboard') }}" class="footer-lists__link">Dashboard</a></li>
                                <li class="footer-lists__item"><a href="{{ route('login') }}" class="footer-lists__link">Login</a></li>
                                <li class="footer-lists__item"><a href="{{ route('register') }}" class="footer-lists__link">Register</a></li>
                                <li class="footer-lists__item"><a href="{{ route('register') }}" class="footer-lists__link">Become an Author</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6">
                        <div class="footer_widget_count">
                            <ul>
                                <li>
                                    <h4>58,547,547</h4>
                                    <p>items sold</p>
                                </li>
                                <li>
                                    <h4>$1,190,099,074 </h4>
                                    <p>community earnings</p>
                                </li>
                            </ul>
                            <div class="img">
                                <img src="{{ asset('assets/frontend/images/thumbs/pay_brand.png') }}" alt="Payment" class="img-fluid w-100">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- bottom Footer -->
            <div class="bottom-footer">
                <div class="container container-two">
                    <div class="bottom-footer__inner flx-between gap-3">
                        <p class="bottom-footer__text font-14"> Copyright &copy; {{ date('Y') }} DigiMart, All rights reserved.</p>
                        <div class="footer-links">
                            <a href="#" class="footer-link font-14">Terms of service</a>
                            <a href="#" class="footer-link font-14">Privacy Policy</a>
                            <a href="{{ route('contact') }}" class="footer-link font-14">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- ==================== Footer End Here ==================== -->