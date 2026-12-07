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
    <title>NMS</title>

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
                url('assets/img/nms/01.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3">Network Monitoring System <span class="color-orange1">(NMS)</span> </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>
       
        <!-- ====== start about ====== -->
        <!-- <section class="about style-8 section-padding">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6">
                        <div class="img mb-4 mb-lg-0 wow fadeIn">
                            <img src="assets/img/nms/01.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> NMS </h6>
                                <h2 class="wow fadeInUp">Network Monitoring System </h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;"> A <b>Network Monitoring System (NMS)</b> is a set of tools and protocols designed to monitor, manage, and optimize the performance of a computer network. This includes monitoring devices, traffic, applications, and various network components to ensure smooth and efficient operation. </p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;">Intra Logyc offers an open-source network monitoring solution that provides a comprehensive set of tools for monitoring and managing IT infrastructure, including networks, servers, applications, and services. Our solution is based on the Nagios monitoring system but offers additional features and improvements.</p>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="about style-13 section-padding bg-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="info">
                            <div class="section-head style-9 mb-50 text-center">
                                <p class="color-blue7 mb-10">Overview </p>
                                <h2 class="wow fadeInUp">
                                    Network Monitoring System (NMS)
                                </h2>
                            </div>

                            <div class="p-4 p-md-5 mb-50 border-0 rounded-4 shadow-sm bg-light wow fadeInUp">
                                <p class="color-666 fs-6 mb-0 text-center mx-auto" style="max-width: 850px; line-height: 1.8;">
                                    A <strong>Network Monitoring System (NMS)</strong> is the central nervous system of your IT infrastructure. It ensures smooth operation by monitoring devices, traffic, and applications in real-time, allowing for proactive optimization and rapid troubleshooting.
                                </p>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInLeft">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-server color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Beyond Open-Source</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify; line-height: 1.7;">
                                            Based on the robust <strong>Nagios</strong> monitoring system, Intra Logyc offers an enhanced solution that provides additional features and critical improvements for modern enterprise demands.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInRight">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-microchip color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Total Infrastructure Visibility</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify; line-height: 1.7;">
                                            Get a comprehensive set of tools to monitor <strong>networks, servers, applications, and services</strong>. Our NMS ensures every component of your IT ecosystem is performing at its peak.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-50 py-3 px-4 rounded-3 text-center wow fadeInUp" style="background: rgba(0, 123, 255, 0.03); border: 1px solid rgba(0, 123, 255, 0.1);">
                                <div class="row">
                                    <div class="col-md-4 py-2 border-end border-light">
                                        <span class="fw-bold color-blue7">●</span> Real-time Alerts
                                    </div>
                                    <div class="col-md-4 py-2 border-end border-light">
                                        <span class="fw-bold color-blue7">●</span> Traffic Analysis
                                    </div>
                                    <div class="col-md-4 py-2">
                                        <span class="fw-bold color-blue7">●</span> Performance Reports
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start why ====== -->
        <!-- <section class="faq style-10 bg-light pt-100">
            <div class="container">
                <div class="mb-70">
                    <div class="row">
                        <div class="col-lg-8 section-head style-9">
                            <h6 class="wow fadeInUp"> Why </h6>
                            <h2> Why NMS ? </h2>
                        </div>
                        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                            <a href="#features" class="btn btn-icon-circle rounded-pill fw-bold brd-gray hover-orange2">
                                <small> More Features <i class="fas fa-long-arrow-alt-right bg-blue7 text-white"></i> </small>
                            </a>
                        </div>
                       
                    </div>
                </div>
                <div class="content overflow-hidden">
                    <div class="row gx-5">
                        <div class="col-lg-7">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl1" aria-expanded="true" aria-controls="collapseOne">
                                    Monitor everything
                                    </button>
                                  </h2>
                                  <div id="cl1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        Monitor your hybrid IT infrastructure out-of-the-box with our leading library of more than 2,000 vendor-maintained monitoring plug-ins.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd2">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl2" aria-expanded="false" aria-controls="collapseTwo">
                                    Highly automated
                                    </button>
                                  </h2>
                                  <div id="cl2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        With its auto-discovery, auto-configuration via a modern REST API, and built-in agent management, NMS takes manual work off your hands.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3" aria-expanded="false" aria-controls="collapseThree">
                                    Massively scalable
                                    </button>
                                  </h2>
                                  <div id="cl3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        Monitor hundreds of thousands of hosts and millions of services across the globe, thanks to a high-performance distributed architecture.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4" aria-expanded="false" aria-controls="collapseThree">
                                      Extensible
                                      </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p>
                                          Customize or extend the open-source code of NMS. Use the Check-API to write your own monitoring plug-ins or extend existing ones.
                                          </p>
                                      </div>
                                    </div>
                                  </div>
                                 
                              </div>
                        </div>
                        <div class="col-lg-5">
                            <img src="assets/img/nms/02.jpg" alt="" style="margin-bottom: 20px !important;">
                            
                        </div>
                    </div>
                </div>
            </div>
            
        </section> -->
        <section class="faq style-10 bg-light pt-100 pb-100">
            <div class="container">
                <div class="mb-70">
                    <div class="row align-items-center">
                        <div class="col-lg-8 section-head style-9">
                            <p class="color-blue7 mb-10">Why NMS?</p>
                            <h2 class="wow fadeInUp">Enterprise Network <br>Excellence</h2>
                        </div>
                        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                            <a href="#features" class="btn-primary-custom">
                                Explore Features <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="content">
                    <div class="row gx-5 align-items-center">
                        <div class="col-lg-7">
                            <div class="accordion" id="nmsAccordion">
                                
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl1">
                                            Unified Monitoring Ecosystem
                                        </button>
                                    </h2>
                                    <div id="cl1" class="accordion-collapse collapse show" data-bs-parent="#nmsAccordion">
                                        <div class="accordion-body">
                                            Monitor your hybrid IT infrastructure out-of-the-box with our leading library of more than 2,000 vendor-maintained monitoring plug-ins. Get full visibility into every node on your network.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.1s">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl2">
                                            Zero-Touch Automation
                                        </button>
                                    </h2>
                                    <div id="cl2" class="accordion-collapse collapse" data-bs-parent="#nmsAccordion">
                                        <div class="accordion-body">
                                            With its auto-discovery, auto-configuration via a modern REST API, and built-in agent management, NMS eliminates manual overhead and reduces human error in configuration.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3">
                                            Global Scale Architecture
                                        </button>
                                    </h2>
                                    <div id="cl3" class="accordion-collapse collapse" data-bs-parent="#nmsAccordion">
                                        <div class="accordion-body">
                                            Monitor hundreds of thousands of hosts and millions of services across the globe. Our high-performance distributed architecture is built for the world's most demanding IT environments.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.3s">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4">
                                            Developer-First Extensibility
                                        </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" data-bs-parent="#nmsAccordion">
                                        <div class="accordion-body">
                                            Customize or extend the open-source code of NMS. Use the Check-API to write your own monitoring plug-ins or leverage our API to integrate with your existing ITSM workflows.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="img-wrapper wow fadeInRight">
                                <img src="assets/img/nms/02.jpg" alt="NMS Dashboard">
                                <div class="float-badge d-none d-lg-block">
                                    <i class="fas fa-check-circle me-2"></i> 99.9% Operational Visibility Guaranteed
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end why ====== -->

        <!-- ====== start features ====== -->
        <!-- <section class="testimonials section-padding style-1"  data-scroll-index="5" id="features">
            <div class="container">
                    <center>
                    <div class="section-head style-9 mb-40">
                        <h6 class="wow fadeInUp"> features </h6>
                        <h2 class="wow fadeInUp"> Key Features </h2>
                    </div>
                    </center>
                <div class="content">
                    <div class="row">
                       
                        <div class="col-lg-12">
                            <div class="info wow fadeInUp">
                                <div class="client_card mb-2" data-wow-delay="0">
                                    <div class="user_img">
                                        <img src="assets/img/nms/icon-1.png" alt="">
                                    </div>
                                    <div class="inf_content">
                                        
                                        <h6 class="nms-font">
                                        Automation:
                                        </h6>
                                        <p class="p-nms-font"><span class="text-muted">Add new components with less effort using automatic detection and configuration. NMS will recognize it and provide monitoring for all relevant components, along with their metrics and thresholds.</span></p>
                                    </div>
                                </div>
                                <div class="client_card mb-2" data-wow-delay="0.2s">
                                    <div class="user_img">
                                        <img src="assets/img/nms/icon-2.png" alt="">
                                    </div>
                                    <div class="inf_content">
                                       
                                        <h6 class="nms-font">
                                        Configuration: 
                                        </h6>
                                        <p class="p-nms-font"><span class="text-muted">Fast installation from a single integrated package, without the need to separately install and maintain databases and web servers. Available for various Linux platforms, as a Marketplace image for AWS and Azure, as a container image for Docker, and as a virtual or physical appliance. NMS’s auto-discovery detects your hosts and services for you. You can effortlessly configure your monitoring with all relevant metrics and thresholds.</span></p>
                                    </div>
                                </div>
                                <div class="client_card mb-2" data-wow-delay="0.4s">
                                    <div class="user_img">
                                        <img src="assets/img/nms/icon-3.png" alt="">
                                    </div>
                                    <div class="inf_content">
                                        
                                        <h6 class="nms-font">
                                        Plug-ins: 
                                        </h6>
                                        <p class="p-nms-font"><span class="text-muted">NMS covers not only the most important use cases in the cloud, but also most on-premises systems due to its unique plug-in collection – for powerful hybrid IT monitoring. Users can regularly update the plug-ins that keep up with the software and hardware changes. </span></p>
                                    </div>
                                </div>
                                <div class="client_card" data-wow-delay="0.4s">
                                    <div class="user_img">
                                        <img src="assets/img/nms/icon-4.png" alt="">
                                    </div>
                                    <div class="inf_content">
                                       
                                        <h6 class="nms-font">
                                        Performance:
                                        </h6>
                                        <p class="p-nms-font"><span class="text-muted">Easily monitor thousands of services with one monitoring instance, eliminating the need to maintain and synchronize multiple monitoring instances in a single data center. Scale across hundreds of sites and millions of devices. Build a world-wide distributed monitoring network, achieving a scale that is hard to find in monitoring systems.</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="features-tabs section-padding style-1" id="features" data-scroll-index="5">
            <div class="container">
                <div class="text-center mb-50">
                    <div class="section-head style-9">
                        <p class="color-blue7 mb-10">Capabilities</p>
                        <h2 class="wow fadeInUp">Key Features</h2>
                    </div>
                </div>

                <ul class="nav nav-pills mb-3 wow fadeInUp" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-automation" data-bs-toggle="pill" data-bs-target="#content-automation" type="button" role="tab">
                            <img src="assets/img/nms/icon-1.png" alt="">
                            <span>Automation</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-configuration" data-bs-toggle="pill" data-bs-target="#content-configuration" type="button" role="tab">
                            <img src="assets/img/nms/icon-2.png" alt="">
                            <span>Configuration</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-plugins" data-bs-toggle="pill" data-bs-target="#content-plugins" type="button" role="tab">
                            <img src="assets/img/nms/icon-3.png" alt="">
                            <span>Plug-ins</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-performance" data-bs-toggle="pill" data-bs-target="#content-performance" type="button" role="tab">
                            <img src="assets/img/nms/icon-4.png" alt="">
                            <span>Performance</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content wow fadeInUp" id="pills-tabContent">
                    
                    <div class="tab-pane fade show active" id="content-automation" role="tabpanel">
                        <div class="feature-content-card">
                            <div class="feature-text">
                                <h3>Automation</h3>
                                <p>Add new components with less effort using automatic detection and configuration. NMS will recognize it and provide monitoring for all relevant components, along with their metrics and thresholds.</p>
                            </div>
                            <div class="feature-image">
                                <img src="assets/img/nms/03.jpg" alt="Automation Preview">
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="content-configuration" role="tabpanel">
                        <div class="feature-content-card">
                            <div class="feature-text">
                                <h3>Configuration</h3>
                                <p>Fast installation from a single integrated package, without the need to separately install and maintain databases and web servers. Available for various Linux platforms, as a Marketplace image for AWS and Azure, as a container image for Docker, and as a virtual or physical appliance.</p>
                            </div>
                            <div class="feature-image">
                                <img src="assets/img/nms/04.jpg" alt="Configuration Preview">
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="content-plugins" role="tabpanel">
                        <div class="feature-content-card">
                            <div class="feature-text">
                                <h3>Plug-ins</h3>
                                <p>NMS covers not only the most important use cases in the cloud, but also most on-premises systems due to its unique plug-in collection – for powerful hybrid IT monitoring. Users can regularly update the plug-ins that keep up with changes.</p>
                            </div>
                            <div class="feature-image">
                                <img src="assets/img/nms/05.jpg" alt="Plug-ins Preview">
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="content-performance" role="tabpanel">
                        <div class="feature-content-card">
                            <div class="feature-text">
                                <h3>Performance</h3>
                                <p>Easily monitor thousands of services with one monitoring instance, eliminating the need to maintain multiple instances in a single data center. Scale across hundreds of sites and millions of devices. Build a world-wide distributed monitoring network.</p>
                            </div>
                            <div class="feature-image">
                                <img src="assets/img/nms/06.jpg" alt="Performance Preview">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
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