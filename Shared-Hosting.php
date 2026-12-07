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
    <title>Shared Hosting</title>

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

    <header class="hero-header position-relative overflow-hidden" style="background: #0f172a; min-height: 80vh; display: flex; align-items: center;">
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at 20% 30%, rgba(13, 110, 253, 0.15) 0%, transparent 50%);"></div>
        
        <div class="navs-container position-absolute top-0 w-100" style="z-index: 1000;">
            <?php include "include/hosting-link.php"; ?>
        </div>

        <div class="container position-relative" style="z-index: 2; padding-top: 80px;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <span class="badge rounded-pill bg-primary mb-3 px-3 py-2 text-uppercase fw-bold" style="letter-spacing: 1px;">Enterprise Cloud Solutions</span>
                        <h1 class="display-3 fw-bold text-white mb-4">
                            Cloud Performance <span class="text-primary-gradient">Redefined.</span>
                        </h1>
                        <p class="lead text-white-50 mb-5 fs-5">
                            Get the scalability of the cloud with the simplicity of shared hosting. Intralogyc provides high-availability infrastructure designed for growth, speed, and uncompromising security.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#features" class="btn btn-primary btn-lg px-5 py-3 shadow-lg fw-bold">Explore Features</a>
                            <a href="#service-offer" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold">Why Intralogyc?</a>
                        </div>
                        <div class="row mt-5 pt-4 border-top border-secondary mb-50">
                            <div class="col-4">
                                <h4 class="text-white fw-bold mb-0">99.9%</h4>
                                <small class="text-white-50">Uptime</small>
                            </div>
                            <div class="col-4">
                                <h4 class="text-white fw-bold mb-0">24/7</h4>
                                <small class="text-white-50">Support</small>
                            </div>
                            <div class="col-4">
                                <h4 class="text-white fw-bold mb-0">SSD</h4>
                                <small class="text-white-50">Storage</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-img-wrapper position-relative text-center">
                        <img src="assets/img/shared-hosting/img-1.png" alt="Cloud Hosting" class="img-fluid floating-animation relative-z-1" style="max-width: 90%;">
                        <div class="glass-card position-absolute top-50 start-0 translate-middle-y p-3 rounded-4 d-none d-xl-block">
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-sm bg-success rounded-circle"></div>
                                <span class="text-white fw-medium">All Systems Operational</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="intro-section py-5" style="margin-top: 60px;">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="info pe-lg-5">
                            <h6 class="text-uppercase fw-bold text-primary mb-3" style="letter-spacing: 2px;">Next-Gen Infrastructure</h6>
                            <h2 class="display-5 fw-bold mb-4">Cloud Hosting | Shared Hosting</h2>
                            <p>
                                Shared cloud hosting is an ideal solution for businesses and individuals looking for 
                                an affordable, yet powerful way to host their websites and applications. At Intralogyc, 
                                we offer shared cloud hosting services that combine the cost-effectiveness of shared 
                                hosting with the scalability and flexibility of the cloud.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <div class="img-wrapper position-relative">
                            <img src="assets/img/shared-hosting/img-1.png" alt="Cloud Infrastructure" class="img-fluid floating-anim" style="max-height: 500px;">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="features section-padding py-5" id="features" style="background-color: #f8fafc;">
            <div class="container py-5">
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8 text-center">
                        <div class="section-head mb-40">
                            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(13, 110, 253, 0.1); color: #0d6efd;">SERVICES</span>
                            <h2 class="fw-bold display-6">Our Shared Cloud Hosting Services</h2>
                            <p class="text-muted mt-2">Enterprise features tailored for your growth</p>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4 rounded-4 hover-top transition">
                            <div class="icon-box mb-4" style="width: 60px;">
                                <img src="assets/img/shared-hosting/1.png" alt="" class="img-fluid">
                            </div>
                            <h5 class="fw-bold mb-3">Resource Scalability</h5>
                            <p class="text-muted mb-0">Easily scale your hosting resources up or down based on your website's traffic and requirements, ensuring optimal performance at all times.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4 rounded-4 hover-top transition">
                            <div class="icon-box mb-4" style="width: 60px;">
                                <img src="assets/img/shared-hosting/2.png" alt="" class="img-fluid">
                            </div>
                            <h5 class="fw-bold mb-3">Cost Efficiency</h5>
                            <p class="text-muted mb-0">Share the cost of cloud infrastructure with other users, making it a budget-friendly option for small to medium-sized businesses.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4 rounded-4 hover-top transition">
                            <div class="icon-box mb-4" style="width: 60px;">
                                <img src="assets/img/shared-hosting/3.png" alt="" class="img-fluid">
                            </div>
                            <h5 class="fw-bold mb-3">Reliability</h5>
                            <p class="text-muted mb-0">Benefit from the high availability of cloud hosting, with redundancy and failover mechanisms in place to keep your website up and running.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4 rounded-4 hover-top transition">
                            <div class="icon-box mb-4" style="width: 60px;">
                                <img src="assets/img/shared-hosting/4.png" alt="" class="img-fluid">
                            </div>
                            <h5 class="fw-bold mb-3">Security</h5>
                            <p class="text-muted mb-0">Enjoy peace of mind with robust security measures, including firewalls, malware scanning, and SSL certificates to protect your data.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm p-4 rounded-4 hover-top transition">
                            <div class="icon-box mb-4" style="width: 60px;">
                                <img src="assets/img/shared-hosting/5.png" alt="" class="img-fluid">
                            </div>
                            <h5 class="fw-bold mb-3">Easy Management</h5>
                            <p class="text-muted mb-0">Manage your hosting environment with user-friendly control panels and tools, making it easy to configure and maintain your website.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about py-5" id="service-offer">
            <div class="container py-5">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7 order-2 order-lg-1">
                        <div class="info">
                            <h6 class="text-uppercase fw-bold text-primary mb-3" style="letter-spacing: 2px;">Expertise</h6>
                            <h2 class="fw-bold display-6 mb-4">Why Choose Intralogyc for Shared Cloud Hosting?</h2>
                            
                            <div class="accordion custom-accordion" id="accordionExample">
                                <div class="accordion-item border-0 mb-3 shadow-sm rounded-3 overflow-hidden">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                            Affordable Solutions
                                        </button>
                                    </h2>
                                    <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                                        <div class="accordion-body text-muted" style="text-align: justify;">
                                            Our shared cloud hosting plans are designed to provide maximum value at an affordable price, making it accessible for a wide range of users.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0 mb-3 shadow-sm rounded-3 overflow-hidden">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                            Expert Support
                                        </button>
                                    </h2>
                                    <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                        <div class="accordion-body text-muted" style="text-align: justify;">
                                            Our dedicated support team is available 24/7 to assist you with any questions or issues, ensuring a hassle-free hosting experience.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0 mb-3 shadow-sm rounded-3 overflow-hidden">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                            Performance and Uptime
                                        </button>
                                    </h2>
                                    <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                        <div class="accordion-body text-muted" style="text-align: justify;">
                                            We use state-of-the-art infrastructure to ensure high performance and uptime for your website, giving you and your visitors a seamless experience.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0 mb-3 shadow-sm rounded-3 overflow-hidden">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                            Flexibility
                                        </button>
                                    </h2>
                                    <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                        <div class="accordion-body text-muted" style="text-align: justify;">
                                            With a range of plans and customization options, our shared cloud hosting can accommodate websites of various sizes and complexities.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 order-1 order-lg-2 text-center">
                        <img src="assets/img/shared-hosting/img-2.png" alt="Support Team" class="img-fluid rounded-4 shadow-lg">
                    </div>
                </div>
            </div>
        </section>
    </main>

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
