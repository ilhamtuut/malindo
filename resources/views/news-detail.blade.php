<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Malindo Care | News</title>
    <!-- Stylesheets -->
    <link href="{{ asset('css/bootstrap.css')}}" rel="stylesheet">
    <link href="{{ asset('css/style.css')}}" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png')}}" type="image/x-icon">
    <link rel="icon" href="{{ asset('images/favicon.png')}}" type="image/x-icon">
    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link href="{{ asset('css/responsive.css')}}" rel="stylesheet">
    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js')}}"></script><![endif]-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
    <style>
        .ql-video {
            width: 100% !important;
            height: 450px !important;
        }
    </style>
</head>

<body class="home-two">
    <div class="page-wrapper">

        <!-- Preloader -->
        <div class="preloader"></div>

        <!-- Main Header-->
        <header class="main-header header-two">
            <!-- Header Upper -->
            <div class="header-upper">
                <div class="auto-container">
                    <!-- Main Box -->
                    <div class="main-box clearfix">
                        <!--Logo-->
                        <div class="logo-box clearfix">
                            <div class="logo"><a href="#" title=""><img src="{{ asset('images/malindo.png')}}"
                                        alt="" title=""></a></div>
                        </div>

                        <div class="nav-box clearfix">
                            <!--Nav Outer-->
                            <div class="nav-outer clearfix">
                                <nav class="main-menu">
                                    <ul class="navigation clearfix" id="scroll-nav">
                                        <li><a href="https://malindoindonesia.com/#intro-section">About</a></li>
                                        <li><a href="https://malindoindonesia.com/#why-token">Why Malindo</a></li>
                                        <li><a href="https://malindoindonesia.com/#roadmap">Growth Path</a></li>
                                        <li><a href="https://malindoindonesia.com/#contact-section">Contact</a></li>
                                    </ul>
                                </nav>
                                <!-- Main Menu End-->
                            </div>
                            <!--Nav Outer End-->


                            <!-- Hidden Nav Toggler -->
                            <div class="nav-toggler">
                                <button class="hidden-bar-opener"><span class="icon"><i
                                            class="fa-regular fa-bars"></i></span></button>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </header>
        <!--End Main Header -->


        <!--Menu Backdrop-->
        <div class="menu-backdrop"></div>

        <!-- Hidden Navigation Bar -->
        <section class="hidden-bar">
            <!-- Hidden Bar Wrapper -->
            <div class="hidden-bar-wrapper">
                <div class="hidden-bar-closer"><span class="icon"><svg class="icon-close" role="presentation"
                            viewBox="0 0 16 14">
                            <path d="M15 0L1 14m14 0L1 0" stroke="#101010" fill="none" fill-rule="evenodd"></path>
                        </svg></span></div>
                <div class="nav-logo-box">
                    <!-- <div class="logo"><a href="index.html" title="CryptLight"><img src="images/malindo.png" alt="" title="CryptLight"></a></div> -->
                </div>
                <!-- .Side-menu -->
                <div class="side-menu">
                    <ul class="navigation custom-links clearfix" id="scroll-nav-2">
                        <li onclick="location.href='https://malindoindonesia.com/#intro-section'"><a href="https://malindoindonesia.com/#intro-section">About</a></li>
                        <li onclick="location.href='https://malindoindonesia.com/#why-token'"><a href="https://malindoindonesia.com/#why-token">Why Malindo</a></li>
                        <li onclick="location.href='https://malindoindonesia.com/#roadmap'"><a href="https://malindoindonesia.com/#roadmap">Growth Path</a></li>
                        <li onclick="location.href='https://malindoindonesia.com/#contact-section'"><a href="https://malindoindonesia.com/#contact-section">Contact</a></li>
                    </ul>
                </div><!-- /.Side-menu -->

            </div><!-- / Hidden Bar Wrapper -->
        </section>
        <!-- / Hidden Bar -->

        <section class="team-two" id="news">
            <div class="auto-container">
                <div class="tabs-box">
                    <div class="tabs-content">
                        <div class="tab active-tab" id="team-tab-2">
                            <div class="row clearfix">
                                <div class="container my-4">
                                    <div class="card shadow-sm">
                                        <img src="{{ asset('storage/' . $news->image_path) }}" class="card-img-top" alt="{{ $news->title }}">

                                        <div class="card-body">
                                            <h1 class="card-title">{{ $news->title }}</h1>
                                            <p class="text-muted">
                                                <small>{{ $news->created_at->translatedFormat('d F Y H:i') }} ({{ $news->created_at->diffForHumans() }})</small>
                                            </p>

                                            <div class="mt-4 content" style="line-height: 1.7">
                                                {!! $news->content !!}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <a href="{{ route('news.all') }}" class="btn btn-secondary">← Back to news list</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--Main Footer-->
        <footer class="footer-two">
            <div class="upper-section">

                <div class="auto-container">
                    <div class="row clearfix">

                        <div class="footer-column col-xl-4 col-lg-12 col-md-12 col-sm-12">
                            <div class="footer-widget about">
                                <div class="footer-logo"><a href="index.html" title="CryptLight">
                                        <h5 class="text-white">Malindo Care</h5>
                                    </a></div>
                                <div class="widget-content">
                                    <div class="text">Empowering the future with smart and sustainable energy
                                        solutions for all. </div>
                                    <div class="link-box"><a href="#" class="theme-btn btn-style-three"><span
                                                class="txt">About us</span></a></div>
                                </div>
                            </div>
                        </div>

                        <div class="big-column col-xl-4 col-lg-6 col-md-6 col-sm-12">
                            <div class="row clearfix">
                                <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                    <div class="footer-widget">
                                        <div class="widget-title">
                                            <h5>Company</h5>
                                        </div>
                                        <div class="widget-content">
                                            <div class="links">
                                                <ul class="clearfix">
                                                    <li><a href="#">About</a></li>
                                                    <li><a href="#">Team</a></li>
                                                    <li><a href="#">Blog</a></li>
                                                    <li><a href="#">Contact</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="footer-column col-lg-6 col-md-6 col-sm-12">
                                    <div class="footer-widget">
                                        <div class="widget-title">
                                            <h5>Innovate</h5>
                                        </div>
                                        <div class="widget-content">
                                            <div class="links">
                                                <ul class="clearfix">
                                                    <li><a href="#">Features</a></li>
                                                    <li><a href="#">Product</a></li>
                                                    <li><a href="#">Growth Path</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="footer-column col-xl-4 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget">
                                <div class="widget-title">
                                    <h5>We listen to every voice.</h5>
                                </div>
                                <div class="widget-content">
                                    <!-- <div class="cards"><img src="images/resource/cards.png" alt="" title="CryptLight"></div> -->
                                    <div class="social-links">
                                        <div class="s-title">Flow us :</div>
                                        <ul class="clearfix">
                                            <li><a href="#"><span class="icon"><img
                                                            src="{{ asset('images/icons/twitter-2.svg') }}"
                                                            alt=""></span></a></li>
                                            <li><a href="#"><span class="icon"><img
                                                            src="{{ asset('images/icons/facebook-2.svg') }}"
                                                            alt=""></span></a></li>
                                            <li><a href="#"><span class="icon"><img
                                                            src="{{ asset('images/icons/linkedin-2.svg') }}"
                                                            alt=""></span></a></li>
                                            <li><a href="#"><span class="icon"><img
                                                            src="{{ asset('images/icons/instagram-2.svg') }}"
                                                            alt=""></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="lower">
                <div class="auto-container">
                    <div class="inner">
                        <div class="copyright"> Copyright &copy; 2025. All rights reserved by Malindo Indonesia.</div>
                    </div>
                </div>
            </div>

        </footer>

    </div>
    <!--End pagewrapper-->

    <!--Scroll to top-->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="icon"><img
                src="{{ asset('images/icons/arrow-up.svg')}}" alt="" title="Go To Top"></span></div>

    <script src="{{ asset('js/jquery.js')}}"></script>
    <script src="{{ asset('js/popper.min.js')}}"></script>
    <script src="{{ asset('js/bootstrap.min.js')}}"></script>
    <script src="{{ asset('js/PageScroll.js')}}"></script>
    <script src="{{ asset('js/owl.js')}}"></script>
    <script src="{{ asset('js/bxslider.js')}}"></script>
    <script src="{{ asset('js/countdown.js')}}"></script>
    <script src="{{ asset('js/jquery.fancybox.js')}}"></script>
    <script src="{{ asset('js/jquery-ui.js')}}"></script>
    <script src="{{ asset('js/appear.js')}}"></script>
    <script src="{{ asset('js/wow.js')}}"></script>
    <script src="{{ asset('js/custom-script.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
</body>

</html>
