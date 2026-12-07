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
    <title>Pricing</title>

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
    <link rel="stylesheet" href="assets/css/lib/jquery.fancybox.css" />
    <link rel="stylesheet" href="assets/css/lib/lity.css" />
    <link rel="stylesheet" href="assets/css/lib/swiper.min.css" />

    <!-- ====== global style ====== -->
    <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>

    <!-- ====== start sidemenu navbar ====== -->
    <?php include "include/sidemenu.php"; ?>
    <!-- ====== end sidemenu navbar ====== -->

    <!-- ====== start header ====== -->
    <header class="style-9">
        <div class="navs-container">
            <!-- ======  top  ====== -->
            <?php include "include/top-navbar.php"; ?>
            <!-- ======  top  ====== -->

            <!-- ====== start navbar ====== -->
            <?php include "include/start-navbar.php"; ?>
            <!-- ====== end navbar ====== -->

            
        </div>
    </header>
    <!-- ====== end header ====== -->

    <!-- ====== start inner-header style-5 ====== -->
    <section class="inner-header style-5">
        <div class="container">
            <div class="content">
                <div class="links">
                    <a href="Home"> Home </a>
                    <a href="#"> Pricing </a>
                </div>
                <h2> Our Plans </h2>
                <!-- <img src="assets/img/header/head7_rock.png" alt="" class="side-img slide_up_down"> -->
            </div>
        </div>
    </section>
    <!-- ====== end inner-header style-5 ====== -->

    <!--Contents-->
    <main class="about-page style-2">

        <!-- ====== start services ====== -->
        <section class="services style-9 bg-gray2">
            <div class="services-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-card wow fadeInUp">
                                <div class="img-icon">
                                    <img src="assets/img/icons/serv_icons/30.png" alt="">
                                </div>
                                <h3> Building <br> Honest Guidance </h3>
                                <p> Includes industry-standard cPanel to install apps. </p>
                                <a href="#" class="icon"> <i class="far fa-long-arrow-right"></i> </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                                <div class="img-icon">
                                    <img src="assets/img/icons/serv_icons/31.png" alt="">
                                </div>
                                <h3> 1-Click <br> Installations </h3>
                                <p> Includes industry-standard cPanel to install apps. </p>
                                <a href="#" class="icon"> <i class="far fa-long-arrow-right"></i> </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-card wow fadeInUp" data-wow-delay="0.4s">
                                <div class="img-icon">
                                    <img src="assets/img/icons/serv_icons/32.png" alt="">
                                </div>
                                <h3> 24/7 <br> Network Security </h3>
                                <p> Includes industry-standard cPanel to install apps. </p>
                                <a href="#" class="icon"> <i class="far fa-long-arrow-right"></i> </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-card wow fadeInUp" data-wow-delay="0.6s">
                                <div class="img-icon">
                                    <img src="assets/img/icons/serv_icons/33.png" alt="">
                                </div>
                                <h3> Global <br> Data Centers </h3>
                                <p> Includes industry-standard cPanel to install apps. </p>
                                <a href="#" class="icon"> <i class="far fa-long-arrow-right"></i> </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="con-info wow fadeInDown">
                    <h5> Need help? Call our support team at <strong> 011-56555665 </strong> </h5>
                </div>
            </div>
        </section>
        <!-- ====== end services ====== -->

        <!-- ====== start pricing  ====== -->
        <section class="pricing style-9 section-padding bg-gray2" id="pricing">
            <div class="container">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <h6> best plans </h6>
                    <h2> Hosting Plans Include </h2>
                    <p> Free to focus on growing your business, let us handle your site </p>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="pricing-card wow fadeInUp">
                                <div class="card-head">
                                    <h5> Starter </h5>
                                    <p> Best price for a basic site </p>
                                </div>
                                <div class="pricing-cont">
                                    <h2 class="price"> $49.00 <small> /mo </small> </h2>
                                    <p class="hightLight"> With a 3 Year term (40% savings) </p>
                                    <p class="color-999"> You pay $49.00/mo today renews june 2024 for $59.00/mo </p>
                                    <a href="#" class="butn border-2 border-darkBlue2 border rounded-3 color-darkBlue2 fw-bold mt-30 w-100 mb-20">
                                        <span> Purchase Plan </span>
                                    </a>
                                    <ul>
                                        <li> <p> <strong class="color-darkBlue2"> 01 </strong> Website Design </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> 50 GB </strong> Storage </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> Unlimited </strong> Bandwidth </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> 100 </strong> FTP Users </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="pricing-card mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="card-head">
                                    <h5> Economy </h5>
                                    <p> Best price for a basic site </p>
                                </div>
                                <div class="pricing-cont">
                                    <h2 class="price"> $59.00 <small> /mo </small> </h2>
                                    <p class="hightLight"> With a 3 Year term (45% savings) </p>
                                    <p class="color-999"> You pay $49.00/mo today renews june 2024 for $59.00/mo </p>
                                    <a href="#" class="butn border-2 border-darkBlue2 border rounded-3 color-darkBlue2 fw-bold mt-30 w-100 mb-20">
                                        <span> Purchase Plan </span>
                                    </a>
                                    <ul>
                                        <li> <p> <strong class="color-darkBlue2"> 01 </strong> Website Design </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> 50 GB </strong> Storage </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> Unlimited </strong> Bandwidth </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> 100 </strong> FTP Users </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="pricing-card mt-4 mt-lg-0 wow fadeInUp" data-wow-delay="0.4s">
                                <div class="card-head">
                                    <h5> Deluxe </h5>
                                    <p> Best price for a basic site </p>
                                </div>
                                <div class="pricing-cont">
                                    <h2 class="price"> $199.00 <small> /mo </small> </h2>
                                    <p class="hightLight"> With a 3 Year term (40% savings) </p>
                                    <p class="color-999"> You pay $49.00/mo today renews june 2024 for $59.00/mo </p>
                                    <a href="#" class="butn border-2 border-darkBlue2 border rounded-3 color-darkBlue2 fw-bold mt-30 w-100 mb-20">
                                        <span> Purchase Plan </span>
                                    </a>
                                    <ul>
                                        <li> <p> <strong class="color-darkBlue2"> 01 </strong> Website Design </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> 50 GB </strong> Storage </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> Unlimited </strong> Bandwidth </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                        <li> <p> <strong class="color-darkBlue2"> 100 </strong> FTP Users </p> <span class="icon"> <i class="fal fa-check"></i> </span> </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h5 class="offer-text wow fadeInDown"> In addition to Windows Web Hosting plans, we offer <a href="#"> Linux Plans </a> </h5>
                </div>
            </div>
        </section>
        <!-- ====== end pricing  ====== -->

        <!-- ====== start chat-banner ====== -->
        <section class="chat-banner style-9">
            <div class="container">
                <div class="content text-center wow zoomIn">
                    <div class="section-head text-center style-9">
                        <h6 class="text-white"> sync by app </h6>
                        <h2 class="text-white"> Plan Your Success with <br> Intra Logyc </h2>
                        <div class="btns mt-40">
                            <a href="Contact" class="butn bg-darkBlue2 border-darkBlue2 border-2 border  text-white rounded-3">
                                <span> Get In Touch </span>
                            </a>
                            <a href="Services" class="butn text-white border-2 border-white border rounded-3 ms-3">
                                <span> Learn More </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <img src="assets/img/chat_back9_icons.png" alt="image" class="img_back slide_up_down">
        </section>
        <!-- ====== end chat-banner ====== -->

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
        $('.upload_input').on('change', function(event) {
            var files = event.target.files;
            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                $("#upload_text").html(file.name).css("color" , "#fff")
                // $("<div class='file__value'><div class='file__value--text'>" + file.name + "</div><div class='file__value--remove' data-id='" + file.name + "' ></div></div>").insertAfter('#upload_text');
            }
        });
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