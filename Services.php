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
    <title>Services</title>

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

    <section class="inner-header style-5 bg-solid-color position-relative overflow-hidden">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="content text-white wow fadeInUp">
                        <div class="links mb-3">
                            <a href="Home" class="text-white opacity-7 text-decoration-none"> Home </a>
                            <span class="mx-2 opacity-5"> / </span>
                            <a href="#" class="text-white text-decoration-none"> Services </a>
                        </div>
                        <h2 class="display-4 fw-bold mb-3"> Trusted Data For <span class="color-orange1">Every Users</span> </h2>
                        <p class="lead opacity-7">Reliable and secure data solutions that empower every user to make informed decisions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Contents-->
    <main>

       
        <!-- ====== start about ====== -->
        <section class="about style-10 section-padding" id="service">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="imgs">
                            <div class="row gx-3">
                                <div class="col-lg-6 pt-60">
                                    <div class="img img-cover">
                                        <img src="assets/img/about/n01.jpg" alt="">
                                    </div>
                                    <div class="img img-cover mt-3">
                                        <img src="assets/img/about/n03.jpg" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="img img-cover">
                                        <img src="assets/img/about/n04.jpg" alt="">
                                    </div>
                                    <div class="img img-cover mt-3">
                                        <img src="assets/img/about/n02.jpg" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <p class="color-blue7 mb-10"> Since From 2021 </p>
                                <h2 class=" wow fadeInUp"> We Provide Professional <br> Services </h2>
                            </div>
                            <p class="text-justify"> 
                                We provide professional services that ensure complete customer satisfaction.
                                Our team has broad technical expertise across various industries.
                                We tackle diverse challenges efficiently and effectively.
                                Every project is handled with precision and attention to detail.
                                We deliver tailored solutions to meet your unique business needs.
                                Our focus is on quality, reliability, and consistent results.
                                Partner with us to achieve your goals with confidence.
                            </p>
                            <br><br>
                            <a href="#Whatweoffer" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                <span>What We Offer</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <img src="assets/img/about/about10_pattern.png" alt="" class="pattern">
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start services ====== -->
        <section class="services style-10 overflow-hidden wow fadeInUp" data-wow-delay="0.2s" id="Whatweoffer">
            <div class="container">
                <div class="content">
                    <div class="row gx-5">
                        <!-- First Row: Four Services -->
                        <div class="col-lg-3 col-md-6">
                            <div class="services-card">
                                <h6> Service #01 </h6>
                                <h3> IT Security Solutions </h3>
                                <p class="text-justify">
                                    We provide comprehensive IT security solutions to protect your business operations and data, ensuring reliability and compliance.
                                </p>
                                <a href="IT-Security-Solutions" class="mt-2 d-inline-block">
                                    <i class="fas fa-arrow-right me-2"></i> Read More
                                </a>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/36.png" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="services-card">
                                <h6> Service #02 </h6>
                                <h3> IT Related Products </h3>
                                <p class="text-justify">
                                    We develop secure, scalable, and customized IT products that transform client requirements into high-quality software solutions.
                                </p>
                                <a href="IT-Related-Products" class="mt-2 d-inline-block">
                                    <i class="fas fa-arrow-right me-2"></i> Read More
                                </a>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/37.png" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="services-card">
                                <h6> Service #03 </h6>
                                <h3> Technology Consulting </h3>
                                <p class="text-justify">
                                    Our experts provide clear technology strategies and consulting to help you choose the right tools and optimize your IT investments.
                                </p>
                                <a href="Technology-Consulting" class="mt-2 d-inline-block">
                                    <i class="fas fa-arrow-right me-2"></i> Read More
                                </a>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/38.png" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="services-card">
                                <h6> Service #04 </h6>
                                <h3> Services & Maintenance </h3>
                                <p class="text-justify">
                                    We ensure the reliability and performance of your systems with dedicated support and maintenance, resolving technical challenges promptly.
                                </p>
                                <a href="Services-&-Maintenance" class="mt-2 d-inline-block">
                                    <i class="fas fa-arrow-right me-2"></i> Read More
                                </a>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/39.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="hide-mobile">

                    <div class="row gx-5">
                        <div class="col-lg-3 col-md-6"></div>

                        <div class="col-lg-3 col-md-6">
                            <div class="services-card">
                                <h6> Service #05 </h6>
                                <h3> Web Development </h3>
                                <p class="text-justify">
                                    We build responsive, user-friendly web applications using the latest technologies to deliver engaging and robust digital experiences.
                                </p>
                                <a href="Web-Development" class="mt-2 d-inline-block">
                                    <i class="fas fa-arrow-right me-2"></i> Read More
                                </a>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/36.png" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="services-card">
                                <h6> Service #06 </h6>
                                <h3> Cloud Hosting </h3>
                                <p class="text-justify">
                                    We provide reliable and scalable cloud hosting solutions that ensure your websites and applications perform at their best.
                                </p>
                                <a href="Cloud-Hosting" class="mt-2 d-inline-block">
                                    <i class="fas fa-arrow-right me-2"></i> Read More
                                </a>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/37.png" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6"></div>
                    </div>

                    <div class="section-title">Services</div>
                </div>
            </div>
        </section>
        <!-- ====== end services ====== -->

        <!-- ====== start contact page ====== -->
        <?php include 'include/services-team.php'; ?>
        <!-- ====== end contact page ====== -->
         
    </main>
    <!--End-Contents-->

    <!-- ====== start footer ====== -->
    <?php include 'include/footer.php'; ?>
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