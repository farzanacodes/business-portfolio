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
    <title>VCS</title>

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
                url('assets/img/vcs/01.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3">Virtual Conferencing System  <span class="color-orange1">(VCS)</span> </h2>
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
                    <div class="col-lg-6">
                        <div class="img mb-4 mb-lg-0 wow fadeIn">
                            <img src="assets/img/vcs/01.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> VCS </h6>
                                <h2 class="wow fadeInUp"> Virtual Conferencing System</h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;">A <b>virtual conferencing system</b> is a technology platform that enables individuals or groups to conduct meetings, presentations, and collaborations over the internet. These systems provide a virtual space where participants can connect, communicate, and share information without being physically present in the same location. Virtual conferencing has become increasingly popular, especially with the rise of remote work and global collaboration. </p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;">Intra Logyc provide an open-source virtual conferencing system for online meeting, learning, or conferencing that provides real-time sharing of audio, video, slides, whiteboard, chat, and screen. It allows participants to attend the conferences with their webcams and invite guest speakers.</p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;">You can create your own rooms to host sessions or join others using a short and convenient link.</p>
                            
                            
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
                                    Virtual Conferencing System
                                </h2>
                            </div>

                            <div class="p-4 p-md-5 bg-white shadow-sm rounded-4 mb-50 wow fadeInUp">
                                <p class="color-666 fs-6 mb-0 text-center mx-auto" style="max-width: 850px; line-height: 1.8;">
                                    Our <strong>Virtual Conferencing System</strong> is a powerful open-source platform designed to bridge the gap between remote teams. Whether for corporate meetings, online learning, or global webinars, we provide a high-fidelity virtual space for real-time communication and seamless collaboration.
                                </p>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="h-100 p-4 border-bottom border-4 border-blue7 bg-white shadow-sm wow fadeInUp">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-video color-blue7 me-3"></i>
                                            <h6 class="fw-bold mb-0">HD Video & Audio</h6>
                                        </div>
                                        <p class="small color-666 mb-0">Crystal clear real-time sharing of audio and video for all participants.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="h-100 p-4 border-bottom border-4 border-blue7 bg-white shadow-sm wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-chalkboard color-blue7 me-3"></i>
                                            <h6 class="fw-bold mb-0">Interactive Tools</h6>
                                        </div>
                                        <p class="small color-666 mb-0">Integrated whiteboard, slide sharing, and real-time screen presentation.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="h-100 p-4 border-bottom border-4 border-blue7 bg-white shadow-sm wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-door-open color-blue7 me-3"></i>
                                            <h6 class="fw-bold mb-0">Private Rooms</h6>
                                        </div>
                                        <p class="small color-666 mb-0">Create custom rooms and host sessions with convenient invite links.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-50 py-4 px-4 rounded-4 text-center wow fadeInUp" style="border: 1px dashed #007bff; background: rgba(0, 123, 255, 0.02);">
                                <p class="color-666 mb-0">
                                    Empower your organization with a scalable conferencing solution that supports <strong>guest speakers, instant chats, and intuitive controls</strong>—accessible from any modern web browser.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start features ====== -->
        <section class="services section-padding style-1 bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="section-head style-9 mb-60 text-center">
                            <p class="color-blue7 mb-10"> Platform Capabilities </p>
                            <h2 class="wow fadeInUp"> Interactive Learning Tools</h2>
                            <p class="color-666 mt-3 wow fadeInUp" data-wow-delay="0.2s">Everything you need for a seamless and engaging virtual classroom experience.</p>
                        </div>
                    </div>
                </div>

                <div class="content">
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" style="position: relative; overflow: hidden; transition: 0.3s;">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07); z-index: 1;">01</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px; position: relative; z-index: 2;">
                                    <i class="fas fa-file-upload"></i>
                                </div>
                                <div class="info" style="position: relative; z-index: 2;">
                                    <h5 class="fw-bold mb-2 fs-6"> Documents Upload </h5>
                                    <p class="small color-666 mb-0">Upload PowerPoint, Word, PDF, and high-quality images directly.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.1s" style="position: relative; overflow: hidden;">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">02</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-chalkboard"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Whiteboard </h5>
                                <p class="small color-666 mb-0">Use the virtual whiteboard for real-time highlighting and annotations.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.2s" style="position: relative; overflow: hidden;">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">03</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-users-class"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Breakout Rooms </h5>
                                <p class="small color-666 mb-0">Encourage collaboration with private group discussion rooms.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.3s" style="position: relative; overflow: hidden;">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">04</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-video"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Video Options </h5>
                                <p class="small color-666 mb-0">Adaptive streaming with low, medium, and high-resolution options.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">05</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-comments"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Interactive Chat </h5>
                                <p class="small color-666 mb-0">Engage your classroom with public and private chat features.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.1s">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">06</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-poll"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Instant Polling </h5>
                                <p class="small color-666 mb-0">Easily test student knowledge with real-time interactive polls.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.2s">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">07</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-chalkboard-teacher"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Multi-User Board </h5>
                                <p class="small color-666 mb-0">Enable creative group thinking on a shared digital canvas.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.3s">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">08</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-sticky-note"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Shared Notes </h5>
                                <p class="small color-666 mb-0">Collaborate on minutes and key takeaways in real-time.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">09</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-desktop"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Screen Share </h5>
                                <p class="small color-666 mb-0">Intuitive screen sharing designed to keep every student focused.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.1s">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">10</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-hand-paper"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Hand Raise </h5>
                                <p class="small color-666 mb-0">Virtually raise hands for structured Q&A and feedback sessions.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.2s">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">11</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-smile-beam"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Emojis </h5>
                                <p class="small color-666 mb-0">Express engagement and sentiment through rich reaction emojis.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="service-box p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.3s">
                                <span class="num" style="position: absolute; right: 15px; top: 10px; font-size: 40px; font-weight: 800; color: rgba(0, 123, 255, 0.07);">12</span>
                                <div class="icon-vcs mb-3 text-primary" style="font-size: 30px;"><i class="fas fa-camera-home"></i></div>
                                <h5 class="fw-bold mb-2 fs-6"> Webcam Video </h5>
                                <p class="small color-666 mb-0">High-fidelity video sharing with custom background support.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <style>
            .service-box:hover {
                transform: translateY(-8px);
                background-color: #f8fbff !important;
                box-shadow: 0 10px 25px rgba(0, 123, 255, 0.1) !important;
            }
            .service-box:hover .num {
                color: rgba(0, 123, 255, 0.15) !important;
            }
        </style>
        <!-- ====== end features ====== -->
        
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