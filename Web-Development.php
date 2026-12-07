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
    <title>Web Development</title>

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
                url('assets/img/Web-Development/Header.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3"> Web <span class="color-orange1">Development</span> </h2>
                        <p class="lead opacity-7">Our web development services create secure, scalable, and user-friendly websites tailored to your business needs.</p>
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
                            <h2 class="wow fadeInUp">Web Development</h2>
                            <p class="wow fadeInUp">
                                We create modern, responsive, and scalable websites tailored
                                to your business needs. Our development approach focuses on
                                performance, user experience, and flexibility to support
                                your current goals while preparing for future growth.
                            </p>
                        </div>
                    </div>

                    <!-- Middle Card -->
                    <div class="col-lg-4">
                        <div class="info-card light-card wow fadeInUp">
                            <h4>Custom Web Solutions</h4>
                            <p>
                                Our team develops custom websites and web applications
                                designed to match your business requirements, ensuring
                                functionality, scalability, and seamless integration with
                                your existing systems.
                            </p>
                        </div>

                        <div class="info-card blue-card mt-4 wow fadeInUp">
                            <h4>Responsive & User-Friendly Design</h4>
                            <p>
                                We build responsive websites optimized for all devices,
                                delivering a smooth and engaging user experience across
                                desktops, tablets, and mobile platforms.
                            </p>
                        </div>
                    </div>

                    <!-- Right Card -->
                    <div class="col-lg-4">
                        <div class="dark-card wow fadeInUp">
                            <h4 style="color: #fff !important;">Your Digital Growth Partner</h4>
                            <p>
                                From concept to deployment, we support your digital journey
                                with reliable web solutions that strengthen your online
                                presence and help your business grow.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start Offer  ====== -->
        <section class="faq style-10 pt-100 bg-light pb-100">
            <div class="container">

                <!-- Section Title -->
                <div class="text-center mb-70 section-head style-9">
                    <p class="color-blue7 mb-10">Offer</p>
                    <h2 class="wow fadeInUp">What We Offer</h2>
                </div>

                <div class="row align-items-center">

                    <!-- Left Image -->
                    <div class="col-lg-5">
                        <div class="faq-img">
                            <img src="assets/img/Web-Development/01.jpg" alt="">
                        </div>
                    </div>

                    <!-- Right Cards -->
                    <div class="col-lg-7">
                        <div class="custom-accordion">

                            <!-- Item 1 -->
                            <div class="faq-card light wow fadeInUp">
                                <h4>Web Applications</h4>
                                <p>
                                    Whether you need a dynamic website, a complex web portal, or a scalable web application, our team delivers high-quality and user-friendly solutions that strengthen your online presence and streamline operations.
                                </p>
                            </div>

                            <!-- Item 2 -->
                            <div class="faq-card light wow fadeInUp">
                                <h4>IT Solutions</h4>
                                <p>
                                    We develop robust IT systems that support complex business processes, including CRM and ERP solutions, helping organizations operate efficiently and effectively.
                                </p>
                            </div>

                            <!-- Item 3 -->
                            <div class="faq-card light wow fadeInUp">
                                <h4>Custom Software</h4>
                                <p>
                                    Our custom software development services provide tailored solutions designed to match your unique business requirements and integrate seamlessly with your existing infrastructure.
                                </p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end Offer  ====== -->

        <!-- ====== start process ====== -->
        <section class="team section-padding pt-0 bg-gray style-1 pt-100">
            <div class="container">
                <div class="row mb-70">
                    <center>
                    <div class="col-lg-12 section-head style-9">
                        <p class="color-blue7 mb-10"> Process  </h6>
                        <h2 class=" wow fadeInUp"> Our Process</h2>
                    </div>
                    </center>
                    
                </div>
                <div class="content">
                    <div class="team_box wow fadeInUp" data-wow-delay="0">
                        <div class="avatar">
                            <img src="assets/img/Web-Development/1.png" alt="">
                        </div>
                        <div class="info">
                            <h5>Consultation</h5>
                            <p class="text-black">We start with a thorough consultation to understand your business needs and objectives.</p>
                        </div>
                    </div>
                    <div class="team_box wow fadeInUp" data-wow-delay="0.2s">
                        <div class="avatar">
                            <img src="assets/img/Web-Development/2.png" alt="">
                        </div>
                        <div class="info">
                            <h5>Design</h5>
                            <p class="text-black">Our team designs a solution that aligns with your requirements and provides a blueprint for development.</p>
                        </div>
                    </div>
                    <div class="team_box wow fadeInUp" data-wow-delay="0.4s">
                        <div class="avatar">
                            <img src="assets/img/Web-Development/3.png" alt="">
                        </div>
                        <div class="info">
                            <h5>Development</h5>
                            <p class="text-black">We use the latest technologies and methodologies to develop your custom solution, ensuring quality and efficiency.</p>
                        </div>
                    </div>
                    <div class="team_box wow fadeInUp" data-wow-delay="0.6s">
                        <div class="avatar">
                            <img src="assets/img/Web-Development/4.png" alt="">
                        </div>
                        <div class="info">
                            <h5>Testing</h5>
                            <p class="text-black">Rigorous testing is conducted to ensure the solution is reliable, secure, and meets your expectations.</p>
                        </div>
                    </div>
                    <div class="team_box wow fadeInUp" data-wow-delay="0.8s">
                        <div class="avatar">
                            <img src="assets/img/Web-Development/5.png" alt="">
                        </div>
                        <div class="info">
                            <h5>Deployment</h5>
                            <p class="text-black">Once approved, we deploy the solution and provide ongoing support to ensure its success.</p>
                           
                        </div>
                    </div>
                </div>
               
            </div>
           
        </section>
        <!-- ====== end process ====== -->

        <!-- ====== start Benefits  ====== -->
        <section class="faq style-10 pt-100 pb-100" id="benefits">
            <div class="content container">

                <!-- Section Title -->
                <div class="text-center mb-70 section-head style-9">
                    <p class="color-blue7 mb-10"> Benefits </h6>
                    <h2 class="wow fadeInUp"> Benefits of Custom Development with Intralogyc </h2>
                    <p class="wow fadeInUp">Discover the advantages of tailored software solutions that optimize your operations and give you a competitive edge.</p>
                </div>

                <!-- Benefits Cards -->
                <div class="row gx-4 gy-4 justify-content-center">

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-box">
                                <i class="fas fa-arrows-alt"></i>
                            </div>
                            <h5>Flexibility</h5>
                            <p>Our custom solutions are designed to be flexible, allowing for easy modifications and enhancements as your business evolves.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-box">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <h5>Cost-Effectiveness</h5>
                            <p>By focusing on your specific needs, we avoid unnecessary features and costs, ensuring maximum value for your investment.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <h5>Competitive Edge</h5>
                            <p>Tailored solutions help you gain a competitive advantage by streamlining operations and offering unique services.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.3s">
                            <div class="icon-box">
                                <i class="fas fa-expand-arrows-alt"></i>
                            </div>
                            <h5>Scalability</h5>
                            <p>We build solutions with scalability in mind, ensuring they grow and adapt to your evolving business requirements.</p>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <!-- ====== end Benefits  ====== -->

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