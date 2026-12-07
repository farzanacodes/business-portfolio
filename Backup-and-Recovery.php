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
    <title>Backup and Recovery</title>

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
                            <img src="assets/img/solutions/BC-1.PNG" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info px-lg-5">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp text-center"> Backup & recovery </h6>
                                <h2 class="mb-20"> Backup & Recovery <span>Management</span> </h2>
                            </div>
                            
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="abt1" role="tabpanel">
                                    <p class="text" style="text-align: justify;"> This is a collection of computer tools that allows a system administrator to manage backup, recovery, and verification of computer data over a network of various types of machines.
                                    <br><br>
                                    It has heterogeneous client support including Linux, OS X and Windows, as well as backup to disk, tape, virtual tape, robotic libraries, public and private Cloud. </p>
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
                                <h2 class="wow fadeInUp mb-20"> Main <span>Features</span></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0">
                                <h5>
                                     Best backup software for enterprise compatible with all endpoint types: desktops, virtual and physical machines 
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
                                     Support of most Linux modern distributions (RHEL, SUSE, Debian, Ubuntu), Windows, MacOS X, AIX or Solaris 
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
                                     Group ​Enterprise levels of security built into every layer of data backup softwareinto breakout rooms for team collaboration. Use breakout rooms to encourage small group discussion among viewers.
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
                                     Allows enterprise data backup to disk, tape, robotic media libraries and cloud 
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
                                     Multiple Native Hypervisor support: VMware, Hyper-V, Xen, Proxmox, KVM, Red Hat Virtualization 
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
                                     Advanced self service backup for hosting companies, MSPs, IaaS and BaaS providers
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


        <!-- ====== start timeline ====== -->
        <section class="timeline section-padding" style="padding: 10px 0 !important;">
            <div class="container">
                <center><img src="assets/img/solutions/BC-2.PNG" alt="" style="width: 80%; height: 80%;"></center>
                
            </div>
        </section>
        <!-- ====== end timeline ====== -->

        <!-- ====== start features ====== -->
        <section class="features style-10">
            <div class="content">
                <div class="row gx-0">
                    <div class="col-lg-3 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/icons/features/18.png" alt="">
                            </div>
                            <div class="info">
                               
                                <h4> Enterprise data backup software performance </h4>
                                <p> To achieve nearly limitless scalability on your corporate systems and network resources while harnessing the full capability of your infrastructure. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/icons/features/19.png" alt="">
                            </div>
                            <div class="info">
                               
                                <h4> Lower Total Cost of Ownership </h4>
                                <p> No high license fees and license-based maintenance costs. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/icons/features/20.png" alt="">
                            </div>
                            <div class="info">
                                
                                <h4> Zero Risk </h4>
                                <p> Support subscription package that offers up to 24/7 online assistance, knowledge base, patches, and updates. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/icons/features/21.png" alt="">
                            </div>
                            <div class="info">
                               
                                <h4> No Vendor Lock-in </h4>
                                <p> Return control to yourself so you can make the best decisions, rather than being held hostage by a proprietary vendor every time you wish to enhance features or scale up. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end features ====== -->

        <!-- ====== start choose-us ====== -->
        <section class="choose-us style-8 section-padding" style="padding: 50px 0 !important;">
            <div class="container">
                <div class="row gx-0 justify-content-between">
                    <div class="col-lg-6">
                        <div class="info">
                           
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> Backup & recovery </h6>
                                <h2 class="wow fadeInUp mb-20"> Modern Data Center Backup and Recovery</h2>
                            </div>
                            <ul class="mt-30">
                                <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Virtual Environment Backup </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Database Backup </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Container Environment Backup </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Windows Environment </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Snapshot Management </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Deduplication and compression </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Backup Policies </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">MSP and Hosting Companies </p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Endpoint Features</p>
                                 </li>
                                 <li class="wow fadeInUp" style="margin: 10px 0;"> 
                                    <img style="width: 20px; -webkit-margin-end: 15px;" src="assets/img/about/icon3.svg" alt="" class="icon">
                                    <p style="display: inline; font-size: 16px; */
                                    /* font-weight: 500; */
                                    /* color: #000;">Management and GUI's </p>
                                 </li>
                            </ul>
                            
                        </div>
                        
                    </div>
                    <div class="col-lg-6">
                        <div class="img mt-5 mt-lg-0 wow fadeIn">
                            <img src="assets/img/header/3d_vector_head8.svg" alt="">
                            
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