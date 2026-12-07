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
    <title>Career</title>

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
            <!-- ====== end top  ====== -->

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
                    <a href="#"> careers </a>
                </div>
                <h2> careers Page </h2>
                <!-- <img src="assets/img/header/head7_rock.png" alt="" class="side-img slide_up_down"> -->
            </div>
        </div>
    </section>
    <!-- ====== end inner-header style-5 ====== -->

    <!--Contents-->
    <main class="careers-page style-5 pt-100">

        <!-- ====== start careers-features ====== -->
        <section class="careers-features pb-70">
            <div class="container">
                <div class="content">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="careers-feat-card">
                                <div class="icon">
                                    <img src="assets/img/icons/features/14.png" alt="">
                                </div>
                                <div class="info">
                                    <h4> Innovation for all of goods tune. </h4>
                                    <p> We proud of our 5star rating with over 200 reviews. </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="careers-feat-card">
                                <div class="icon">
                                    <img src="assets/img/icons/features/15.png" alt="">
                                </div>
                                <div class="info">
                                    <h4> You can act & get power like boss. </h4>
                                    <p> We proud of our 5star rating with over 200 reviews. </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="careers-feat-card">
                                <div class="icon">
                                    <img src="assets/img/icons/features/16.png" alt="">
                                </div>
                                <div class="info">
                                    <h4> In it together with all of time. </h4>
                                    <p> We proud of our 5star rating with over 200 reviews. </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="careers-feat-card">
                                <div class="icon">
                                    <img src="assets/img/icons/features/17.png" alt="">
                                </div>
                                <div class="info">
                                    <h4> Get weekly reward in the mean time. </h4>
                                    <p> We proud of our 5star rating with over 200 reviews. </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end careers-features ====== -->

        <!-- ====== start careers-images ====== -->
        <section class="careers-images pb-100">
            <div class="section-head text-center mb-60 style-5">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <h6> people</h6>
                    <h2> We're Looking For Talented People </h2>
                    <p>More than 15,000 companies trust and choose Intra Logyc</p>
                </div>
                
                <button class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                    <span>See All Positions</span>
                </button>
            </div>
            <div class="imgs-content">
                <div class="imgs-content-slider mb-5">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/1.png" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/2.png" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/3.png" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/4.png" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/5.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="imgs-content-slider" dir="rtl">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/6.png" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/7.png" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/8.png" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/2.png" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="img img-cover radius-5 overflow-hidden">
                                    <img src="assets/img/careers/4.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== start careers-images ====== -->

        <!-- ====== start careers positions ====== -->
        <section class="careers-positions pb-100">
            <div class="container">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <h6> positions</h6>
                    <h2> Opening Positions </h2>
                    <p>More than 15,000 companies trust and choose Intra Logyc</p>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <a href="#" class="position-card mb-4">
                            <h5> Product Designer </h5>
                            <p> We’re looking for a mid-level product designer to join our team </p>
                            <div class="time">
                                <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>
                                <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#" class="position-card mb-4">
                            <h5> Wesite Developer </h5>
                            <p> We’re looking for a Senior Website Developer to join our team </p>
                            <div class="time">
                                <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>
                                <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>
                            </div>
                            <span class="trend-mark"> <i class="fas fa-bolt"></i> </span>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#" class="position-card mb-4">
                            <h5> Game Developer </h5>
                            <p> We’re looking for a rockstar Pro Game Developer to join our team </p>
                            <div class="time">
                                <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>
                                <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#" class="position-card mb-4 mb-lg-0">
                            <h5> UI & UX Designer </h5>
                            <p> We’re looking for a Super Kicks Junior UI & UX Designer to join our team </p>
                            <div class="time">
                                <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>
                                <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#" class="position-card mb-4 mb-lg-0">
                            <h5> Content Writer </h5>
                            <p> We’re looking for a mid-level Content Writer to join our team </p>
                            <div class="time">
                                <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>
                                <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#" class="position-card">
                            <h5> iOs App Developer </h5>
                            <p> We’re looking for a mid-level Android & iOs App Developer to join </p>
                            <div class="time">
                                <span class="me-4"> <i class="fal fa-clock me-1 color-main"></i> Full-time </span>
                                <span> <i class="fal fa-dollar-sign me-1 color-main"></i> 10k - $20k </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end careers positions ====== -->

        <!-- ====== start career form ====== -->
        <section class="career-form section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-numbers">
                            <h2 class="text-white"> Looking For Oppertunity </h2>
                            <p> More than 15,000 companies trust and choose Intra Logyc </p>
                            <div class="career-numbers mt-50">
                                <div class="row gx-5">
                                    <div class="col-5">
                                        <div class="mum-card">
                                            <h3 class="text-white"> <span class="counter"> 5000 </span> </h3>
                                            <small> Project Completed </small>
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <div class="mum-card">
                                            <h3 class="text-white"> <span class="counter"> 1 </span> M+ </h3>
                                            <small> Happy Users </small>
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <div class="mum-card">
                                            <h3 class="text-white"> <span class="counter"> 100 </span> </h3>
                                            <small> Team Members </small>
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <div class="mum-card">
                                            <h3 class="text-white"> <span class="counter"> 10 </span> </h3>
                                            <small> Offline Basement </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <form action="contact" class="form">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group mb-4">
                                        <input type="text" class="form-control" placeholder="Full Name">
                                        <span class="icon"> <i class="fas fa-user"></i> </span>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-4">
                                        <input type="text" class="form-control" placeholder="Email Adress">
                                        <span class="icon"> <i class="fas fa-envelope"></i> </span>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-4">
                                        <input type="text" class="form-control" placeholder="Phone Number">
                                        <span class="icon"> <i class="fas fa-phone"></i> </span>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-4 upload-card">
                                        <div class="form-control">
                                            <span id="upload_text"> <i class="fas fa-cloud"></i> Upload CV</span>
                                            <input type="file" class="upload_input">
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group mb-4">
                                        <textarea rows="7" class="form-control" placeholder="Cover letter"></textarea>
                                        <span class="icon"> <i class="fas fa-pen"></i> </span>
                                    </div>
                                </div>
                            </div>
                            <button class="btn bg-white sm-butn mt-4 rounded-3">
                                <span class="text-dark"> Make Request <i class="fal fa-long-arrow-right ms-2 color-blue5"></i> </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <img src="assets/img/careers/map.png" alt="" class="map_img">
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