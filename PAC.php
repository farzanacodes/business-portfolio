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
    <title>PAC</title>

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
                url('assets/img/pac/01.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3">Proxy Auto-Configuration <span class="color-orange1">(PAC)</span> </h2>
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
                            <img src="assets/img/pac/01.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> PAC </h6>
                                <h2 class="wow fadeInUp"> Proxy & PAC Services </h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;">A <b>Proxy Auto-Configuration (PAC)</b> file is a configuration file that defines how web browsers should select a proxy server for accessing specific URLs or types of traffic. It is often used in enterprise environments to streamline and manage proxy settings for a large number of clients. </p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;">Intra Logyc has a software solution that provides various features related to internet and network management, including web filtering, proxy services, and Proxy Auto-Configuration (PAC) capabilities.</p>

                            <br><br>

                            <img src="assets/img/pac/img-2.png" alt="">

                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="about style-13 section-padding bg-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="info">
                            <div class="section-head style-9 mb-60 text-center">
                                <p class="color-blue7 mb-10"> Overview </p>
                                <h2 class="wow fadeInUp">
                                    Proxy & PAC Services</span> 
                                </h2>
                            </div>

                            <div class="p-4 p-md-5 mb-50 border-start border-4 border-blue7 bg-light shadow-sm wow fadeInUp">
                                <p class="color-666 fs-6 mb-0" style="text-align: justify; line-height: 1.8;">
                                    A <strong>Proxy Auto-Configuration (PAC)</strong> file is an intelligent management tool that dictates how web browsers select the appropriate proxy server for specific URLs. In complex enterprise environments, PAC services are essential for streamlining traffic and ensuring optimal network performance across thousands of clients.
                                </p>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="h-100 p-4 border rounded-4 text-center wow fadeInUp" style="background: #fff; transition: all 0.3s ease;">
                                        <div class="icon-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                            <i class="fas fa-filter color-blue7" style="font-size: 20px;"></i>
                                        </div>
                                        <h6 class="fw-bold mb-2">Web Filtering</h6>
                                        <p class="small color-666 mb-0">Control and secure internet access by filtering harmful or unauthorized content.</p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="h-100 p-4 border rounded-4 text-center wow fadeInUp" data-wow-delay="0.1s" style="background: #fff;">
                                        <div class="icon-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                            <i class="fas fa-network-wired color-blue7" style="font-size: 20px;"></i>
                                        </div>
                                        <h6 class="fw-bold mb-2">Proxy Services</h6>
                                        <p class="small color-666 mb-0">Act as an intermediary for requests to ensure privacy and network efficiency.</p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="h-100 p-4 border rounded-4 text-center wow fadeInUp" data-wow-delay="0.2s" style="background: #fff;">
                                        <div class="icon-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(0, 123, 255, 0.05); border-radius: 50%;">
                                            <i class="fas fa-magic color-blue7" style="font-size: 20px;"></i>
                                        </div>
                                        <h6 class="fw-bold mb-2">PAC Automation</h6>
                                        <p class="small color-666 mb-0">Automate proxy settings across your organization for a seamless user experience.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-60 text-center wow fadeInUp">
                                <p class="color-666 mx-auto mb-0" style="max-width: 800px; font-style: italic;">
                                    Intra Logyc delivers high-performance network management solutions that empower administrators to maintain total control over internet traffic and security policies.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ====== end about ====== -->
        
        <!-- ====== start main features ====== -->
        <!-- <section class="features section-padding style-5 bg-gray5" id="features">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <center>
                        <div class="section-head style-9 mb-40">
                            <h6 class="wow fadeInUp"> features </h6>
                            <h2 class="wow fadeInUp"> Main Features </h2>
                        </div>
                        </center>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/1.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    RDS Proxy
                                    </h5>
                                    <p class="text">
                                    To secure and forward remote desktop connections using RDP protocol or VNC protocol.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/2.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    Proxy Statistics
                                    </h5>
                                    <p class="text">
                                    Allow you to display many statistics in order to see when, where, how your users use the bandwidth and the Webs.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/3.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    WCCP Compliance
                                    </h5>
                                    <p class="text">
                                    It provides a mechanism to redirect traffic flows in real time.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/4.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    SSL Interception
                                    </h5>
                                    <p class="text">
                                    Analyze data transactions and apply ACLs policies.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/5.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    Secure Proxy
                                    </h5>
                                    <p class="text">
                                    Ensure crypted communication between browsers and proxy.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/6.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    Firewall
                                    </h5>
                                    <p class="text">
                                    Protects PCs, servers, or any other connected devices from hostile intrusions from the Internet and/or external networks.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/7.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    Google Safe Browsing
                                    </h5>
                                    <p class="text">
                                    Safe Browsing is a Google service that lets client applications check URLs against Google's constantly updated lists of unsafe web resources.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/8.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    Categories Service
                                    </h5>
                                    <p class="text">
                                    This service helps proxies to resolve a category based on a domain visited by users.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-3 col-sm-6 mb-40">
                            <div class="features-card mb-30 style-5 d-flex flex-column features-card-pac-max">
                                <div class="icon">
                                    <img src="assets/img/pac/9.png" alt="">
                                </div>
                                <div class="info">
                                    <h5 class="card-title">
                                    IT Charters Service
                                    </h5>
                                    <p class="text">
                                    Helps to implement an «information technology charter» that lays out everyone's rights and obligations, in order to preserve the confidentiality and security of data and information systems.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="features section-padding style-5 bg-light" id="features">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="section-head mb-60">
                            <p class="color-blue7 mb-10"> System Capabilities </p>
                            <h2 class="wow fadeInUp"> Advanced Security Infrastructure</h2>
                            <p class="color-666 mt-3 wow fadeInUp" data-wow-delay="0.2s">Comprehensive network management and threat protection tools designed for modern enterprises.</p>
                        </div>
                    </div>
                </div>

                <div class="content">
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="features-card style-5 p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp">
                                <div class="icon mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; color: #007bff; font-size: 24px;">
                                    <i class="fas fa-network-wired"></i>
                                </div>
                                <div class="info">
                                    <h5 class="fw-bold fs-6 mb-2">RDS Proxy</h5>
                                    <p class="small color-666 mb-0">Secure and forward remote desktop connections via RDP or VNC protocols with encrypted tunnels.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="features-card style-5 p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="icon mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; color: #007bff; font-size: 24px;">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="info">
                                    <h5 class="fw-bold fs-6 mb-2">Proxy Statistics</h5>
                                    <p class="small color-666 mb-0">Granular insights into bandwidth usage, user traffic, and web destination patterns in real-time.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="features-card style-5 p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; color: #007bff; font-size: 24px;">
                                    <i class="fas fa-route"></i>
                                </div>
                                <div class="info">
                                    <h5 class="fw-bold fs-6 mb-2">WCCP Compliance</h5>
                                    <p class="small color-666 mb-0">Dynamically redirect traffic flows to ensure high availability and efficient network load balancing.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="features-card style-5 p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.3s">
                                <div class="icon mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; color: #007bff; font-size: 24px;">
                                    <i class="fas fa-eye-slash"></i>
                                </div>
                                <div class="info">
                                    <h5 class="fw-bold fs-6 mb-2">SSL Interception</h5>
                                    <p class="small color-666 mb-0">Full data transaction analysis to apply deep-packet ACL policies and threat detection.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="features-card style-5 p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp">
                                <div class="icon mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; color: #007bff; font-size: 24px;">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <div class="info">
                                    <h5 class="fw-bold fs-6 mb-2">Secure Proxy</h5>
                                    <p class="small color-666 mb-0">Mandatory end-to-end encryption between client browsers and the proxy gateway.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="features-card style-5 p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="icon mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; color: #007bff; font-size: 24px;">
                                    <i class="fas fa-fire-extinguisher"></i>
                                </div>
                                <div class="info">
                                    <h5 class="fw-bold fs-6 mb-2">Intrusion Firewall</h5>
                                    <p class="small color-666 mb-0">Shield servers and endpoint devices from external hostile intrusions and network threats.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="features-card style-5 p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; color: #007bff; font-size: 24px;">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <div class="info">
                                    <h5 class="fw-bold fs-6 mb-2">Safe Browsing</h5>
                                    <p class="small color-666 mb-0">Real-time URL filtering against global databases of malicious and unsafe web resources.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="features-card style-5 p-4 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.3s">
                                <div class="icon mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; color: #007bff; font-size: 24px;">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <div class="info">
                                    <h5 class="fw-bold fs-6 mb-2">Categories Service</h5>
                                    <p class="small color-666 mb-0">Automated domain resolution to categorize web traffic for intelligent access control.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .features-card {
                transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
                border: 1px solid transparent;
            }
            .features-card:hover {
                transform: translateY(-10px);
                background: #fff !important;
                border-color: rgba(0, 123, 255, 0.2);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08) !important;
            }
            .features-card:hover .icon {
                background: #007bff !important;
                color: #fff !important;
                box-shadow: 0 10px 20px rgba(0, 123, 255, 0.3);
            }
        </style>
        <!-- ====== end main features ====== -->

        <!-- ====== start add on features ====== -->
        <!-- <section class="about section-padding style-5">
            <div class="content">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="img main-img2">
                                <img src="assets/img/pac/img-3.png" alt="">
                                <img src="assets/img/pac/img-4.png" alt="" class="img-body">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> features </h6>
                                <h2 class="wow fadeInUp"> Add-on Features </h2>
                            </div>

                            <ul class="list-icon">
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Antivirus
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    RDP Reverse Proxy
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Bandwidth Shaping
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    URL Filtering
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Firewall
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    HTTP Compression
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Web HTTP Proxy
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    SSL Inspection
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    WAF (Web Application Firewall)
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Web Caching
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Kerberos  Authentication
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Web Traffic Load Balancing
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    SSH Gateway Proxy
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Access Logging
                                    </h6>
                                </li>
                                <li>
                                    <span class="icon">
                                        <i class="bi bi-check2"></i>
                                    </span>
                                    <h6>
                                    Web Secure Proxy
                                    </h6>
                                </li>
                            </ul>
                           

                            <a href="#features" class="butn bg-darkBlue2 border-0 rounded-3 text-white mt-50">
                                <span>Main Features</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="section-padding style-13" id="extensions">

            <div class="content">
                <div class="container">
                    <div class="row align-items-center gx-5">
                        <div class="col-lg-7">
                            <div class="img-wrapper wow fadeInLeft">
                                <img src="assets/img/pac/10.jpg" alt="Security Dashboard" class="main-img-pro rounded-4 img-fluid">
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="section-head style-9 mb-40">
                                <p class="color-blue7 mb-10">Scalable Infrastructure</p>
                                <h2 class="wow fadeInUp">Modular Security Extensions</h2>
                                <p class="text-black">Enhance your core system with specialized plugins designed for enterprise-level traffic management and threat mitigation.</p>
                            </div>

                            <ul class="list-icon grid-list wow fadeInUp" data-wow-delay="0.2s">
                                <li><span class="icon"><i class="bi bi-shield-check"></i></span><h6>Antivirus</h6></li>
                                <li><span class="icon"><i class="bi bi-cpu"></i></span><h6>RDP Reverse Proxy</h6></li>
                                <li><span class="icon"><i class="bi bi-bar-chart"></i></span><h6>Bandwidth Shaping</h6></li>
                                <li><span class="icon"><i class="bi bi-globe"></i></span><h6>URL Filtering</h6></li>
                                <li><span class="icon"><i class="bi bi-safe"></i></span><h6>Firewall</h6></li>
                                <li><span class="icon"><i class="bi bi-file-zip"></i></span><h6>HTTP Compression</h6></li>
                                <li><span class="icon"><i class="bi bi-hdd-network"></i></span><h6>Web HTTP Proxy</h6></li>
                                <li><span class="icon"><i class="bi bi-eye"></i></span><h6>SSL Inspection</h6></li>
                                <li><span class="icon"><i class="bi bi-lock"></i></span><h6>WAF Gateway</h6></li>
                                <li><span class="icon"><i class="bi bi-lightning"></i></span><h6>Web Caching</h6></li>
                                <li><span class="icon"><i class="bi bi-key"></i></span><h6>Kerberos Auth</h6></li>
                                <li><span class="icon"><i class="bi bi-diagram-3"></i></span><h6>Load Balancing</h6></li>
                                <li><span class="icon"><i class="bi bi-terminal"></i></span><h6>SSH Proxy</h6></li>
                                <li><span class="icon"><i class="bi bi-journal-text"></i></span><h6>Access Logging</h6></li>
                                <li><span class="icon"><i class="bi bi-shield-lock"></i></span><h6>Secure Proxy</h6></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end add on features ====== -->
      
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