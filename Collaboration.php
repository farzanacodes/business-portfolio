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
    <title>Collaboration</title>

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

    <!-- ====== start header ====== -->
    <header class="style-10">
        <div class="navs-container">
                <!-- ====== start top navbar ====== -->
                <?php include "include/top-navbar.php"; ?>
                <!-- ====== end top navbar ====== -->

                <!-- ====== start navbar ====== -->
                <?php include "include/start-navbar.php"; ?>
                <!-- ====== end navbar ====== -->

        </div>

       
    </header>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>

       
        <!-- ====== start about ====== -->
        <section class="about style-8 section-padding bg-gray2">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6">
                        <div class="img mb-4 mb-lg-0 wow fadeIn">
                            <img src="assets/img/choose_us/3d_vector1.svg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> CLB </h6>
                                <h2 class="wow fadeInUp"> Collaboration System </h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;"> CLB System is fully open source and customizable communications platform designed for communities and organization with high standards for data protection.
                            Users can set up CLB System on cloud or by hosting their own servers on-premises. </p>
                            <ul class="mt-30">
                                <li class="wow fadeInUp"> 
                                    <img src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p> Streamline Support Requests </p>
                                 </li>
                                 <li class="wow fadeInUp"> 
                                    <img src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p> Support and Maintenance </p>
                                 </li>
                            </ul>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start services ====== -->
        <section class="services style-8 section-padding">
            <div class="container">
                <div class="section-head style-9 text-center mb-80 wow fadeInUp">
                    <h6> Featu​re </h6>
                    <h2> Main Features </h2>
                </div>
            </div>
            <div class="content wow fadeInUp">
                <div class="services-slider8 pb-60">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="service-card style-8" style="height: 400px !important;">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/25.png" alt="">
                                    </div>
                                    <div class="info">
                                        <p> Create discussion channels for teams or projects to exchange ideas, share files, video call, and more. Use @mentions to identify specific users or whole channels and send automated alerts. </p>
                                        
                                    </div>
                                </div>
                                <br>
                            </div>
                            <div class="swiper-slide">
                                <div class="service-card style-8" style="height: 400px !important;">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/26.png" alt="">
                                    </div>
                                    <div class="info">
                                        <p> With RocketChat, you can be sure that all of your data and information is secure. Two-factor authentication, end-to-end data encryption, and single sign-on are among its security features (SSO). </p>
                                        
                                    </div>
                                </div>
                                <br>
                            </div>
                            <div class="swiper-slide">
                                <div class="service-card style-8" style="height: 400px !important;">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/27.png" alt="">
                                    </div>
                                    <div class="info">
                                        <p> Rocket allows you to communicate with coworkers or consumers all around the world. Real-time translation in Chat, which utilizes machine learning to automatically translate messages into over 37 languages. </p>
                                        
                                    </div>
                                </div>
                                <br>
                            </div>
                            <div class="swiper-slide">
                                <div class="service-card style-8" style="height: 400px !important;">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/25.png" alt="">
                                    </div>
                                    <div class="info">
                                        <p> Ensure that all data and conversations are saved with automated, daily backups and conversation archiving, so that essential interactions can be located quickly across all channels utilising.</p>
                                        
                                    </div>
                                </div>
                                <br>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="container">
                    <div class="btm-info pt-20 border-1 border-top brd-gray wow fadeInDown">
                        <div class="row align-items-center">
                            
                            <div class="col-lg-6 text-lg-end">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end services ====== -->

        <!-- ====== start choose-us ====== -->
        <section class="choose-us style-8 section-padding" style="padding: 50px 0 !important;">
            <div class="container">
                <div class="row gx-0 justify-content-between">
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 wow fadeInUp">
                                <h6> why choose us </h6>
                                <h2> Why Choose CLBS</h2>
                            </div>
                            <ul class="mt-30">
                                <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Streamline Support Requests </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Support and Maintenance </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">SaaS or Self -Managed Hosting </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Complete Data Privacy, Security, and Ownership </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">High Availability Infrastucture and Microservices Architecture </p>
                                 </li>
                            </ul>
                            
                        </div>
                        <div class="d-flex align-items-center mt-40 wow fadeInUp">
                                <a href="#clb" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                    <span>Get Started</span>
                                </a>
                                <div class="inf ms-4">
                                    <p class="color-999"> Support Email </p>
                                    <a href="mailto:support@intralogyc.com" class="color-000 fw-bold"> support@intralogyc.com </a>
                                </div>
                            </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="img mt-5 mt-lg-0 wow fadeIn">
                            <img src="assets/img/header/3d_vector_head8.svg" alt="">
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end choose-us ====== -->

        <!-- ====== start pricing ====== -->
        <section class="pricing style-8 bg-gray2" id="clb">
            <div class="pricing-head wow fadeInUp">
                <div class="container">
                    <div class="row align-items-center">
                       
                        
                    </div>
                </div>
            </div>
            <div class="pricing-body">
                <div class="container">
                    <div class="content">
                        <div class="row">
                            <div class="col-lg-6 pt-60 order-1 order-lg-0 wow fadeInUp">
                                <div class="pricing-card">
                                    <div class="pricing-title">
                                        <h3> Communication</h3>
                                    </div>
                                    
                                    <div class="pricing-info">
                                        <ul>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Pop-up Chat </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Notifications </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Targeted Emails</span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> In-App Messaging </span>
                                            </li>
                                            <b>Internal Use</b>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Internal Use Customization </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Lead Development </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Team Inbox </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 order-0 order-lg-0 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="popular-head">
                                    
                                </div>
                                <div class="pricing-card">
                                    <div class="pricing-title">
                                        <h3> Business Instant Messaging </h3>
                                        
                                    </div>
                                   
                                    <div class="pricing-info">
                                        <ul>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> File Shar​ing </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Video Conferencing </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Notifications </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Search </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Mobile Application </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Web Application </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Integrations </span>
                                            </li>
                                            <li>
                                                <span class="icon">
                                                    <img src="assets/img/about/icon3.svg" alt="">
                                                </span>
                                                <span> Audio </span>
                                            </li>
                                            <li>
                                           
                                        </ul>
                                    </div>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end pricing ====== -->


        
        
       

        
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