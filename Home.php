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
    <title>Home</title>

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

<body class="home-style-9">

    <!-- ====== start loading page ====== -->
    <!-- <div id="preloader">
    </div> -->
    
    <!-- ---------- loader ---------- -->
    <!-- <div id="preloader">
        <div id="loading-wrapper" class="show">
            <div id="loading-text"> <img src="assets/img/logo_loading.png" alt=""> </div>
            <div id="loading-content"></div>
        </div>
    </div> -->
    <!-- ====== end loading page ====== -->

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
    <header class="style-9">
        <div class="navs-container">
            <!-- ====== start hosting links ====== -->
            <?php include "include/hosting-link.php"; ?>
            <!-- ====== end hosting links ====== -->
        </div>
        <div class="container" style="max-height: 700px; margin-top: 100px;">
            <div class="content">
                <div class="row align-items-center m-top-h">
                    <div class="col-lg-12">
                        <div class="info">
                            <br>
                            <h6 class="text-white"> it services </h6>
                            <h1 class="text-white"> Sophisticated <span>Digital</span> <br>Transformation</h1>
                            <ul>
                                <li> Looking for Enterprise Grade Solutions?  </li>
                            </ul>
                            <a href="#solutions" class="butn border-2 border-white border rounded-3 text-white mt-40">
                                <span> Get Started Now </span>
                            </a>
                            <br><br><br><br><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </header>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>
        <!-- ====== start domain search ====== -->
        <section id="solutions" class="domain-search style-9 section-padding-home bg-gray2">
            <div class="container">
                <div class="section-head text-center style-9 wow fadeInUp">
                    <p class="color-blue7 mb-10"> Effective Solutions </p>
                    <h2> Level-Up Your Skills and Thrive in The Digital Era Jointly with Us! </h2>
                    <p style="padding-bottom: 50px;"> We are committed to drive innovation and accelerate digital transformation through the power of technology. Our expertise in advanced IT solutions enables us to deliver robust, scalable, and cost-effective services that empower businesses to stay ahead in the ever-evolving digital landscape.</p>
                        
                    <a href="Solutions" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                        <span>Learn More</span>
                    </a>

                </div>
               
            </div>
        </section>
        <!-- ====== end domain search ====== -->

        <!-- ====== start about ====== -->
        <section class="about style-9 section-padding" style="background: #ffffff; font-family: 'Inter', sans-serif; overflow: hidden;">
            <div class="container about-v3">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="image-content wow fadeInLeft">
                            <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80" alt="Tech Infrastructure" class="main-img">
                            <div class="img-badge">
                                <h3 class="mb-0 fw-bold">100%</h3>
                                <small>Reliable IT</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="info mt-5 mt-lg-0">
                            <div class="section-head mb-40">
                                <p class="color-blue7 mb-10"> About Company </p>
                                <h2 class=" wow fadeInUp"> Intra Logyc Sdn Bhd </h2>
                            </div>

                            <div class="services-list">
                                <div class="service-item wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="service-icon">
                                        <img src="assets/img/icons/ab9_1.png" alt="Dev" width="30">
                                    </div>
                                    <div class="service-text">
                                        <h5>Custom Development</h5>
                                        <p>Flexible and affordable solutions, from web apps to enterprise systems, built to fit your needs.</p>
                                    </div>
                                </div>

                                <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                                    <div class="service-icon">
                                        <img src="assets/img/icons/ab9_2.png" alt="Consulting" width="30">
                                    </div>
                                    <div class="service-text">
                                        <h5>Technology Consulting</h5>
                                        <p>Expert guidance to choose the right tools and strategies, helping you get the most from your IT investments.</p>
                                    </div>
                                </div>

                                <div class="service-item wow fadeInUp" data-wow-delay="0.3s">
                                    <div class="service-icon">
                                        <img src="assets/img/icons/prt1.png" alt="Support" width="30">
                                    </div>
                                    <div class="service-text">
                                        <h5>Support and Maintenance</h5>
                                        <p>Keep your systems reliable and running smoothly with our expert support team available when you need them.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="contact-footer wow fadeInUp" data-wow-delay="0.4s">
                                <a href="https://wa.me/601156555665" target="_blank" style="margin-right: 20px;" class="butn bg-darkBlue2 border-0 rounded-3 text-white">Chat on WhatsApp</a>
                                <div>
                                    <span class="d-block text-muted small">Need immediate help?</span>
                                    <strong style="color: #0f172a;">+60 11-5655 5665</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start services ====== -->
        <section class="services style-9 bg-gray2">
            <div class="services-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-card wow fadeInUp">
                                <div class="img-icon">
                                    <img src="assets/img/icons/serv_icons/30.png" alt="">
                                </div>
                                <h3> IT Security <br> Solutions </h3>
                                <p> Includes industry-standard cPanel to install apps. </p>
                                <a href="#" class="icon"> <i class="fas fa-arrow-right"></i> </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                                <div class="img-icon">
                                    <img src="assets/img/icons/serv_icons/31.png" alt="">
                                </div>
                                <h3> IT Related <br> Products </h3>
                                <p> Includes industry-standard cPanel to install apps. </p>
                                <a href="#" class="icon"> <i class="fas fa-arrow-right"></i> </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-card wow fadeInUp" data-wow-delay="0.4s">
                                <div class="img-icon">
                                    <img src="assets/img/icons/serv_icons/32.png" alt="">
                                </div>
                                <h3> Technology <br> Consulting </h3>
                                <p> Includes industry-standard cPanel to install apps. </p>
                                <a href="#" class="icon"> <i class="fas fa-arrow-right"></i> </a>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="service-card wow fadeInUp" data-wow-delay="0.6s">
                                <div class="img-icon">
                                    <img src="assets/img/icons/serv_icons/33.png" alt="">
                                </div>
                                <h3> Services & <br> Maintenance </h3>
                                <p> Includes industry-standard cPanel to install apps. </p>
                                <a href="#" class="icon"> <i class="fas fa-arrow-right"></i> </a>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <center><h5 class="offer-text wow fadeInDown" style="padding: 50px 100px 100px;"> IT Services That Fit Your Business Needs. <strong> <a href="Services">Learn More</a> </strong> </h5></center>
            </div>
        </section>
        <!-- ====== end services ====== -->

        <!-- ====== start chat-banner ====== -->
        <section class="chat-banner style-9">
            <div class="container">
                <div class="content text-center wow zoomIn">
                    <div class="section-head text-center style-9">
                        <p class="mb-10 text-white"> Sync By App </p>
                        <h2 class="text-white"> Plan Your Success with <br> Intra Logyc </h2>
                        <div class="btns mt-40">
                            <a href="Contact" class="butn bg-darkBlue2 border-darkBlue2 border-2 border  text-white rounded-3">
                                <span> Get In Touch </span>
                            </a>
                            <a href="Services" class="butn text-white border-2 border-white border rounded-3 ms-3">
                                <span> Learn More </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <img src="assets/img/chat_back9_icons.png" alt="image" class="img_back slide_up_down">
        </section>
        <!-- ====== end chat-banner ====== -->

        <!-- ====== start what we offer ====== -->
        <!-- <section class="choose-us style-9 section-padding" id="Whatweoffer">
            <div class="container">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <h6> offer </h6>
                    <h2> What We Offer? </h2>
                </div>
                <div class="content">
                    <ul class="nav nav-pills mb-3 wow fadeInUp" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                          <button class="fs-navlink nav-link active" id="choose1-tab" data-bs-toggle="pill" data-bs-target="#choose1" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                                <img src="assets/img/icons/features/9.svg" alt=""> IT Security Solutions 
                          </button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="fs-navlink nav-link" id="choose2-tab" data-bs-toggle="pill" data-bs-target="#choose2" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                            <img src="assets/img/icons/features/10.svg" alt=""> IT Related Products 
                        </button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="fs-navlink nav-link" id="choose3-tab" data-bs-toggle="pill" data-bs-target="#choose3" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <img src="assets/img/icons/features/11.svg" alt=""> Technology Consulting 
                        </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="fs-navlink nav-link" id="choose4-tab" data-bs-toggle="pill" data-bs-target="#choose4" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                                <img src="assets/img/icons/features/12.svg" alt=""> Services & Maintenance 
                            </button>
                          </li>
                          <li class="nav-item" role="presentation">
                            <button class="fs-navlink nav-link" id="choose5-tab" data-bs-toggle="pill" data-bs-target="#choose5" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                                <img src="assets/img/icons/features/13.svg" alt=""> Web Development 
                            </button>
                          </li>
                          <li class="nav-item" role="presentation">
                            <button class="fs-navlink nav-link" id="choose6-tab" data-bs-toggle="pill" data-bs-target="#choose6" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                                <img src="assets/img/icons/features/14.svg" alt=""> Cloud Hosting
                            </button>
                          </li>
                    </ul>
                    <div class="tab-content pt-2 wow fadeInUp" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="choose1" role="tabpanel">
                            
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-5">
                                        <div class="img img-cover-service">
                                            <img src="assets/img/home/06.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/choose_us/icon3.png" alt="">
                                            </div>
                                            <h2> IT Security Solutions  </h2>
                                            <p class="text-justify"> Empowering Your Business with IT Security Solutions<br><br>
                                            We offer a comprehensive suite of IT security solutions designed to cater to the diverse needs of modern businesses. Our solutions are tailored to enhance your IT infrastructure and security, ensuring that your organization operates with efficiency and resilience.
                                            </p>

                                            <div style="margin-top: 30px !important;">
                                                <a href="IT-Security-Solutions" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                                    <span>View More</span>
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose2" role="tabpanel">
                           
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-5">
                                        <div class="img img-cover-service">
                                            <img src="assets/img/home/07.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_2.png" alt="">
                                            </div>
                                            <h2> IT Related Products  </h2>
                                            <p class="text-justify">We specialize in providing a wide range of IT-related products designed to meet the diverse needs of modern businesses. Our product portfolio is tailored to enhance your IT infrastructure, streamline operations, and ensure robust security.
                                           
                                            </p>

                                            <div style="margin-top: 30px !important;">
                                                <a href="IT-Related-Products" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                                    <span>View More</span>
                                                </a>
                                            </div>

                                        </div>

                                        
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose3" role="tabpanel">
                           
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-5">
                                        <div class="img img-cover-service">
                                            <img src="assets/img/home/08.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_1.png" alt="">
                                            </div>
                                            <h2> Technology Consulting  </h2>
                                            <p class="text-justify">In today's rapidly evolving digital landscape, staying ahead requires not just the right technology, but also the right strategy. At Intralogyc, our technology consulting services are designed to help you navigate the complexities of modern IT, ensuring that your technology investments drive real business value.
                                            </p>

                                            <div style="margin-top: 30px !important;">
                                                <a href="Technology-Consulting" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                                    <span>View More</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose4" role="tabpanel">
                           
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-5">
                                        <div class="img img-cover-service">
                                            <img src="assets/img/home/09.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/prt1.png" alt="">
                                            </div>
                                            <h2> Services & Maintenance  </h2>
                                            <p class="text-justify">We understand that reliable and efficient IT systems are crucial for the smooth operation of your business. That's why we offer comprehensive service and maintenance solutions to ensure your technology infrastructure remains in optimal condition.
                                            </p>

                                            <div style="margin-top: 30px !important;">
                                                <a href="Services-&-Maintenance" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                                    <span>View More</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose5" role="tabpanel">
                            
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-5">
                                        <div class="img img-cover-service">
                                            <img src="assets/img/home/10.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/prt2.png" alt="">
                                            </div>
                                            <h2> Web Development  </h2>
                                            <p class="text-justify">We understand that each business has its own unique challenges and requirements. That's why we offer custom development services that are tailored to meet the specific needs of your organization. Our team of skilled developers works closely with you to understand your objectives and create solutions that not only address your current needs but also anticipate future growth and changes.
                                            </p>

                                            <div style="margin-top: 30px !important;">
                                                <a href="Web-Development" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                                    <span>View More</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose6" role="tabpanel">
                           
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-5">
                                        <div class="img img-cover-service">
                                            <img src="assets/img/home/11.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_1.png" alt="">
                                            </div>
                                            <h2> Cloud Hosting </h2>
                                            <p class="text-justify">In today's digital age, cloud hosting has become a vital solution for businesses seeking scalability, flexibility, and cost efficiency. We offer reliable and secure cloud hosting services that empower your business with the agility it needs to thrive in a competitive landscape.
                                            </p>

                                            <div style="margin-top: 30px !important;">
                                                <a href="Cloud-Hosting" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                                    <span>View More</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- ====== end what we offer ====== -->

        <!-- ====== start choose us ====== -->
        <section class="choose-us style-9 section-padding bg-gray2">
            <div class="container">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <p class="color-blue7 mb-10"> Why Choose Us </p>
                    <h2 class=" wow fadeInUp"> Complete Digital Solutions <br> From Startup to Enterprise </h2>
                </div>
                <div class="content">
                    <ul class="nav nav-pills mb-3 wow fadeInUp" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                          <button class="nav-link active" id="choose1-tab" data-bs-toggle="pill" data-bs-target="#choose1" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                                <img src="assets/img/icons/features/9.svg" alt=""> 1 Click Acesss
                          </button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="choose2-tab" data-bs-toggle="pill" data-bs-target="#choose2" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                            <img src="assets/img/icons/features/10.svg" alt=""> Update Management
                        </button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="choose3-tab" data-bs-toggle="pill" data-bs-target="#choose3" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <img src="assets/img/icons/features/11.svg" alt=""> Site Monitoring
                        </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="choose4-tab" data-bs-toggle="pill" data-bs-target="#choose4" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                                <img src="assets/img/icons/features/12.svg" alt=""> Staging Site
                            </button>
                          </li>
                          <li class="nav-item" role="presentation">
                            <button class="nav-link" id="choose5-tab" data-bs-toggle="pill" data-bs-target="#choose5" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                                <img src="assets/img/icons/features/13.svg" alt=""> Backup & Restore
                            </button>
                          </li>
                    </ul>
                    <div class="tab-content pt-2 wow fadeInUp" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="choose1" role="tabpanel">
                            <p class="text-center fs-6 color-darkBlue2"> Manage your website instantly with simplified dashboard access. </p>
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/home/14.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/choose_us/icon3.png" alt="">
                                            </div>
                                            <h2> Easy Website Control <br> Startup to Success. </h2>
                                            <p>
                                                Access hosting, applications, and management tools
                                                through a centralized system designed for speed,
                                                simplicity, and efficiency.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose2" role="tabpanel">
                            <p class="text-center fs-6 color-darkBlue2"> Automated updates ensure your platform remains secure and optimized.</p>
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/home/15.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_2.png" alt="">
                                            </div>
                                            <h2> Smart Update Management</h2>
                                            <p>
                                                Automatic system updates, plugin maintenance,
                                                and security patching keep your website protected
                                                without manual effort.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose3" role="tabpanel">
                            <p class="text-center fs-6 color-darkBlue2"> Real-time monitoring ensures maximum uptime and performance.</p>
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/home/16.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_2.png" alt="">
                                            </div>
                                            <h2> 24/7 Site Monitoring</h2>
                                            <p>
                                                Continuous monitoring detects issues instantly,
                                                ensuring your website remains fast, secure,
                                                and always available.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose4" role="tabpanel">
                            <p class="text-center fs-6 color-darkBlue2"> Test safely before deploying changes to your live website.</p>
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/home/17.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_2.png" alt="">
                                            </div>
                                            <h2> Staging Environment</h2>
                                            <p>
                                                Develop, test, and validate updates in a staging
                                                environment before pushing changes live.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="tab-pane fade" id="choose5" role="tabpanel">
                            <p class="text-center fs-6 color-darkBlue2"> Reliable backup systems protect your data at all times.</p>
                            <div class="feat-content">
                                <div class="row align-items-center gx-0">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/home/18.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_2.png" alt="">
                                            </div>
                                            <h2> Backup & Disaster Recovery</h2>
                                           <p>
                                                Automated backups and fast recovery options ensure
                                                business continuity and complete peace of mind.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end choose us ====== -->

        <!-- ====== start testimonials ====== -->
        <section class="testimonials style-9 section-padding">
            <div class="container">
                <div class="testi-head mb-80 wow fadeInUp">
                    <div class="row justify-content-between">
                        <div class="col-lg-5">
                            <h3> Trusted by 200+ Users Around The World. </h3>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <div class="reviews-numb">
                                <div class="img">
                                    <img src="assets/img/testimonials/trust_logo.png" alt="" class="logo">
                                    <div class="stars">
                                        <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                        <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                        <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                        <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                        <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    </div>
                                </div>
                                <div class="info text-start">
                                    <p class="color-666"> 4.7 out of 5 based on </p>
                                    <h6 class="color-darkBlue2 fw-bold"> 49786 reviews </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testi-body">
                    <div class="row gx-5">
                        <div class="col-lg-4 border-1 border-end brd-gray wow fadeInUp">
                            <div class="testi-card pe-lg-4">
                                <div class="stars">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                </div>
                                <div class="text">
                                    “ It’s been a great experience. Starting my own business was daunting, but knowing that i could 
                                    get a starter web page with my domain for free helped me launch my business quicker ”
                                </div>
                                <div class="author">
                                    <div class="img icon-60 rounded-circle overflow-hidden img-cover me-3 flex-shrink-0">
                                        <img src="assets/img/testimonials/user8.png" alt="">
                                    </div>
                                    <div class="inf">
                                        <p> Head Of Idea </p>
                                        <h6> Alonso D.Dowson </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 border-1 border-end brd-gray wow fadeInUp" data-wow-delay="0.2s">
                            <div class="testi-card px-lg-4">
                                <div class="stars">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                </div>
                                <div class="text">
                                    “ From customer service to website building, their service is awesome. I would 
                                    recommend any website builder to use this site. ”
                                </div>
                                <div class="author">
                                    <div class="img icon-60 rounded-circle overflow-hidden img-cover me-3 flex-shrink-0">
                                        <img src="assets/img/testimonials/user7.png" alt="">
                                    </div>
                                    <div class="inf">
                                        <p> Head Of Idea </p>
                                        <h6> Miranda H. Halim </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="testi-card ps-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                                <div class="stars">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                    <img src="assets/img/testimonials/trust_star.png" alt="" class="star">
                                </div>
                                <div class="text">
                                    “ Intralogyc make this so easy. Templates are slick and easy to modify. 
                                    Perfect for a small business or personal website development. ”
                                </div>
                                <div class="author">
                                    <div class="img icon-60 rounded-circle overflow-hidden img-cover me-3 flex-shrink-0">
                                        <img src="assets/img/testimonials/user9.png" alt="">
                                    </div>
                                    <div class="inf">
                                        <p> Head Of Idea </p>
                                        <h6> Rosalina D. William </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end testimonials ====== -->

        <!-- ====== start partners ====== -->
        <section class="clients style-9 section-padding bg-gray2">
            <div class="container">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <p class="color-blue7 mb-10"> All in one place </p>
                    <h2 class=" wow fadeInUp"> Your Hosting Options </h2>
                </div>
                <div class="content">
                    <div class="row d-flex">
                        <div class="col-lg-6 d-flex">
                            <div class="client-card wow fadeInUp flex-fill">
                                <div class="row h-100">
                                    <div class="col-md-3">
                                        <div class="img">
                                            <img src="assets/img/icons/prt1.png" alt="">
                                        </div>
                                    </div>
                                    <div class="col-md-9 d-flex flex-column">
                                        <div class="info flex-fill">
                                            <h5>Cloud Hosting | Shared Hosting</h5>
                                            <p>All you need to start and grow your web hosting and domain business.</p>
                                        </div>
                                        <a href="Shared-Hosting" class="mt-3 align-self-start">
                                            Read More <i class="fas fa-arrow-right r-arrow ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 d-flex">
                            <div class="client-card mt-4 mt-md-0 wow fadeInUp flex-fill" data-wow-delay="0.2s">
                                <div class="row h-100">
                                    <div class="col-md-3">
                                        <div class="img">
                                            <img src="assets/img/icons/prt2.png" alt="">
                                        </div>
                                    </div>
                                    <div class="col-md-9 d-flex flex-column">
                                        <div class="info flex-fill">
                                            <h5>Dedicated Hosting</h5>
                                            <p>Powerful, reliable servers for your business, giving full control and maximum performance.</p>
                                        </div>
                                        <a href="Dedicated-Hosting" class="mt-3 align-self-start">
                                            Read More <i class="fas fa-arrow-right r-arrow ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="logos-content">
                        <h4 class=" wow fadeInUp"> <span> 250+ </span> Installation & Featured On </h4>
                        <div class="logos">
                            <a href="#" class=" wow fadeInUp"> <img src="assets/img/logos/23.png" alt=""> </a>
                            <a href="#" class=" wow fadeInUp" data-wow-delay="0.2s"> <img src="assets/img/logos/24.png" alt=""> </a>
                            <a href="#" class=" wow fadeInUp" data-wow-delay="0.4s"> <img src="assets/img/logos/25.png" alt=""> </a>
                            <a href="#" class=" wow fadeInUp" data-wow-delay="0.6s"> <img src="assets/img/logos/26.png" alt=""> </a>
                            <a href="#" class=" wow fadeInUp" data-wow-delay="0.8s"> <img src="assets/img/logos/27.png" alt=""> </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end partners ====== -->

        <!-- ====== start contact page ====== -->
        <?php include 'include/services-team.php'; ?>
        <!-- ====== end contact page ====== -->
        
    </main>
    <!--End-Contents-->

    <!-- ====== start footer ====== -->
    <?php include 'include/footer.php'; ?>
    <!-- ====== end footer ====== -->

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
