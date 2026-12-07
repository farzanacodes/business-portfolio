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
    <title>CMS</title>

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
                url('assets/img/header/Header-CMS.jpg'); 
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
                            <a href="Solutions" class="text-white text-decoration-none"> Solutions </a>
                        </div>
                        <h2 class="display-4 fw-bold mb-3"> Campus Management System <span class="color-orange1">(CMS)</span> </h2>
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
                            <img src="assets/img/cms/04.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> CMS </h6>
                                <h2 class="wow fadeInUp"> Custom eLearning Software Development </h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;"> A <b>Campus Management System (CMS)</b> is a comprehensive software solution designed to streamline and automate various administrative and academic processes within an educational institution. This system is often used by schools, colleges, universities, and other educational organizations to enhance efficiency, reduce manual work, and improve overall management. </p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;">No matter what type of eLearning platform you want to develop, we can help. At Intra Logyc, we deliver full-cycle education software development services so you can bring any idea into reality. We have the domain knowledge, technical competencies, and experience required to create education software for schools, colleges, corporate learning, and the mass market.</p>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="about style-13 section-padding bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="info">
                            <div class="section-head style-9 mb-60 text-center">
                                <p class="color-blue7 mb-10"> Overview </p>
                                <h2 class="wow fadeInUp">
                                    Campus Management System
                                </h2>
                            </div>

                            <div class="p-4 p-md-5 bg-white shadow-sm rounded-4 mb-50 wow fadeInUp">
                                <p class="color-666 fs-6 mb-0 text-center mx-auto" style="max-width: 850px; line-height: 1.8;">
                                    A <strong>Campus Management System (CMS)</strong> is the foundation of digital transformation for educational institutions. It automates administrative and academic workflows, allowing schools, colleges, and universities to focus on what matters most: <strong>delivering high-quality education.</strong>
                                </p>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInLeft">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-graduation-cap color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Full-Cycle Development</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify; line-height: 1.7;">
                                            Intra Logyc delivers end-to-end education software development. From conceptualizing an eLearning platform to deploying complex campus management tools, we bring your vision to life with precision.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInRight">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-book-reader color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Domain Expertise</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify; line-height: 1.7;">
                                            Leverage our deep technical competency in creating software for K-12, higher education, and corporate learning. We ensure your solution is scalable and tailored to the mass market's needs.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-60 text-center wow fadeInUp">
                                <div class="col-md-3 col-6 mb-4 mb-md-0">
                                    <i class="fas fa-school color-blue7 mb-2" style="font-size: 1.5rem;"></i>
                                    <p class="small fw-bold mb-0">Schools & K-12</p>
                                </div>
                                <div class="col-md-3 col-6 mb-4 mb-md-0">
                                    <i class="fas fa-university color-blue7 mb-2" style="font-size: 1.5rem;"></i>
                                    <p class="small fw-bold mb-0">Colleges & Uni</p>
                                </div>
                                <div class="col-md-3 col-6">
                                    <i class="fas fa-briefcase color-blue7 mb-2" style="font-size: 1.5rem;"></i>
                                    <p class="small fw-bold mb-0">Corporate Learning</p>
                                </div>
                                <div class="col-md-3 col-6">
                                    <i class="fas fa-users color-blue7 mb-2" style="font-size: 1.5rem;"></i>
                                    <p class="small fw-bold mb-0">Mass Market</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <section class="choose-us style-8 section-padding bg-light">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6">
                        <div class="info">
                            <div class="section-head style-9 mb-40 wow fadeInUp">
                                <p class="color-blue7 mb-10">CMS Solutions</p>
                                <h2 class="wow fadeInUp">Modernizing the Education Sector</h2>
                            </div>
                            <p class="fs-6 color-666 mb-30 wow fadeInUp" style="text-align: justify;">
                                Adapting to the digital age is no longer optional for educational institutions. From early childhood centers to higher education, the shift toward interactive eLearning and digital administration is accelerating. 
                            </p>
                            <p class="fs-6 color-666 wow fadeInUp" style="text-align: justify;">
                                Leveraging our deep expertise in learning software, we help institutions optimize administrative workflows, transform pedagogical practices, and bridge the gap in teacher-student interactions through bespoke, scalable platforms.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="img mt-5 mt-lg-0 wow fadeIn">
                            <img src="assets/img/cms/02.jpg" alt="Digital Education Interface" class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about style-8 section-padding">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-5 order-2 order-lg-1">
                        <div class="img mb-4 mb-lg-0 wow fadeIn">
                            <img src="assets/img/cms/03.jpg" alt="Corporate Training Solutions" class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <p class="color-blue7 mb-10">Corporate CMS</p>
                                <h2 class="wow fadeInUp">Empowering Business Growth</h2>
                            </div>
                            <p class="fs-6 color-666 mb-30 wow fadeInUp" style="text-align: justify;">
                                In the modern workplace, continuous learning is a competitive advantage. Whether it’s onboarding new talent, training franchisees, or upskilling employees, our digital solutions remove the friction of traditional scheduling.
                            </p>
                            <p class="fs-6 color-666 wow fadeInUp" style="text-align: justify;">
                                <strong>Intra Logyc</strong> implements custom eLearning ecosystems that allow your team to learn on the go. We provide personalized content delivery that fits into the busy professional lives of your staff, ensuring higher retention and better ROI.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="choose-us style-8 section-padding bg-light"> 
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6">
                        <div class="info">
                            <div class="section-head style-9 mb-40 wow fadeInUp">
                                <p class="color-blue7 mb-10">Platform Development</p>
                                <h2 class="wow fadeInUp">Scalable eLearning Frameworks</h2>
                            </div>
                            <p class="fs-6 color-666 mb-30 wow fadeInUp" style="text-align: justify;">
                                Startups and innovators partner with us to bring ambitious educational visions to life. We provide more than just code; we deliver data-driven technical strategy and full-cycle development to ensure your platform is market-ready and future-proof.
                            </p>
                            <p class="fs-6 color-666 wow fadeInUp" style="text-align: justify;">
                                Our solutions prioritize user experience (UX), making it easier for students to pursue personal edification, professional certifications, or creative hobbies through a seamless, high-performance interface.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="img mt-5 mt-lg-0 wow fadeIn">
                            <img src="assets/img/cms/01.jpg" alt="eLearning Platform Dashboard" class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== start Software ====== -->
        <section class="services section-padding bg-white pb-50 style-6">
            <div class="container">
                <div class="section-head text-center style-9 mb-60">
                    <p class="color-blue7 mb-10"> Software </p>
                    <h2 class="mb-20 wow fadeInUp"> Unified eLearning Platforms for the Digital Era </h2>
                    <p>From administrative automation to cloud-based student portals, <br> 
                    we engineer the architecture that powers modern education and corporate growth.</p>
                </div>
            </div>
            <div class="content">
                <div class="services-slider position-relative style-6">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-1.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Human Resources Management</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-2.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Reception & Front Office</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-3.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Accounting, Income & Expenses</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-4.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Staff & Student Authorized Absence Management</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-5.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Online Homework & Assignments</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-6.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Inventory Monitoring</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-7.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Online School Library</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-8.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Invoices & Fees</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-9.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Online Study Materials</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-10.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Online Lesson Timetables</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-11.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Online Exams, Mark Sheets & Reports</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-12.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Hostel & Transport Management</h5>
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/cms/img-13.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Biometric Attendance Monitoring</h5>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end Software ====== -->


        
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