<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Malindo Care</title>
    <!-- Stylesheets -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
    <link rel="icon" href="images/favicon.png" type="image/x-icon">
    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link href="css/responsive.css" rel="stylesheet">
    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <style>
        .custom-video {
            width: 100%;
            height: auto;
            border-radius: 1rem;
            box-shadow: 0px 0.75rem 1.5rem 0px rgb(54 109 239);
            object-fit: cover;
        }

        .video-wrapper {
            overflow: hidden;
            border-radius: 1rem;
        }

        .team-block-two .designation2 {
            position: relative;
            padding-bottom: 10px;
            color: #6D747C;
            font-size: 16px;
            font-weight: 500;
            line-height: 1.5em;
        }

        .team-block-two .designation2:before {
            content: '';
            position: absolute;
            left: 0;
            top: -5px;
            width: 100%;
            border-top: 2px solid #2346f3;
        }

        .play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-slide {
            height: 695px;
        }

        @media (max-width: 1199px) {
            .image-slide {
                min-height: auto;
                height: 600px;
            }
        }

        @media (max-width: 991px) {
            .image-slide {
                height: 450px;
            }
        }

        @media (max-width: 767px) {
            .image-slide {
                height: 400px;
            }
        }

        @media (max-width: 575px) {
            .image-slide {
                height: 290px;
            }
        }

        @media (max-width: 400px) {
            .image-slide {
                height: 195px;
            }
        }

        .carousel-caption {
            position: absolute;
            right: 0%;
            bottom: 20px;
            left: 0%;
            z-index: 10;
            padding-top: 20px;
            padding-bottom: 0px;
            color: #fff;
            text-align: center;
            background-color: #00000082;
        }

        .carousel-indicators li {
            background-color: #2345f3 !important;
        }

        .overflow-x-auto {
            overflow-x: auto;
            white-space: nowrap;
            -webkit-overflow-scrolling: touch; /* smooth scrolling on iOS */
            scroll-behavior: smooth;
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
                            <div class="logo"><a href="#" title=""><img src="images/malindo.png"
                                        alt="" title=""></a></div>
                        </div>

                        <div class="nav-box clearfix">
                            <!--Nav Outer-->
                            <div class="nav-outer clearfix">
                                <nav class="main-menu">
                                    <ul class="navigation clearfix" id="scroll-nav">
                                        <li><a href="#intro-section">About</a></li>
                                        <li><a href="#why-token">Why Malindo</a></li>
                                        <li><a href="#roadmap">Growth Path</a></li>
                                        <li><a href="https://malindoindonesia.com/news/all">News</a></li>
                                        <li><a href="https://malindoindonesia.com/gallery/all">Gallery</a></li>
                                        <li><a href="#contact-section">Contact</a></li>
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
                        <li><a href="#intro-section">About</a></li>
                        <li><a href="#why-token">Why Malindo</a></li>
                        <li><a href="#roadmap">Growth Path</a></li>
                        <li onclick="location.href='https://malindoindonesia.com/news/all'"><a
                                href="https://malindoindonesia.com/news/all">News</a></li>
                        <li onclick="location.href='https://malindoindonesia.com/gallery/all'"><a
                                href="https://malindoindonesia.com/gallery/all">Gallery</a></li>
                        <li><a href="#contact-section">Contact</a></li>
                    </ul>
                </div><!-- /.Side-menu -->

            </div><!-- / Hidden Bar Wrapper -->
        </section>
        <!-- / Hidden Bar -->
        @php
            $count = count($sliders);
        @endphp
        @if ($count > 0)
            <section class="banner-section banner-two">
                <div class="banner-container" style="padding-top: 84px; padding-bottom: 50px;">
                    <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            @for ($i = 0; $i < $count; $i++)
                                <li data-target="#carouselExampleCaptions" data-slide-to="{{ $i }}"
                                    class="{{ $i == 0 ? 'active' : '' }}"></li>
                            @endfor
                        </ol>
                        <div class="carousel-inner">
                            @foreach ($sliders as $key => $item)
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $item->image_path) }}"
                                        class="d-block w-100 image-slide" alt="{{ $item->title }}">
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5 class="text-white">{{ $item->title }}</h5>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if ($count > 1)
                            <button class="carousel-control-prev" type="button" data-target="#carouselExampleCaptions"
                                data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                data-target="#carouselExampleCaptions" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </button>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        <!-- Banner Section -->
        <section class="intro-section" id="intro-section"
            style="padding-top: {{ count($sliders) > 0 ? '0px' : '100px' }};">
            <div class="auto-container">

                <div class="row clearfix">
                    <!--Text Column-->
                    <div class="text-col col-lg-6 col-md-12 col-sm-12">
                        <div class="inner">
                            <div class="title-box">
                                <h6 class="subtitle"><span>MALINDO CARE</span></h6>
                                <h2>Energy provider through innovation, efficiency, and sustainability.</h2>
                            </div>
                            <div class="about">
                                <div class="info-block">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon fa fa-users"></span></div>
                                        <h5> Innovative</h5>
                                        <div class="">Malindo Care embraces innovation to deliver smarter energy
                                            solutions.</div>
                                    </div>
                                </div>
                                <div class="info-block">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon fa fa-globe"></span></div>
                                        <h5>Sustainable</h5>
                                        <div class="">We are committed to sustainable practices for a greener
                                            future.</div>
                                    </div>
                                </div>
                                <div class="info-block">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon fa fa-star"></span></div>
                                        <h5> Trusted</h5>
                                        <div class="">Malindo Care is a trusted partner in providing reliable
                                            energy resources.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Image Column-->
                    <div class="image-col col-lg-6 col-md-12 col-sm-12 d-flex align-items-center justify-content-center"
                        style="min-height: 100%;">
                        <div class="video-wrapper position-relative">
                            <video class="custom-video" autoplay muted loop playsinline>
                                <source src="/video/vid-2.mp4" type="video/mp4">
                                Browser Anda tidak mendukung pemutaran video.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--Intro Section-->
        <section class="intro-two" id="intro-section">
            <div class="auto-container">
                <div class="title-box-two centered">
                    <h2>What is MALINDO CARE ?</h2>
                    <div class="text-content">MALINDO become energy resource provider through technological innovation,
                        operational efficiency, and a strong commitment to environmental sustainability.</div>
                </div>
                <div class="row clearfix">
                    <!--Text Column-->
                    <div class="text-col col-lg-5 col-md-12 col-sm-12">
                        <div class="inner">
                            <div class="about">
                                <div class="info-block">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon fa fa-users"></span></div>
                                        <h5> Progressive</h5>
                                        <div class="text">Malindo Care continuously adapts and grows with the
                                            evolving energy landscape.</div>
                                    </div>
                                </div>
                                <div class="info-block">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon fa fa-globe"></span></div>
                                        <h5> Resilient</h5>
                                        <div class="text">Malindo Care stands strong through challenges, ensuring
                                            long-term energy reliability.</div>
                                    </div>
                                </div>
                                <div class="info-block">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon fa fa-star"></span></div>
                                        <h5> Responsible</h5>
                                        <div class="text">We prioritize ethical operations and environmental
                                            accountability in every step.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Image Column-->
                    <div class="image-col col-lg-7 col-md-12 col-sm-12">
                        <div class="inner">
                            <div class="image">
                                <img src="images/resource/mal.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--Why Section-->
        <section class="why-section-two" id="why-token">
            <div class="auto-container">
                <div class="title-box-two centered">
                    <h2>Why MALINDO CARE</h2>
                </div>
                <div class="row clearfix">
                    <!--Why Block-->
                    <div class="why-block-two col-lg-6 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="inner">
                                <div class="icon-box"><span class="icon"><img src="images/resource/icon-7.svg"
                                            alt=""></span></div>
                                <h4>Integrity</h4>
                                <div class="text">we apply high ethical standards, always prioritizing honesty and
                                    fairness in every activity.</div>
                            </div>
                        </div>
                    </div>
                    <!--Why Block-->
                    <div class="why-block-two col-lg-6 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="inner">
                                <div class="icon-box"><span class="icon"><img src="images/resource/icon-6.svg"
                                            alt=""></span></div>
                                <h4>Commitment</h4>
                                <div class="text">We are dedicated to the success of our customers, employees,
                                    shareholders, partners and the community.</div>
                            </div>
                        </div>
                    </div>
                    <!--Why Block-->
                    <div class="why-block-two col-lg-6 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="inner">
                                <div class="icon-box"><span class="icon"><img src="images/resource/icon-7.svg"
                                            alt=""></span></div>
                                <h4>Excellent</h4>
                                <div class="text">We strive to provide excellent performance to ex- ceed
                                    expectations.</div>
                            </div>
                        </div>
                    </div>
                    <!--Why Block-->
                    <div class="why-block-two col-lg-6 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="inner">
                                <div class="icon-box"><span class="icon"><img src="images/resource/icon-8.svg"
                                            alt=""></span></div>
                                <h4>Accountability</h4>
                                <div class="text">We assume responsibility to stakeholders for all the decisions and
                                    actions taken. </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!--How It Works-->
        <section class="how-it-works-two">
            <div class="auto-container">
                <div class="upper-row clearfix">
                    <div class="title">
                        <h3>Our Innovation Platform</h3>
                        <div class="text">We use the most popular technology to securely buy, store & trade crypto.
                        </div>
                    </div>
                    <div class="more-link">
                        <a href="#" class="theme-btn"><span class="txt">See more</span><i
                                class="icon"><img src="images/icons/arrow-right-1.svg" alt=""></i></a>
                    </div>
                </div>

                <div class="row clearfix">
                    <!--Text Column-->
                    <div class="text-col col-lg-6 col-md-12 col-sm-12">
                        <div class="inner">
                            <div class="row clearfix">
                                <div class="info-block-two col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon"><img
                                                    src="images/resource/icon-9.svg" alt=""></span></div>
                                        <h5>Adaptive</h5>
                                        <div class="text">It adapts to changing energy demands and industry
                                            challenges in real-time. </div>
                                    </div>
                                </div>
                                <div class="info-block-two col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon"><img
                                                    src="images/resource/icon-10.svg" alt=""></span></div>
                                        <h5> Secure</h5>
                                        <div class="text">We ensure data integrity and system security across all
                                            digital operations.</div>
                                    </div>
                                </div>
                                <div class="info-block-two col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon"><img
                                                    src="images/resource/icon-11.svg" alt=""></span></div>
                                        <h5>Integrated</h5>
                                        <div class="text">We provide an integrated system that connects data,
                                            processes, and performance.</div>
                                    </div>
                                </div>
                                <div class="info-block-two col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="icon-box"><span class="icon"><img
                                                    src="images/resource/icon-12.svg" alt=""></span></div>
                                        <h5>Smart</h5>
                                        <div class="text">Our platform uses smart technology to enhance operational
                                            efficiency.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Image Column-->
                    <div class="image-col col-lg-6 col-md-12 col-sm-12">
                        <div class="video-wrapper position-relative">
                            <video class="custom-video" autoplay muted loop playsinline>
                                <source src="/video/vid-1.mp4" type="video/mp4">
                                Browser Anda tidak mendukung pemutaran video.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--Roadmap Section-->
        <section class="roadmap-two" id="roadmap">
            <div class="bg-layer" style="background-image: url('images/background/curved-layer-3.png');"></div>
            <div class="auto-container">
                <div class="title-box-two centered">
                    <h2>Growth Path Malindo Care</h2>
                </div>

                <div class="roadmap-box">

                    <div class="road-map-item clearfix">
                        <!--Roadmap Block-->
                        <div class="roadmap-block-two">
                            <div class="inner-box checked">
                                <div class="check-icon"><i class="fa-solid fa-check"></i></div>
                                <div class="date"><span> Inspire</span></div>
                                <div class="text">We spark change by promoting clean energy awareness and empowering
                                    small communities with sustainable solutions.</div>
                            </div>
                        </div>
                    </div>

                    <div class="road-map-item clearfix">
                        <!--Roadmap Block-->
                        <div class="roadmap-block-two">
                            <div class="inner-box checked">
                                <div class="check-icon"><i class="fa-solid fa-check"></i></div>
                                <div class="date"><span>Enable</span></div>
                                <div class="text">We build accessible, modular energy systems tailored to support
                                    micro and small businesses (UMKM).</div>
                            </div>
                        </div>
                    </div>

                    <div class="road-map-item clearfix">
                        <!--Roadmap Block-->
                        <div class="roadmap-block-two">
                            <div class="inner-box checked">
                                <div class="check-icon"><i class="fa-solid fa-check"></i></div>
                                <div class="date"><span>Co-Create</span></div>
                                <div class="text">We collaborate with local innovators, UMKM, and communities to
                                    develop practical, scalable energy applications.</div>
                            </div>
                        </div>
                    </div>

                    <div class="road-map-item clearfix">
                        <!--Roadmap Block-->
                        <div class="roadmap-block-two">
                            <div class="inner-box checked">
                                <div class="check-icon"><i class="fa-solid fa-check"></i></div>
                                <div class="date"><span>Empower</span></div>
                                <div class="text">Through affordable clean energy, we help UMKM increase
                                    productivity, reduce costs, and access new markets.</div>
                            </div>
                        </div>
                    </div>

                    <div class="road-map-item clearfix">
                        <!--Roadmap Block-->
                        <div class="roadmap-block-two">
                            <div class="inner-box checked">
                                <div class="check-icon"><i class="fa-solid fa-check"></i></div>
                                <div class="date"><span>Innovate</span></div>
                                <div class="text">We continuously improve our technology using smart systems,
                                    data-driven insights, and local user feedback.</div>
                            </div>
                        </div>
                    </div>

                    <div class="road-map-item clearfix">
                        <!--Roadmap Block-->
                        <div class="roadmap-block-two">
                            <div class="inner-box checked">
                                <div class="check-icon"><i class="fa-solid fa-check"></i></div>
                                <div class="date"><span>Elevate</span></div>
                                <div class="text">Malindo Care becomes a regional catalyst for inclusive energy
                                    growth and UMKM transformation.</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!--Team Section-->
        <section class="team-two" id="team-members">
            <div class="auto-container">
                <div class="title-box-two centered">
                    <h2>Team</h2>
                </div>
                <div class="tabs-box">
                    <div class="tab-buttons">
                        <ul class="clearfix">
                            <li class="tab-btn active-btn" data-tab="#all-tab-1"><span>Main</span></li>
                            @foreach ($groups as $group)
                                <li class="tab-btn show-team" data-tab="#all-tab-team" data-group="{{ strtolower($group->name) }}"><span>{{ $group->name }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="tabs-content">
                        <!--Tab-->
                        <div class="tab active-tab" id="all-tab-1">
                            <div class="row clearfix justify-content-center text-center">

                                <!--Team Block-->
                                <div class="team-block-two col-xl-2 col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box"><a href="#"><img style="max-height: 420px;"
                                                    src="images/team/founder.jpeg" alt=""></a></div>
                                        <div class="lower-box p-2 text-center">
                                            <h5 style="font-size: 16px">Dato’ Paduka Seri Dr. Zainal Abidin bin A.
                                                Hamid</h5>
                                            <div class="designation2" style="font-size: 14px">Founder and President
                                                Commissioner </div>
                                        </div>
                                    </div>
                                </div>

                                <!--Team Block-->
                                <div class="team-block-two col-xl-2 col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box"><a href="#"><img style="max-height: 420px;"
                                                    src="images/team/yedi.jpg" alt=""></a></div>
                                        <div class="lower-box p-2 text-center">
                                            <h5 style="font-size: 16px">Yedi Sugiyanto</h5>
                                            <div class="designation2" style="font-size: 14px">Director of finance
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--Team Block-->
                                <div class="team-block-two col-xl-2 col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box"><a href="#"><img style="max-height: 420px;"
                                                    src="images/team/dir.jpg" alt=""></a></div>
                                        <div class="lower-box p-2 text-center">
                                            <h5 style="font-size: 16px">Dahnil Bin Tarudin</h5>
                                            <div class="designation2" style="font-size: 14px">Chief Executive Officer
                                                (CEO)</div>
                                        </div>
                                    </div>
                                </div>

                                <!--Team Block-->
                                <div class="team-block-two col-xl-2 col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box"><a href="#"><img style="max-height: 420px;"
                                                    src="images/team/komisaris.jpg" alt=""></a></div>
                                        <div class="lower-box p-2 text-center">
                                            <h5 style="font-size: 16px">Muhammad Izzuddin bin Zainal Abidin</h5>
                                            <div class="designation2" style="font-size: 14px; border: none">
                                                Commissioner</div>
                                        </div>
                                    </div>
                                </div>

                                <!--Team Block-->
                                <div class="team-block-two col-xl-2 col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box"><a href="#"><img style="max-height: 420px;"
                                                    src="images/team/admindir.jpg" alt=""></a></div>
                                        <div class="lower-box p-2 text-center">
                                            <h5 style="font-size: 16px">Dato' Abdul Shukor bin A Hamid</h5>
                                            <div class="designation2" style="font-size: 14px"> Director of
                                                Administration</div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!--Tab-->
                        <div class="tab" id="all-tab-team">
                            <div class="row clearfix justify-content-center text-center" id="team-views">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="team-two" id="news">
            <div class="auto-container">
                <div class="title-box-two centered">
                    <h2>News & Gallery</h2>
                </div>
                <div class="tabs-box">
                    <div class="tab-buttons pb-3">
                        <ul class="clearfix">
                            <li class="tab-btn active-btn" data-tab="#team-tab-news"><span>News</span></li>
                            <li class="tab-btn" data-tab="#team-tab-2">
                                <span>Gallery</span>
                            </li>
                        </ul>
                    </div>
                    <div class="tabs-content">
                        <!--Tab-->
                        <div class="tab active-tab" id="team-tab-news">
                            <div class="overflow-x-auto whitespace-nowrap py-2 px-1 bg-light rounded text-center mb-4 w-100"
                                style="scrollbar-width: thin;">
                                @foreach ($newscategories as $category)
                                    <a href="https://malindoindonesia.com/news/all?category={{ $category->slug }}"
                                        class="inline-block bg-primary text-white text-sm px-3 py-1 rounded-pill me-2 mb-1 ml-1">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            </div>
                            <div class="row clearfix" id="grid-news" style="min-height: 785px;"
                                data-masonry='{ "itemSelector": ".item-news" }'>
                                @foreach ($news as $item)
                                    <div class="item-news team-block-two col-xl-3 col-lg-4 col-md-6 col-sm-12">
                                        <div class="inner-box" style="cursor: pointer; min-height: unset;"
                                            onclick="window.location='{{ route('news.read', $item->slug) }}'">
                                            <div class="image-box"><a href="javascript:void(0);"><img
                                                        src="{{ asset('storage/' . $item->image_path) }}"
                                                        alt=""></a></div>
                                            <div class="lower-box p-3">
                                                <h5 style="font-size: 16px">{{ $item->title }}</h5>
                                                <div class="designation" style="font-size: 12px">
                                                    @if ($item->category)
                                                        <span
                                                            class="inline-block bg-primary text-white text-sm px-3 py-1 rounded-pill me-2 mb-1 mr-1">{{ $item->category->name }}</span>
                                                    @endif
                                                    {{ $item->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="text-center">
                                <a href="{{ route('news.all') }}" class="btn btn-secondary">See More</a>
                            </div>
                        </div>
                        <!--Tab-->
                        <div class="tab" id="team-tab-2">
                            <div class="overflow-x-auto whitespace-nowrap py-2 px-1 bg-light rounded text-center mb-4 w-100"
                                style="scrollbar-width: thin;">
                                @foreach ($categories as $category)
                                    <a href="https://malindoindonesia.com/gallery/all?category={{ $category->slug }}"
                                        class="inline-block bg-primary text-white text-sm px-3 py-1 rounded-pill me-2 mb-1 ml-1">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            </div>
                            <div class="row clearfix" id="grid-gallery" style="min-height: 785px;">
                                @foreach ($gallery as $item)
                                    <div class="gallery-item team-block-two col-xl-3 col-lg-4 col-md-6 col-sm-12">
                                        <div class="inner-box" style="min-height: unset;">
                                            <div class="image-box">
                                                @if ($item->type == 'video')
                                                    @php
                                                        $videoId = '';
                                                        $pattern =
                                                            '%(?:youtube\.com/(?:watch\?v=|embed/)|youtu\.be/)([a-zA-Z0-9_-]{11})%i';
                                                        if (preg_match($pattern, $item->image_path, $matches)) {
                                                            $videoId = $matches[1]; // video ID
                                                        }
                                                    @endphp
                                                    <a href="https://www.youtube.com/watch?v={{ $videoId }}"
                                                        class="glightbox" data-gallery="media-group">
                                                        <img src="https://img.youtube.com/vi/{{ $videoId }}/hqdefault.jpg"
                                                            alt="YouTube Video">
                                                        <div class="play-icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="48"
                                                                height="48" fill="white" viewBox="0 0 24 24">
                                                                <path d="M8 5v14l11-7z" />
                                                            </svg>
                                                        </div>
                                                    </a>
                                                @else
                                                    <a href="{{ asset('storage/' . $item->image_path) }}"
                                                        class="glightbox" data-gallery="media-group"
                                                        data-title="{{ $item->title }}">
                                                        <img src="{{ asset('storage/' . $item->image_path) }}"
                                                            alt="Image">
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="lower-box p-3">
                                                <h5 style="font-size: 16px">{{ $item->title }}</h5>
                                                <div class="designation" style="font-size: 12px">
                                                    @if ($item->category)
                                                        <span
                                                            class="inline-block bg-primary text-white text-sm px-3 py-1 rounded-pill me-2 mb-1 mr-1">{{ $item->category->name }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="text-center">
                                <a href="{{ route('gallery.all') }}" class="btn btn-secondary">See More</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!--Contact Section-->
        <section class="contact-two" id="contact-section">
            <div class="auto-container">
                <div class="title-box-two">
                    <h2>Contact Us</h2>
                </div>
                <div class="row clearfix">
                    <div class="info-col col-xl-4 col-lg-5 col-md-12">
                        <div class="inner">
                            <div class="info-box">
                                <ul class="info clearfix">
                                    <li class="email"><i class="icon fa-solid fa-envelope"></i><a
                                            href="mailto:support@malindoindonesia.com">support@malindoindonesia.com</a>
                                    </li>
                                    <li class="phone"><i class="icon fa-solid fa-phone"></i><a
                                            href="tel:+17021234567">+62 822 2366 6505</a></li>
                                    <li class="address"><i class="icon fa-solid fa-home"></i> Gedung Nurica lantai 1,
                                        Jl. MT. Haryono Kav.27, Kal Tebet Timur, Kec. Tebet <br>Kota Jakarta Selatan,
                                        INDONESIA</li>
                                    <li class="map-link"><a href="#"><i class="fa fa-map-marker-alt"></i>View
                                            map</a></li>
                                </ul>
                            </div>
                            <div class="social-links">
                                <h6><span>Follow us</span></h6>
                                <ul class="clearfix">
                                    <!-- <li><a href="#"><span class="icon"><img src="images/icons/twitter-1.svg"
                                                    alt=""></span></a></li> -->
                                    <li><a href="https://web.facebook.com/malindocare"><span class="icon"><img
                                                    src="images/icons/facebook-1.svg" alt=""></span></a></li>
                                    <li><a href="https://www.youtube.com/@malindocaretv8790"><span class="icon"><img
                                                    src="images/icons/youtube.svg" alt=""></span></a></li>
                                    <li><a href="#"><span class="icon"><img
                                                    src="images/icons/instagram-1.svg" alt=""></span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="form-col col-xl-8 col-lg-7 col-md-12">
                        <div class="form-box contact-form default-form">
                            <h4>Leave Us a Message</h4>
                            <form method="post" action="index.html">
                                <div class="row clearfix">
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <div class="field-inner">
                                            <input type="text" name="username" value=""
                                                placeholder="First Name" required="">
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <div class="field-inner">
                                            <input type="text" name="lastname" value=""
                                                placeholder="Last Name" required="">
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <div class="field-inner">
                                            <input type="email" name="email" value=""
                                                placeholder="Email Address" required="">
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <div class="field-inner">
                                            <input type="text" name="phone" value=""
                                                placeholder="Phone Number" required="">
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                        <div class="field-inner">
                                            <textarea name="message" placeholder="Your Message ..." required=""></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                        <div class="text-center">
                                            <button class="theme-btn btn-style-three">
                                                <span class="btn-title">Submit your message</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--FAQs Section-->
        <section class="faqs-two">
            <div class="curve-layer" style="background-image: url('images/background/curved-layer-5.png');"></div>
            <div class="auto-container">
                <div class="title-box-two centered">
                    <h2>FAQ</h2>
                    <h4>Frequently Questions</h4>
                </div>
                <div class="row clearfix">
                    <!--Text Column-->
                    <div class="text-col col-lg-6 col-md-12 col-sm-12">
                        <div class="inner">
                            <div class="accordion-box clearfix">
                                <!--Block-->
                                <div class="accordion block active-block">
                                    <div class="acc-btn active">Can you explain in detail what Malindo Care is ? <i
                                            class="fa-regular fa-plus"></i></div>
                                    <div class="acc-content">
                                        <div class="content">
                                            <div class="text">Malindo Care is a forward-thinking energy company
                                                committed to delivering innovative, inclusive, and sustainable solutions
                                                for communities and small businesses. Inspired by the name "Malindo" — a
                                                blend of Malaysia and Indonesia — the company carries a spirit of
                                                regional collaboration, social empowerment, and technological
                                                advancement.</div>
                                        </div>
                                    </div>
                                </div>
                                <!--Block-->
                                <div class="accordion block">
                                    <div class="acc-btn">What Makes Malindo Care Different? <i
                                            class="fa-regular fa-plus"></i></div>
                                    <div class="acc-content">
                                        <div class="content">
                                            <div class="text">We provide not only clean and reliable energy, but also
                                                a complete ecosystem of support — including practical business tools,
                                                hands-on capacity building, and accessible financing options. Our goal
                                                is to empower small businesses to move beyond survival, helping them
                                                grow sustainably, compete confidently, and become active contributors to
                                                the local and national economy.</div>
                                        </div>
                                    </div>
                                </div>
                                <!--Block-->
                                <div class="accordion block">
                                    <div class="acc-btn"> Does Malindo Care offer custom energy solutions? <i
                                            class="fa-regular fa-plus"></i></div>
                                    <div class="acc-content">
                                        <div class="content">
                                            <div class="text">Yes. We believe in adaptive systems. Whether you run a
                                                small farm, café, workshop, or mobile service, we can tailor solutions
                                                to fit your location, usage, and budget.</div>
                                        </div>
                                    </div>
                                </div>
                                <!--Block-->
                                <div class="accordion block">
                                    <div class="acc-btn">Is Malindo Care only about energy? <i
                                            class="fa-regular fa-plus"></i></div>
                                    <div class="acc-content">
                                        <div class="content">
                                            <div class="text">No. Energy is our starting point — but our mission is
                                                empowerment. We help small businesses grow by giving them the tools they
                                                need: from electricity to manage operations, to digital solutions and
                                                financial access.</div>
                                        </div>
                                    </div>
                                </div>
                                <!--Block-->
                                <div class="accordion block">
                                    <div class="acc-btn">Where does Malindo Care operate? <i
                                            class="fa-regular fa-plus"></i></div>
                                    <div class="acc-content">
                                        <div class="content">
                                            <div class="text">We currently focus on Indonesia, starting with
                                                high-potential rural and semi-urban areas. As we grow, we aim to expand
                                                across Southeast Asia, reaching regions where energy is a barrier to
                                                progress.</div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!--Image Column-->
                    <div class="image-col col-lg-6 col-md-12 col-sm-12">
                        <div class="inner">
                            <div class="image">
                                <img src="images/resource/f-image-5.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--Newsletter Section-->
        <section class="newsletter-section">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="row clearfix">
                        <div class="title-col col-xl-4 col-lg-12 col-md-12">
                            <h3>Newsletter</h3>
                            <div class="text">Sign up for Malindo Care updates.</div>
                        </div>

                        <div class="form-col col-xl-8 col-lg-12 col-md-12">
                            <div class="form-box">
                                <form method="post" action="index.html">
                                    <div class="row clearfix">
                                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                            <div class="field-inner">
                                                <input type="text" name="username" value=""
                                                    placeholder="Full Name" required="">
                                            </div>
                                        </div>
                                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                            <div class="field-inner">
                                                <input type="email" name="email" value=""
                                                    placeholder="Email Address" required="">
                                            </div>
                                        </div>
                                    </div>
                                    <button class="theme-btn btn-style-three">
                                        <span class="btn-title">Subscribe</span>
                                    </button>
                                </form>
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
                                        <div class="s-title">Follow us :</div>
                                        <ul class="clearfix">
                                            <!-- <li><a href="#"><span class="icon"><img
                                                            src="images/icons/twitter-2.svg"
                                                            alt=""></span></a></li> -->
                                            <li><a href="https://web.facebook.com/malindocare"><span
                                                        class="icon"><img src="images/icons/facebook-2.svg"
                                                            alt=""></span></a></li>
                                            <li><a href="https://www.youtube.com/@malindocaretv8790"><span
                                                        class="icon"><img src="images/icons/youtube.svg"
                                                            alt=""></span></a></li>
                                            <li><a href="#"><span class="icon"><img
                                                            src="images/icons/instagram-2.svg"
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
                src="images/icons/arrow-up.svg" alt="" title="Go To Top"></span></div>

    <script src="js/jquery.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/PageScroll.js"></script>
    <script src="js/owl.js"></script>
    <script src="js/bxslider.js"></script>
    <script src="js/countdown.js"></script>
    <script src="js/jquery.fancybox.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/appear.js"></script>
    <script src="js/wow.js"></script>
    <script src="js/custom-script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script src="https://unpkg.com/imagesloaded@5/imagesloaded.pkgd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js"
        integrity="sha384-GNFwBvfVxBkLMJpYMOABq3c+d3KnQxudP/mGPkzpZSTYykLBNsZEnG2D9G/X/+7D" crossorigin="anonymous" async>
    </script>
    <script>
        const lightbox = GLightbox({
            selector: '.glightbox',
        });

        $(document).ready(function() {
            // Jika langsung tampil saat page load
            loadMansory();

            // Jika ingin aktif saat tab diklik
            $('.tab-btn').click(function() {
                var tabId = $(this).data('tab');
                if (tabId === '#team-tab-2') {
                    loadMansory();
                }
            });

            $('.show-team').click(function() {
                $('.show-team').removeClass('active-btn');
                $(this).addClass('active-btn');
                $('#all-tab-team').addClass('active-tab');
                var group = $(this).data('group');
                $('#team-views').html('');
                $.ajax({
                    method: 'GET',
                    url: '{{ route('teams') }}',
                    data: {
                        group: group
                    },
                    success: function(response) {
                        var html = '';
                        $.each(response, function(index, team) {
                            html += `
                                <div class="team-block-two col-xl-2 col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="image-box"><a href="#"><img style="max-height: 420px;"
                                                    src="storage/${team.image}" alt=""></a></div>
                                        <div class="lower-box p-2 text-center">
                                            <h5 style="font-size: 16px">${team.name}</h5>
                                            <div class="designation2" style="font-size: 14px">${team.position}</div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });

                        $('#team-views').html(html);
                    }
                });
            });
        });

        function loadMansory() {
            var $grid = $('#grid-gallery');
            $grid.imagesLoaded(function() {
                $grid.masonry({
                    itemSelector: '.gallery-item',
                    columnWidth: '.gallery-item',
                    percentPosition: true
                });
            });
        }
    </script>
</body>

</html>
