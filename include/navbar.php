<!-- Mobile-Optimized Clean Accordion Text CSS (Desktop stays identical) -->
<style>
    /* ====================================================
       1. MOBILE & TABLET RESPONSIVE RULES (Accordion List)
    ==================================================== */
    @media (max-width: 991.98px) {
        /* Transform dropdown container into a transparent, flush inline block */
        .navbar-expand-lg .dropdown-menu {
            position: static !important;
            float: none !important;
            min-width: 100% !important;
            border-radius: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
            background-color: transparent !important; 
            border: none !important;
        }

        /* Forces mobile grids and side panels to drop and stack */
        .dropdown-menu .row, 
        .dropdown-menu [class^="col-"] {
            display: block !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        /* Hides promotional panels and side banners ONLY on mobile */
        .nav-side-promo {
            display: none !important;
        }
        
        /* Formats link rows into an indented clean vertical text list */
        .service-link-bar {
            display: block !important;
            padding: 10px 0 10px 25px !important; 
            background: transparent !important;
            border: none !important;
            text-decoration: none !important;
        }

        /* Hides icons ONLY on mobile */
        .service-link-bar .icon-box {
            display: none !important;
        }

        /* Hides secondary descriptions ONLY on mobile */
        .service-link-bar .text-content .desc {
            display: none !important; 
        }

        /* Forces clean, solid dark text color for mobile submenus */
        .service-link-bar .text-content .title,
        .service-link-bar .title {
            color: #0f172a !important; 
            font-size: 16px !important;
            font-weight: 400 !important; 
            display: block !important;
        }

        /* Drops panel height constraints on mobile screens */
        .scroll-wrapper {
            max-height: none !important;
            overflow-y: visible !important;
        }
    }

    /* ====================================================
       2. DESKTOP ONLY PANEL RULES (Unchanged Mega Menu Panels)
    ==================================================== */
    @media (min-width: 992px) {
        .service-navbar { min-width: 780px !important; }
        .solution-navbar { min-width: 950px !important; }
        
        .scroll-wrapper {
            max-height: 480px;
            overflow-y: auto;
        }
        .scroll-wrapper::-webkit-scrollbar {
            width: 6px;
        }
        .scroll-wrapper::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .scroll-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
    }
</style>

<!-- Main Navigation Header -->
<nav class="navbar navbar-expand-lg navbar-dark style-9">
    <div class="container content">
        <a class="navbar-brand" href="Home">
            <img src="assets/img/intra-logyc-logo.png" alt="" class="navbar-imgh">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="background-image: url('assets/img/icons/list.png') !important;"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav m-auto mb-2 mb-lg-0 ps-lg-4">
                <li class="nav-item">
                    <a class="nav-link" href="Home">Home</a>
                </li>
                
                <!-- Services Dropdown Option -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownServices" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Services
                    </a>
                    <ul class="dropdown-menu service-navbar border-0 shadow-lg" aria-labelledby="navbarDropdownServices" style="padding: 0; border-radius: 24px; overflow: hidden;">
                        <div class="container-fluid p-0">
                            <div class="row g-0">
                                <!-- Desktop Left Promotional Card (HIDDEN ON MOBILE) -->
                                <div class="col-lg-4 d-none d-lg-block nav-side-promo p-4 bg-light">
                                    <h6 class="text-uppercase fw-bold mb-3" style="letter-spacing: 2px; font-size: 11px; color: #0052cc;">Services</h6>
                                    <h4 class="fw-black mb-4" style="color: #0f172a; line-height: 1.3;">Innovating for your digital future.</h4>
                                    <p class="small text-muted mb-4">Explore our comprehensive range of specialized IT services tailored for your growth.</p>
                                    <a href="Services" class="view-all-btn">Explore All Services →</a>
                                </div>

                                <!-- Desktop Right Links Grid -->
                                <div class="col-lg-8 nav-links-area p-2 p-lg-4">
                                    <div class="row g-0">
                                        <div class="col-lg-6">
                                            <a href="IT-Security-Solutions" class="service-link-bar">
                                                <div class="icon-box me-3"><i class="fas fa-shield-alt"></i></div>
                                                <div class="text-content">
                                                    <span class="title d-block fw-bold">IT Security Solutions</span>
                                                    <span class="desc small text-muted">Protect your assets.</span>
                                                </div>
                                            </a>
                                            <a href="IT-Related-Products" class="service-link-bar">
                                                <div class="icon-box me-3"><i class="fas fa-microchip"></i></div>
                                                <div class="text-content">
                                                    <span class="title d-block fw-bold">IT Related Products</span>
                                                    <span class="desc small text-muted">Hardware & Software.</span>
                                                </div>
                                            </a>
                                            <a href="Technology-Consulting" class="service-link-bar">
                                                <div class="icon-box me-3"><i class="fas fa-lightbulb"></i></div>
                                                <div class="text-content">
                                                    <span class="title d-block fw-bold">Technology Consulting</span>
                                                    <span class="desc small text-muted">Strategic planning.</span>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-lg-6">
                                            <a href="Services-&-Maintenance" class="service-link-bar">
                                                <div class="icon-box me-3"><i class="fas fa-tools"></i></div>
                                                <div class="text-content">
                                                    <span class="title d-block fw-bold">Services and Maintenance</span>
                                                    <span class="desc small text-muted">24/7 Support.</span>
                                                </div>
                                            </a>
                                            <a href="Web-Development" class="service-link-bar">
                                                <div class="icon-box me-3"><i class="fas fa-code"></i></div>
                                                <div class="text-content">
                                                    <span class="title d-block fw-bold">Web Development</span>
                                                    <span class="desc small text-muted">Custom applications.</span>
                                                </div>
                                            </a>
                                            <a href="Cloud-Hosting" class="service-link-bar">
                                                <div class="icon-box me-3"><i class="fas fa-cloud"></i></div>
                                                <div class="text-content">
                                                    <span class="title d-block fw-bold">Cloud Hosting</span>
                                                    <span class="desc small text-muted">Scalable infrastructure.</span>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </ul>
                </li>

                <!-- Solutions Dropdown Option -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownSolutions" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Solutions
                    </a>
                    <ul class="dropdown-menu solution-navbar p-0 border-0 shadow-lg" aria-labelledby="navbarDropdownSolutions" style="border-radius: 24px; overflow: hidden;">
                        <div class="container-fluid p-0">
                            <div class="row g-0">
                                <!-- Desktop Left Banner Card (HIDDEN ON MOBILE) -->
                                <div class="col-lg-4 d-none d-lg-block nav-side-promo flex-column justify-content-between p-4 bg-light">
                                    <div>
                                        <h6 class="text-uppercase fw-bold mb-3" style="letter-spacing: 2px; font-size: 11px; color: #0052cc;">Solutions</h6>
                                        <p class="text-muted small mb-3">Comprehensive cybersecurity and enterprise management tools designed for modern scale.</p>
                                        <img src="/intralogyc/assets/img/digital marketing.jpg" class="img-fluid rounded" alt="Promo">
                                    </div>
                                    <div class="mt-4">
                                        <a href="Solutions" class="view-all-btn text-decoration-none">View All Solutions <i class="fas fa-arrow-right ms-1"></i></a>
                                    </div>
                                </div>

                                <!-- Desktop Scrollable Links Area -->
                                <div class="col-lg-8 scroll-wrapper p-2 p-lg-4"> 
                                    <div class="nav-links-area">
                                        <div class="row g-0">
                                            <div class="col-lg-12">
                                                <a href="UTM" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-shield-alt"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Unified Threat Management</span>
                                                        <span class="desc small text-muted">Complete network security and firewall protection.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="CMS" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-university"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Campus Management System</span>
                                                        <span class="desc small text-muted">Integrated platform for educational institutions.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="ERP" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-briefcase"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Enterprise Resource Planning</span>
                                                        <span class="desc small text-muted">Manage business processes in real-time.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="VCS" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-video"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Virtual Conferencing System</span>
                                                        <span class="desc small text-muted">High-definition remote meeting solutions.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="PAC" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-network-wired"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Proxy Auto-Configuration</span>
                                                        <span class="desc small text-muted">Optimized web traffic routing and security.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="SIEM" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-microchip"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Security Incident and Event Management</span>
                                                        <span class="desc small text-muted">Security Incident and Event Management.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="NMS" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-desktop"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Network Monitoring System</span>
                                                        <span class="desc small text-muted">Monitor health and performance of network.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="DRW" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-laptop-house"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Digital Remote Workspace</span>
                                                        <span class="desc small text-muted">Empower your remote workforce securely.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="IAM" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-user-shield"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Identity and Access Management</span>
                                                        <span class="desc small text-muted">Secure identity and permission control.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="SOAR" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-robot"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Security Orchestration, Automation and Response</span>
                                                        <span class="desc small text-muted">Security Orchestration and Automation.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="ITSM" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-tools"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Incident & Asset Management</span>
                                                        <span class="desc small text-muted">ITIL-based service delivery management.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="NAC" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-key"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Network Access Control</span>
                                                        <span class="desc small text-muted">Enforce security policies on all devices.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="AAA" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-lock"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">AAA System</span>
                                                        <span class="desc small text-muted">Authentication, Authorization, Accounting.</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="PAM" class="service-link-bar">
                                                    <div class="icon-box me-3"><i class="fas fa-user-lock"></i></div>
                                                    <div class="text-content">
                                                        <span class="title fw-bold">Privileged Access Management</span>
                                                        <span class="desc small text-muted">Secure access for administrative accounts.</span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="scroll-hint d-none d-lg-block mt-2 text-center text-muted small">
                                        <i class="fas fa-chevron-down"></i> Scroll for more
                                    </div>
                                </div>
                            </div>
                        </div>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="About">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Contact">Contact</a>
                </li>
            </ul>

            <!-- Right-Side Utilities -->
            <div class="nav-side mt-3 mt-lg-0">
                <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center">
                    <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
                    <script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
                    <a href="" onclick="Calendly.initPopupWidget({url: 'https://calendly.com/farzanajohari12/30min'});return false;" 
                        class="btn bg-darkBlue2 text-white border rounded-3 px-4 py-2 w-100 w-lg-auto text-center" style="border-color: white !important; text-decoration: none;">
                        Schedule A Meeting <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    // Prevents mobile collapse actions when clicking within submenus
    document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
        menu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
</script>