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
    <title>NAC</title>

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
                url('assets/img/nac/01.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3">Network Access Control <span class="color-orange1">(NAC)</span> </h2>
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
                            <img src="assets/img/nac/img-1.png" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> NAC </h6>
                                <h2 class="wow fadeInUp"> Network Access Control</h2>
                            </div>
                            <p class="color-666 wow fadeInUp txt-justify"><b>Network Access Control (NAC)</b> is a security solution that helps organizations control and manage access to their networks. It is designed to ensure that only authorized and compliant devices and users can connect to a network, thereby enhancing overall network security. NAC solutions typically include a combination of hardware and software components to enforce security policies and monitor compliance. </p>

                            <br>

                            <p class="color-666 wow fadeInUp txt-justify">Intra Logyc offers an open-source NAC system that provides a range of features to help organizations secure their networks. Our NAC system is designed to provide a comprehensive solution for securing network infrastructures. It enables administrators to manage and control network access based on policies and user profiles.</p>

                           
                            
                            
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
                            <div class="section-head style-9 mb-50">
                                <p class="color-blue7 mb-10">Overview </p>
                                <h2 class="wow fadeInUp"> Network Access Control (NAC)</h2>
                                <p class="color-666 lead wow fadeInUp" style="max-width: 800px;">
                                    Securing the perimeter and beyond. Intra Logyc provides a robust NAC framework to ensure only compliant, authorized users and devices access your infrastructure.
                                </p>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="p-4 border-0 rounded-4 shadow-sm h-100 bg-light wow fadeInLeft">
                                        <h5 class="mb-3 fw-bold color-000">What is NAC?</h5>
                                        <p class="color-666 mb-0" style="text-align: justify; line-height: 1.8;">
                                            NAC is a security solution designed to manage network access by enforcing strict security policies. It validates the integrity of devices and the identity of users before granting connectivity, significantly reducing the attack surface.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-4 border-0 rounded-4 shadow-sm h-100 bg-light wow fadeInRight">
                                        <h5 class="mb-3 fw-bold color-000">The Open-Source Advantage</h5>
                                        <p class="color-666 mb-0" style="text-align: justify; line-height: 1.8;">
                                            Intra Logyc offers an open-source NAC system that provides enterprise-grade control without vendor lock-in. Administrators gain full visibility to manage access based on dynamic user profiles and real-time compliance checks.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-50 text-center">
                                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                                    <i class="fas fa-user-shield color-blue7 mb-3" style="font-size: 2rem;"></i>
                                    <h6 class="fw-bold">User Authentication</h6>
                                    <p class="small color-666">Verifying identity before access.</p>
                                </div>
                                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.2s">
                                    <i class="fas fa-laptop-medical color-blue7 mb-3" style="font-size: 2rem;"></i>
                                    <h6 class="fw-bold">Endpoint Compliance</h6>
                                    <p class="small color-666">Checking device health & security.</p>
                                </div>
                                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
                                    <i class="fas fa-vial color-blue7 mb-3" style="font-size: 2rem;"></i>
                                    <h6 class="fw-bold">Policy Enforcement</h6>
                                    <p class="small color-666">Automated security rules.</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start features ====== -->
        <!-- <section class="services section-padding style-1">
            <div class="container">
                <div class="row">
                    <div class="col offset-lg-1">
                        <div class="section-head style-9 mb-40">
                            <h6 class="wow fadeInUp"> features </h6>
                            <h2 class="wow fadeInUp"> Main Features</h2>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0">
                                <h5 class="vcs-font">
                                    Registration and Remediation
                                    <span class="num">01</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-1.png" alt="" style="width: 30% !important;">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    It allows for automatic registration of devices to the network, and if any anomalies are detected, the devices are redirected to a remediation page.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                    Device Profiling 
                                    <span class="num">02</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-2.png" alt="" style="width: 30% !important;">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    NAC can identify and categorize devices connected to the network, such as smartphones, tablets, laptops, gaming consoles, etc.
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                    Guest Access Management
                                    <span class="num">03</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-3.png" alt="" style="width: 30% !important;">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    Provides a secure and customizable guest access workflow. This might include scenarios like a guest signing up for temporary network access and then receiving an email or SMS with login credentials.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" data-wow-delay="0">
                                <h5 class="vcs-font">
                                    802.1X Support
                                    <span class="num">04</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-4.png" alt="" style="width: 30% !important;">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    NAC provides robust support for 802.1X, a standard for network access control. It can integrate with a variety of 802.1X compatible devices.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                    Role-Based Access Control (RBAC) 
                                    <span class="num">05</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-5.png" alt="">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    Assigns network access based on user roles, ensuring users only access resources they are authorized for.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                Integration with other Systems
                                    <span class="num">06</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-6.png" alt="">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    NAC can be integrated with a variety of external systems like firewalls, intrusion detection/prevention systems, and SIEM solutions.
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                BYOD (Bring Your Own Device) Support
                                    <span class="num">07</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-7.png" alt="">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    Allows for the secure onboarding of personal devices onto corporate or campus networks.
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                    Violation Management
                                    <span class="num">08</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-8.png" alt="">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    If a device violates any policy, NAC can take actions like blocking the device, sending notifications, or quarantine the device.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-lg-3-mb offset-lg-3">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                    Reporting and Auditing
                                    <span class="num">09</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-9.png" alt="" style="width: 20% !important;">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    Provides detailed reports on network usage, violations, and other relevant metrics. This is particularly valuable for compliance and auditing purposes.
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-lg-3-mb">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                High Availability
                                    <span class="num">10</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/nac/icon-10.png" alt="" style="width: 25% !important;">
                                </div>
                                <div class="info">
                                    <div class="text txt-justify">
                                    NAC supports clustering, ensuring network security is not compromised even if one node is failed.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <img src="assets/img/services/ser_shap_l.png" alt="" class="ser_shap_l">
            <img src="assets/img/services/ser_shap_r.png" alt="" class="ser_shap_r">
        </section> -->
        <section class="services section-padding style-1 bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="section-head text-center style-9 mb-60">
                            <p class="color-blue7 mb-10">Features</p>
                            <h2 class="wow fadeInUp">Network Access Control Capabilities</h2>
                        </div>
                    </div>
                </div>

                <div class="content">
                    <ul class="nav nav-pills justify-content-center mb-50 wow fadeInUp" id="nacTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="access-tab" data-bs-toggle="pill" data-bs-target="#access" type="button" role="tab">Access & Onboarding</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="security-tab" data-bs-toggle="pill" data-bs-target="#security" type="button" role="tab">Security & Compliance</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="integration-tab" data-bs-toggle="pill" data-bs-target="#integration" type="button" role="tab">Integration & BYOD</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="admin-tab" data-bs-toggle="pill" data-bs-target="#admin" type="button" role="tab">Admin & Reliability</button>
                        </li>
                    </ul>

                    <div class="tab-content wow fadeInUp" id="nacTabContent">
                        
                        <div class="tab-pane fade show active" id="access" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">01</span>
                                        <h5 class="fw-bold mb-3">Registration & Remediation</h5>
                                        <p class="small color-666">Automatic device registration with intelligent redirection to remediation pages upon anomaly detection.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">02</span>
                                        <h5 class="fw-bold mb-3">Device Profiling</h5>
                                        <p class="small color-666">Instant identification and categorization of smartphones, laptops, and IoT devices across the network.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">03</span>
                                        <h5 class="fw-bold mb-3">Guest Access Management</h5>
                                        <p class="small color-666">Secure workflows for temporary users with automated credential delivery via Email or SMS.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="security" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">04</span>
                                        <h5 class="fw-bold mb-3">802.1X Support</h5>
                                        <p class="small color-666">Standard-based authentication integration for a wide variety of compatible network infrastructure.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">05</span>
                                        <h5 class="fw-bold mb-3">Role-Based Access (RBAC)</h5>
                                        <p class="small color-666">Precise network permissions assigned based on user identity and corporate roles.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">08</span>
                                        <h5 class="fw-bold mb-3">Violation Management</h5>
                                        <p class="small color-666">Automated policy enforcement including device blocking, notifications, or immediate quarantine.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="integration" role="tabpanel">
                            <div class="row g-4 justify-content-center">
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">06</span>
                                        <h5 class="fw-bold mb-3">System Integration</h5>
                                        <p class="small color-666">Seamless connectivity with Firewalls, IDS/IPS, and SIEM solutions for unified security.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">07</span>
                                        <h5 class="fw-bold mb-3">BYOD Support</h5>
                                        <p class="small color-666">Secure, self-service onboarding for personal devices onto corporate and campus networks.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="admin" role="tabpanel">
                            <div class="row g-4 justify-content-center">
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">09</span>
                                        <h5 class="fw-bold mb-3">Reporting & Auditing</h5>
                                        <p class="small color-666">Comprehensive metrics and usage logs designed for regulatory compliance and deep auditing.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="service-box p-4 bg-white shadow-sm rounded h-100">
                                        <span class="num">10</span>
                                        <h5 class="fw-bold mb-3">High Availability</h5>
                                        <p class="small color-666">Clustered node support ensuring zero downtime and continuous network security enforcement.</p>
                                    </div>
                                </div>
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