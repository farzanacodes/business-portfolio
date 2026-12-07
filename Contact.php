<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="author" content="Intra Logyc" />

    <title>Contact</title>

    <link rel="shortcut icon" href="assets/img/intra-logyc-logo.png" title="Favicon" sizes="16x16" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">

    <link rel="stylesheet" href="assets/css/lib/bootstrap.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/lib/all.min.css" />
    <link rel="stylesheet" href="assets/css/lib/animate.css" />
    <link rel="stylesheet" href="assets/css/lib/jquery-ui.min.css" />
    <link rel="stylesheet" href="assets/css/lib/jquery.fancybox.css" />
    <link rel="stylesheet" href="assets/css/lib/lity.css" />
    <link rel="stylesheet" href="assets/css/lib/swiper.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />

    <style>
        :root { --blue-corp: #0052cc; --bg-light: #f8f9fa; }
        .color-blue7 { color: var(--blue-corp); }
        .bg-blue7 { background-color: var(--blue-corp); }
        
        /* Custom Styles */
        .feat-card, .team-card, .service-card { transition: all 0.4s ease; border: none; }
        .feat-card:hover, .team-card:hover, .service-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
        
        .icon-circle { width: 70px; height: 70px; background: rgba(0, 123, 255, 0.1); border-radius: 50%; color: var(--blue-corp); display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 20px; }
        
        /* Auth Flow Line */
        .flow-line { position: absolute; top: 80px; left: 5%; right: 5%; height: 2px; background: #e9ecef; z-index: 1; }
        
        /* Form Styling */
        .form-control:focus { border-color: var(--blue-corp); box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.1); }
        .nav-pills .nav-link.active { background-color: var(--blue-corp) !important; box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3); }
    
        /* Form Card Layout Tweaks */
        .contact-form-card {
            border: 1px solid #e9ecef !important;
            background-color: #ffffff;
        }
        .form-control, .form-select {
            border: 1px solid #ced4da;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0052cc;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
        }
        .bg-darkBlue2 {
            background-color: #07122a; 
            transition: opacity 0.3s ease;
        }
        .bg-darkBlue2:hover {
            opacity: 0.9;
            color: #fff;
        }
    </style>
</head>

<body class="home-style-9">
    
    <?php include "include/sidemenu.php"; ?>

    <div class="navs-container">
        <?php include "include/top-navbar.php"; ?>
        <?php include "include/navbar.php"; ?>
    </div>

    <section class="inner-header position-relative overflow-hidden" style="background-image: linear-gradient(rgba(7, 18, 42, 0.85), rgba(7, 18, 42, 0.85)), url('assets/img/about/contact.jpg'); background-size: cover; background-position: center; padding: 120px 0;">
        <div class="container text-center text-white">
            <div class="links mb-3">
                <a href="Home" class="text-white opacity-7 text-decoration-none"> Home </a>
                <span class="mx-2 opacity-5"> / </span>
                <a href="Contact" class="text-white text-decoration-none"> Contact </a>
            </div>
            <h1 class="display-4 fw-bold mb-3">Transforming IT <span class="color-blue7">Infrastructure</span></h1>
            <p class="lead opacity-7">Your ingenious ideas, our state-of-the-art implementation.</p>
        </div>
    </section>

    <section class="contact section-padding bg-white" id="contact-sec">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="section-head mb-40">
                        <h2 class="fw-bold">Get In <span class="color-blue7">Touch</span></h2>
                        <p class="text-muted">We typically respond within 24 hours.</p>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="icon me-3 color-blue7 fs-4"><i class="bi bi-whatsapp"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0">WhatsApp</h6>
                            <a href="https://wa.me/601156555665" target="_blank" class="text-decoration-none text-dark small">(+60) 11 5655 5665</a>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="icon me-3 color-blue7 fs-4"><i class="bi bi-envelope"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0">Email</h6>
                            <a href="mailto:hello@intralogyc.com" class="text-decoration-none text-dark small">hello@intralogyc.com</a>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="icon me-3 color-blue7 fs-4"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0">Location</h6>
                            <a href="https://maps.google.com" target="_blank" class="text-decoration-none text-dark small">
                                F-69-2 Zenith Corporate Park, Jalan SS 7/26, <br>
                                Kelana Jaya, 47301 Petaling Jaya, <br>
                                Selangor, Malaysia
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="contact-form-card p-4 p-lg-5 border rounded-4 bg-white shadow-sm wow fadeInUp">
                        <form action="action/contact.php" class="form" method="post">
                            <p class="text-center text-danger fs-12px mb-30">The field is required mark as *</p>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group mb-20">
                                        <input type="text" name="name" class="form-control" placeholder="Name *" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-20">
                                        <input type="text" name="email" class="form-control" placeholder="Email Address *" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-20">
                                        <input type="text" name="phone" class="form-control" placeholder="Phone Number *" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group mb-20">
                                        <input type="text" name="company" class="form-control" placeholder="Company Name">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group mb-20">
                                        <select name="option" class="form-select" required>
                                            <option value="" disabled selected>Subject *</option>
                                            <option value="Enquiry">Enquiry</option>
                                            <option value="Feedback">Feedback</option>
                                            <option value="Compliance">Compliance</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group mb-20">
                                        <textarea rows="10" name="message" class="form-control" placeholder="How can we help you?"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-check d-flex align-items-start mt-30 mb-30">
                                        <input class="form-check-input flex-shrink-0 me-2 mt-1" type="checkbox" value="" id="flexCheckDefault">
                                        <div>
                                            <label class="form-check-label small d-block" for="flexCheckDefault" style="color: #0f172a; cursor: pointer;">
                                                I agree to receive other communications from Intralogyc.
                                            </label>
                                            <p style="font-size: 12px;" class="mb-0 text-muted mt-1">
                                                By clicking submit below, you consent to allow Intralogyc to store and process the personal information submitted above.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="g-recaptcha mb-15" data-sitekey="6LeMSnksAAAAAGuHZ-Tx7dbKsxTXOZXzjgFU2i57"></div>
                                </div>

                                <div class="col-lg-12 text-center">
                                    <button type="submit" class="butn bg-darkBlue2 border-0 rounded-3 text-white px-5 py-3">
                                        <span>Send Your Request</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.0326462085354!2d101.59190107604473!3d3.0860361535467266!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc4d3f3f268f7d%3A0x6b6c071d1822851d!2sZenith%20Corporate%20Park!5e0!3m2!1sen!2smy!4v1710000000000!5m2!1sen!2smy" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <?php include 'include/footer.php'; ?>

    <script src="assets/js/lib/jquery-3.0.0.min.js"></script>
    <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
    <script src="assets/js/lib/wow.min.js"></script>
    <script>
        $(document).ready(function() {
            if (typeof WOW !== 'undefined') {
                new WOW().init();
            }
        });
    </script>
</body>
</html>