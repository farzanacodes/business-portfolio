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
    <title>SIEM</title>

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
                url('assets/img/siem/01.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3"> Security Incident and Event Management <span class="color-orange1">(SIEM)</span> </h2>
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
                            <img src="assets/img/siem/01.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> SIEM </h6>
                                <h2 class="wow fadeInUp"> Security Incident and Event Management  </h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;"> <b>Security Incident and Event Management (SIEM)</b> is a comprehensive approach to manage an organization's information security. It involves the collection, analysis, and interpretation of security events and incidents within a real-time or near-real-time framework. </p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;">Intra Logyc offers an open-source Security Information and Event Management (SIEM) platform that provides log analysis, intrusion detection, vulnerability detection, and other security monitoring and response capabilities. Our solution will help organizations to collect, analyze, and respond to security events and incidents in real-time.</p>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="about style-13 section-padding bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="info">
                            <div class="section-head style-9 mb-60 text-center">
                                <p class="color-blue7 mb-10"> Overview </p>
                                <h2 class="wow fadeInUp">
                                    Security Incident & <br> Event Management (SIEM)
                                </h2>
                            </div>

                            <div class="p-4 p-md-5 bg-white shadow-sm rounded-4 mb-50 wow fadeInUp">
                                <div class="row align-items-center">
                                    <div class="col-lg-12">
                                        <p class="color-666 fs-6 mb-0 text-center mx-auto" style="max-width: 850px; line-height: 1.8;">
                                            <strong>SIEM</strong> provides a unified lens into your organization's security posture. By collecting, analyzing, and interpreting security events in real-time, it allows for immediate detection and response to potential threats before they escalate.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="h-100 p-4 bg-white border-bottom border-4 border-blue7 shadow-sm text-center wow fadeInUp">
                                        <i class="fas fa-file-alt color-blue7 mb-3" style="font-size: 24px;"></i>
                                        <h6 class="fw-bold mb-2">Log Analysis</h6>
                                        <p class="small color-666 mb-0">Centralized collection and analysis of data.</p>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <div class="h-100 p-4 bg-white border-bottom border-4 border-blue7 shadow-sm text-center wow fadeInUp" data-wow-delay="0.1s">
                                        <i class="fas fa-user-secret color-blue7 mb-3" style="font-size: 24px;"></i>
                                        <h6 class="fw-bold mb-2">Intrusion Detection</h6>
                                        <p class="small color-666 mb-0">Identifying unauthorized access attempts.</p>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <div class="h-100 p-4 bg-white border-bottom border-4 border-blue7 shadow-sm text-center wow fadeInUp" data-wow-delay="0.2s">
                                        <i class="fas fa-search-plus color-blue7 mb-3" style="font-size: 24px;"></i>
                                        <h6 class="fw-bold mb-2">Vulnerability Detection</h6>
                                        <p class="small color-666 mb-0">Proactive scanning for security gaps.</p>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-3">
                                    <div class="h-100 p-4 bg-white border-bottom border-4 border-blue7 shadow-sm text-center wow fadeInUp" data-wow-delay="0.3s">
                                        <i class="fas fa-bolt color-blue7 mb-3" style="font-size: 24px;"></i>
                                        <h6 class="fw-bold mb-2">Real-time Response</h6>
                                        <p class="small color-666 mb-0">Rapid mitigation of security incidents.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-50 p-4 border-start border-4 border-blue7 bg-white wow fadeInUp">
                                <p class="color-666 mb-0" style="text-align: justify; line-height: 1.8;">
                                    <strong>The Intra Logyc Advantage:</strong> Our open-source SIEM platform is designed for deep visibility. We integrate advanced security monitoring and response capabilities into a single framework, helping your organization stay resilient against the ever-evolving cyber threat landscape.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start SIEM Capabilities ====== -->
        <section class="choose-us style-9 section-padding bg-light" id="capabilities">

            <div class="container">
                <div class="section-head text-center style-9 mb-60 wow fadeInUp">
                    <p class="color-blue7 mb-10">Intelligence & Insight</p>
                    <h2>SIEM Capabilities</h2>
                </div>

                <div class="content text-center">
                    <ul class="nav nav-pills mb-3 wow fadeInUp" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="choose1-tab" data-bs-toggle="pill" data-bs-target="#choose1" type="button" role="tab">
                                <img src="assets/img/siem/1.png" alt=""> Log Analysis
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="choose2-tab" data-bs-toggle="pill" data-bs-target="#choose2" type="button" role="tab">
                                <img src="assets/img/siem/2.png" alt=""> Vulnerability
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="choose3-tab" data-bs-toggle="pill" data-bs-target="#choose3" type="button" role="tab">
                                <img src="assets/img/siem/3.png" alt=""> SCA Assessment
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="choose4-tab" data-bs-toggle="pill" data-bs-target="#choose4" type="button" role="tab">
                                <img src="assets/img/siem/4.png" alt=""> Compliance
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-2 wow fadeInUp" id="pills-tabContent">
                        
                        <div class="tab-pane fade show active" id="choose1" role="tabpanel">
                            <div class="feat-content text-start">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/siem/02.jpg" alt="Log Analysis" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/choose_us/icon3.png" alt="">
                                            </div>
                                            <h2>Security Log Analysis</h2>
                                            <p>Protect your infrastructure and meet regulatory compliance by monitoring and auditing endpoint activity. SIEM aggregates, stores, and analyzes security event data to identify anomalies or indicators of compromise. The platform adds contextual information to alerts to expedite investigations and reduce average response time.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="choose2" role="tabpanel">
                            <div class="feat-content text-start">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/siem/03.jpg" alt="Vulnerability Detection" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_2.png" alt="">
                                            </div>
                                            <h2>Vulnerability Detection</h2>
                                            <p>Detect vulnerabilities on monitored endpoints where you deploy the agent. SIEM prioritizes identified vulnerabilities to speed up your decision-making and remediation process. This capability ensures you meet regulatory compliance requirements while significantly reducing your organization's attack surface.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="choose3" role="tabpanel">
                            <div class="feat-content text-start">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/siem/04.jpg" alt="Vulnerability Detection" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_1.png" alt="">
                                            </div>
                                            <h2>Security Configuration Assessment (SCA)</h2>
                                            <p>Leverage the SIEM SCA capability to identify misconfigurations and security flaws in your infrastructure. SIEM scans your systems against the Center for Internet Security (CIS) benchmark to allow you to identify and remediate vulnerabilities, misconfigurations, or deviations from best practices and security standards.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="choose4" role="tabpanel">
                            <div class="feat-content text-start">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/siem/05.jpg" alt="Vulnerability Detection" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/prt1.png" alt="">
                                            </div>
                                            <h2>Regulatory Compliance</h2>
                                            <p>Simplify the process of meeting regulatory compliance requirements. SIEM helps you track and demonstrate compliance with various regulatory frameworks such as PCI DSS, NIST 800-53, GDPR, TSC SOC2, and HIPAA.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        </div>
                </div>
            </div>
        </section>
        <!-- ====== end SIEM Capabilities ====== -->

        <!-- ====== start features ====== -->
        <section class="services style-9 bg-light overflow-hidden section-padding">
            <div class="container">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <p class="color-blue7 mb-10">Enterprise Core</p>
                    <h2 class="wow fadeInUp">SIEM Features</h2>
                </div>

                <div class="row g-5 align-items-stretch">
                    <div class="col-lg-6">
                        <div class="service-card h-100 p-5 bg-white shadow-sm rounded-4 border-bottom border-3 wow fadeInLeft">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-circle me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.1); border-radius: 50%; color: #007bff; font-size: 28px;">
                                    <i class="fas fa-bell-exclamation"></i>
                                </div>
                                <h3 class="fw-bold m-0 fs-4">Alerting & <br>Notification</h3>
                            </div>
                            <p class="color-666 lh-lg mb-4">
                                Receive real-time alerts and notifications when security incidents occur. SIEM correlates events from multiple sources, integrates threat intelligence feeds, and provides customizable dashboards and reports.
                            </p>
                            <ul class="list-unstyled">
                                <li class="mb-2 small"><i class="fas fa-check-circle text-primary me-2"></i> Real-time event correlation</li>
                                <li class="mb-2 small"><i class="fas fa-check-circle text-primary me-2"></i> Automated incident workflows</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="service-card h-100 p-5 bg-white shadow-sm rounded-4 border-bottom border-3 wow fadeInRight" data-wow-delay="0.2s">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-circle me-4 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.1); border-radius: 50%; color: #007bff; font-size: 28px;">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                <h3 class="fw-bold m-0 fs-4">Event Intelligence <br>Reporting</h3>
                            </div>
                            <p class="color-666 lh-lg mb-4">
                                Generate insightful reports that provide high-level analysis of security events. SIEM allows you to transform raw logs into actionable information that meets your unique organizational needs.
                            </p>
                            <ul class="list-unstyled">
                                <li class="mb-2 small"><i class="fas fa-check-circle text-primary me-2"></i> Compliance-ready reporting</li>
                                <li class="mb-2 small"><i class="fas fa-check-circle text-primary me-2"></i> Long-term security strategy optimization</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center mt-60">
                    <div class="col-lg-10">
                        <div class="siem-footer-note p-4 rounded-4 text-center wow fadeInUp" style="background: linear-gradient(90deg, rgba(0,123,255,0.05) 0%, rgba(0,123,255,0.02) 100%); border-left: 5px solid #0052cc;">
                            <h6 class="mb-0 lh-base">
                                In essence, <b class="color-blue7">SIEM</b> plays a crucial role in enhancing the security posture of organizations by providing real-time visibility, threat detection, and incident response capabilities.
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .service-card {
                transition: all 0.3s ease;
            }
            .service-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 30px rgba(0, 123, 255, 0.1) !important;
            }
            .icon-circle i {
                transition: transform 0.3s ease;
            }
            .service-card:hover .icon-circle i {
                transform: scale(1.2) rotate(10deg);
            }
            .mt-60 { margin-top: 60px; }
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