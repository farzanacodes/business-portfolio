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
    <title>ERP</title>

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
                url('assets/img/erp/01.jpg'); 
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
                            <a href="Solutions" class="text-white text-decoration-none"> Solutions </a>
                        </div>
                        <h2 class="display-4 fw-bold mb-3"> Enterprise Resource Planning <span class="color-orange1">(ERP)</span> </h2>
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
                        <div class="img-container mb-4 mb-lg-0 wow fadeIn">
                            <img src="assets/img/erp/01.jpg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> ERP </h6>
                                <h2 class="wow fadeInUp"> Enterprise Resource Planning </h2>
                            </div>
                            <p class="color-666 wow fadeInUp" style="text-align: justify;"> <b>Enterprise Resource Planning (ERP)</b> is a type of software that organizations use to manage and integrate various business processes. It enables the seamless flow of information across departments, such as finance, human resources, procurement, manufacturing and many more. ERP systems provide a centralized database and a unified platform, allowing businesses to streamline operations, improve collaboration and make data-driven decisions. </p>

                            <br>

                            <p class="color-666 wow fadeInUp" style="text-align: justify;">At Intra Logyc, we offer a wide range of modules that cover various business functions and processes. Users can select and implement the modules that best suit their specific needs.</p>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="about style-13 section-padding bg-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="info">
                            <div class="section-head style-9 mb-60 text-center">
                                <p class="color-blue7 mb-10"> Overview </p>
                                <h2 class="wow fadeInUp">
                                    Enterprise Resource Planning (ERP)
                                </h2>
                            </div>

                            <div class="p-4 p-md-5 mb-50 border-0 rounded-4 shadow-sm bg-light wow fadeInUp text-center">
                                <p class="color-666 fs-6 mb-0 mx-auto" style="max-width: 850px; line-height: 1.8;">
                                    <strong>ERP</strong> is the backbone of modern organizational management. By providing a centralized database and a unified platform, it enables a seamless flow of information across your entire business ecosystem—from finance to manufacturing—allowing for data-driven decisions and streamlined operations.
                                </p>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInLeft">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-chart-line color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Core Business Integration</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify;">
                                            Integrate finance, human resources, and procurement into a single source of truth. Eliminate silos and improve collaboration across every department in your organization.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="h-100 p-4 border-start border-4 border-blue7 bg-white shadow-sm wow fadeInRight">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="fas fa-cubes color-blue7 me-3" style="font-size: 20px;"></i>
                                            <h5 class="fw-bold mb-0">Customizable Modules</h5>
                                        </div>
                                        <p class="small color-666 mb-0" style="text-align: justify;">
                                            At Intra Logyc, we offer a modular approach. Select and implement only the specific functions that suit your unique business processes, ensuring a scalable and cost-effective solution.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-60 text-center wow fadeInUp">
                                <div class="col">
                                    <div class="p-3">
                                        <i class="fas fa-wallet d-block mb-2 color-blue7"></i>
                                        <span class="small fw-bold">Finance</span>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-3">
                                        <i class="fas fa-users d-block mb-2 color-blue7"></i>
                                        <span class="small fw-bold">HR</span>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-3">
                                        <i class="fas fa-shopping-cart d-block mb-2 color-blue7"></i>
                                        <span class="small fw-bold">Procurement</span>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-3">
                                        <i class="fas fa-industry d-block mb-2 color-blue7"></i>
                                        <span class="small fw-bold">Manufacturing</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start features ====== -->
        <!-- <section class="features style-10">
            <div class="content">
                <center>
                <div class="section-head style-9 mb-40 pt-100">
                    <h6 class="wow fadeInUp"> features </h6>
                    <h2 class="wow fadeInUp"> Key Features </h2>
                </div>
                </center>
                <div class="row gx-0">
                    
                    <div class="col-lg-4 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/erp/icon-1.png" alt="">
                            </div>
                            <div class="info">
                                <h4>Low cost </h4>
                               
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/erp/icon-2.png" alt="">
                            </div>
                            <div class="info">
                                <h4>Ease of Use </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/erp/icon-3.png" alt="">
                            </div>
                            <div class="info">
                                <h4> Offers a Comprehensive Selection of apps </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="style-10 section-padding bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="section-head text-center style-9 mb-60">
                            <p class="color-blue7 mb-10"> Enterprise Excellence </p>
                            <h2 class="wow fadeInUp"> The Core of Your Business Logic</h2>
                            <p class="color-666 mt-3 wow fadeInUp mx-auto" style="max-width: 700px;">
                                Our ERP infrastructure is engineered to unify departments, automate complex workflows, and provide real-time data transparency across your entire organization.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row gx-4 gy-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="feat-card-premium p-4 p-md-5 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" style="transition: all 0.3s ease; border-top: 5px solid #0052cc;">
                            <div class="icon-wrapper mb-4 d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background: rgba(0, 123, 255, 0.05); border-radius: 15px;">
                                <i class="fas fa-hand-holding-usd color-blue7" style="font-size: 28px;"></i>
                            </div>
                            <div class="info">
                                <h4 class="fw-bold mb-3">Optimized TCO</h4>
                                <p class="color-666 mb-0" style="line-height: 1.7; text-align: justify;">
                                    Reduce Total Cost of Ownership with a scalable pricing model that grows alongside your business, eliminating unnecessary overhead and licensing fees.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="feat-card-premium p-4 p-md-5 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.2s" style="transition: all 0.3s ease; border-top: 5px solid #0052cc;">
                            <div class="icon-wrapper mb-4 d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background: rgba(0, 123, 255, 0.05); border-radius: 15px;">
                                <i class="fas fa-user-check color-blue7" style="font-size: 28px;"></i>
                            </div>
                            <div class="info">
                                <h4 class="fw-bold mb-3">Frictionless Adoption</h4>
                                <p class="color-666 mb-0" style="line-height: 1.7; text-align: justify;">
                                    An intuitive, modern interface designed to minimize training time and maximize employee productivity from day one with user-centric design logic.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="feat-card-premium p-4 p-md-5 bg-white shadow-sm rounded-4 h-100 wow fadeInUp" data-wow-delay="0.4s" style="transition: all 0.3s ease; border-top: 5px solid #0052cc;">
                            <div class="icon-wrapper mb-4 d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background: rgba(0, 123, 255, 0.05); border-radius: 15px;">
                                <i class="fas fa-th-large color-blue7" style="font-size: 28px;"></i>
                            </div>
                            <div class="info">
                                <h4 class="fw-bold mb-3">Modular Scalability</h4>
                                <p class="color-666 mb-0" style="line-height: 1.7; text-align: justify;">
                                    A comprehensive library of integrated modules allowing you to activate the tools you need—from Finance to HR—exactly when your business demands it.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .feat-card-premium:hover {
                transform: translateY(-10px);
                box-shadow: 0 15px 30px rgba(0, 123, 255, 0.1) !important;
            }
        </style>
        <!-- ====== end features ====== -->

        <!-- ====== start modules ====== -->
        <!-- <section class="faq style-10 bg-light pt-100">
            <div class="container" style="margin-bottom: 100px;">
                <div class="mb-70">
                    <div class="row">
                        <div class="col-lg-8 section-head style-9">
                            <p class="color-blue7 mb-10">Modules </p>
                            <h2> Module Features</h2>
                        </div>
                    </div>
                </div>
                <div class="content overflow-hidden">
                    <div class="row gx-5">
                        <div class="col-lg-6">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl1" aria-expanded="true" aria-controls="collapseOne">
                                    Sales
                                    </button>
                                  </h2>
                                  <div id="cl1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p class="txt-justify">
                                        Automate operations and focus on customer relationships and revenue. Convert quotations into sales orders with a single click, or let the customer sign off on it with a simple electronic signature.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd2">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl2" aria-expanded="false" aria-controls="collapseTwo">
                                    CRM
                                    </button>
                                  </h2>
                                  <div id="cl2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p class="txt-justify">
                                        Track leads, close opportunities and get accurate forecasts. Schedule activities based on your sales scripts: calls, meetings, mailing, and quotations. Get all the information you need, directly on the opportunity: website pages viewed, mail received, etc.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="hd3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3" aria-expanded="false" aria-controls="collapseThree">
                                    Point of Sale
                                    </button>
                                  </h2>
                                  <div id="cl3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p class="txt-justify">
                                        Online or Offline Point of Sale stays reliable even if your connection is not. Set up new stores quickly and easily with just an internet connection. Then use your Point of Sale everywhere, anytime.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4" aria-expanded="false" aria-controls="collapseThree">
                                      Purchase
                                      </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Automate your purchasing workflow Automatically send RFQs to your suppliers based on your stock’s levels. Make smart purchase decisions using the best prices via supplier price lists & product availability.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl5" aria-expanded="false" aria-controls="collapseThree">
                                      Inventory
                                      </button>
                                    </h2>
                                    <div id="cl5" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Get the most efficient stocking method and improve all your internal operations. The double-entry inventory has no stock input, output or transformation. Instead, all operations are stock moves between locations.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl6" aria-expanded="false" aria-controls="collapseThree">
                                      Manufacturing (MRP)
                                      </button>
                                    </h2>
                                    <div id="cl6" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Control your productivity with real-time Overall Equipment Efficiency (OEE) reports and monitor the 6 big losses of TPM. Track maintenance KPIs like MTTR and MTBF. Create customized dashboards to monitor performance in real time.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl7" aria-expanded="false" aria-controls="collapseThree">
                                      Marketing Automation
                                      </button>
                                    </h2>
                                    <div id="cl7" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Create end-to-end customer journeys and use workflows to automate tasks such as moving a lead forward in your sales funnel, assigning engaged prospects to your sales team, updating a record and more.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl8" aria-expanded="false" aria-controls="collapseThree">
                                      Email Marketing
                                      </button>
                                    </h2>
                                    <div id="cl8" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Optimize your results by sending your campaigns to targeted groups within your database. Select leads, customers, or any other group from your contacts list by country, by date, by function, and more.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl9" aria-expanded="false" aria-controls="collapseThree">
                                      Social Marketing
                                      </button>
                                    </h2>
                                    <div id="cl9" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Plan, monitor, and analyze your accounts in one place. Find new customers and keep users engaged. Turn visitors into leads and customers into happy users.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                
                                 
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="accordion" id="accordionExample">
                               
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl10" aria-expanded="false" aria-controls="collapseThree">
                                      Website Builder
                                      </button>
                                    </h2>
                                    <div id="cl10" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Get smart propositions of design and perfect color combinations with Artificial Design Intelligence. From social media to push notifications and live chat, ERP is fully packed with all you need to boost your online activity.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl11" aria-expanded="false" aria-controls="collapseThree">
                                      eCommerce
                                      </button>
                                    </h2>
                                    <div id="cl11" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          With an integrated eCommerce platform, inventory and sales can easily be maintained via automatic stock adjustments and reporting.  Add product attributes such as color, size, or style to keep product lines easy to navigate.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl12" aria-expanded="false" aria-controls="collapseThree">
                                      Live Chat
                                      </button>
                                    </h2>
                                    <div id="cl12" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Keep conversation with your customers in ERP to allow multitasking when looking for important information in the backend. Access all information the same time the conversation window is open so you can give accurate and precise answers.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl13" aria-expanded="false" aria-controls="collapseThree">
                                      	Employees
                                      </button>
                                    </h2>
                                    <div id="cl13" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Oversee all important information for each department at a glance. Restrict visibility of sensitive information to just HR managers or make other information public for all employees to see such as employee directory.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl14" aria-expanded="false" aria-controls="collapseThree">
                                      Payroll
                                      </button>
                                    </h2>
                                    <div id="cl14" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Automate your payroll using payroll application. It is fully integrated with the accounting application. Application is customizable to match payroll needs in any country.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl15" aria-expanded="false" aria-controls="collapseThree">
                                      Time Off
                                      </button>
                                    </h2>
                                    <div id="cl15" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Keep track of the vacation days taken by each employee. Employees enter their requests and managers approve and validate them, all in just a few clicks. The agenda of each employee is updated accordingly.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl16" aria-expanded="false" aria-controls="collapseThree">
                                      	Project
                                      </button>
                                    </h2>
                                    <div id="cl16" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Schedule your teams across projects taking employees' holidays into account. Plan ahead for upcoming projects with forecasts based on comparable projects and estimate deadlines more accurately. Compare forecasts with real-time sheets for increased profitability.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl17" aria-expanded="false" aria-controls="collapseThree">
                                      Field Service
                                      </button>
                                    </h2>
                                    <div id="cl17" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Manage your workdays from anywhere, on any device. ERP works on any device connected to the internet and has been designed with mobile devices in mind. There is no need to install any software nor worry about device compatibility. Just open your web browser and get your work done!
                                          </p>
                                      </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl18" aria-expanded="false" aria-controls="collapseThree">
                                      Helpdesk
                                      </button>
                                    </h2>
                                    <div id="cl18" class="accordion-collapse collapse" aria-labelledby="headingThree"    data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                          <p class="txt-justify">
                                          Track, prioritize, and solve customer tickets. Organize your tickets the way you want with the amazing kanban view. Get an instant overview of your team's workload and check the status of a ticket based on your custom-tailored SLA rules.
                                          </p>
                                      </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            
        </section> -->
        <section class="faq style-10 pt-100 pb-100">
            <div class="container">
                <div class="section-head style-9 mb-70 text-center">
                    <p class="color-blue7 mb-10">Solutions Ecosystem</p>
                    <h2 class="display-5 fw-bold">Integrated Module Features</h2>
                    <p class="color-666 mt-3">A unified platform to manage every aspect of your enterprise operations.</p>
                </div>

                <div class="content">
                    <div class="row gx-5">
                        <div class="col-lg-6">
                            <div class="accordion" id="accordionSales">
                                <h5>Commercial & Operations</h5>
                                
                                <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                                    <h2 class="accordion-header" id="hd1">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#cl1">
                                            Sales Automation
                                        </button>
                                    </h2>
                                    <div id="cl1" class="accordion-collapse collapse" data-bs-parent="#accordionSales">
                                        <div class="accordion-body color-666">
                                            Automate quotations and sales orders with single-click conversions and integrated electronic signatures for faster revenue cycles.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                                    <h2 class="accordion-header" id="hd2">
                                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#cl2">
                                            Customer Relationship (CRM)
                                        </button>
                                    </h2>
                                    <div id="cl2" class="accordion-collapse collapse show" data-bs-parent="#accordionSales">
                                        <div class="accordion-body color-666">
                                            Track leads and opportunities with accurate forecasting. Schedule calls, meetings, and mailings directly from your sales pipeline.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                                    <h2 class="accordion-header" id="hd5">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#cl5">
                                            Smart Inventory Management
                                        </button>
                                    </h2>
                                    <div id="cl5" class="accordion-collapse collapse" data-bs-parent="#accordionSales">
                                        <div class="accordion-body color-666">
                                            Utilize a double-entry inventory system for maximum efficiency. Every move is tracked as a location-to-location transfer.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                                    <h2 class="accordion-header" id="hd6">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#cl6">
                                            Manufacturing (MRP)
                                        </button>
                                    </h2>
                                    <div id="cl6" class="accordion-collapse collapse" data-bs-parent="#accordionSales">
                                        <div class="accordion-body color-666">
                                            Monitor productivity with real-time OEE reports and track critical KPIs like MTTR and MTBF via custom dashboards.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="accordion" id="accordionAdmin">
                                <h5>Admin & Digital Growth</h5>

                                <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                                    <h2 class="accordion-header" id="hd10">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#cl10">
                                            Modern Website Builder
                                        </button>
                                    </h2>
                                    <div id="cl10" class="accordion-collapse collapse" data-bs-parent="#accordionAdmin">
                                        <div class="accordion-body color-666">
                                            Leverage Artificial Design Intelligence for perfect layouts. Fully integrated with live chat and push notifications.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                                    <h2 class="accordion-header" id="hd13">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#cl13">
                                            Human Capital Management
                                        </button>
                                    </h2>
                                    <div id="cl13" class="accordion-collapse collapse" data-bs-parent="#accordionAdmin">
                                        <div class="accordion-body color-666">
                                            Centralize employee information with granular visibility controls. Manage directories and sensitive HR data securely.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                                    <h2 class="accordion-header" id="hd14">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#cl14">
                                            Automated Payroll
                                        </button>
                                    </h2>
                                    <div id="cl14" class="accordion-collapse collapse" data-bs-parent="#accordionAdmin">
                                        <div class="accordion-body color-666">
                                            Fully integrated with accounting to automate salary processing while remaining customizable to local tax laws.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                                    <h2 class="accordion-header" id="hd18">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#cl18">
                                            Enterprise Helpdesk
                                        </button>
                                    </h2>
                                    <div id="cl18" class="accordion-collapse collapse" data-bs-parent="#accordionAdmin">
                                        <div class="accordion-body color-666">
                                            Organize support tickets with a visual Kanban view and monitor team workload against custom SLA rules.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end modules ====== -->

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