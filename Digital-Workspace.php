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
    <title>Digital Workspace</title>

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

    <!-- ====== start header ====== -->
    <header class="style-10">
        <div class="navs-container">
                <!-- ====== start top navbar ====== -->
                <?php include "include/top-navbar.php"; ?>
                <!-- ====== end top navbar ====== -->

                <!-- ====== start navbar ====== -->
                <?php include "include/start-navbar.php"; ?>
                <!-- ====== end navbar ====== -->

        </div>

       
    </header>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main class="about-page style-2">

        <!-- ====== start careers-features ====== -->
        <section class="about style-2 section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="img img-cover">
                            <img src="assets/img/solutions/DW-1.PNG" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info px-lg-5">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> Digital Workspace </h6>
                                <h2 class="wow fadeInUp"> Integrated Digital Workspace</h2>
                            </div>
                            
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="abt1" role="tabpanel">
                                    <p class="text" style="text-align: justify;"> As businesses face restrictive budgets, uncertain funding, demands for BYOD  strategies and pressures to collaborate over a dispersed workforce, desktop virtualization allows companies to provide a simple, cost-effective and secure way for employees to access applications and resources needed to perform their job function from any device, from any location. </p>
                                    <br>
                                    <p>► Streamline Support Requests</p>
                                    <p>► Support and Maintenance </p>


                                    <div style="margin-top: 70px !important;">
                                        <a href="#features" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                            <span>Learn More</span>
                                        </a>
                                    </div>

                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </section>
        <!-- ====== end careers-features ====== -->

        <!-- ====== start services ====== -->
        <section class="services section-padding style-1" id="features">
            <div class="container">
                <div class="row">
                    <div class="col offset-lg-1">
                        <div class="section-head mb-60">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> Features </h6>
                                <h2 class="mb-20 wow fadeInUp"> Main <span>Features</span></h2>
                                <p>A unified, secure, and intelligent digital workspace includes:</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0">
                                <h5>
                                App and desktop virtualization 
                                    <span class="num">01</span>
                                </h5>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/1.png" alt="">
                                </div>
                               
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0.2s">
                                <h5>
                                File sharing and content collaboration 
                                    <span class="num">02</span>
                                </h5>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/2.png" alt="">
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0.4s">
                                <h5>
                                Unified endpoint management of all mobile devices 
                                    <span class="num">03</span>
                                </h5>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/3.png" alt="">
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" data-wow-delay="0">
                                <h5>
                                Secure access to SaaS apps/secure browsing
                                    <span class="num">04</span>
                                </h5>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/4.png" alt="">
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" data-wow-delay="0.2s">
                                <h5>
                                Single sign-on (SSO)
                                    <span class="num">05</span>
                                </h5>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/5.png" alt="">
                                </div>
                               
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.4s">
                                <h5>
                                Guided and automated workflows via machine learning 
                                    <span class="num">06</span>
                                </h5>
                                <div class="icon">
                                    <img src="assets/img/icons/serv_icons/6.png" alt="">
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


        <!-- ====== start choose-us ====== -->
        <section class="choose-us style-8 section-padding" style="padding: 50px 0 !important;">
            <div class="container">
                <div class="row gx-0 justify-content-between">
                    <div class="col-lg-6">
                        <div class="info">
                           
                           <p style="color: #666;
                            font-size: 16px; text-align: justify;"><b>A digital workspace is unified, delivering a consistent user experience everywhere.</b></p>
                           <br>
                           <p style="color: #666;
                            font-size: 16px; text-align: justify;"><b>Apps and desktops together in one place</b></p>
                           <br>
                           <p style="color: #666;
                            font-size: 16px; text-align: justify;">Users can access everthing they need for work in a single interface, 
                            regardless of whether they're on-premises or in the cloud. This lets 
                            users be productive on any device they choose</p>
                            
                        </div>
                        <div style="margin-top: 70px !important;">
                            <a href="Contact" class="butn bg-darkBlue2 border-0 rounded-3 text-white">
                                <span>Get in Touch With Us</span>
                            </a>
                        </div>
                        
                    </div>
                    <div class="col-lg-6">
                        <div class="img mt-5 mt-lg-0 wow fadeIn">
                            <img src="assets/img/solutions/DW-2.PNG" alt="">
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end choose-us ====== -->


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