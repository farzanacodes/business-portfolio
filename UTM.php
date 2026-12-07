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
    <title>UTM</title>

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
                url('assets/img/header/header-utm.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3"> Unified Threat Management <span class="color-orange1">(UTM)</span> </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>
        <section class="about style-13 section-padding bg-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="info">
                            <div class="section-head style-9 mb-60 text-center">
                                <p class="color-blue7 mb-10"> Overview </p>
                                <h2 class="wow fadeInUp">
                                    Unified Threat Management (UTM)
                                </h2>
                            </div>

                            <div class="p-4 p-md-5 bg-light shadow-sm rounded-4 mb-50 wow fadeInUp text-center">
                                <p class="color-666 fs-6 mb-0 mx-auto" style="max-width: 850px; line-height: 1.8;">
                                    <strong>Unified Threat Management (UTM)</strong> revolutionizes network security by consolidating multiple defensive functions into a single, high-performance platform. Instead of managing fragmented components, UTM offers a streamlined approach to safeguarding your digital perimeter against evolving cyber threats.
                                </p>
                            </div>

                            <div class="row g-4 mb-50">
                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInLeft">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-shield-alt color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Integrated Security Stack</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify; line-height: 1.7;">
                                            Combine <strong>Next-Gen Firewalls, Antivirus, IDS/IPS, VPN, and Content Filtering</strong> into one cohesive system. Intra Logyc eliminates the complexity of managing disparate security tools, reducing operational overhead.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInRight">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-code-branch color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Open-Source Flexibility</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify; line-height: 1.7;">
                                            Our solution is based on a powerful open-source firewall and router distribution. It provides the flexibility of enterprise-grade security without the high licensing costs associated with proprietary hardware.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row text-center wow fadeInUp">
                                <div class="col-4 col-md-2">
                                    <i class="fas fa-fire-alt color-blue7 mb-2"></i>
                                    <p style="font-size: 11px;" class="fw-bold text-uppercase">Firewall</p>
                                </div>
                                <div class="col-4 col-md-2">
                                    <i class="fas fa-virus-slash color-blue7 mb-2"></i>
                                    <p style="font-size: 11px;" class="fw-bold text-uppercase">Antivirus</p>
                                </div>
                                <div class="col-4 col-md-2">
                                    <i class="fas fa-user-lock color-blue7 mb-2"></i>
                                    <p style="font-size: 11px;" class="fw-bold text-uppercase">VPN</p>
                                </div>
                                <div class="col-4 col-md-2">
                                    <i class="fas fa-eye color-blue7 mb-2"></i>
                                    <p style="font-size: 11px;" class="fw-bold text-uppercase">IDS / IPS</p>
                                </div>
                                <div class="col-4 col-md-2">
                                    <i class="fas fa-globe color-blue7 mb-2"></i>
                                    <p style="font-size: 11px;" class="fw-bold text-uppercase">Filtering</p>
                                </div>
                                <div class="col-4 col-md-2">
                                    <i class="fas fa-network-wired color-blue7 mb-2"></i>
                                    <p style="font-size: 11px;" class="fw-bold text-uppercase">Routing</p>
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
                            <h2> Why UTM ? </h2>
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
                                    Open-Source Technology
                                    </button>
                                  </h2>
                                  <div id="cl1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        o	Truster and preferred by many organizations
                                        <br>
                                        o	Faster response to critical security vulnerabilities

                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd2">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl2" aria-expanded="false" aria-controls="collapseTwo">
                                    Proven Success
                                    </button>
                                  </h2>
                                  <div id="cl2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        o   Widely deployed in critical business, government and educational IT infrastructure
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3" aria-expanded="false" aria-controls="collapseThree">
                                    Business Assurance
                                    </button>
                                  </h2>
                                  <div id="cl3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        o	24/7 global support options<br>
                                        o	Get prompt responses to critical issues from our technical experts who consistently fulfilled SLA expectations<br>
                                        o	Professional services and training for specialized needs

                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4" aria-expanded="false" aria-controls="collapseThree">
                                      Deployment Flexibility
                                      </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p>
                                          o	Home, remote office, headquarters and data center premises installations
                                          </p>
                                      </div>
                                    </div>
                                  </div>
                                 
                              </div>
                        </div>
                        <div class="col-lg-5">
                            <img src="assets/img/utm/02.jpg" alt="">
                            
                        </div>
                    </div>
                </div>
            </div>
            
        </section> -->
        <section class="features section-padding style-5 bg-gray5" id="features">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-8">
                        <div class="row">

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; left: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">1</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Open-Source Technology</h4>
                                        <p class="text-black">
                                            • Trusted and widely adopted by organizations worldwide<br>
                                            • Faster response to critical security vulnerabilities
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; right: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">2</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Proven Security</h4>
                                        <p class="text-black">
                                            • Widely deployed in businesses, government agencies, and educational institutions<br>
                                            • Protects networks from modern cyber threats
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; left: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">3</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Comprehensive Protection</h4>
                                        <p class="text-black">
                                            • Integrated firewall, VPN, antivirus, and intrusion prevention<br>
                                            • Centralized security management in one platform
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-30">
                                <div class="process-card" style="border: 1px solid #000; border-radius: 15px; padding: 40px 20px; position: relative; min-height: 100px; text-align: center; background: #fff;">
                                    <span style="position: absolute; right: -25px; top: 20%; font-size: 150px; font-weight: 800; color: #f5c05c66; line-height: 1; z-index: 1;">4</span>
                                    <div style="position: relative; z-index: 2;">
                                        <h4 class="mb-20">Flexible Deployment</h4>
                                        <p class="text-black">
                                            • Suitable for small businesses, enterprises, and remote offices<br>
                                            • Deployable on-premise, in the cloud, or hybrid environments
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 ps-lg-5">
                        <div class="section-head style-9 mb-40" style="padding-left: 30px;">
                            <p class="color-blue7 mb-10"> Benefits </p>
                            <h2 class="wow fadeInUp">Why Unified Threat Management?</h2>
                            <p class="wow fadeInUp" style="color: #000; line-height: 1.8;">
                                Unified Threat Management (UTM) provides an all-in-one security solution that integrates 
                                multiple security features into a single platform. It helps organizations protect their 
                                networks from cyber threats while simplifying security management, reducing costs, 
                                and improving overall network performance.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end why ====== -->

        <!-- ====== start features  ====== -->
        <!-- <section class="solutions style-10 section-padding bg-light" id="features">
            <div class="container">

                <div class="section-head style-9 mb-40">
                    <h6 class="wow fadeInUp">features</h6>
                    <h2 class="wow fadeInUp">Features of UTM</h2>
                </div>

                <div class="content">
                    <ul class="feature-list">

                        <li>
                            <img src="assets/img/utm/icons/1.png" alt="">
                            Firewall
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/2.png" alt="">
                            High Availability
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/3.png" alt="">
                            Anti Spoofing
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/4.png" alt="">
                            Proxy Server
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/5.png" alt="">
                            Traffic Shaping
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/6.png" alt="">
                            DNS Forwarding
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/7.png" alt="">
                            IDPS
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/8.png" alt="">
                            Load Balancing
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/9.png" alt="">
                            Dynamic DNS
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/10.png" alt="">
                            Country Block
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/11.png" alt="">
                            Captive Portal
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/12.png" alt="">
                            Report & Monitoring
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/13.png" alt="">
                            VPN
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/14.png" alt="">
                            DNS/DHCP
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/15.png" alt="">
                            Anti-Virus
                        </li>

                        <li>
                            <img src="assets/img/utm/icons/16.png" alt="">
                            DNSBL
                        </li>

                    </ul>
                </div>

            </div>
        </section> -->
       <section class="solutions style-10 section-padding bg-light">
            <div class="container">
                <div class="text-center section-head style-9 mb-60">
                    <p class="color-blue7 mb-10"> Our Features </p>
                    <h2 class="wow fadeInUp"> Discover the Power of UTM</h2>
                </div>

                <div class="content">
                    <div class="row g-4 justify-content-center">
                        
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" style="transition: all 0.3s ease;">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-shield-virus color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> Firewall </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-server color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> High Availability </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-user-shield color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> Anti Spoofing </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" data-wow-delay="0.3s">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-network-wired color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> Proxy Server </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-chart-area color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> Traffic Shaping </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-directions color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> DNS Forwarding </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-microchip color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> IDPS </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" data-wow-delay="0.3s">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-balance-scale color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> Load Balancing </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-globe-americas color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> Dynamic DNS </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-map-marked-alt color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> Country Block </h6>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="solution-card p-4 bg-white shadow-sm rounded-4 text-center h-100 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                    <i class="fas fa-door-open color-blue7" style="font-size: 28px;"></i>
                                </div>
                                <h6 class="fw-bold mb-0"> Captive Portal </h6>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <style>
            .solution-card:hover {
                transform: translateY(-10px);
                border-bottom: 4px solid #0052cc;
            }
        </style>
        <!-- ====== end features  ====== -->

        <!-- ====== start screenshot ====== -->
       <section class="services style-9 pt-100 pb-100">
            <div class="container">
                <div class="section-head style-9 mb-60 text-center">
                    <p class="color-blue7 mb-10">UTM Solutions</p>
                    <h2 class=" wow fadeInUp">
                        Unified Threat Management:<br>
                        <span>Protection Methods and Log Monitoring</span>
                    </h2>
                    <div class="section-line mx-auto"></div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="img-container wow zoomIn" data-wow-delay="0.4s">
                            <img src="assets/img/utm/image-3.png" 
                                alt="UTM Architecture Diagram" 
                                class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end screenshot ====== -->
        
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