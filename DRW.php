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
    <meta name="keywords" content="HTML5 Template Iteck Multi-Purpose themeforest" />
    <meta name="description" content="Iteck - Multi-Purpose HTML5 Template" />
    <meta name="author" content="" />

    <!-- Title  -->
    <title>DRW</title>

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
                url('assets/img/drw/drw-01.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3">Digital Remote Workspace <span class="color-orange1">(DRW)</span> </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main class="about-page style-2">

        <!-- ====== start about ====== -->
        <!-- <section class="about style-8 section-padding">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6">
                        <div class="img mb-4 mb-lg-0 wow fadeIn">
                            <img src="assets/img/drw/img-1.png" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> DRW </h6>
                                <h2 class="wow fadeInUp">Digital Remote Workspace</h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;"> A <b>digital remote workspace</b> is a virtual environment that allows individuals to work from anywhere using digital tools and technologies. </p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;">Intra Logyc provides a remote desktop and application delivery solution that enables organizations to set up and manage remote workspaces. This application will allow you to securely web-enable your business applications for your clients to access them remotely via any browser or our Seamless Remote App. It also provides online access to a shared desktop containing the tools and documents your teams need to collaborate remotely, on any device and browser.</p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;"> We offer a reliable and scalable way to web-enable your Windows Applications hosted on premise or in the cloud. We empower users with instant, intuitive and seamless access to Windows-based applications and desktops, from any browser on any device, including PCs, Macs, smartphones, and tablets. </p> 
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
                                    Digital Remote Workspace
                                </h2>
                            </div>

                            <div class="p-4 p-md-5 bg-white shadow-sm rounded-4 mb-50 wow fadeInUp text-center">
                                <p class="color-666 fs-5 mb-0 mx-auto" style="max-width: 850px; line-height: 1.8;">
                                    A <strong>digital remote workspace</strong> is more than just a virtual environment—it is a gateway to productivity from anywhere. Intra Logyc empowers your workforce with secure, web-enabled access to business applications via any browser or our Seamless Remote App.
                                </p>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInLeft">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-desktop color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Unified Delivery</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify; line-height: 1.7;">
                                            We provide a reliable and scalable way to web-enable your Windows Applications, whether hosted on-premise or in the cloud. Teams get instant access to a shared desktop containing all necessary tools and documents.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInRight">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-mobile-alt color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Universal Access</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify; line-height: 1.7;">
                                            Our solution is device-agnostic. Empower your users with intuitive access from any device—including <strong>PCs, Macs, smartphones, and tablets</strong>—ensuring seamless collaboration across any browser.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-60 text-center wow fadeInUp">
                                <div class="col-4 col-md-2 offset-md-3">
                                    <i class="fas fa-cloud color-blue7 mb-2" style="font-size: 1.5rem;"></i>
                                    <p class="small fw-bold">Cloud Ready</p>
                                </div>
                                <div class="col-4 col-md-2">
                                    <i class="fas fa-lock color-blue7 mb-2" style="font-size: 1.5rem;"></i>
                                    <p class="small fw-bold">Secure SSL</p>
                                </div>
                                <div class="col-4 col-md-2">
                                    <i class="fas fa-sync color-blue7 mb-2" style="font-size: 1.5rem;"></i>
                                    <p class="small fw-bold">Real-time</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start features ====== -->
        <!-- <section class="services style-7 pt-100">
            <div class="container">
                
                <div class="services-content pb-100">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-item-style7">
                                <div class="img">
                                    <img src="assets/img/icons/serv_icons/21.png" alt="">
                                    <span class="icon">
                                        <i class="fas fa-globe"></i>
                                    </span>
                                </div>
                                <div class="info">
                                    <h6> Simple </h6>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-item-style7">
                                <div class="img">
                                    <img src="assets/img/icons/serv_icons/22.png" alt="">
                                    <span class="icon">
                                        <i class="fas fa-book"></i>
                                    </span>
                                </div>
                                <div class="info">
                                    <h6> Robust </h6>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-item-style7">
                                <div class="img">
                                    <img src="assets/img/icons/serv_icons/23.png" alt="">
                                    <span class="icon">
                                        <i class="fas fa-bell"></i>
                                    </span>
                                </div>
                                <div class="info">
                                    <h6> Affordable </h6>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-item-style7">
                                <div class="img">
                                    <img src="assets/img/icons/serv_icons/24.png" alt="">
                                    <span class="icon">
                                        <i class="fas fa-users"></i>
                                    </span>
                                </div>
                                <div class="info">
                                    <h6> Feature-rich</h6>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="services-grid section-padding bg-light" id="values" style="padding: 100px 0;">

            <div class="container">
                <div class="section-head text-center mb-60">
                    <p class="color-blue7 mb-10"> Why </p>
                    <h2>Why Choose Our Solutions</h2>
                </div>

                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-wrapper">
                                <img src="assets/img/icons/serv_icons/21.png" class="main-img" alt="">
                                <div class="floating-icon">
                                    <i class="fas fa-globe"></i>
                                </div>
                            </div>
                            <div class="info">
                                <h6>Simple</h6>
                                <p>Streamlined interfaces designed for immediate productivity.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-wrapper">
                                <img src="assets/img/icons/serv_icons/22.png" class="main-img" alt="">
                                <div class="floating-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                            </div>
                            <div class="info">
                                <h6>Robust</h6>
                                <p>Reliable architecture built to handle enterprise-scale workloads.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-wrapper">
                                <img src="assets/img/icons/serv_icons/23.png" class="main-img" alt="">
                                <div class="floating-icon">
                                    <i class="fas fa-bell"></i>
                                </div>
                            </div>
                            <div class="info">
                                <h6>Affordable</h6>
                                <p>High-performance monitoring without the enterprise price tag.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-wrapper">
                                <img src="assets/img/icons/serv_icons/24.png" class="main-img" alt="">
                                <div class="floating-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="info">
                                <h6>Feature-rich</h6>
                                <p>Comprehensive tools out-of-the-box for total visibility.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end features====== -->

        <!-- ====== start features ====== -->
        <!-- <section class="timeline section-padding bg-gray5">
            <div class="container">
                <center>
                <div class="section-head style-9 mb-40">
                    <h6 class="wow fadeInUp"> features </h6>
                    <h2 class="wow fadeInUp">Key Features</h2>
                </div>
                </center>
                <div class="timeline-content">
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 01 </h3>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Remote desktop access</h6>
                                    <p> Any RDP compatible client can connect to our DRW.</p>
                                    <span class="num"> 01 </span>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance">
                                    <h6> Application delivery </h6>
                                    <p> Publish applications per user or per group of users.</p>
                                    <span class="num"> 02 </span>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 02 </h3>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 03 </h3>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Seamless RemoteApp </h6>
                                    <p> Users access all their applications from their desktop.</p>
                                    <span class="num"> 03 </span>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Universal printer </h6>
                                    <p> Print from any location without installing any printer driver. </p>
                                    <span class="num"> 04 </span>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 04 </h3>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 05 </h3>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Simple admin tool </h6>
                                    <p> Server configuration and windows features in one interface. </p>
                                    <span class="num"> 05 </span>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance">
                                    <h6> Active directory support </h6>
                                    <p> Control access to Windows apps per user and groups.</p>
                                    <span class="num"> 06 </span>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 06 </h3>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 07 </h3>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Portable client generator </h6>
                                    <p> Single-click connection to the remote server.</p>
                                    <span class="num"> 07 </span>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Open on client </h6>
                                    <p> Open work document and files on the user side. </p>
                                    <span class="num"> 08 </span>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 08 </h3>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 09 </h3>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Web access </h6>
                                    <p> Built-in HTTP web server to connect from any browser. </p>
                                    <span class="num"> 09 </span>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance">
                                    <h6> PC, table & mobile </h6>
                                    <p> Built-in HTML5 client to access applications from any device.</p>
                                    <span class="num"> 10 </span>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 10 </h3>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 11 </h3>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Secure web tunnel </h6>
                                    <p> Built-in HTTPS web and SSH servers for encrypted connection.</p>
                                    <span class="num"> 11 </span>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Web applications portal </h6>
                                    <p> Users access their apps through the icon on the web portal. </p>
                                    <span class="num"> 12 </span>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 12 </h3>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 13 </h3>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Web credentials </h6>
                                    <p> User connect with a simple pin code or their email address. </p>
                                    <span class="num"> 13 </span>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance">
                                    <h6> Customizable web portal </h6>
                                    <p> Webmaster toolkit to brand your company access page.</p>
                                    <span class="num"> 14 </span>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 14 </h3>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-year text-lg-end wow left_to_right_apperance ">
                                    <h3> 15 </h3>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Gateway portal </h6>
                                    <p> Access multiple servers and assign servers to users/groups.</p>
                                    <span class="num"> 15 </span>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                    <div class="timeline-card">
                        <div class="row justify-content-around align-items-center">
                            <div class="col-lg-4">
                                <div class="card-info wow left_to_right_apperance ">
                                    <h6> Load balancing </h6>
                                    <p> Split the load between servers and set up failover servers.  </p>
                                    <span class="num"> 16 </span>
                                </div> 
                            </div>
                            <div class="col-lg-4">
                                <div class="card-year wow left_to_right_apperance ">
                                    <h3> 16 </h3>
                                </div> 
                            </div>
                        </div>
                        <div class="line wow"></div>
                    </div>
                   
                </div>
            </div>
        </section> -->
        <!-- <section class="features-section section-padding" style="padding: 100px 0; background-color: #f4f7fa;">
            <style>
                .features-section .feature-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                    gap: 24px;
                    margin-top: 50px;
                }

                .features-section .feature-card {
                    background: #ffffff;
                    padding: 30px;
                    border-radius: 16px;
                    border: 1px solid #e9ecef;
                    position: relative;
                    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
                    overflow: hidden;
                    display: flex;
                    flex-direction: column;
                    min-height: 240px;
                }

                /* Large Watermark Number */
                .features-section .card-num {
                    position: absolute;
                    top: -10px;
                    right: 10px;
                    font-size: 70px;
                    font-weight: 900;
                    color: rgba(0, 0, 0, 0.03); 
                    z-index: 0;
                    transition: 0.3s;
                }

                .features-section .feature-card:hover {
                    transform: translateY(-8px);
                    border-color: #384bff;
                    box-shadow: 0 20px 40px rgba(56, 75, 255, 0.08);
                }

                .features-section .feature-card:hover .card-num {
                    color: rgba(56, 75, 255, 0.06);
                    transform: scale(1.1) translateX(-5px);
                }

                /* Content styling */
                .features-section .badge {
                    align-self: flex-start;
                    padding: 4px 12px;
                    border-radius: 6px;
                    font-size: 11px;
                    font-weight: 700;
                    text-transform: uppercase;
                    background: rgba(56, 75, 255, 0.08);
                    color: #384bff;
                    margin-bottom: 20px;
                    position: relative;
                    z-index: 1;
                }

                .features-section h6 {
                    font-size: 19px;
                    font-weight: 700;
                    color: #1a202c;
                    margin-bottom: 12px;
                    line-height: 1.4;
                    position: relative;
                    z-index: 1;
                }

                .features-section p {
                    font-size: 14px;
                    color: #4a5568;
                    line-height: 1.6;
                    margin: 0;
                    position: relative;
                    z-index: 1;
                }
            </style>

            <div class="container">
                <div class="text-center mb-60">
                    <h6 class="text-primary text-uppercase fw-bold" style="letter-spacing: 2px; font-size: 13px;">Full Capabilities</h6>
                    <h2 class="fw-bold" style="font-size: 36px; color: #1a202c;">Everything you need for Remote Work</h2>
                </div>

                <div class="feature-grid">
                    <div class="feature-card wow fadeInUp">
                        <span class="card-num">01</span>
                        <div class="badge">Access</div>
                        <h6>Remote Desktop Access</h6>
                        <p>Any RDP compatible client can connect to our DRW seamlessly.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.1s">
                        <span class="card-num">02</span>
                        <div class="badge">Deployment</div>
                        <h6>Application Delivery</h6>
                        <p>Publish applications per user or per group of users with ease.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.2s">
                        <span class="card-num">03</span>
                        <div class="badge">Experience</div>
                        <h6>Seamless RemoteApp</h6>
                        <p>Users access all their applications directly from their native desktop.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.3s">
                        <span class="card-num">04</span>
                        <div class="badge">Printing</div>
                        <h6>Universal Printer</h6>
                        <p>Print from any location without installing any local printer drivers.</p>
                    </div>

                    <div class="feature-card wow fadeInUp">
                        <span class="card-num">05</span>
                        <div class="badge">Management</div>
                        <h6>Simple Admin Tool</h6>
                        <p>Server configuration and windows features in one single interface.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.1s">
                        <span class="card-num">06</span>
                        <div class="badge">Enterprise</div>
                        <h6>Active Directory Support</h6>
                        <p>Control access to Windows apps per user and security groups.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.2s">
                        <span class="card-num">07</span>
                        <div class="badge">Utility</div>
                        <h6>Portable Client Generator</h6>
                        <p>Create a single-click connection file for the remote server.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.3s">
                        <span class="card-num">08</span>
                        <div class="badge">Workflow</div>
                        <h6>Open on Client</h6>
                        <p>Open work documents and files directly on the user side.</p>
                    </div>

                    <div class="feature-card wow fadeInUp">
                        <span class="card-num">09</span>
                        <div class="badge">Browser</div>
                        <h6>Web Access</h6>
                        <p>Built-in HTTP web server to connect from any modern browser.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.1s">
                        <span class="card-num">10</span>
                        <div class="badge">Mobility</div>
                        <h6>PC, Tablet & Mobile</h6>
                        <p>Built-in HTML5 client to access applications from any device.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.2s">
                        <span class="card-num">11</span>
                        <div class="badge">Security</div>
                        <h6>Secure Web Tunnel</h6>
                        <p>HTTPS and SSH servers for fully encrypted remote connections.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.3s">
                        <span class="card-num">12</span>
                        <div class="badge">Interface</div>
                        <h6>Web Applications Portal</h6>
                        <p>Users access their apps through a clean icon-based web portal.</p>
                    </div>

                    <div class="feature-card wow fadeInUp">
                        <span class="card-num">13</span>
                        <div class="badge">Auth</div>
                        <h6>Web Credentials</h6>
                        <p>Connect with a simple PIN code or your existing email address.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.1s">
                        <span class="card-num">14</span>
                        <div class="badge">Branding</div>
                        <h6>Customizable Web Portal</h6>
                        <p>Webmaster toolkit to brand your company access page.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.2s">
                        <span class="card-num">15</span>
                        <div class="badge">Network</div>
                        <h6>Gateway Portal</h6>
                        <p>Access multiple servers and assign them to specific users.</p>
                    </div>

                    <div class="feature-card wow fadeInUp" data-wow-delay="0.3s">
                        <span class="card-num">16</span>
                        <div class="badge">Scaling</div>
                        <h6>Load Balancing</h6>
                        <p>Split load between servers and set up failover infrastructure.</p>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="features-section section-padding">

            <div class="container">
                <div class="text-center mb-60">
                    <p class="color-blue7 mb-10"> Full Capabilities</p>
                    <h2>Everything you need for Remote Work</h2>
                </div>

                <div class="feature-grid">
                    <div class="feature-card wow fadeInUp"><span class="card-num">01</span><div class="badge">Access</div><h6>Remote Desktop Access</h6><p>Any RDP compatible client can connect to our DRW seamlessly.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">02</span><div class="badge">Deployment</div><h6>Application Delivery</h6><p>Publish applications per user or per group of users with ease.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">03</span><div class="badge">Experience</div><h6>Seamless RemoteApp</h6><p>Users access all their applications directly from their native desktop.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">04</span><div class="badge">Printing</div><h6>Universal Printer</h6><p>Print from any location without installing any local printer drivers.</p></div>
                    
                    <div class="feature-card wow fadeInUp"><span class="card-num">05</span><div class="badge">Management</div><h6>Simple Admin Tool</h6><p>Server configuration and windows features in one single interface.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">06</span><div class="badge">Enterprise</div><h6>Active Directory Support</h6><p>Control access to Windows apps per user and security groups.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">07</span><div class="badge">Utility</div><h6>Portable Client Generator</h6><p>Create a single-click connection file for the remote server.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">08</span><div class="badge">Workflow</div><h6>Open on Client</h6><p>Open work documents and files directly on the user side.</p></div>
                    
                    <div class="feature-card wow fadeInUp"><span class="card-num">09</span><div class="badge">Browser</div><h6>Web Access</h6><p>Built-in HTTP web server to connect from any modern browser.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">10</span><div class="badge">Mobility</div><h6>PC, Tablet & Mobile</h6><p>Built-in HTML5 client to access applications from any device.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">11</span><div class="badge">Security</div><h6>Secure Web Tunnel</h6><p>HTTPS and SSH servers for fully encrypted remote connections.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">12</span><div class="badge">Interface</div><h6>Web Applications Portal</h6><p>Users access their apps through a clean icon-based web portal.</p></div>
                    
                    <div class="feature-card wow fadeInUp"><span class="card-num">13</span><div class="badge">Auth</div><h6>Web Credentials</h6><p>Connect with a simple PIN code or your existing email address.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">14</span><div class="badge">Branding</div><h6>Customizable Web Portal</h6><p>Webmaster toolkit to brand your company access page.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">15</span><div class="badge">Network</div><h6>Gateway Portal</h6><p>Access multiple servers and assign them to specific users.</p></div>
                    <div class="feature-card wow fadeInUp"><span class="card-num">16</span><div class="badge">Scaling</div><h6>Load Balancing</h6><p>Split load between servers and set up failover infrastructure.</p></div>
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