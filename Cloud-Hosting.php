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
    <title>Cloud Hosting</title>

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
                url('assets/img/Cloud-Hosting/header.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3"> Cloud <span class="color-orange1">Hosting</span> </h2>
                        <p class="lead opacity-7">Provides secure and reliable cloud hosting to keep your applications and websites running smoothly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>
       
        <!-- ====== start about ====== -->
        <section class="it-security-overview style-9">
            <div class="container">
                <div class="row align-items-center">

                    <!-- Left Side -->
                    <div class="col-lg-4">
                        <div class="section-head style-9">
                            <p class="color-blue7 mb-10"> Overview </p>
                            <h2 class="wow fadeInUp">Cloud Hosting</h2>
                            <p>
                                In today's digital age, cloud hosting has become a vital solution for businesses seeking scalability, flexibility, and cost efficiency. 
                                We offer reliable and secure cloud hosting services that empower your business with the agility it needs to thrive in a competitive landscape.
                            </p>
                        </div>
                    </div>

                    <!-- Middle Card -->
                    <div class="col-lg-4">
                        <div class="info-card light-card wow fadeInUp">
                            <h4>Secure Cloud Infrastructure</h4>
                            <p>
                                Our cloud hosting solutions are built with strong security measures to ensure your data and applications remain protected and accessible at all times.
                            </p>
                        </div>

                        <div class="info-card blue-card mt-4 wow fadeInUp">
                            <h4>Scalable & High Performance</h4>
                            <p>
                                Easily scale your resources as your business grows while maintaining fast performance and reliable uptime for your websites and applications.
                            </p>
                        </div>
                    </div>

                    <!-- Right Card -->
                    <div class="col-lg-4">
                        <div class="dark-card wow fadeInUp">
                            <h4 style="color: #fff !important;">Reliable Cloud Partner</h4>
                            <p>
                                Intralogyc helps businesses leverage cloud technology with dependable hosting solutions that support growth, flexibility, and continuous availability.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start offer ====== -->
        <section class="faq style-10 bg-light pt-100 pb-100">
            <div class="content container">
                <div class="mb-70">
                    <div class="row">
                        <center>
                        <div class="col-lg-12 section-head style-9">
                            <p class="color-blue7 mb-10"> Cloud Hosting </p>
                            <h2 class="wow fadeInUp"> Our Cloud Hosting Services Include </h2>
                            <p>Reliable and scalable cloud hosting solutions designed to support your business growth.</p>
                        </div>
                        </center>
                    </div>
                </div>

                <div class="row gx-4 gy-4 justify-content-center">

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-box">
                                <i class="fas fa-expand-arrows-alt"></i>
                            </div>
                            <h5>Scalable Resources</h5>
                            <p>
                                Easily scale your cloud resources up or down based on your business needs,
                                ensuring optimal performance and cost efficiency.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-box">
                                <i class="fas fa-server"></i>
                            </div>
                            <h5>Managed Services</h5>
                            <p>
                                We manage maintenance, updates, and security so you can focus on
                                running your business while we handle the technical operations.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <i class="fas fa-cloud"></i>
                            </div>
                            <h5>High Availability</h5>
                            <p>
                                Our cloud hosting infrastructure ensures your applications and
                                data remain accessible with reliable uptime and performance.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-box">
                                <i class="fas fa-lock"></i>
                            </div>
                            <h5>Data Security</h5>
                            <p>
                                We protect your business data with advanced encryption,
                                firewalls, and multiple layers of security.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-box">
                                <i class="fas fa-sliders-h"></i>
                            </div>
                            <h5>Customization</h5>
                            <p>
                                Our cloud solutions can be customized to match your
                                specific IT environment and business requirements.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <i class="fas fa-database"></i>
                            </div>
                            <h5>Reliable Storage</h5>
                            <p>
                                Store and manage your data securely with dependable
                                cloud storage designed for performance and accessibility.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end offer ====== -->

        <!-- ====== start why====== -->
        <section class="features section-padding style-5" id="features">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-8">
                        <div class="row wow fadeInUp">

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; left: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">1</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Expertise</h4>
                                        <p class="text-black">
                                        Our team of cloud specialists has extensive experience in designing, implementing, and managing cloud hosting solutions that deliver results.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; right: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">2</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Reliability</h4>
                                        <p class="text-black">
                                        We partner with leading cloud infrastructure providers to ensure the reliability and performance of our cloud hosting services.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; left: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">3</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Cost-Effective</h4>
                                        <p class="text-black">
                                        Our cloud hosting solutions offer a cost-effective way to manage your IT infrastructure with flexible pricing models that adapt to your usage.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; right: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">4</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Support</h4>
                                        <p class="text-black">
                                        We provide round-the-clock support to address any issues or concerns, ensuring a seamless and worry-free cloud hosting experience.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 ps-lg-5">
                        <div class="section-head style-9 mb-40" style="padding-left: 30px;">
                            <p class="color-blue7 mb-10"> Why </p>
                            <h2 class="wow fadeInUp"> Why Choose Intralogyc for Cloud Hosting? </h2>
                            <p class="wow fadeInUp" style="color: #000; line-height: 1.8;">
                                Intralogyc provides reliable and scalable <span style="color: #e4801c; font-weight: bold;">cloud hosting solutions</span> designed to support your business growth. 
                                Our expertise, secure infrastructure, and dedicated support ensure your applications and data remain accessible, efficient, and protected.
                            </p>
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