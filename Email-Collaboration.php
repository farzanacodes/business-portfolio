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
    <title>Email Collaboration</title>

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
                            <img src="assets/img/solutions/EC-1.PNG" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info px-lg-5">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> Email </h6>
                                <h2 class="mb-20 wow fadeInUp"> Email <span>Collaboration</span> </h2>
                            </div>
                            
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="abt1" role="tabpanel">
                                    <p class="text" style="text-align: justify;"> Email, a Synacor product, is an email and collaboration platform that includes contacts, calendar, tasks, instant messaging and file sharing, plus add-ons such as videoconferencing, document creation and file storage. Email powers hundreds of millions of mailboxes in 140+ countries and is offered through more than 500 BSPs and 2000 channel partners. Enterprises, governments and service providers trust Email. Email can be deployed in the cloud, on-premises (private cloud) or as a hybrid service. </p>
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
                                <h2 class="mb-20 wow fadeInUp"> Key <span>Features</span> </h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0">
                                <h5>
                                Modern, Responsive User interface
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
                                3rd Party Integrations for Extensibility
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
                                New Zimlet Framework for Customization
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
                                Dependable Server Infrastructure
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
                                Classic UI for Easy Adoption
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
                                Easy Upgrade, No Migration Needed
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


        <!-- ====== start services ====== -->
        <section class="services section-padding style-6">
            <div class="container">
                <div class="section-head style-9 mb-40">
                    <h6 class="wow fadeInUp"> Features </h6>
                    <h2 class="mb-20 wow fadeInUp"> Advance Administration <span>Features</span> </h2>
                </div>
            </div>
            <div class="content">
                <div class="services-slider position-relative style-6">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/16.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Realtime Backup and Restore</h5>
                                        
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/15.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Simplified Delegated Admin</h5>
                                       
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/14.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Hierarchical Storage Management</h5>
                                       
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/20.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Hierarchical Address Book (HAB)</h5>
                                        
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/18.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Packaging System</h5>
                                        
                                    </div>
                                </a>
                            </div>
                            <div class="swiper-slide">
                                <a href="#" class="service-card style-6">
                                    <div class="icon">
                                        <img src="assets/img/icons/serv_icons/19.png" alt="">
                                    </div>
                                    <div class="info">
                                        <h5>Archiving and Discovery</h5>
                                        
                                    </div>
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </div>
               
            </div>
        </section>
        <!-- ====== end services ====== -->

        <!-- ====== start team ====== -->
        <section class="team section-padding style-6">
            <div class="content">
                <div class="container">
                    <div class="row items align-items-end mb-50">
                        <div class="col-lg-7">
                       
                        </div>
                       
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-sm-6" style="margin-bottom: 40px;">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                                
                                <div class="info">
                                    <h3 class="mb-20">ABQ Service</h3>
                                    <small style="font-size: 16px !important;">Allow granular control of which mobile devices can connect to the server. Zimbra admin keep track of all mobile devices in their network</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6" style="margin-bottom: 40px;">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                                
                                <div class="info">
                                    <h3 class="mb-20">Mobile Svnc</h3>
                                    <small style="font-size: 16px !important;">Provides the latest version of Exchange ActiveSync (EAS). Users can sync their mailbox, calendar, contacts and tasks to their mobile devices.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6" style="margin-bottom: 40px;">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                               
                                <div class="info">
                                    <h3 class="mb-20">Exchange Web Services</h3>
                                    <small style="font-size: 16px !important;">Users can connect their Zimbra mailbox in their favorite Apple Operating System</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6" style="margin-bottom: 40px;">
                            <div class="team-card style-6">
                                
                                <div class="info">
                                    <h3 class="mb-20">Zimbra Connector for Outlook</h3>
                                    <small style="font-size: 16px !important;">Zimbra provides a MAPI connector that allows users to see their entire Zimra mailbox right in outlook</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6" style="margin-bottom: 40px;">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                                
                                <div class="info">
                                    <h3 class="mb-20">SSL SNI for HTTPS</h3>
                                    <small style="font-size: 16px !important;">Allows the server to present multiple certificates on the same IP address and TCP port number. Multiple hostnames can be served over HTTPS from the same IP address</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6" style="margin-bottom: 40px;">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                                
                                <div class="info">
                                    <h3 class="mb-20">Postscreen for Zimra MTA boosts Email</h3>
                                    <small style="font-size: 16px !important;">Leaves more SMTP server processes available for legitimate clients, and delays the onset of server overload conditions</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6" style="margin-bottom: 40px;">
                            <div class="team-card mb-30 mb-lg-0 style-6">
                               
                                <div class="info">
                                    <h3 class="mb-20">S/MIME Digital Signatures and Encryption</h3>
                                    <small style="font-size: 16px !important;">Crypyographic security services for email: authentication, message integrity, non-repudiation of origin and privacy and data security</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6" style="margin-bottom: 40px;">
                            <div class="team-card style-6">
                                
                                <div class="info">
                                    <h3 class="mb-20">Two-factor Authentication</h3>
                                    <small style="font-size: 16px !important;">Users mailbox will be more secure with the extra login layer</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    

                    
                </div>
            </div>
        </section>
        <!-- ====== end team ====== -->

        <!-- ====== start blog ====== -->
        <section class="blog style-10 section-padding bg-light">
            <div class="container">
                <div>
                    <div class="row">
                        <div class="col-lg-8">
                        <div class="section-head style-9 mb-40">
                            <h6 class="wow fadeInUp"> Solution </h6>
                            <h2 class="mb-20 wow fadeInUp"> Best Solutions</h2>
                        </div>
                        </div>
                        
                    </div>
                </div>
                <div class="contact">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="blog-card">
                                <div class="img">
                                    <img src="assets/img/blog/18.png" alt="" class="">
                                </div>
                                <div class="info">
                                    <h5> <a href="#"> Connect </a> </h5>
                                    <p> Available for purchase​ for Network Edition. Keep your team connected by collaborating in one place with 1:1 and group chat, group and channel video calls, file sharing and screen sharing.</p>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="cards">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="blog-card mt-4 mt-lg-0">
                                            <div class="info w-100">
                                                <h5> <a href="#"> Drive </a> </h5>
                                                <p> Complete file sharing & storage system right in the Web Client. Integrated with Docs, Drive replaces the old “Briefcase”. </p>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="blog-card mt-4 mt-lg-0">
                                            <div class="info w-100">
                                                <h5> <a href="#"> Docs </a> </h5>
                                                <p> With Docs, users can create and collaborate real-time using documents, spreadsheets, and presentations right inside the Web Client. The Docs feature is based on LibreOffice. </p>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end blog ====== -->

        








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