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
    <title>AAA</title>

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
                url('assets/img/aaa/07.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3">Authentication, Authorization and Accounting <span class="color-orange1">(AAA)</span> </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>
       
        <!-- ====== start about ====== -->
        <section class="about style-13 section-padding bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="info">
                            <div class="section-head style-9 mb-60 text-center">
                                <p class="color-blue7 mb-10"> Overview </p>
                                <h2 class="wow fadeInUp"> 
                                    Authentication, Authorization <br> & Accounting (AAA)
                                </h2>
                            </div>

                            <div class="text-center mb-50">
                                <p class="color-666 fs-5 wow fadeInUp mx-auto" style="max-width: 800px; line-height: 1.8;">
                                    AAA functions are integrated into a single framework to provide a comprehensive security ecosystem. Implementing strong AAA mechanisms is essential for maintaining the integrity of systems and sensitive information.
                                </p>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="p-4 bg-white shadow-sm border-bottom border-4 border-blue7 h-100 wow fadeInUp">
                                        <h5 class="fw-bold mb-3">Authentication</h5>
                                        <p class="small color-666 mb-0" style="text-align: justify;">
                                            Verifying user identity through credentials. Supports <b>EAP, PAP, and CHAP</b>, ensuring only legitimate users can enter.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-4 bg-white shadow-sm border-bottom border-4 border-blue7 h-100 wow fadeInUp" data-wow-delay="0.1s">
                                        <h5 class="fw-bold mb-3">Authorization</h5>
                                        <p class="small color-666 mb-0" style="text-align: justify;">
                                            Determining access rights. Seamlessly integrates with <b>LDAP and Active Directory</b> to govern resource permissions.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-4 bg-white shadow-sm border-bottom border-4 border-blue7 h-100 wow fadeInUp" data-wow-delay="0.2s">
                                        <h5 class="fw-bold mb-3">Accounting</h5>
                                        <p class="small color-666 mb-0" style="text-align: justify;">
                                            Tracking and auditing user activity. Essential for compliance, policy enforcement, and preventing unauthorized actions.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-50 p-4 rounded-3 text-center wow fadeInUp" style="border: 1px dashed #0052cc; background: rgba(0, 123, 255, 0.05);">
                                <p class="mb-0 color-666">
                                    Intra Logyc’s AAA solution helps organizations <strong>control access, prevent unauthorized activities,</strong> and stay compliant with global security regulations.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start  ====== -->
        <!-- <section class="services style-9">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="service-card wow fadeInUp">
                            <div class="img-icon">
                                <img src="assets/img/aaa/icon-1.png" alt="Auth Icon">
                            </div>
                            <h3>Authentication</h3>
                            <p>Verified identity management ensuring only legitimate users and devices can enter your network perimeter.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="img-icon">
                                <img src="assets/img/aaa/icon-2.png" alt="Permission Icon">
                            </div>
                            <h3>Authorization</h3>
                            <p>Granular control protocols that define specific access rights and service privileges for every authenticated entity.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.4s">
                            <div class="img-icon">
                                <img src="assets/img/aaa/icon-3.png" alt="Tracking Icon">
                            </div>
                            <h3>Accounting</h3>
                            <p>Comprehensive logging and telemetry to track session duration, data usage, and resource consumption.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- ====== end  ====== -->

        <section class="services section-padding style-1">
            <div class="container">
                <div class="row mb-60">
                    <div class="col-12 text-center">
                        <div class="section-head style-9">
                            <p class="color-blue7 mb-10">Capabilities</p>
                            <h2 class="wow fadeInUp">Key Features</h2>
                        </div>
                    </div>
                </div>

                <div class="content">
                    <div class="row g-4 mb-4">
                        <div class="col-lg-4 col-md-6">
                            <div class="service-box wow fadeInUp" data-wow-delay="0">
                                <h5 class="vcs-font">
                                    Accounting and <br> Reporting
                                    <span class="num">01</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-1.png" alt="Reporting">
                                </div>
                                <div class="info">
                                    <div class="text">Powerful accounting features, allowing administrators to track and analyze network usage and user activity.</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                    Scalability
                                    <span class="num">02</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-2.png" alt="Scalability">
                                </div>
                                <div class="info">
                                    <div class="text">Highly scalable architecture designed to handle large numbers of concurrent users and global network devices.</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                    Flexibility
                                    <span class="num">03</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-3.png" alt="Flexibility">
                                </div>
                                <div class="info">
                                    <div class="text">Supports EAP, PEAP, and MS-CHAPv2 with seamless LDAP, SQL, and Active Directory integration.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 justify-center-custom">
                        <div class="col-lg-4 col-md-6">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.6s">
                                <h5 class="vcs-font">
                                    Security
                                    <span class="num">04</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-4.png" alt="Security">
                                </div>
                                <div class="info">
                                    <div class="text">Industry-leading encryption and hashing algorithms to protect sensitive data against advanced threats.</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.8s">
                                <h5 class="vcs-font">
                                    Granular Access <br> Control
                                    <span class="num">05</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-5.png" alt="Access Control">
                                </div>
                                <div class="info">
                                    <div class="text">Fine-grained policies based on user groups, geographic location, and time-based access parameters.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq style-10">
            <div class="container">
                <div class="mb-50">
                    <div class="row">
                        <div class="col-lg-8 section-head style-9">
                           <p class="color-blue7 mb-10">Why Choose Us</p>
                            <h2 class="wow fadeInUp">Enterprise Benefits</h2>
                        </div>
                    </div>
                </div>

                <div class="content">
                    <div class="row gx-5 align-items-center">
                        <div class="col-lg-7">
                            <div class="accordion" id="benefitAccordion">
                                
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="hd1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl1" aria-expanded="true">
                                            High Availability
                                        </button>
                                    </h2>
                                    <div id="cl1" class="accordion-collapse collapse show" data-bs-parent="#benefitAccordion">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                Our architecture supports high availability configurations, utilizing redundant failover systems to ensure that authentication and access control remain operational even during hardware localized failures.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.1s">
                                    <h2 class="accordion-header" id="hd2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl2">
                                            Full Customizability
                                        </button>
                                    </h2>
                                    <div id="cl2" class="accordion-collapse collapse" data-bs-parent="#benefitAccordion">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                Built on robust open-source foundations, the system can be fully tailored and extended with custom scripts or modules to meet the unique security compliance needs of your organization.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                    <h2 class="accordion-header" id="hd3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3">
                                            Intelligent Load Balancing
                                        </button>
                                    </h2>
                                    <div id="cl3" class="accordion-collapse collapse" data-bs-parent="#benefitAccordion">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                Distribute network traffic intelligently across multiple server clusters. This ensures low-latency response times and prevents any single point of failure within your network infrastructure.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item wow fadeInUp" data-wow-delay="0.3s">
                                    <h2 class="accordion-header" id="hd4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4">
                                            Seamless Interoperability
                                        </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" data-bs-parent="#benefitAccordion">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                Broad hardware compatibility ensures the software works out-of-the-box with leading routers, managed switches, firewalls, and enterprise VPN gateways.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="img-wrapper wow fadeInRight">
                                <img src="assets/img/aaa/08.jpg" alt="System Benefits Diagram">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== start timeline  ====== -->
        <!-- <section class="timeline style-15">
            <div class="container">
                <div class="row">
                    <center>
                    <div class="col-lg-8 section-head style-9">
                        <h6 class="wow fadeInUp"> Steps  </h6>
                        <h2> Steps for Authentication Process </h2>
                    </div>
                    </center>
                </div>
                <div class="content">
                    <div class="timeline-cards">
                        <div class="row timeline-cards">
                            <div class="col-lg-2 col-sm-6">
                                <div class="timeline-card wow fadeInUp">
                                    <div class="icon">
                                        <img src="assets/img/aaa/01.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h6 class="txt-white"> Client sends an authentication request to the server.</h6>
                                    </div>
                                    <span class="year"> Step 01 </span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="timeline-card wow fadeInUp" data-wow-delay="0.2s">
                                    <div class="icon">
                                        <img src="assets/img/aaa/02.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h6 class="txt-white"> Server receives the request and forwards it to the appropriate authentication module. </h6>
                                    </div>
                                    <span class="year"> Step 02 </span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="timeline-card wow fadeInUp" data-wow-delay="0.4s">
                                    <div class="icon">
                                        <img src="assets/img/aaa/03.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h6 class="txt-white"> Authentication module verifies the user credentials and sends a response back to the server. </h6>
                                    </div>
                                    <span class="year"> Step 03 </span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="timeline-card wow fadeInUp" data-wow-delay="0.5s">
                                    <div class="icon">
                                        <img src="assets/img/aaa/04.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h6 class="txt-white"> If the user is authenticated, the server sends an authorization request to the authorization module to determine the user’s access privileges. </h6>
                                    </div>
                                    <span class="year"> Step 04 </span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="timeline-card wow fadeInUp" data-wow-delay="0.5s">
                                    <div class="icon">
                                        <img src="assets/img/aaa/05.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h6 class="txt-white"> The authorization module processes the request and sends a response back to the server. </h6>
                                    </div>
                                    <span class="year"> Step 05 </span>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="timeline-card wow fadeInUp" data-wow-delay="0.5s">
                                    <div class="icon">
                                        <img src="assets/img/aaa/06.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h6 class="txt-white"> The server either grants or denies access to the user based on the response from the authorization module.  </h6>
                                    </div>
                                    <span class="year"> Step 06 </span>
                                </div>
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar wow" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->

       <section class="timeline style-15 section-padding bg-white" id="auth-flow">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10 text-center section-head style-9">
                        <p class="color-blue7 mb-10">System Architecture</p>
                        <h2 class="wow fadeInUp">Authentication Process Flow</h2>
                    </div>
                </div>

                <div class="content mt-50">
                    <div class="flow-wrapper d-flex justify-content-between align-items-start position-relative">
                        
                        <div class="flow-line d-none d-lg-block"></div>

                        <div class="flow-box text-center wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-container mb-3 position-relative">
                                <span class="step-label">01</span>
                                <div class="icon-wrap shadow-lg">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold px-2">Client sends request to server</h6>
                        </div>

                        <div class="flow-box text-center wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-container mb-3 position-relative">
                                <span class="step-label">02</span>
                                <div class="icon-wrap shadow-lg">
                                    <i class="fas fa-server"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold px-2">Server forwards to AAA module</h6>
                        </div>

                        <div class="flow-box text-center wow fadeInUp" data-wow-delay="0.3s">
                            <div class="icon-container mb-3 position-relative">
                                <span class="step-label">03</span>
                                <div class="icon-wrap shadow-lg">
                                    <i class="fas fa-user-check"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold px-2">Module verifies credentials</h6>
                        </div>

                        <div class="flow-box text-center wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-container mb-3 position-relative">
                                <span class="step-label">04</span>
                                <div class="icon-wrap shadow-lg">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold px-2">Server checks privileges</h6>
                        </div>

                        <div class="flow-box text-center wow fadeInUp" data-wow-delay="0.5s">
                            <div class="icon-container mb-3 position-relative">
                                <span class="step-label">05</span>
                                <div class="icon-wrap shadow-lg">
                                    <i class="fas fa-key"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold px-2">Module returns permissions</h6>
                        </div>

                        <div class="flow-box text-center wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-container mb-3 position-relative">
                                <span class="step-label">06</span>
                                <div class="icon-wrap shadow-lg highlight-step">
                                    <i class="fas fa-door-open"></i>
                                </div>
                            </div>
                            <h6 class="fw-bold px-2">Access granted or denied</h6>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <style>
            /* Flow Layout Container */
            .flow-wrapper {
                padding: 40px 0;
                flex-wrap: wrap;
            }

            .flow-box {
                width: 16%; /* Based on 6 steps */
                min-width: 150px;
                z-index: 2;
            }

            /* Icon Styling */
            .icon-wrap {
                width: 80px;
                height: 80px;
                background: #fff;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto;
                font-size: 28px;
                color: #0052cc;
                border: 2px solid #f8f9fa;
                transition: all 0.3s ease;
            }

            .flow-box:hover .icon-wrap {
                background: #0052cc;
                color: #fff;
                transform: translateY(-5px);
            }

            .highlight-step {
                border-color: #0052cc;
                background: rgba(0, 123, 255, 0.05);
            }

            /* Step Labels */
            .step-label {
                position: absolute;
                top: -10px;
                right: 15%;
                background: #0052cc;
                color: #fff;
                font-size: 10px;
                padding: 2px 8px;
                border-radius: 10px;
                font-weight: bold;
            }

            /* Connector Line Logic */
            .flow-line {
                position: absolute;
                top: 80px; /* Aligned with center of icons */
                left: 5%;
                right: 5%;
                height: 2px;
                background: #e9ecef;
                z-index: 1;
            }

            .flow-line::after {
                content: '';
                position: absolute;
                left: 0;
                top: 0;
                height: 100%;
                width: 50%; /* Animated progress or static color */
                background: #0052cc;
                opacity: 0.3;
            }

            /* Typography */
            .flow-box h6 {
                font-size: 14px;
                line-height: 1.4;
                color: #333;
                margin-top: 15px;
            }

            /* Mobile Compatibility */
            @media (max-width: 991px) {
                .flow-box {
                    width: 33.33%;
                    margin-bottom: 40px;
                }
                .flow-line { display: none; }
            }
            @media (max-width: 576px) {
                .flow-box { width: 50%; }
            }
        </style>
        <!-- ====== end timeline  ====== -->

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