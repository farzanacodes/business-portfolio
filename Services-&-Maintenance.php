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
    <title>Service & Maintenance</title>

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
                url('assets/img/Services-&-Maintenance/Header.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3"> Services and   <span class="color-orange1">Maintenance</span> </h2>
                        <p class="lead opacity-7">Reliable maintenance and support services to keep your systems secure, updated, and performing at their best.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>
       
        <!-- ====== start about ====== -->
        <!-- <section class="about style-8 section-padding bg-gray2">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-5">
                        <div class="img mb-4 mb-lg-0 wow fadeIn">
                            <img src="assets/img/home/09.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> Services </h6>
                                <h2 class="wow fadeInUp"> Service & Maintenance </h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;">We understand that reliable and efficient IT systems are crucial for the smooth operation of your business. That's why we offer comprehensive service and maintenance solutions to ensure your technology infrastructure remains in optimal condition.</p>

                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="it-security-overview style-9 py-100">
            <div class="container">
                <div class="row align-items-center">

                    <!-- Left Side -->
                    <div class="col-lg-5">
                        <div class="section-head style-9">
                            <p class="color-blue7 mb-10">Overview</p>
                            <h2 class="wow fadeInUp mb-4">Services and Maintenance</h2>
                            <p class="wow fadeInUp mb-20">
                                We understand that reliable and efficient IT systems are crucial for the smooth operation of your business. 
                                That’s why we offer comprehensive service and maintenance solutions to ensure your technology infrastructure 
                                remains in optimal condition.
                            </p>
                        </div>
                    </div>

                    <!-- Right Side: Two Boxes -->
                    <div class="col-lg-7">
                        <div class="staggered-grid">
                            <div class="grid-column">
                                <div class="overview-card blue-card shadow-sm wow fadeInUp" data-wow-delay="0.2s">
                                    <h4>Faster Deployment</h4>
                                    <p>We accelerate installation and configuration so your IT systems can run smoothly and efficiently in less time.</p>
                                </div>
                                <div class="overview-card light-card shadow-sm wow fadeInUp">
                                    <h4>Tailored Expertise</h4>
                                    <p>Our experts are aligned with your specific project requirements to deliver the best possible results.</p>
                                </div>
                                
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start offer ====== -->
        <section class="faq style-10 bg-light pt-100 pb-100" id="offer">
            <div class="content container">
                <div class="mb-70">
                    <div class="row">
                        <center>
                        <div class="col-lg-12 section-head style-9">
                            <p class="color-blue7 mb-10"> Offer </p>
                            <h2 class=" wow fadeInUp"> Our Service and Maintenance Offerings Include </h2>
                            <p>Reliable support and maintenance services to keep your IT systems secure, stable, and performing efficiently.</p>
                        </div>
                        </center>
                    </div>
                </div>

                <div class="row gx-4 gy-4 justify-content-center">

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-box">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h5>Technical Support</h5>
                            <p>Our dedicated support team assists with technical issues to ensure minimal downtime and smooth operations.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-box">
                                <i class="fas fa-desktop"></i>
                            </div>
                            <h5>System Monitoring</h5>
                            <p>Continuous monitoring of your IT systems to detect and resolve potential issues before they impact your business.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                            <h5>Software Updates & Patches</h5>
                            <p>We keep your software updated with the latest patches to improve security, stability, and performance.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-box">
                                <i class="fas fa-server"></i>
                            </div>
                            <h5>Hardware Maintenance</h5>
                            <p>Regular hardware maintenance to prevent system failures and extend the lifespan of your equipment.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-box">
                                <i class="fas fa-database"></i>
                            </div>
                            <h5>Backup and Recovery</h5>
                            <p>Protect critical data with secure backup solutions and fast recovery in case of unexpected data loss.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end offer ====== -->

        <!-- ====== start Why ====== -->
        <section class="features section-padding style-5" id="features">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="row wow fadeInUp">
                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; left: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">1</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Proactive Approach</h4>
                                        <p class="text-black">We identify and resolve potential issues early to prevent system failures and downtime.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; right: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">2</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Expert Team</h4>
                                        <p class="text-black">Our skilled technicians and engineers ensure reliable IT service and maintenance.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; left: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">4</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Customized Solutions</h4>
                                        <p class="text-black">We tailor maintenance and support plans to match your business needs.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; right: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">3</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Peace of Mind</h4>
                                        <p class="text-black">Focus on your business while we ensure your IT systems run securely and efficiently.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 ps-lg-5">
                        <div class="section-head style-9 mb-40" style="padding-left: 30px;">
                            <p class="color-blue7 mb-10"> Why </p>
                            <h2 class="wow fadeInUp"> Why Choose Intralogyc for Service and Maintenance </h2>
                            <p class="wow fadeInUp" style="color: #000; line-height: 1.8;">
                                Intralogyc delivers reliable <span style="color: #e4801c; font-weight: bold;">IT solutions and maintenance</span> designed to keep your systems running smoothly. Partnering with us means your business benefits from expert support, proactive management, and peace of mind.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end Why ====== -->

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