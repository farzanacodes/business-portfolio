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
    <title>SOAR</title>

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

<body>
    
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
                url('assets/img/soar/01.jpg'); 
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
                        <h2 class="display-4 fw-bold mb-3">Security Orchestration, Automation and Response <span class="color-orange1">(SOAR)</span> </h2>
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
                            <img src="assets/img/soar/img-1.png" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="info">
                            <div class="section-head style-9 mb-40">
                                <h6 class="wow fadeInUp"> SOAR </h6>
                                <h2 class="wow fadeInUp"> Security Orchestration, Automation and Response</h2>
                            </div>
                            <p class="color-666 wow fadeInUp txt-justify"> <b>Security Orchestration, Automation and Response (SOAR)</b> is a set of technologies and practices that help organizations improve their security operations and incident response capabilities.  </p>

                            <br>

                            <p class="color-666 wow fadeInUp txt-justify"><b>Security Orchestration, Automation, and Response (SOAR)</b> is a set of practices and technologies that aim to improve the efficiency and effectiveness of an organization's cybersecurity operations. SOAR solutions help security teams streamline and automate their processes, allowing them to respond to security incidents more rapidly and effectively.</p>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <section class="about style-13 section-padding bg-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="info">
                            <div class="section-head style-9 mb-50 text-center">
                                <p class="color-blue7 mb-10">Overview </p>
                                <h2 class="wow fadeInUp">
                                    Security Orchestration, Automation <br> & Response (SOAR)
                                </h2>
                            </div>

                            <div class="text-center mb-50">
                                <p class="color-666 lead wow fadeInUp mx-auto" style="max-width: 850px; line-height: 1.8;">
                                    SOAR is a strategic set of technologies and practices designed to streamline cybersecurity operations. It empowers security teams to respond to incidents with unprecedented speed and precision.
                                </p>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="p-4 h-100 border rounded-4 text-center wow fadeInUp" style="transition: all 0.3s ease;">
                                        <div class="icon-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(0, 123, 255, 0.1); border-radius: 50%;">
                                            <i class="fas fa-project-diagram color-blue7" style="font-size: 24px;"></i>
                                        </div>
                                        <h5 class="fw-bold mb-3">Orchestration</h5>
                                        <p class="small color-666 mb-0">Integrating disparate security tools into a cohesive, centralized workflow.</p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="p-4 h-100 border rounded-4 text-center wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="icon-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(0, 123, 255, 0.1); border-radius: 50%;">
                                            <i class="fas fa-robot color-blue7" style="font-size: 24px;"></i>
                                        </div>
                                        <h5 class="fw-bold mb-3">Automation</h5>
                                        <p class="small color-666 mb-0">Eliminating manual tasks with automated playbooks for repetitive security events.</p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="p-4 h-100 border rounded-4 text-center wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="icon-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(0, 123, 255, 0.1); border-radius: 50%;">
                                            <i class="fas fa-shield-virus color-blue7" style="font-size: 24px;"></i>
                                        </div>
                                        <h5 class="fw-bold mb-3">Response</h5>
                                        <p class="small color-666 mb-0">Accelerating incident mitigation and remediation to minimize business impact.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-50 p-4 border-start border-4 border-blue7 bg-light wow fadeInUp">
                                <p class="color-666 mb-0 txt-justify" style="line-height: 1.8;">
                                    By implementing SOAR solutions, organizations can significantly improve the efficiency and effectiveness of their cybersecurity operations. These technologies allow security teams to streamline processes, ensuring a rapid and coordinated defense against modern cyber threats.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end about ====== -->

        <!-- ====== start Components  ====== -->
        <!-- <section class="features style-10">
            <div class="content">
                <center>
                <div class="section-head style-9 mb-40 pt-100">
                    <h6 class="wow fadeInUp"> Components  </h6>
                    <h2 class="wow fadeInUp"> Components of SOAR </h2>
                </div>
                </center>
                <div class="row gx-0">
                    
                    <div class="col-lg-4 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/soar/icon-1.png" alt="">
                            </div>
                            <div class="info">
                                <h4>Security Orchestration </h4>
                                <p class="txt-justify">Coordinating and managing various security processes, tasks, and tools to ensure they work together seamlessly. Orchestration helps team streamline workflows and ensure that the right actions are taken at the right time during a security incident.</p>
                               
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/soar/icon-2.png" alt="">
                            </div>
                            <div class="info">
                                <h4>Automation </h4>
                                <p class="txt-justify">Perform routine and repetitive security tasks without human intervention. Including tasks as gathering threat intelligence, analyzing logs, and executing predefined response actions. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feat-card">
                            <div class="icon">
                                <img src="assets/img/soar/icon-3.png" alt="">
                            </div>
                            <div class="info">
                                <h4> Response </h4>
                                <p class="txt-justify">Response is the part of SOAR that focuses on taking appropriate actions when a security incident is detected. It involves decision-making based on predefined playbooks.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->

        <section class="choose-us style-9 section-padding bg-light" id="capabilities">

            <div class="container">
                <div class="section-head text-center style-9 mb-60 wow fadeInUp">
                    <p class="color-blue7 mb-10">Components</p>
                    <h2 class="wow fadeInUp">Components of SOAR</h2>
                </div>

                <div class="content text-center">
                    <ul class="nav nav-pills mb-3 wow fadeInUp" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="choose1-tab" data-bs-toggle="pill" data-bs-target="#choose1" type="button" role="tab">
                                <img src="assets/img/siem/1.png" alt=""> Security Orchestration
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="choose2-tab" data-bs-toggle="pill" data-bs-target="#choose2" type="button" role="tab">
                                <img src="assets/img/siem/2.png" alt=""> Automation
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="choose3-tab" data-bs-toggle="pill" data-bs-target="#choose3" type="button" role="tab">
                                <img src="assets/img/siem/3.png" alt=""> Response
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-2 wow fadeInUp" id="pills-tabContent">
                        
                        <div class="tab-pane fade show active" id="choose1" role="tabpanel">
                            <div class="feat-content text-start">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/soar/02.jpg" alt="Log Analysis" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/choose_us/icon3.png" alt="">
                                            </div>
                                            <h2>Security Orchestration</h2>
                                            <p>Coordinating and managing various security processes, tasks, and tools to ensure they work together seamlessly. Orchestration helps team streamline workflows and ensure that the right actions are taken at the right time during a security incident.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="choose2" role="tabpanel">
                            <div class="feat-content text-start">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/soar/03.jpg" alt="Vulnerability Detection" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_2.png" alt="">
                                            </div>
                                            <h2>Automation</h2>
                                            <p>Perform routine and repetitive security tasks without human intervention. Including tasks as gathering threat intelligence, analyzing logs, and executing predefined response actions. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="choose3" role="tabpanel">
                            <div class="feat-content text-start">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                        <div class="img img-cover">
                                            <img src="assets/img/soar/04.jpg" alt="Vulnerability Detection" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-5 offset-lg-1">
                                        <div class="info mt-4 mt-lg-0">
                                            <div class="icon">
                                                <img src="assets/img/icons/ab9_1.png" alt="">
                                            </div>
                                            <h2>Response</h2>
                                            <p>Response is the part of SOAR that focuses on taking appropriate actions when a security incident is detected. It involves decision-making based on predefined playbooks.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                </div>
            </div>
        </section>
        
        <!-- ====== end Components  ====== -->

        <!-- ====== start goals ====== -->
        <section class="services section-padding style-1">
            <div class="container">
                <div class="row">
                    <div class="col offset-lg-1">
                        <center>
                        <div class="section-head style-9 mb-40">
                            <p class="color-blue7 mb-10"> goals </p>
                            <h2 class="wow fadeInUp"> Primary Goals</h2>
                        </div>
                        </center>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0">
                                <h5 class="vcs-font">
                                Improve <br> Efficiency 
                                    <span class="num">01</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-1.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    SOAR helps security teams become more efficient and frees them up to focus on more complex and strategic security aspects.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                Enhance Security <br> Posture 
                                    <span class="num">02</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-2.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    SOAR tools enable faster and more effective responses to security incidents, reducing the time it takes to detect and mitigate threats.
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                Standardize <br>Processes
                                    <span class="num">03</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-3.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    SOAR allows organizations to standardize and document their incident response processes, ensuring consistency and compliance with security policies.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" data-wow-delay="0">
                                <h5 class="vcs-font">
                                Integrate <br>Tools
                                    <span class="num">04</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-4.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    SOAR platforms often integrate with a variety of security tools and technologies, creating a unified security ecosystem.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box mb-4 mb-md-0 wow fadeInUp" data-wow-delay="0.2s">
                                <h5 class="vcs-font">
                                Reduce Human <br>Error 
                                    <span class="num">05</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-5.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    Automation helps reduce the potential for human error in security tasks.
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-lg-3-mb">
                            <div class="service-box wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="vcs-font">
                                Provide Actionable <br> Insights 
                                    <span class="num">06</span>
                                </h5>
                                <div class="icon-vcs">
                                    <img src="assets/img/soar/goal-6.png" alt="" style="width:50px; height:50px">
                                </div>
                                <div class="info">
                                    <div class="text">
                                    SOAR systems can generate reports and insights from security data, helping organizations make informed decisions and improve their overall security posture.
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end goals ====== -->

        <!-- ====== start Benefits  ====== -->
        <!-- <section class="faq style-10 bg-light pt-100 pb-100">
            <div class="container">
                <div class="mb-70">
                    <div class="row">
                        <div class="col-lg-8 section-head style-9">
                            <p class="color-blue7 mb-10"> Benefits  </p>
                            <h2> Benefits of SOAR </h2>
                        </div>
                       <p class="txt-justify">SOAR platforms offer many benefits for enterprise security operations (SecOps) teams, including the following:</p>
                       
                    </div>
                </div>
                <div class="content overflow-hidden">
                    <div class="row gx-5">
                        <div class="col-lg-7">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd1">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl1" aria-expanded="true" aria-controls="collapseOne">
                                            Faster incident detection and reaction times
                                        </button>
                                    </h2>
                                    <div id="cl1" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                The volume and velocity of security threats and events are constantly increasing. SOAR's improved data context, combined with automation, can lower mean time to detect, or MTTD, and speed up mean time to respond, or MTTR. By detecting and responding to threats more quickly -- through automated playbooks, when available -- their effects can be lessened.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd2">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl2" aria-expanded="false" aria-controls="collapseTwo">
                                            Better threat context
                                        </button>
                                    </h2>
                                    <div id="cl2" class="accordion-collapse collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                By integrating more data from a wider array of tools and systems, SOAR platforms can offer more context, better analysis and up-to-date threat information.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3" aria-expanded="false" aria-controls="collapseThree">
                                            Simplified management
                                        </button>
                                    </h2>
                                    <div id="cl3" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                SOAR platforms consolidate various security systems' dashboards into a single interface. This helps SecOps and other teams by centralizing information and data handling, simplifying management and saving time.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4" aria-expanded="false" aria-controls="collapseThree">
                                            Scalability
                                        </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                Scaling time-consuming manual processes can be a drain on employees and even impossible to keep up with as security event volume grows. SOAR's orchestration, automation and workflows can meet scalability demands more easily.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd5">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl5" aria-expanded="false" aria-controls="collapseThree">
                                            Boosted analyst productivity
                                        </button>
                                    </h2>
                                    <div id="cl5" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                Automating lower-level threats augments SecOps and security operations center teams' responsibilities, enabling them to prioritize tasks more effectively and respond to threats that require human intervention more quickly.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd6">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl6" aria-expanded="false" aria-controls="collapseThree">
                                            Streamlined operations
                                        </button>
                                    </h2>
                                    <div id="cl6" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            Standardized procedures and playbooks that automate lower-level tasks enable SecOps teams to respond to more threats in the same time period. These automated workflows also ensure the same standardized remediation efforts are applied organization-wide, across all systems.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd7">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl7" aria-expanded="false" aria-controls="collapseThree">
                                            Reporting and collaboration
                                        </button>
                                    </h2>
                                    <div id="cl7" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                            SOAR platforms' reporting and analysis consolidate information quickly, enabling better data management processes and better response efforts to update existing security policies and programs for more effective security. A SOAR platform's centralized dashboard can also improve information-sharing across disparate enterprise teams, enhancing communication and collaboration.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd8">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl8" aria-expanded="false" aria-controls="collapseThree">
                                            Lowered costs
                                        </button>
                                    </h2>
                                    <div id="cl8" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p class="txt-justify">
                                                In many instances, augmenting security analysts with SOAR tools can lower costs, as opposed to manually performing all threat analysis, detection and response efforts.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                 
                            </div>
                           

                                
                        </div>
                        <div class="col-lg-5">
                            <img src="assets/img/soar/img-2.png" alt="">
                            
                        </div>

                        
                    </div>
                </div>
            </div>
            
        </section> -->
      
        <section class="services section-padding style-1 bg-light">
            <div class="container">
                <div class="mb-50">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <p class="color-blue7 mb-10">Strategic Advantage</p>
                            <h2 class="mb-20">Benefits of SOAR</h2>
                            <p class="txt-justify">SOAR platforms offer transformative benefits for enterprise security operations (SecOps) teams, driving efficiency through automated intelligence.</p>
                        </div>
                    </div>
                </div>

                <div class="content overflow-hidden">
                    <div class="row gx-5 align-items-center">
                        <div class="col-lg-7">
                            <div class="accordion" id="soarBenefitsAccordion">
                                
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd1">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cl1" aria-expanded="true">
                                            <i class="fas fa-bolt me-3"></i> Faster Incident Detection and Reaction
                                        </button>
                                    </h2>
                                    <div id="cl1" class="accordion-collapse collapse show" data-bs-parent="#soarBenefitsAccordion">
                                        <div class="accordion-body">
                                            SOAR's improved data context, combined with automation, can lower Mean Time to Detect (MTTD) and speed up Mean Time to Respond (MTTR). By detecting and responding to threats instantly through automated playbooks, their impact is significantly minimized.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl2">
                                            <i class="fas fa-database me-3"></i> Enriched Threat Context
                                        </button>
                                    </h2>
                                    <div id="cl2" class="accordion-collapse collapse" data-bs-parent="#soarBenefitsAccordion">
                                        <div class="accordion-body">
                                            By integrating data from a wider array of tools and systems, SOAR platforms offer deeper context, better forensic analysis, and up-to-the-minute threat information for smarter decision making.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl3">
                                            <i class="fas fa-columns me-3"></i> Simplified Centralized Management
                                        </button>
                                    </h2>
                                    <div id="cl3" class="accordion-collapse collapse" data-bs-parent="#soarBenefitsAccordion">
                                        <div class="accordion-body">
                                            SOAR platforms consolidate various security dashboards into a single intuitive interface. This centralizes information handling, reducing "dashboard fatigue" and saving critical time for security analysts.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="hd4">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cl4">
                                            <i class="fas fa-chart-line me-3"></i> Seamless Scalability
                                        </button>
                                    </h2>
                                    <div id="cl4" class="accordion-collapse collapse" data-bs-parent="#soarBenefitsAccordion">
                                        <div class="accordion-body">
                                            Manual processes fail as security event volume grows. SOAR’s orchestration and automated workflows allow security teams to scale their defenses infinitely without needing to linearally increase headcount.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-5 mt-5 mt-lg-0">
                            <div class="faq-img-wrapper wow fadeInRight">
                                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=1000" alt="Cyber Security Automation">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end Benefits  ====== -->
        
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