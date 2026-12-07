<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    // session is started
    session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Metas -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="author" content="" />

    <!-- Title  -->
    <title>Technology Consulting</title>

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

<body class="home-style-10">
    
    <!-- ====== start sidemenu navbar ====== -->
    <?php include "include/sidemenu.php"; ?>
    <!-- ====== end sidemenu navbar ====== -->

    <div class="navs-container">
        <!-- ====== start top navbar ====== -->
        <?php include "include/top-navbar.php"; ?>
        <!-- ====== end top navbar ====== -->

        <!-- ====== start navbar ====== -->
        <?php include "include/navbar.php"; ?>
        <!-- ====== end navbar ====== -->   
    </div>

    <!-- ====== start header ====== -->
    <section class="inner-header style-5 bg-img-header-about position-relative overflow-hidden" style="background-image: linear-gradient(rgba(7, 18, 42, 0.8), rgba(7, 18, 42, 0.8)), 
                url('assets/img/Technology-Consulting/img-2.jpg'); 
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
                            <a href="Services" class="text-white text-decoration-none">Services </a>
                        </div>
                        <h2 class="display-4 fw-bold mb-3"> Technology  <span class="color-orange1">Consulting</span> </h2>
                        <p class="lead opacity-7">Helping businesses leverage technology for efficiency, innovation, and growth.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>
       
        <!-- ====== start about ====== -->
        <!-- <section class="about style-8 section-padding">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-5">
                        <div class="img mb-4 mb-lg-0 wow fadeIn">
                            <img src="assets/img/home/08.jpg" alt="" height="700">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> Services </h6>
                                <h2 class="wow fadeInUp"> Technology Consulting</h2>
                            </div>
                            <p class="color-666 wow fadeInUp txt-justify"> In today's rapidly evolving digital landscape, staying ahead requires not just the right technology, but also the right strategy. At Intralogyc, our technology consulting services are designed to help you navigate the complexities of modern IT, ensuring that your technology investments drive real business value.</p>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="about style-8 section-padding mb-100">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-7">
                        <div class="staggered-grid-wrapper">
                            <div class="grid-col">
                                <div class="feature-tile bg-light-gray wow fadeInUp">
                                    <h4>Tailored Strategy</h4>
                                    <p>We align technical roadmaps with your specific business objectives.</p>
                                </div>
                                <div class="feature-tile dark-card wow fadeInUp" data-wow-delay="0.2s">
                                    <h4 style="color: #fff !important;">Expert Guidance</h4>
                                    <p style="color: #fff !important;">Access specialized knowledge to navigate complex digital landscapes.</p>
                                </div>
                            </div>
                            <div class="grid-col pt-lg-50">
                                <div class="feature-tile bg-light-blue wow fadeInUp" data-wow-delay="0.1s">
                                    <h4>Future Proofing</h4>
                                    <p>Ensure your technology investments drive long-term business value.</p>
                                </div>
                                <div class="feature-tile bg-light-gray wow fadeInUp" data-wow-delay="0.3s">
                                    <h4>Full Optimization</h4>
                                    <p>Streamline your modern IT operations for maximum efficiency.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40 mt-40">
                                <p class="color-blue7 mb-10"> Overview </p>
                                <h2 class="wow fadeInUp"> Technology Consulting</h2>
                            </div>
                            <p class="color-666 wow fadeInUp txt-justify"> 
                                In today's rapidly evolving digital landscape, staying ahead requires not just the right technology, but also the right strategy. At Intralogyc, our technology consulting services are designed to help you navigate the complexities of modern IT, ensuring that your technology investments drive real business value.
                            </p>
                            <ul class="consulting-list mt-30 wow fadeInUp" data-wow-delay="0.4s">
                                <li><i class="fas fa-check-circle text-check me-2"></i> Strategic IT Planning</li>
                                <li><i class="fas fa-check-circle text-check me-2"></i> Digital Transformation</li>
                                <li><i class="fas fa-check-circle text-check me-2"></i> Infrastructure Optimization</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start offer ====== -->
        <section class="services section-padding bg-light style-1" style="margin-top: -100px;">
            <div class="container">
                <div class="row">
                    <div class="col offset-lg-1">
                        <center>
                            <div class="section-head style-9 mb-40">
                                <p class="color-blue7 mb-10"> Consulting Services </p>
                                <h2 class="wow fadeInUp"> Our Consulting Services Include</h2>
                            </div>
                        </center>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" style="box-shadow: 0 10px 25px #d1e9f7;" data-wow-delay="0">
                                <h5 class="vcs-font">
                                    Strategic IT <br> Planning
                                    <span class="num">01</span>
                                </h5>
                                <div class="icon-vcs">
                                    <i class="fas fa-chess-knight"></i>
                                </div>
                                <div class="info">
                                    <div class="text">
                                        We work with you to develop a strategic IT roadmap that aligns with your business goals, helping you make informed decisions about technology investments.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" style="box-shadow: 0 10px 25px #d1e9f7;" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                    Technology <br> Assessment
                                    <span class="num">02</span>
                                </h5>
                                <div class="icon-vcs">
                                    <i class="fas fa-microscope"></i>
                                </div>
                                <div class="info">
                                    <div class="text">
                                        Our experts conduct comprehensive assessments of your existing IT infrastructure and systems, identifying areas for improvement and recommending solutions that enhance performance and efficiency.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" style="box-shadow: 0 10px 25px #d1e9f7;" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                    Implementation <br> Support
                                    <span class="num">03</span>
                                </h5>
                                <div class="icon-vcs">
                                    <i class="fas fa-tools"></i>
                                </div>
                                <div class="info">
                                    <div class="text">
                                        From selecting the right software and hardware to integrating new systems into your existing environment, we provide end-to-end support to ensure a smooth and successful implementation.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-lg-3-mb offset-lg-2">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" style="box-shadow: 0 10px 25px #d1e9f7;" data-wow-delay="0">
                                <h5 class="vcs-font">
                                    Cybersecurity <br> Consulting
                                    <span class="num">04</span>
                                </h5>
                                <div class="icon-vcs">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <div class="info">
                                    <div class="text">
                                        We help you strengthen your security posture with assessments, risk management strategies, and the implementation of best-in-class security solutions.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" style="box-shadow: 0 10px 25px #d1e9f7;" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                    Cloud <br> Consulting
                                    <span class="num">05</span>
                                </h5>
                                <div class="icon-vcs">
                                    <i class="fas fa-cloud"></i>
                                </div>
                                <div class="info">
                                    <div class="text">
                                        Whether you're considering a move to the cloud or looking to optimize your existing cloud infrastructure, our consultants provide expert guidance on cloud strategy, migration, and management.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end offer ====== -->

        <!-- ====== start why ====== -->
        <section class="services style-9 section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <center>
                            <div class="section-head style-9 mb-60">
                                <p class="color-blue7 mb-10"> Why </p>
                                <h2 class="wow fadeInUp"> Why Choose us for Technology Consulting</h2>
                            </div>
                        </center>
                    </div>
                </div>
                <div class="row justify-content-center gx-4 gy-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="tech-service-card wow fadeInUp">
                            <div class="img-thumb">
                                <img src="assets/img/Technology-Consulting/expertise-bg.jpg" alt="Expertise">
                            </div>
                            <div class="card-content">
                                <div class="d-flex justify-content-between align-items-center mb-15">
                                    <h4>Expertise</h4>
                                </div>
                                <p>Our team of consultants brings a wealth of experience and deep technical knowledge to every engagement.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="tech-service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="img-thumb">
                                <img src="assets/img/Technology-Consulting/custom-bg.jpg" alt="Customized Solutions">
                            </div>
                            <div class="card-content">
                                <div class="d-flex justify-content-between align-items-center mb-15">
                                    <h4>Customized Solutions</h4>
                                </div>
                                <p>We understand that every business is unique, and we tailor our consulting services to meet your specific needs.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="tech-service-card wow fadeInUp" data-wow-delay="0.4s">
                            <div class="img-thumb">
                                <img src="assets/img/Technology-Consulting/results-bg.jpg" alt="Focus on Results">
                            </div>
                            <div class="card-content">
                                <div class="d-flex justify-content-between align-items-center mb-15">
                                    <h4>Focus on Results</h4>
                                </div>
                                <p>Our goal is to deliver measurable outcomes that drive business success and enhance overall security.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end why ====== -->

        <!-- ====== start contact page ====== -->
        <?php include 'include/services-team.php'; ?>
        <!-- ====== end contact page ====== -->

    </main>
    <!--End-Contents-->

    <!-- ====== start footer ====== -->
    <?php include "include/footer.php"; ?>
    <!-- ====== end footer ====== -->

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
        $( function() {
          $( "#slider-range-min" ).slider({
            range: "min",
            value: 25,
            min: 1,
            max: 100,
            slide: function( event, ui ) {
              $( "#amount" ).val( ui.value );
            }
          });
          $( "#amount" ).val( $( "#slider-range-min" ).slider( "value" ) );
        } );
    </script>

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

</body>

</html>