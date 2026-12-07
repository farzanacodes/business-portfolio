<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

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
    <title>Sales Team</title>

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

    <?php include 'include/database.php'; ?>

    <style>
        /* contact flag */
        .iti__selected-flag{
        border-radius: 40% 0 0 40% !important;
        }
    </style>
    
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
    <main class="about-page style-5">


        <!-- ====== start about ====== -->
        <header class="about-page-sec style-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="info">
                            <h1>We provide perfect <br> IT Solutions & Technology for any
                                <span>
                                    Startups
                                    <img src="assets/img/header/head5_line.png" alt="" class="head-line">
                                    <img src="assets/img/header/head5_pen.png" alt="" class="head-pen">
                                </span>
                            </h1>
                            <p>
                                We helps you unify your brand identity by collecting, storing and distributing <br> design
                                tokens and assets — automatically.
                            </p>
                        </div>
                    </div>
                    
                </div>
            </div>
            <img src="assets/img/header/hand_megaphone.png" alt="" class="hand-mega slide_up_down">
            <!-- <img src="assets/img/header/head6_rating.png" alt="" class="head6-rating scale_up_down"> -->
            <img src="assets/img/header/header5_linechart.png" alt="" class="head6-charts scale_up_down">
            <img src="assets/img/header/rocket.png" alt="" class="head6-rocket">
        </header>
        <!-- ====== end about ====== -->

        <!-- ====== start team ====== -->
        <section class="team section-padding style-6">
            <div class="content">
                <div class="container">
                    <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                        <h6> team </h6>
                        <h2> Sales Team </h2>
                        <p>Profressional & Friendly is our slogan. Meet our teams</p>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                                <div class="img img-cover">
                                    <img src="assets/img/team/1.jpeg" alt="">
                                    <div class="social-icons">
                                        <a href="#">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fa fa-envelope"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="info">
                                    <a class="d-block" href="#"><h6>Michael Edwards</h6></a>
                                    <small>CEO Founder</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                                <div class="img img-cover">
                                    <img src="assets/img/team/5.jpeg" alt="">
                                    <div class="social-icons">
                                        <a href="#">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fa fa-envelope"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="info">
                                    <a class="d-block" href="#"><h6>Bobby Kane</h6></a>
                                    <small>CTO</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                                <div class="img img-cover">
                                    <img src="assets/img/team/3.jpeg" alt="">
                                    <div class="social-icons">
                                        <a href="#">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fa fa-envelope"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="info">
                                    <a class="d-block" href="#"><h6>Robert Downey Jr</h6></a>
                                    <small>Project Manager</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="team-card style-6">
                                <div class="img img-cover">
                                    <img src="assets/img/team/4.jpeg" alt="">
                                    <div class="social-icons">
                                        <a href="#">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="#">
                                            <i class="fa fa-envelope"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="info">
                                    <a class="d-block" href="#"><h6>Andrew Robertson</h6></a>
                                    <small>Marketing Leader</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end team ====== -->


    </main>
    <!--End-Contents-->
    
    <!-- ====== start footer ====== -->
    <?php include "include/second-footer.php"; ?>
    <!-- ====== end footer ====== -->
</body>

</html>