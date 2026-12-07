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
    <title>Our Clients</title>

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

    <!--Contents-->
    <main class="about-page style-2">

        <!-- ====== start inner-header style-5 ====== -->
        <section class="inner-header style-5">
            <div class="container">
                <div class="content">
                    <div class="links">
                        <a href="Home"> Home </a>
                        <a href="#"> Our Clients </a>
                    </div>
                    <h2> Trusted By Clients </h2>
                    <!-- <img src="assets/img/header/head7_rock.png" alt="" class="side-img slide_up_down"> -->
                </div>
            </div>
        </section>
        <!-- ====== end inner-header style-5 ====== -->

        <!-- ====== start career form ====== -->
        <section class="clients-imgs pt-100" id="about">
            <div class="container">
                <!-- <div class="section-head text-center mb-70 style-5">
                    <h2 class="mb-20"> Trusted By <span> Clients </span> </h2>
                </div> -->
                <div class="clients-content">
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/2.png" alt="">
                    </a>
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/7.png" alt="">
                    </a>
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/11.png" alt="">
                    </a>
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/12.png" alt="">
                    </a>
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/15.png" alt="">
                    </a>
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/16.png" alt="">
                    </a>
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/18.png" alt="">
                    </a>
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/3.png" alt="">
                    </a>
                    <a href="#" class="client-logo">
                        <img src="assets/img/logos/5.png" alt="">
                    </a>
                </div>
            </div>
            <div class="about2-imgs-slider pt-100">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <a href="#" class="img img-cover">
                                <img src="assets/img/about/about2_1.png" alt="">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img img-cover">
                                <img src="assets/img/about/about2_2.png" alt="">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a href="#" class="img img-cover">
                                <img src="assets/img/about/about2_3.png" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end career form ====== -->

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