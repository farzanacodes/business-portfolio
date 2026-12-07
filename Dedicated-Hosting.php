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
    <title>Dedicated Hosting</title>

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

    <!-- ====== start header ====== -->
    <header class="style-9">
        <div class="navs-container">
            <!-- ====== start top navbar ====== -->
            <?php include "include/top-navbar.php"; ?>
            <!-- ====== end top navbar ====== -->

            <!-- ====== start navbar ====== -->
            <?php include "include/navbar.php"; ?>
            <!-- ====== end navbar ====== -->

            <!-- ====== start hosting links ====== -->
            <?php include "include/hosting-link.php"; ?>
            <!-- ====== end hosting links ====== -->
            
        </div>
        <div class="container" style="max-height: 700px; margin-top: 28px;">
            <div class="content">
                <div class="row align-items-center m-top-h">
                    <div class="col-lg-6">
                        <div class="info">
                            <h1 class="text-white"> Dedicated Hosting</h1>
                            <p class="text justify"> For businesses requiring the highest levels of performance, security, and control, dedicated hosting is the ideal solution. At Intralogyc, we offer dedicated hosting services that provide you with exclusive access to a server and its resources, ensuring your website and applications run smoothly and efficiently.
                            </p>
                            
                           
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="img">
                            <img src="assets/img/dedicated-hosting/img-1.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </header>
    <!-- ====== end header ====== -->

    

    <!--Contents-->
    <main>
        <!-- ====== start services ====== -->
        <section class="services section-padding style-1">
            <div class="container">
                <div class="row">
                    <div class="col offset-lg-1">
                        <center>
                        <div class="section-head style-9 mb-40">
                            <h6 class="wow fadeInUp"> Services </h6>
                            <h2 class="wow fadeInUp"> Our Dedicated Hosting Services</h2>
                        </div>
                        </center>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0">
                                <h5 class="vcs-font">
                                Exclusive  <br> Resources 
                                    <span class="num">01</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/dedicated-hosting/1.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    Enjoy the full power of a dedicated server, with all its resources solely allocated to your website or application, ensuring maximum performance.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                Customization and  <br> Control 
                                    <span class="num">02</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/dedicated-hosting/2.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    Have complete control over your server environment, including the choice of operating system, hardware configurations, and software installations.
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                Enhanced  <br>Security
                                    <span class="num">03</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/dedicated-hosting/3.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    Benefit from a secure hosting environment with dedicated firewalls, regular security updates, and the option for advanced security measures tailored to your needs.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-lg-3-mb offset-lg-2">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" data-wow-delay="0">
                                <h5 class="vcs-font">
                                Scalability 
                                    <span class="num">04</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/dedicated-hosting/4.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    As your business grows, easily upgrade your server's resources, or add additional servers to accommodate your expanding needs.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                Dedicated  <br>Support 
                                    <span class="num">05</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/dedicated-hosting/5.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    Receive priority support from our team of experts, who are available 24/7 to assist with any technical issues or questions.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
            <img src="assets/img/services/ser_shap_l.png" alt="" class="ser_shap_l">
            <img src="assets/img/services/ser_shap_r.png" alt="" class="ser_shap_r">
        </section>
        <!-- ====== end services ====== -->

        <!-- ====== start why  ====== -->
        <section class="faq style-10 bg-light pt-100">
            <div class="container">
                <div class="mb-70">
                    <div class="row">
                        <div class="col-lg-8 section-head style-9">
                            <h6 class="wow fadeInUp"> Why  </h6>
                            <h2> Why Choose Intralogyc for Dedicated Hosting? </h2>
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
                                        Reliability
                                        </button>
                                    </h2>
                                    <div id="cl1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            Our dedicated servers are hosted in state-of-the-art data centers, ensuring high availability and reliability for your critical applications.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd2">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl2" aria-expanded="false" aria-controls="collapseTwo">
                                        Performance
                                        </button>
                                    </h2>
                                    <div id="cl2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            With dedicated resources, your website or application can achieve optimal performance, even under heavy traffic or demanding workloads.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3" aria-expanded="false" aria-controls="collapseThree">
                                        Flexibility
                                        </button>
                                    </h2>
                                    <div id="cl3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            Tailor your dedicated hosting plan to meet the specific requirements of your business, with a wide range of customization options available.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4" aria-expanded="false" aria-controls="collapseThree">
                                        Expertise
                                        </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            Our experienced team can provide guidance and support in setting up and managing your dedicated server, ensuring a smooth and successful hosting experience.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                 
                            </div>
                           

                                
                        </div>
                        <div class="col-lg-5">
                            <img src="assets/img/dedicated-hosting/img-2.png" alt="">
                            
                        </div>

                        
                    </div>
                </div>
            </div>
            
        </section>
        <!-- ====== end why  ====== -->
    </main>
    <!--End-Contents-->

    <!-- ====== start footer ====== -->
    <?php include 'include/footer.php'; ?>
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
