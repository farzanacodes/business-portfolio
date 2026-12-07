<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="author" content="" />

    <title>About Us | Intra Logyc</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/img/intra-logyc-logo.png" title="Favicon" sizes="16x16" />

    <!-- ====== bootstrap icons cdn ====== -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">

    <!-- bootstrap 5 -->
    <link rel="stylesheet" href="assets/css/lib/bootstrap.min.css">

    <!-- ====== font family ====== -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="assets/css/lib/all.min.css" />
    <link rel="stylesheet" href="assets/css/lib/animate.css" />
    <link rel="stylesheet" href="assets/css/lib/jquery-ui.min.css" />
    <link rel="stylesheet" href="assets/css/lib/jquery.fancybox.css" />
    <link rel="stylesheet" href="assets/css/lib/lity.css" />
    <link rel="stylesheet" href="assets/css/lib/swiper.min.css" />
    <!-- ====== global style ====== -->
    <link rel="stylesheet" href="assets/css/style.css" />
    
</head>

<body>

    <?php include "include/sidemenu.php"; ?>

    <div class="navs-container">
        <?php include "include/top-navbar.php"; ?>
        <?php include "include/navbar.php"; ?>
    </div>

    <!-- <section class="inner-header style-5 bg-img-header-about position-relative overflow-hidden" style="background-image: linear-gradient(rgba(7, 18, 42, 0.8), rgba(7, 18, 42, 0.8)), 
                url('assets/img/about/background-01.jpg'); 
                background-size: cover; 
                background-position: center; 
                padding: 120px 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="content text-white wow fadeInUp">
                        <div class="links mb-3">
                            <a href="Home" class="text-white opacity-7 text-decoration-none"> Home </a>
                            <span class="mx-2 opacity-5"> / </span>
                            <a href="#" class="text-white text-decoration-none"> About Us </a>
                        </div>
                        <h2 class="display-4 fw-bold mb-3"> Shaping the <span class="color-orange1">Digital Landscape</span> </h2>
                        <p class="lead opacity-7">Modernizing technology and reimagining processes for global enterprises through bionic innovation.</p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <section class="inner-header position-relative overflow-hidden" style="background-image: linear-gradient(rgba(7, 18, 42, 0.85), rgba(7, 18, 42, 0.85)), url('assets/img/about/background-01.jpg'); background-size: cover; background-position: center; padding: 120px 0;">
        <div class="container text-center text-white">
            <div class="links mb-3">
                <a href="Home" class="text-white opacity-7 text-decoration-none"> Home </a>
                <span class="mx-2 opacity-5"> / </span>
                <a href="About" class="text-white text-decoration-none"> About </a>
            </div>
            <h1 class="display-4 fw-bold mb-3">Shaping the <span class="color-blue7">Digital Landscape</span></h1>
            <p class="lead opacity-7">Modernizing technology and reimagining processes for global enterprises through bionic innovation.</p>
        </div>
    </section>

    <main class="about-page style-2">

        <section id="solutions" class="section-padding bg-white">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6">
                        <div class="section-head mb-40 wow fadeInUp">
                            <p class="color-blue7 mb-10"> Who We Are </p>
                            <h2 class="wow fadeInUp"> Pioneering Software <br> Consulting </h2>
                        </div>
                        <div class="text-content">
                            <p class="text-justify mb-3 wow fadeInUp"> Intra Logyc helps enterprises modernize technology, reimagine processes, and transform experiences in the digital landscape. We deliver services across the globe in cyber security, business intelligence, and enterprise application development. </p>
                            <p class="text-justify mb-3 wow fadeInUp"> We bring together deep industry expertise and the latest IT advancements to deliver custom solutions and products that perfectly satisfy the needs and expectations of the user. </p>
                            <p class="text-justify wow fadeInUp"> <strong>Our Bionic Approach:</strong> We leverage technology to hyper-automate processes while empowering our people with wisdom only humans possess. This ensures lower costs, faster response, and empathetic engagement. </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="img img-cover rounded-3 overflow-hidden shadow-lg wow fadeInRight">
                            <img src="assets/img/about/about-1.PNG" alt="About Intra Logyc" class="w-100">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="numbers style-6 pb-100">
            <div class="container">
                <div class="content py-5 border-top border-bottom brd-gray">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="number-card style-6 text-center text-lg-start">
                                <h2 class="display-4 fw-bold color-blue5">
                                    <span class="counter" data-target="100">0</span>+
                                </h2>
                                <div class="text text-uppercase fw-600"> Active <br> clients </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="number-card style-6 text-center text-lg-start">
                                <h2 class="display-4 fw-bold color-blue5">
                                    <span class="counter" data-target="200">0</span>+
                                </h2>
                                <div class="text text-uppercase fw-600"> Projects <br> delivered </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="number-card style-6 border-0 text-center text-lg-start">
                                <h2 class="display-4 fw-bold color-blue5">
                                    <span class="counter" data-target="45">0</span>+
                                </h2>
                                <div class="text text-uppercase fw-600"> Team <br> members </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about style-2 section-padding bg-light position-relative overflow-hidden">
            <div class="container">
                <div class="row align-items-center gx-5">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <div class="img img-cover rounded-4 shadow-lg overflow-hidden wow fadeInLeft">
                            <img src="assets/img/about/vm.jpg" alt="Intra Logyc Mission and Vision" class="img-fluid">
                            
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="info ps-lg-4">
                            <div class="section-head mb-40 wow fadeInUp">
                                <p class="color-blue7 mb-10"> Mission / Vision </p>
                                <h2 class="wow fadeInUp"> Empowering Your Success with Intelligence</h2>
                            </div>
                            
                            <ul class="nav nav-pills mb-4 gap-2" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active rounded-pill px-4 py-2 fw-bold" id="abt1-tab" data-bs-toggle="pill" data-bs-target="#abt1" type="button" role="tab"> 
                                        <i class="fas fa-bullseye me-2"></i> Our Mission 
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link rounded-pill px-4 py-2 fw-bold" id="abt2-tab" data-bs-toggle="pill" data-bs-target="#abt2" type="button" role="tab"> 
                                        <i class="fas fa-eye me-2"></i> Our Vision 
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="abt1" role="tabpanel">
                                    <p class="text-justify mb-3 wow fadeInUp">
                                        Delivering innovative and reliable solutions to meet our clients' needs with utmost quality and unwavering ethics. We go beyond software to transform raw data into actionable knowledge. 
                                    </p>
                                    <div class="d-flex align-items-center mt-4 pt-2 border-top">
                                        <a href="Contact" class="btn btn-dark rounded-pill px-4 py-2 me-4 transition-all hover-translate-y"> Learn More </a>
                                        <div class="inf d-flex align-items-center">
                                            <div class="icon-sm me-3 text-primary fs-4">
                                                <i class="fas fa-envelope-open-text"></i>
                                            </div>
                                            <div>
                                                <p class="small text-muted mb-0"> Support Email: </p>
                                                <a href="mailto:support@intralogyc.com" class="fw-bold text-dark text-decoration-none">support@intralogyc.com</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="abt2" role="tabpanel">
                                    <p class="text-justify mb-3">
                                        Enabling enterprises to leverage technology for business growth. We aim to be a global leader in tailor-made IT solutions, recognized for quality, reliability, and user-centricity. 
                                    </p>
                                    <div class="d-flex align-items-center mt-4 pt-2 border-top">
                                        <a href="contact.php" class="btn btn-dark rounded-pill px-4 py-2 me-4 transition-all hover-translate-y"> Learn More </a>
                                        <div class="inf d-flex align-items-center">
                                            <div class="icon-sm me-3 text-primary fs-4">
                                                <i class="fas fa-envelope-open-text"></i>
                                            </div>
                                            <div>
                                                <p class="small text-muted mb-0"> Support Email </p>
                                                <a href="mailto:support@intralogyc.com" class="fw-bold text-dark text-decoration-none">support@intralogyc.com</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <img src="assets/img/about/about2_pattern_l.png" alt="" class="pattern_l position-absolute opacity-2" style="left:0; bottom:0; width: 250px; pointer-events: none;"> -->
        </section>

        <style>
            /* Custom Styling for Pills */
            .nav-pills .nav-link {
                color: #333;
                background: #fff;
                border: 1px solid #eee;
                transition: all 0.3s ease;
            }
            .nav-pills .nav-link.active {
                background-color: #007bff !important;
                color: #fff !important;
                box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            }
            .hover-translate-y:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            }
            .color-666 { color: #666; }
            .transition-all { transition: all 0.3s ease; }
        </style>

        <section class="clients-imgs pt-100 pb-100">
            <div class="container">
                <div class="section-head text-center mb-60 wow fadeInUp">
                    <p class="color-blue7 mb-10"> clients </p>
                    <h2 class="wow fadeInUp"> Trusted By Global Brands </h2>
                </div>
                <div class="row g-4 justify-content-center align-items-center opacity-7">
                    <div class="col-4 col-lg-2 text-center"><img src="assets/img/logos/2.png" alt="" class="img-fluid grayscale p-3"></div>
                    <div class="col-4 col-lg-2 text-center"><img src="assets/img/logos/7.png" alt="" class="img-fluid grayscale p-3"></div>
                    <div class="col-4 col-lg-2 text-center"><img src="assets/img/logos/11.png" alt="" class="img-fluid grayscale p-3"></div>
                    <div class="col-4 col-lg-2 text-center"><img src="assets/img/logos/12.png" alt="" class="img-fluid grayscale p-3"></div>
                    <div class="col-4 col-lg-2 text-center"><img src="assets/img/logos/15.png" alt="" class="img-fluid grayscale p-3"></div>
                </div>
            </div>
        </section>

        <section class="team section-padding bg-light" id="leadership">
            <div class="container">
                <div class="section-head text-center mb-80 wow fadeInUp">
                    <p class="color-blue7 mb-10"> Leadership </p>
                    <h2 class="wow fadeInUp"> Meet Our Experts</h2>
                    <p>Professional & Friendly is our slogan.</p>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6">
                        <div class="team-card text-center bg-white p-3 rounded-4 shadow-sm border-0 wow fadeInUp">
                            <div class="img-wrapper rounded-4 overflow-hidden mb-4 position-relative">
                                <img src="assets/img/male.jpg" alt="Sky Ng" class="img-fluid team-img">
                                <div class="social-icons position-absolute bottom-0 start-0 w-100 p-3">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="icon-sm bg-white rounded-circle text-primary shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="info pb-2">
                                <h5 class="fw-bold mb-1 fs-6">Sky Ng</h5>
                                <small class="text-primary text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 1px;">Deputy Managing Director</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="team-card text-center bg-white p-3 rounded-4 shadow-sm border-0 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="img-wrapper rounded-4 overflow-hidden mb-4 position-relative">
                                <img src="assets/img/male.jpg" alt="Simon Chan" class="img-fluid team-img">
                                <div class="social-icons position-absolute bottom-0 start-0 w-100 p-3">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="icon-sm bg-white rounded-circle text-primary shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="info pb-2">
                                <h5 class="fw-bold mb-1 fs-6">Simon Chan</h5>
                                <small class="text-primary text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 1px;">Product Director</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="team-card text-center bg-white p-3 rounded-4 shadow-sm border-0 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="img-wrapper rounded-4 overflow-hidden mb-4 position-relative">
                                <img src="assets/img/female.jpg" alt="Christy Wong" class="img-fluid team-img">
                                <div class="social-icons position-absolute bottom-0 start-0 w-100 p-3">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="icon-sm bg-white rounded-circle text-primary shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="info pb-2">
                                <h5 class="fw-bold mb-1 fs-6">Christy Wong</h5>
                                <small class="text-primary text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 1px;">Sales Director</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="team-card text-center bg-white p-3 rounded-4 shadow-sm border-0 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="img-wrapper rounded-4 overflow-hidden mb-4 position-relative">
                                <img src="assets/img/male.jpg" alt="Harshad Mohamedunny" class="img-fluid team-img">
                                <div class="social-icons position-absolute bottom-0 start-0 w-100 p-3">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="icon-sm bg-white rounded-circle text-primary shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="info pb-2">
                                <h5 class="fw-bold mb-1 fs-6">Harshad Mohamedunny</h5>
                                <small class="text-primary text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 1px;">Technical Director</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            /* Team Card Enhancements */
            .team-card {
                transition: all 0.4s ease;
                overflow: hidden;
            }
            
            .team-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
            }

            .img-wrapper {
                background: #f8f9fa;
                aspect-ratio: 1 / 1.1; /* Memastikan nisbah gambar seragam */
            }

            .team-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.6s ease;
            }

            .team-card:hover .team-img {
                transform: scale(1.1);
            }

            /* Social Icons Overlay */
            .social-icons {
                opacity: 0;
                transform: translateY(20px);
                transition: all 0.4s ease;
                background: linear-gradient(to top, rgba(0,123,255,0.8), transparent);
            }

            .team-card:hover .social-icons {
                opacity: 1;
                transform: translateY(0);
            }

            .icon-sm {
                width: 35px;
                height: 35px;
                display: flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                transition: all 0.3s ease;
            }

            .icon-sm:hover {
                background: #007bff !important;
                color: #fff !important;
            }
        </style>

        <section class="features section-padding bg-white" id="why-choose-us">
            <div class="container">
                <div class="section-head text-center mb-80 wow fadeInUp">
                    <p class="color-blue7 mb-10"> Excellence </p>
                    <h2 class="wow fadeInUp"> Why Choose Intra Logyc?</h2>
                    <p class="text-muted mt-3">Your ingenious ideas, our state-of-the-art implementation.</p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6">
                        <div class="feat-card text-center p-4 rounded-4 shadow-sm h-100 wow fadeInUp">
                            <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Best Ideas</h5>
                            <p class="small text-muted mb-0">Innovative concepts tailored to solve complex infrastructure challenges.</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="feat-card text-center p-4 rounded-4 shadow-sm h-100 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h5 class="fw-bold mb-3">24/7 Support</h5>
                            <p class="small text-muted mb-0">Round-the-clock monitoring and technical assistance whenever you need it.</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="feat-card text-center p-4 rounded-4 shadow-sm h-100 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Expert Team</h5>
                            <p class="small text-muted mb-0">Certified professionals with deep expertise in IT security and monitoring.</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="feat-card text-center p-4 rounded-4 shadow-sm h-100 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Quick Delivery</h5>
                            <p class="small text-muted mb-0">Agile deployment strategies to get your systems up and running fast.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include 'include/footer.php'; ?>
    
    <!-- ====== start to top button ====== -->
    <a href="#" class="to_top bg-gray rounded-circle icon-40 d-inline-flex align-items-center justify-content-center">
        <i class="bi bi-chevron-up fs-6 text-dark"></i>
    </a>
    <!-- ====== end to top button ====== -->

    <!-- ====== request ====== -->
    <script src="assets/js/lib/jquery-3.0.0.min.js"></script>
    <script src="assets/js/lib/jquery-migrate-3.0.0.min.js"></script>
    <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
    <script src="assets/js/lib/jquery-ui.min.js"></script>
    <script src="assets/js/lib/wow.min.js"></script>
    <script src="assets/js/lib/jquery.fancybox.js"></script>
    <script src="assets/js/lib/lity.js"></script>
    <script src="assets/js/lib/swiper.min.js"></script>
    <script src="assets/js/lib/jquery.waypoints.min.js"></script>
    <script src="assets/js/lib/jquery.counterup.js"></script>
    <!-- <script src="assets/js/lib/pace.js"></script> -->
    <script src="assets/js/lib/scrollIt.min.js"></script>
    <script src="assets/js/main.js"></script>

    <script>
        document.getElementById('currentYear').textContent = new Date().getFullYear();
    </script>

    <!-- dropdown menu -->
    <script>
       $(document).ready(function () {
            $('.nav-link.dropdown-toggle').on('click', function (e) {
                e.preventDefault();
                $(this).next('.dropdown-menu').toggle(); // Toggle the visibility of the dropdown
            });

            // Close dropdown when clicking outside
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.nav-item.dropdown').length) {
                    $('.dropdown-menu').hide();
                }
            });
        });

    </script>

    <script>
        $(document).ready(function() {
            new WOW().init();
            $('.counter').each(function() {
                var $this = $(this),
                    countTo = $this.attr('data-target');
                $({ countNum: $this.text() }).animate({
                    countNum: countTo
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() { $this.text(Math.floor(this.countNum)); },
                    complete: function() { $this.text(this.countNum); }
                });
            });
        });
    </script>

</body>
</html>