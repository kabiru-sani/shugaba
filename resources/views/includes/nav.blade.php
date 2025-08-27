<!-- tpm-header-area start -->
<header class="tmp-header-area-start header-one header--sticky header--transparent">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-content">
                    <div class="logo">
                        <a href="{{ route('home') }}">
                            <img class="logo-dark" src="{{ asset('assets/images/logo/shugaba.png') }}"
                                alt="CD Usman Musa Shugaba" width="150" height="50">
                            <img class="logo-white" src="{{ asset('assets/images/logo/shugaba.png') }}"
                                alt="CD Usman Musa Shugaba" width="150" height="50">
                        </a>
                    </div>
                    <nav class="tmp-mainmenu-nav d-none d-xl-block">
                        <ul class="tmp-mainmenu">
                            <li>
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li>
                                <a href="{{ route('about') }}">About</a>
                            </li>
                            <li class="has-dropdown">
                                <a href="#">Projects
                                    <i class="fa-regular fa-chevron-down"></i>
                                </a>
                                <ul class="submenu">
                                    <li><a href="#">Ongoing Projects</a></li>
                                    <li><a href="#">Completed Projects</a></li>
                                    <li><a href="#">Community Services</a></li>
                                </ul>
                            </li>
                            <li class="has-dropdown">
                                <a href="#">Blogs
                                    <i class="fa-regular fa-chevron-down"></i>
                                </a>
                                <ul class="submenu">
                                    <li><a href="blog-white.html">Blog Classic</a></li>
                                    <li><a href="blog-white-col-4.html">Blog Column 3</a></li>
                                    <li><a href="blog-details-white.html">Blog Details</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#">Contact</a>
                            </li>
                        </ul>

                    </nav>
                    <div class="tmp-header-right">
                        <div class="social-share-wrapper d-none d-md-block">
                            <div class="social-link">
                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                            </div>
                        </div>
                        <div class="actions-area">
                            <div class="tmp-side-collups-area d-none d-xl-block">
                                <button class="tmp-menu-bars tmp_button_active"><i
                                        class="fa-regular fa-bars-staggered"></i></button>
                            </div>
                            <div class="tmp-side-collups-area d-block d-xl-none">
                                <button class="tmp-menu-bars humberger_menu_active"><i
                                        class="fa-regular fa-bars-staggered"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- tpm-header-area end -->
<div class="d-none d-xl-block">
    <div class="tmp-sidebar-area tmp_side_bar">
        <div class="inner">
            <div class="top-area">
                <a href="{{ route('home') }}" class="logo">
                    <img class="logo-dark" src="{{ asset('assets/images/logo/shugaba.png') }}"
                        alt="CP Usman Musa Shugaba" width="150" height="50">
                    <img class="logo-white" src="{{ asset('assets/images/logo/shugaba.png') }}"
                        alt="CP Usman Musa Shugaba" width="150" height="50">
                </a>
                <div class="close-icon-area">
                    <button class="tmp-round-action-btn close_side_menu_active">
                        <i class="fa-sharp fa-light fa-xmark"></i>
                    </button>
                </div>
            </div>
            <div class="content-wrapper">
                <div class="image-area-feature">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('assets/images/logo/man.png') }}" alt="personal-logo">
                    </a>
                </div>
                <h5 class="title mt--30">Freelancer delivering exceptional Webflow, and Next.js solutions.</h5>
                <p class="disc">I am a skilled freelancer specializing in Webflow development, Figma design, and Next.js
                    projects. I deliver creative, dynamic, and user-centric web solutions.
                </p>
                <div class="short-contact-area">
                    <!-- single contact information -->
                    <div class="single-contact">
                        <i class="fa-solid fa-phone"></i>
                        <div class="information tmp-link-animation">
                            <span>Call Now</span>
                            <a href="#" class="number">+92 (8800) - 98670</a>
                        </div>
                    </div>
                    <!-- single contact information end -->

                    <!-- single contact information -->
                    <div class="single-contact">
                        <i class="fa-solid fa-envelope"></i>
                        <div class="information tmp-link-animation">
                            <span>Mail Us</span>
                            <a href="#" class="number">info@cpums.com</a>
                        </div>
                    </div>
                    <!-- single contact information end -->

                    <!-- single contact information -->
                    <div class="single-contact">
                        <i class="fa-solid fa-location-crosshairs"></i>
                        <div class="information tmp-link-animation">
                            <span>My Address</span>
                            <span class="number">123, Kaduna Nigeria</span>
                        </div>
                    </div>
                    <!-- single contact information end -->
                </div>
                <!-- social area start -->
                <div class="social-wrapper mt--20">
                    <span class="subtitle">follow me</span>
                    <div class="social-link">
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
                <!-- social area end -->
            </div>
        </div>
    </div>
    <a class="overlay_close_side_menu close_side_menu_active" href="javascript:void(0);"></a>
</div>

<div class="d-block d-xl-none">
    <div class="tmp-popup-mobile-menu">
        <div class="inner">
            <div class="header-top">
                <div class="logo">
                    <a href="{{ route('home') }}" class="logo-area">
                        <img class="logo-dark" src="{{ asset('images/logo/white-logo-reeni.png') }}"
                            alt="CP Usman Musa Shugaba">
                        <img class="logo-white" src="{{ asset('images/logo/logo-white.png') }}"
                            alt="CP Usman Musa Shugaba">
                    </a>

                </div>
                <div class="close-menu">
                    <button class="close-button tmp-round-action-btn">
                        <i class="fa-sharp fa-light fa-xmark"></i>
                    </button>
                </div>
            </div>
            <ul class="tmp-mainmenu">
                <li>
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li>
                    <a href="{{ route('about') }}">About</a>
                </li>
                <li class="has-dropdown">
                    <a href="#">Projects
                        <i class="fa-regular fa-chevron-down"></i>
                    </a>
                    <ul class="submenu">
                        <li><a href="#">Ongoing Projects</a></li>
                        <li><a href="#">Completed Projects</a></li>
                        <li><a href="#">Community Services</a></li>
                    </ul>
                </li>

                <li class="has-dropdown">
                    <a href="#">Blog
                        <i class="fa-regular fa-chevron-down"></i>
                    </a>
                    <ul class="submenu">
                        <li><a href="#">Blog Classic</a></li>
                        <li><a href="#">Blog Column 3</a></li>
                        <li><a href="#">Blog Details</a></li>
                    </ul>
                </li>

                <li>
                    <a href="contact-white.html">Contact</a>
                </li>
            </ul>


            <div class="social-wrapper mt--40">
                <span class="subtitle">follow me</span>
                <div class="social-link">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                </div>
            </div>
            <!-- social area end -->
        </div>
    </div>
</div>