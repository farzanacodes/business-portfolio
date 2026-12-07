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
    <title>IT Security Solutions</title>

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
                url('assets/img/header/ISS.jpg'); 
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
                            <a href="Services" class="text-white text-decoration-none"> Services </a>
                        </div>
                        <h2 class="display-4 fw-bold mb-3"> IT Security <span class="color-orange1">Solutions</span> </h2>
                        <p class="lead opacity-7">Secure your networks, systems, and data with reliable, end-to-end IT Security Solutions.</p>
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
                            <img src="assets/img/home/06.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> Services </h6>
                                <h2 class="wow fadeInUp"> IT Security Solutions</h2>
                            </div>
                            <p class="color-666 wow fadeInUp txt-justify"> <b>Empowering Your Business with IT Security Solutions</b></p>

                            <br>

                            <p class="color-666 wow fadeInUp txt-justify">We offer a comprehensive suite of IT security solutions designed to cater to the diverse needs of modern businesses. Our solutions are tailored to enhance your IT infrastructure and security, ensuring that your organization operates with efficiency and resilience.</p>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="it-security-overview style-9">
            <div class="container">
                <div class="row align-items-center">

                    <!-- Left Side -->
                    <div class="col-lg-4">
                        <div class="section-head style-9">
                            <p class="color-blue7 mb-10"> Overview </p>
                            <h2 class="wow fadeInUp">IT Security Solutions</h2>
                            <p>
                                Our comprehensive IT security services protect your
                                infrastructure from cyber threats. With multi-layered
                                protection strategies and proactive monitoring, we
                                ensure your systems, networks, and data remain secure.
                            </p>
                        </div>
                    </div>

                    <!-- Middle Card -->
                    <div class="col-lg-4">
                        <div class="info-card light-card wow fadeInUp">
                            <h4>Multi-layer Protection</h4>
                            <p>
                                Protect your organization with firewall management,
                                endpoint security, intrusion detection, and
                                vulnerability assessments tailored to your needs.
                            </p>
                        </div>

                        <div class="info-card blue-card mt-4 wow fadeInUp">
                            <h4>Proactive Monitoring</h4>
                            <p>
                                Our security experts monitor your infrastructure 24/7,
                                ensuring rapid detection and response to potential
                                threats before they impact your business.
                            </p>
                        </div>
                    </div>

                    <!-- Right Card -->
                    <div class="col-lg-4">
                        <div class="dark-card wow fadeInUp">
                            <h4 style="color: #fff !important;">Your Trusted Security Partner</h4>
                            <p>
                                We simplify IT security management, providing a single
                                point of contact for all your cybersecurity needs so
                                you can focus on growing your business.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start Offer  ====== -->
        <!-- <section class="features style-10">
            <div class="content">
                <center>
                <div class="section-head style-9 mb-40 pt-50">
                    <h6 class="wow fadeInUp"> Offer  </h6>
                    <h2 class="wow fadeInUp"> Our IT Security Offerings </h2>
                </div>
                </center>
                <div class="row gx-0">
                    
                    <div class="col-lg-6 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/IT-Security-Solutions/icon-1.png" alt="">
                            </div>
                            <div class="info">
                                <h4>Security Solutions </h4>
                                <p class="txt-justify">Our security solutions are designed to protect your enterprise from threats, ensuring the safety of your data and systems. We provide a range of services, including firewall implementation, intrusion detection systems, and security audits.</p>
                               
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/IT-Security-Solutions/icon-2.png" alt="">
                            </div>
                            <div class="info">
                                <h4>Support and Maintenance </h4>
                                <p class="txt-justify">We offer dedicated support and maintenance services to ensure the smooth functioning of your IT security solutions. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="faq style-10 bg-light pt-100 pb-100">
            <div class="container">

                <!-- Section Title -->
                <div class="text-center mb-70 section-head style-9">
                    <p class="color-blue7 mb-10">Offer</p>
                    <h2 class="wow fadeInUp">Our IT Security Offerings</h2>
                </div>

                <div class="row align-items-center">

                    <!-- Left Image -->
                    <div class="col-lg-5">
                        <div class="faq-img wow fadeInUp">
                            <img src="assets/img/IT-Security-Solutions/01.jpg" alt="">
                        </div>
                    </div>

                    <!-- Right FAQ Cards -->
                    <div class="col-lg-7">
                        <div class="custom-accordion">

                            <!-- Item 1 -->
                            <div class="faq-card light wow fadeInUp">
                                <h4>Security Solutions</h4>
                                <p>
                                    Our security solutions are designed to protect your enterprise from threats, ensuring the safety of your data and systems. We provide a range of services, including firewall implementation, intrusion detection systems, and security audits.
                                </p>
                            </div>

                            <!-- Item 2 -->
                            <div class="faq-card light wow fadeInUp">
                                <h4>Support and Maintenance</h4>
                                <p>
                                    We offer dedicated support and maintenance services to ensure the smooth functioning of your IT security solutions.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- ====== end Offer  ====== -->

        <!-- ====== start Why Choose us for IT Security Solutions?  ====== -->
        <!-- <section class="faq style-10 bg-light pt-100">
            <div class="container">
                <div class="mb-70">
                    <div class="row">
                        <div class="col-lg-8 section-head style-9">
                            <h6 class="wow fadeInUp"> Why  </h6>
                            <h2> Why Choose us for IT Security Solutions? </h2>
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
                                        Customized Solutions
                                        </button>
                                    </h2>
                                    <div id="cl1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            We understand the unique challenges faced by enterprises and offer solutions that are customized to meet your specific needs.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd2">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl2" aria-expanded="false" aria-controls="collapseTwo">
                                        Expertise and Experience
                                        </button>
                                    </h2>
                                    <div id="cl2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            Our team brings a wealth of expertise and experience in IT security technologies, ensuring that you receive the best possible service.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3" aria-expanded="false" aria-controls="collapseThree">
                                        Scalability and Flexibility
                                        </button>
                                    </h2>
                                    <div id="cl3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            Our solutions are scalable and flexible, allowing them to grow and adapt with your business.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           

                                
                        </div>
                        <div class="col-lg-5">
                            <img src="assets/img/IT-Security-Solutions/01.jpg" alt="">
                            <br><br>
                            
                        </div>

                        
                    </div>
                </div>
            </div>
            
        </section> -->
        <section class="services style-9 section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <center>
                            <div class="section-head style-9 mb-60">
                                <p class="color-blue7 mb-10"> Why </p>
                                <h2 class="wow fadeInUp"> Why Choose Us for IT Security Solutions</h2>
                            </div>
                        </center>
                    </div>
                </div>
                <div class="row justify-content-center gx-4 gy-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="tech-service-card wow fadeInUp">
                            <div class="img-thumb">
                                <img src="assets/img/IT-Security-Solutions/Customized.jpg" alt="Expertise">
                            </div>
                            <div class="card-content">
                                <div class="d-flex justify-content-between align-items-center mb-15">
                                    <h4>Customized Solutions</h4>
                                </div>
                                <p>We understand the unique challenges faced by enterprises and provide security strategies tailored to your specific infrastructure and compliance requirements.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="tech-service-card wow fadeInUp" data-wow-delay="0.2s">
                            <div class="img-thumb">
                                <img src="assets/img/IT-Security-Solutions/Expertise.jpg" alt="Customized Solutions">
                            </div>
                            <div class="card-content">
                                <div class="d-flex justify-content-between align-items-center mb-15">
                                    <h4>Expertise and Experience</h4>
                                </div>
                                <p>Our certified security specialists bring deep expertise in firewall management, threat detection, vulnerability assessment, and incident response.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="tech-service-card wow fadeInUp" data-wow-delay="0.4s">
                            <div class="img-thumb">
                                <img src="assets/img/IT-Security-Solutions/Scalability.jpg" alt="Focus on Results">
                            </div>
                            <div class="card-content">
                                <div class="d-flex justify-content-between align-items-center mb-15">
                                    <h4>Scalability and Flexibility</h4>
                                </div>
                                <p>Our solutions are scalable and flexible, allowing them to evolve alongside your business growth and digital transformation initiatives.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end Why Choose us for IT Security Solutions?  ====== -->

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