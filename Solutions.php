<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Solutions | Enterprise Digital Excellence</title>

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

    <style>
        :root {
            --primary-dark: #0f172a;
            --accent-blue: #3b82f6;
            --card-bg: #ffffff;
        }

        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }

        /* Professional Hero */
        header.style-10 {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 140px 0 180px;
            position: relative;
        }

        header.style-10 .info h1 { font-weight: 800; letter-spacing: -1px; margin-bottom: 20px; }
        header.style-10 .info p { font-size: 1.15rem; color: #94a3b8; max-width: 800px; margin: 0 auto; line-height: 1.8; }

        /* Overlapping Solution Grid */
        .solutions-overlap { margin-top: -100px; position: relative; z-index: 10; padding-bottom: 80px; }

        .project-item.card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: var(--card-bg) !important;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .project-item.card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .project-img { height: 180px; overflow: hidden; border-top-left-radius: 12px; border-top-right-radius: 12px; }
        .project-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .project-item.card:hover .project-img img { transform: scale(1.1); }

        .project-content { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .project-content h6 { font-weight: 700; color: var(--primary-dark); font-size: 1rem; line-height: 1.4; margin-bottom: 15px; }

        .details-link {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--accent-blue);
            text-decoration: none;
            display: flex;
            align-items: center;
            margin-top: auto;
        }

        .details-link i { margin-left: 6px; transition: transform 0.2s; }
        .project-item.card:hover .details-link i { transform: translateX(4px); }
    </style>
</head>

<body>

    <?php include "include/sidemenu.php"; ?>

    <div class="navs-container">
        <?php include "include/top-navbar.php"; ?>
        <?php include "include/navbar.php"; ?>
    </div>

    <header class="style-10">
        <div class="container text-center">
            <div class="info">
                <h1 class="wow fadeInUp text-white">Advanced Enterprise Solutions</h1>
                <p class="wow fadeInUp" data-wow-delay=".2s">
                    Empower your organization with a robust suite of digital tools designed for security, 
                    seamless operations, and scalable management.
                </p>
            </div>
        </div>
    </header>

    <main>
        <section class="service solutions-overlap">
            <div class="container">
                <div class="row g-4">
                    
                    <?php
                    // Array of 14 Solutions
                    $solutions = [
                        ["id" => "UTM", "name" => "Unified Threat Management", "img" => "header/header-utm.jpg"],
                        ["id" => "CMS", "name" => "Campus Management System", "img" => "header/Header-CMS.jpg"],
                        ["id" => "ERP", "name" => "Enterprise Resource Planning", "img" => "erp/01.jpg"],
                        ["id" => "VCS", "name" => "Virtual Conferencing System", "img" => "vcs/01.jpg"],
                        ["id" => "PAC", "name" => "Proxy Auto-Configuration", "img" => "pac/01.jpg"],
                        ["id" => "SIEM", "name" => "Security Incident & Event Management", "img" => "siem/01.jpg"],
                        ["id" => "NMS", "name" => "Network Monitoring System", "img" => "nms/01.jpg"],
                        ["id" => "DRW", "name" => "Digital Remote Workspace", "img" => "drw/drw-01.jpg"],
                        ["id" => "IAM", "name" => "Identity & Access Management", "img" => "iam/02.jpg"],
                        ["id" => "SOAR", "name" => "Security Orchestration & Response", "img" => "soar/01.jpg"],
                        ["id" => "ITSM", "name" => "IT Service Management", "img" => "itsm/01.jpg"],
                        ["id" => "NAC", "name" => "Network Access Control", "img" => "nac/01.jpg"],
                        ["id" => "AAA", "name" => "Authentication & Accounting", "img" => "aaa/07.jpg"],
                        ["id" => "PAM", "name" => "Privileged Access Management", "img" => "pam/01.jpg"]
                    ];

                    $delay = 0.1;
                    foreach ($solutions as $item): 
                    ?>
                    <div class="col-md-6 col-lg-3 wow fadeInUp" data-wow-delay="<?= $delay ?>s">
                        <div class="project-item card">
                            <a href="<?= $item['id'] ?>" class="text-decoration-none">
                                <div class="project-img">
                                    <img src="assets/img/<?= $item['img'] ?>" alt="<?= $item['name'] ?>">
                                </div>
                                <div class="project-content">
                                    <h6><?= $item['name'] ?></h6>
                                    <span class="details-link">Learn More <i class="bi bi-arrow-right"></i></span>
                                </div>
                            </a>
                        </div>
                    </div>
                    <?php 
                    $delay += 0.05; // Slightly increment delay for each card
                    endforeach; 
                    ?>

                </div>
            </div>
        </section>
    </main>

    <?php include "include/footer.php"; ?>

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