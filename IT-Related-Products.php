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
    <title>IT Related Products</title>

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
                url('assets/img/header/IRP.jpg'); 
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
                            <a href="Services" class="text-white text-decoration-none">Services </a>
                        </div>
                        <h2 class="display-4 fw-bold mb-3"> IT Related <span class="color-orange1">Products</span> </h2>
                        <p class="lead opacity-7">Reliable IT products to safeguard your networks, systems, and data.</p>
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
                            <img src="assets/img/home/07.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> Services </h6>
                                <h2 class="wow fadeInUp">IT Related Products </h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;"> We specialize in providing a wide range of IT-related products designed to meet the diverse needs of modern businesses. Our product portfolio is tailored to enhance your IT infrastructure, streamline operations, and ensure robust security.</p>

                            
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="it-security-overview style-9 py-100">
            <div class="container">
                <div class="row align-items-center">

                    <!-- Left Side -->
                    <div class="col-lg-5">
                        <div class="section-head style-9">
                            <p class="color-blue7 mb-10">Overview</p>
                            <h2 class="wow fadeInUp mb-4">IT-Related Products</h2>
                            <p class="wow fadeInUp mb-20">
                                We provide a comprehensive range of IT-related products designed to meet the diverse needs of modern businesses. 
                            </p>
                            <p class="wow fadeInUp mb-40">
                                Our solutions optimize IT infrastructure, streamline operations, and deliver robust cybersecurity to keep your organization safe and efficient.
                            </p>
                            <!-- <a href="#offer" class="butn bg-darkBlue2 border-0 rounded-3 text-white">Learn More</a> -->
                        </div>
                    </div>

                    <!-- Right Side: Two Boxes -->
                    <div class="col-lg-7">
                        <div class="staggered-grid">
                            <div class="grid-column">
                                <div class="overview-card light-card shadow-sm wow fadeInUp">
                                    <h4>Tailored Expertise</h4>
                                    <p>Our experts are matched to your unique project requirements, ensuring optimal results.</p>
                                </div>
                                <div class="overview-card blue-card shadow-sm wow fadeInUp" data-wow-delay="0.2s">
                                    <h4>Faster Deployment</h4>
                                    <p>Accelerate installation and configuration so your IT systems run efficiently, sooner.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start offer ====== -->
        <!-- <section class="faq style-10 bg-light pt-100" id="offer">
            <div class="container">
                <div class="mb-70">
                    <div class="row">
                        <div class="col-lg-8 section-head style-9">
                            <h6 class="wow fadeInUp"> Offer </h6>
                            <h2> Our IT Product Offerings </h2>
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
                                    Enterprise Resource Planning (ERP)
                                    </button>
                                  </h2>
                                  <div id="cl1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        Streamline your business processes and improve efficiency with our comprehensive ERP solutions.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd2">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl2" aria-expanded="false" aria-controls="collapseTwo">
                                    Network Management Systems (NMS)
                                    </button>
                                  </h2>
                                  <div id="cl2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        Monitor and manage your network performance with our advanced NMS tools.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3" aria-expanded="false" aria-controls="collapseThree">
                                    Security Products
                                    </button>
                                  </h2>
                                  <div id="cl3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                        Safeguard your business with our range of security products, including firewalls, antivirus software, and intrusion detection systems.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4" aria-expanded="false" aria-controls="collapseThree">
                                      Asset Management
                                      </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" aria-labelledby="headingThree"        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>
                                            Keep track of your IT assets and optimize their usage with our asset management solutions.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd5">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl5" aria-expanded="false" aria-controls="collapseThree">
                                      Helpdesk
                                      </button>
                                    </h2>
                                    <div id="cl5" class="accordion-collapse collapse" aria-labelledby="headingThree"        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>
                                            Improve your customer support and streamline issue resolution with our helpdesk software.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd6">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl6" aria-expanded="false" aria-controls="collapseThree">
                                      IT Service Management (ITSM)
                                      </button>
                                    </h2>
                                    <div id="cl6" class="accordion-collapse collapse" aria-labelledby="headingThree"        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>
                                            Enhance your IT service delivery and management with our ITSM solutions.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd7">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl7" aria-expanded="false" aria-controls="collapseThree">
                                      Video Conferencing
                                      </button>
                                    </h2>
                                    <div id="cl7" class="accordion-collapse collapse" aria-labelledby="headingThree"        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>
                                            Stay connected and collaborate effectively with our video conferencing tools.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                 
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <img src="assets/img/IT-Related-Products/01.jpg" alt="" style="margin-bottom: 20px !important;">
                            
                        </div>
                    </div>
                </div>
            </div>
            
        </section> -->
        <section class="faq style-10 bg-light pt-100 pb-100" id="offer">
            <div class="content container">
                <div class="mb-70">
                    <div class="row">
                        <center>
                        <div class="col-lg-12 section-head style-9">
                            <p class="color-blue7 mb-10"> Offer </p>
                            <h2 class=" wow fadeInUp"> Our IT Product Offerings </h2>
                            <p>Comprehensive IT solutions to secure systems, optimize operations, and protect your data.</p>
                        </div>
                        </center>
                       
                    </div>
                </div>
                <div class="row gx-4 gy-4 justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-box">
                                <i class="fas fa-microchip"></i> </div>
                            <h5>Enterprise Resource Planning (ERP)</h5>
                            <p>Streamline your business processes and improve efficiency with our comprehensive ERP solutions.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-box">
                                <i class="fas fa-network-wired"></i>
                            </div>
                            <h5>Network Management Systems (NMS)</h5>
                            <p>Monitor and manage your network performance with our advanced NMS tools.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h5>Security Products</h5>
                            <p>Safeguard your business with firewalls, antivirus software, and intrusion detection systems.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-box">
                                <i class="fas fa-tags"></i>
                            </div>
                            <h5>Asset Management</h5>
                            <p>Keep track of your IT assets and optimize their usage with our asset management solutions.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.1s">
                            <div class="icon-box">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h5>Helpdesk</h5>
                            <p>Improve your customer support and streamline issue resolution with our helpdesk software.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <i class="fas fa-tools"></i>
                            </div>
                            <h5>IT Service Management (ITSM)</h5>
                            <p>Enhance your IT service delivery and management with our ITSM solutions.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-card wow fadeInUp">
                            <div class="icon-box">
                                <i class="fas fa-video"></i>
                            </div>
                            <h5>Video Conferencing</h5>
                            <p>Stay connected and collaborate effectively with our video conferencing tools.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end offer ====== -->

        <!-- ====== start why ====== -->
        <!-- <section class="testimonials section-padding style-1"  data-scroll-index="5" id="features">
            <div class="container">
                    <center>
                    <div class="section-head style-9 mb-40">
                        <h6 class="wow fadeInUp"> Why </h6>
                        <h2 class="wow fadeInUp"> Why Choose us for IT-Related Products?</h2>
                    </div>
                    </center>
                <div class="content">
                    <div class="row">
                       
                        <div class="col-lg-12">
                            <div class="info wow fadeInUp">
                                <div class="client_card mb-2" data-wow-delay="0">
                                    <div class="user_img">
                                        <img src="assets/img/IT-Related-Products/icon-1.png" alt="">
                                    </div>
                                    <div class="inf_content">
                                        
                                        <h6 class="nms-font">
                                        Comprehensive Solutions:
                                        </h6>
                                        <p class="p-nms-font"><span class="text-muted">Our wide range of products ensures that you have all the tools you need to manage and secure your IT infrastructure.</span></p>
                                    </div>
                                </div>
                                <div class="client_card mb-2" data-wow-delay="0.2s">
                                    <div class="user_img">
                                        <img src="assets/img/IT-Related-Products/icon-2.png" alt="">
                                    </div>
                                    <div class="inf_content">
                                       
                                        <h6 class="nms-font">
                                        Customization and Integration: 
                                        </h6>
                                        <p class="p-nms-font"><span class="text-muted">We can tailor our products to fit your specific needs and seamlessly integrate them into your existing systems.</span></p>
                                    </div>
                                </div>
                                <div class="client_card mb-2" data-wow-delay="0.4s">
                                    <div class="user_img">
                                        <img src="assets/img/IT-Related-Products/icon-3.png" alt="">
                                    </div>
                                    <div class="inf_content">
                                        
                                        <h6 class="nms-font">
                                        Expert Support: 
                                        </h6>
                                        <p class="p-nms-font"><span class="text-muted">Our team of experts is always on hand to provide support and ensure that your products are functioning optimally.</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="testimonials section-padding style-1" id="features">
            <div class="container">
                <center>
                    <div class="section-head style-9 mb-60">
                        <p class="color-blue7 mb-10">Why</p>
                        <h2 class="wow fadeInUp">Why Choose us for IT-Related Products</h2>
                    </div>
                </center>
                
                <div class="content">
                    <div class="row gx-4 gy-4">
                        <div class="col-lg-4">
                            <div class="feature-card-v2 wow fadeInUp" data-wow-delay="0">
                                <div class="img-wrapper">
                                    <img src="assets/img/IT-Related-Products/service-1.jpg" alt="Solutions">
                                </div>
                                <div class="card-body-v2">
                                    <div class="title-row">
                                        <h4>Comprehensive Solutions</h4>
                                    </div>
                                    <p>Our wide range of products ensures that you have all the tools you need to manage and secure your IT infrastructure.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="feature-card-v2 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="img-wrapper">
                                    <img src="assets/img/IT-Related-Products/service-2.jpg" alt="Integration">
                                </div>
                                <div class="card-body-v2">
                                    <div class="title-row">
                                        <h4>Customization & Integration</h4>
                                    </div>
                                    <p>We can tailor our products to fit your specific needs and seamlessly integrate them into your existing systems.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="feature-card-v2 wow fadeInUp" data-wow-delay="0.4s">
                                <div class="img-wrapper">
                                    <img src="assets/img/IT-Related-Products/service-3.jpg" alt="Support">
                                </div>
                                <div class="card-body-v2">
                                    <div class="title-row">
                                        <h4>Expert Support</h4>
                                    </div>
                                    <p>Our team of experts is always on hand to provide support and ensure that your products are functioning optimally.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end why ====== -->

        <!-- ====== start contact page ====== -->
       <?php include 'include/services-team.php'; ?>
        <!-- ====== end contact page ====== -->
        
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