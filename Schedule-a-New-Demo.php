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
    <title>Meeting Booking</title>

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

    <!-- FullCalendar CSS -->
    <link rel="stylesheet" href="assets/css/fullcalendar.min.css">
    <link rel="stylesheet" href="assets/css/calendar-style.css">

    <style>
        @media screen and (min-width: 1024px) and (max-width: 1440px) {
            .sc-service-navbar{
                display: none;
                left: -538px !important;
                border-radius: 0 !important;
                width: -webkit-fill-available;
                gap: 20px; min-width: 1286px;
            }

            .sc-solution-navbar{
                display: none;
                left: -654px !important;
                border-radius: 0 !important;
                width: -webkit-fill-available;
                gap: 20px; min-width: 1295px;
            }
        }
    </style>


</head>

<body class="home-style-9">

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
            <nav class="navbar navbar-expand-lg navbar-dark style-9">
                <div class="container content" style="margin-bottom: 80px;">
                    <a class="navbar-brand" href="Home">
                        <img src="assets/img/intra-logyc-logo.png" alt="" class="navbar-imgh">
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav m-auto mb-2 mb-lg-0 ps-4">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="Home">
                                    Home
                                </a>
                                
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Services
                                    <!-- <small class="hot alert-danger text-danger">hot</small> -->
                                </a>
                                <ul class="dropdown-menu sc-service-navbar" aria-labelledby="navbarDropdown1">
                                    <div class="container">
                                       
                                       <h6 style="padding-left: 15px !important;"><a style="color: #172b86 !important;" href="Services">Services</a></h6>
                                       <hr>
                                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 g-4"> <!-- Changed to row-cols-lg-3 -->
                                            <div class="col">
                                                <a href="Services">
                                                    <div class="card card-services" style="margin-top: 12px !important;">
                                                        <div class="card-body">
                                                            <h5 class="h5-service">We Provide Professional Services</h5>
                                                            <p  class="p-service"> We provide services that ensure 100% customer satisfaction.</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            
                                            <div class="col">
                                                <div class="card border-left-service">
                                                    <div class="card-body margin-mobile-bottom">
                                                        <ul class="list-unstyled">
                                                            
                                                            <li class="list-navbar">
                                                                <a href="IT-Security-Solutions">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-15.png" alt=""></div>
                                                                        <div class="navbar-font-size">IT Security Solutions</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="IT-Related-Products">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-16.png" alt=""></div> 
                                                                        <div class="navbar-font-size">IT Related Products</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="Technology-Consulting">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-17.png" alt=""></div>
                                                                        <div class="navbar-font-size">Technology Consulting</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col">
                                                <div class="card" style="border: 0 !important;">
                                                    <div class="card-body margin-mobile-bottom">
                                                        <ul class="list-unstyled">
                                                            <li class="list-navbar">
                                                                <a href="Services-&-Maintenance">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-18.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Services & Maintenance</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="Web-Development">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-19.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Web Development</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="Cloud-Hosting">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-20.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Cloud Hosting</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                       
                                    </div>


                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Solutions
                                    <!-- <small class="hot alert-danger text-danger">hot</small> -->
                                </a>
                                <ul class="dropdown-menu sc-solution-navbar" aria-labelledby="navbarDropdown1">
                                    <div class="container">
                                       
                                       <h6 style="padding-left: 15px !important;"><a style="color: #172b86 !important;" href="Solutions">Solutions</a></h6>
                                       <hr>
                                       <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-4 g-4">
                                           <div class="col">
                                               <div class="card" style="border: 0 !important;">
                                                    <div class="card-body">
                                                        <ul class="list-unstyled">
                                                            <li class="list-navbar">
                                                                <a href="UTM">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-1.png" alt=""></div>
                                                                        <div class="navbar-font-size">Unified Threat Management</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="CMS">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-2.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Campus Management System</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="ERP">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-3.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Enterprise Resource Planning</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="VCS">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-4.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Virtual Conferencing System</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            
                                                            
                                                        </ul>
                                                    </div>
                                               </div>
                                           </div>
                                           
                                           <div class="col">
                                               <div class="card" style="border: 0 !important;">
                                                   <div class="card-body margin-mobile-bottom">
                                                        <ul class="list-unstyled">
                                                            
                                                            <li class="list-navbar">
                                                                <a href="PAC">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-5.png" alt=""></div>
                                                                        <div class="navbar-font-size">Proxy Auto-Configuration</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="SIEM">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-6.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Security Incident and Event Management</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="NMS">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-7.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Network Monitoring System</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="DRW">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-8.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Digital Remote Workspace</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            
                                                            
                                                        </ul>
                                                   </div>
                                               </div>
                                           </div>

                                           <div class="col">
                                               <div class="card" style="border: 0 !important;">
                                                   <div class="card-body margin-mobile-bottom">
                                                        <ul class="list-unstyled">
                                                            <li class="list-navbar">
                                                                <a href="IAM">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-9.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Identity and Access Management</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="SOAR">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-10.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Security Orchestration, Automation and Response</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="ITSM">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-11.png" alt=""></div> 
                                                                        <div class="navbar-font-size">IT Service Management</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li class="list-navbar">
                                                                <a href="NAC">
                                                                    <div class="navbar-grid snd-navbar">
                                                                        <div><img class="nav-img-color" src="assets/img/navbar/nav-12.png" alt=""></div> 
                                                                        <div class="navbar-font-size">Network Access Control</div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                           
                                                        </ul>
                                                   </div>
                                               </div>
                                           </div>

                                           <div class="col">
                                               <div class="card" style="border: 0 !important;">
                                                   <div class="card-body margin-mobile-bottom">
                                                    <ul class="list-unstyled">
                                                        
                                                        <li class="list-navbar">
                                                            <a href="AAA">
                                                                <div class="navbar-grid snd-navbar">
                                                                    <div><img class="nav-img-color" src="assets/img/navbar/nav-13.png" alt=""></div> 
                                                                    <div class="navbar-font-size">Authentication, Authorization and Accounting</div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <li class="list-navbar">
                                                            <a href="PAM">
                                                                <div class="navbar-grid snd-navbar">
                                                                    <div><img class="nav-img-color" src="assets/img/navbar/nav-14.png" alt=""></div> 
                                                                    <div class="navbar-font-size">Privileged Access Management</div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                   </div>
                                               </div>
                                           </div>

                                       </div>
                                       
                                    </div>


                                </ul>
                            </li>
                            
                        </ul>
                        <div class="nav-side">
                            <div class="d-flex align-items-center">
                                <a href="Schedule-a-New-Demo" class="me-4 butn bg-darkBlue2 border-0 rounded-3 text-white" style="border: 1px solid white !important; text-decoration: none; padding: 8px 20px; display: inline-block;">
                                    Request a Demo
                                </a>

                                <!-- Code to display for non-logged-in user -->
                                <a href="Login" class="me-4 login-link">
                                    <img src="assets/img/icons/user_light.png" alt="">
                                    <br>
                                    <span title="Please login here for the Products Trial">Login</span>
                                </a>

                                <a href="#0" class="side_menu_btn login-link">
                                    <img src="assets/img/icons/4dots_light.png" alt="">
                                    <br>
                                    <span title="Learn More about Intra Logyc">About</span>
                                </a>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- ====== end navbar ====== -->

        </div>

        <div class="container c-schedule">
            <div class="content">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                        <h6 style="color: #fff !important;"> Get in touch</h6>
                        <div class="container">
                
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-12 align-self-center">
                                            <div class="left-content show-up header-text wow" data-wow-duration="1s" data-wow-delay="1s">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <h1 class="mb-3" style="text-align: center; color: #fff !important">Schedule a meeting with our onboarding experts. Let’s fuel your product growth together!</h1>
                                                    <br><br>
                                                </div>

                                                
                                                <div class="col-lg-12">
                                                    <div class="container" id="section_1" style="margin-top: 60px;">
                                                        <div class="card mr-card" style="box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
                                                            transition: 0.3s;
                                                            width: 80%; padding: 16px 16px 16px 16px; margin: 0 auto;
                                                                float: none;">

                                                                
                                                            <div class="row">
                                                                
                                                                <div class="col-md-6">
                                                                    <center>
                                                                    <img src="assets/img/intra-logyc-logo.png" style="width:30%; height: 30% !important; margin: 5px auto; display: block; object-fit: cover; padding-bottom: 25px;" alt="Your Image Description">
                                                                    </center>
                                                                
                                                                    <h3 style="text-align: center;">Talk to Our<br>Representative!</h3>
                                                                    
                                                                    <!-- <div id="calendar"></div> -->
                                                                    <div class="calendar-container" style="text-align: center;">
                                                                        <div class="calendar"> 
                                                                            <div class="year-header">
                                                                                <button style="border: none;
                                                                                background: none;
                                                                                padding: 15px;
                                                                                font-size: 0;" class="left-button fa fa-chevron-left" id="prev" disabled></button>
                                                                                <span class="year" id="label"></span>
                                                                                <button style="border: none;
                                                                                background: none;
                                                                                padding: 15px;
                                                                                font-size: 0;"class="right-button fa fa-chevron-right" id="next" disabled></button>
                                                                            </div>
                                                                            
                                                                            <table class="months-table w-100"> 
                                                                                <tbody>
                                                                                <tr class="months-row">
                                                                                    <td class="month">Jan</td> 
                                                                                    <td class="month">Feb</td> 
                                                                                    <td class="month">Mar</td> 
                                                                                    <td class="month">Apr</td> 
                                                                                    <td class="month">May</td> 
                                                                                    <td class="month">Jun</td> 
                                                                                    <td class="month">Jul</td>
                                                                                    <td class="month">Aug</td> 
                                                                                    <td class="month">Sep</td> 
                                                                                    <td class="month">Oct</td>          
                                                                                    <td class="month">Nov</td>
                                                                                    <td class="month">Dec</td>
                                                                                </tr>
                                                                                </tbody>
                                                                            </table> 
                                                                            
                                                                            <table class="days-table w-100"> 
                                                                                <td class="day">Sun</td> 
                                                                                <td class="day">Mon</td> 
                                                                                <td class="day">Tue</td> 
                                                                                <td class="day">Wed</td> 
                                                                                <td class="day">Thu</td> 
                                                                                <td class="day">Fri</td> 
                                                                                <td class="day">Sat</td>
                                                                            </table> 

                                                                            <div class="frame"> 
                                                                                <table class="dates-table w-100"> 
                                                                                <tbody class="tbody">             
                                                                                </tbody> 
                                                                                </table>
                                                                            </div> 
                                                                        
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="card">
                                                                        
                                                                        <div class="card-body">
                                                                            <div class="form-group mt-3">
                                                                                <label for="meeting-date">Meeting Duration</label>
                                                                                <input type="text" id="meeting-duration" placeholder="30 mins" class="form-control" style="text-align: center;" readonly>
                                                                            </div>
                                                                            <br><br><br><br><br>
                                                                            <div class="form-group mt-3" style="margin-bottom: 2rem !important;">
                                                                                <label for="meeting-date"><b>Selected Date:</b></label>
                                                                                <!-- Your HTML input element -->
                                                                                <input style="background-color: #fff !important;" placeholder="Select Your Meeting Date" type="text" id="selected-date" class="form-control" readonly required value="<?php echo date('F d, Y'); ?>">

                                                                            </div>
                                                                            <div class="form-group mt-3">
                                                                                <label for="meeting-time"><b>What time works best?</b></label>
                                                                                <select class="form-control" id="meeting-time">
                                                                                    <!-- Options will be dynamically added here -->
                                                                                </select>
                                                                            </div>
                                                                            <br><br><br><br>

                                                                            <button class="butn bg-darkBlue2 border-0 rounded-3 text-white" id="bookMeetingBtn" onclick="showSection2()">Book Meeting</button>
                                                                            
                                                                        </div>
                                                                        
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="container" id="section_2" style="margin-top: 60px; display: none;">
                                                        <div class="card mr-card" style="box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
                                                            transition: 0.3s;
                                                            width: 80%; padding: 16px 16px 16px 16px; margin: 0 auto;
                                                                float: none;">
                                                            <div class="row">
                                                                
                                                                <div class="col-md-12" style="padding: 12px 40px 12px 40px">
                                                                
                                                                    <h4>Your Information</h4>

                                                                    <form method="post" id="myForm">
                                                                        <div class="form-group mt-3" style="margin-bottom: 2rem !important;">
                                                                        
                                                                            <p style="margin-bottom: 0 !important;" id="selectedDateTime"></p>
                                                                            <a style="color: #000 !important;" href="#" onclick="showSection1()">Edit</a>


                                                                            <div class="row">
                                                                                <input type="hidden" id="selectedDateInput" name="selected_date" id="selected_date" readonly>
                                                                                <input type="hidden" id="selectedTimeInput" name="selected_time" id="selected_time" readonly>

                                                                                <div class="col-md-6 mt-3">
                                                                                    <label for="meeting-date">First Name *</label>
                                                                                    <input type="text" name="firstname" class="form-control" id="firstname" required style="text-transform: capitalize;">
                                                                                </div>
                                                                                <div class="col-md-6 mt-3">
                                                                                    <label for="meeting-date">Last Name *</label>
                                                                                    <input type="text" class="form-control" name="lastname" id="lastname" required style="text-transform: capitalize;">
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-12 mt-3">
                                                                                    <label for="meeting-date">Your Email Address *</label>
                                                                                    <input type="email" name="email" class="form-control" id="email" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-12 mt-3">
                                                                                    <label for="meeting-date">Website URL *</label>
                                                                                    <input type="text" name="website_url" class="form-control" id="website_url" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-12 mt-3">
                                                                                    <label for="meeting-date">In which platforms would you like to use the user onboarding solution? A) Web Apps. B) Mobile Apps. (UserGuiding isn't compatible with native mobile apps (IOS/android) *</label>
                                                                                    <input type="text" name="platforms" class="form-control" id="platforms" required style="text-transform: capitalize;">
                                                                                </div>
                                                                            </div>

                                                                            <br>
                                                                            <h4 style="margin-top: 20px;">Data Privacy</h4>
                                                                            <br>
                                                                            <div class="row" style="height: 180px;
                                                                                text-align: justify;
                                                                                border: 1px solid #ddd;
                                                                                word-wrap: break-word;
                                                                                overflow-y: scroll; background-color:#eaf0f6;">
                                                                                <div class="col-md-12 mt-3">
                                                                                    <label for="meeting-date">UserGuiding is committed to protecting and respecting your privacy, and we’ll only use your personal information to administer your account and to provide the products and services you requested from us. From time to time, we would like to contact you about our products and services, as well as other content that may be of interest to you. If you consent to us contacting you for this purpose, please tick below to say how you would like us to contact you:
                                                                                    <br><br>
                                                                                    <input style="margin-left: 0 !important;" class="form-check-input" type="checkbox" value="1" id="privacy" name="privacy" required>
                                                                                    <label style="margin-left: 25px !important;" class="form-check-label" for="flexCheckDefault">
                                                                                        I agree to receive other communications from UserGuiding.
                                                                                    </label>
                                                                                    <br>
                                                                                    You can unsubscribe from these communications at any time. For more information on how to unsubscribe, our privacy practices, and how we are committed to protecting and respecting your privacy, please review our Privacy Policy.
                                                                                    <br><br>
                                                                                    By clicking submit below, you consent to allow UserGuiding to store and process the personal information submitted above to provide you the content requested.
                                                                                    </label>
                                                                                    
                                                                                </div>
                                                                            </div>

                                                                            <!-- Add this div for displaying success message -->
                                                                            <div id="successMessage" style="display: none;" class="alert alert-success mt-3">Form submitted successfully!</div>

                                                                            <div class="container mt-4">
                                                                                <div class="row">
                                                                                    <div class="col-md-12">
                                                                                        <div class="row">
                                                                                            <div class="col-md-6 text-left">
                                                                                                <!-- <button class="btn-card btn btn-primary mt-3" style="background-color: #fff !important; color: #5c7ef1 !important; font-weight: 100 !important; border-color: #5c7ef1 !important; padding: 12px 30px;" onclick="showSection1()">
                                                                                                    <i class="fas fa-angle-left"></i> Back
                                                                                                </button> -->
                                                                                            </div>

                                                                                            <div class="col-md-6 text-right">
                                                                                                <button id="submitButton" class="butn bg-darkBlue2 btn-card border-0 rounded-3 text-white" style="margin-top: 14px;">
                                                                                                    Confirm
                                                                                                </button>

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>


                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            
                                                            </div>
                                                        </div>
                                                    </div>
                                                
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

       
    </header>
    <!-- ====== end header ====== -->

    <!-- ====== start footer ====== -->
    <footer class="style-9 f-schedule" id="contact">
        <div class="container">
           
            <div class="foot">
                <div class="row align-items-center">
                    <div class="col-lg-2 border-1 border-end brd-light">
                        <a class="navbar-brand pe-4" href="Home">
                            <img src="assets/img/intra-logyc-logo.png" alt="" style="height: 80px;">
                        </a>
                    </div>
                    <div class="col-lg-7">
                        <div class="info ps-4">
                        <p class="mb-1">Copyright © <span id="currentYear"></span> Intralogyc Sdn Bhd, All Rights Reserved.</p>
                            
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 text-lg-end">
                        <div class="social-icons">
                            <a href="#" target="_blank"> <i class="fab fa-facebook-f"></i> </a>
                            <a href="https://wa.me/601156555665" target="_blank"> <i class="fab fa-whatsapp"></i> </a>
                            <a href="#" target="_blank"> <i class="fab fa-linkedin-in"></i> </a>
                            <a href="mailto:hello@intralogyc.com" target="_blank"> <i class="fa fa-envelope"></i> </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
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

    <!-- Include the necessary CSS and JavaScript files for the International Telephone Input plugin -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

    <!-- Add the script to initialize the International Telephone Input plugin -->
    <script>
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
            initialCountry: "us",
            separateDialCode: true,
            preferredCountries: ["my", "us"],
            geoIpLookup: function(callback) {
                // Replace this URL with the endpoint that returns the user's IP information
                $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "";
                    callback(countryCode);
                });
            },
        });
    </script>


    <!-- Bootstrap and jQuery JS -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> -->
    <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> -->
    <!-- Moment.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <!-- FullCalendar JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
    <!-- Bootstrap Datepicker -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <script src="assets/js/popper.js"></script>

    <script src="assets/js/calendar-main.js"></script>

    <!-- generates time slots starting from 09:00 AM to 05:00 PM with a 30-minute interval, except for the lunch hour -->
    <script>
        var calendar = $('#calendar');
        var selectedDateInput;

        // console.log("test");

        $(document).ready(function () {
            calendar.fullCalendar({
                selectable: true,
                select: function (start, end, jsEvent, view) {
                    if (selectedDateInput && !start.isSame(selectedDateInput, 'day')) {
                        calendar.fullCalendar('unselect');
                        selectedDateInput = null;
                    }
                    selectedDateInput = start;
                    $('#selected-date').val(moment(start).format('DD/MM/YYYY'));

                    // Get value of selected-date and log to console
                    var selectedDateValue = $('#selected-date').val();
                    console.log('Selected Date:', selectedDateValue);
                },
            });

            // Initialize datepicker
            $('#meeting-date').datepicker({
                format: 'dd/mm/yyyy',
                autoclose: true,
                todayHighlight: true,
                todayBtn: "linked"
            });

            // Generate time slots
            var startTime = moment('09:00 AM', 'hh:mm A');
            var endTime = moment('05:00 PM', 'hh:mm A');
            var duration = 30; // in minutes
            var timeSlots = [];
            while (startTime.isSameOrBefore(endTime)) {
                var currentTime = startTime.format('hh:mm A');
                if (currentTime !== '12:30 PM' && currentTime !== '01:00 PM' && currentTime !== '01:30 PM') {
                    timeSlots.push(currentTime);
                }
                startTime.add(duration, 'minutes');
            }

            // Populate the select element with time slots
            var timeSelect = $('#meeting-time');
            timeSelect.empty();
            $.each(timeSlots, function (index, value) {
                timeSelect.append($('<option>').text(value).val(value));
            });
        });
    </script>


    <!-- Get the current year -->
    <script>
        // Get the current year
        const currentYear = new Date().getFullYear();

        // Set the current year to the label element
        document.getElementById('label').textContent = currentYear;

        // Disable the buttons initially
        document.getElementById('prev').disabled = true;
        document.getElementById('next').disabled = true;

    </script>

    <!-- Function to show section_2 when "Book Meeting" button is clicked -->
    <script>
        function showSection2() {
            // Retrieve the selected date and time values
            var selectedDate = document.getElementById('selected-date').value;
            var selectedTime = document.getElementById('meeting-time').value;

            // You can perform additional actions with the selected date and time here
            // For now, let's display them in the console
            console.log("Selected Date:", selectedDate);
            console.log("Selected Time:", selectedTime);

            // Create a string with the selected date and time
            var selectedDateTime = "Date & Time: " + selectedDate + " [" + selectedTime + "]";

            // Update the content of section2 with the selected date and time
            document.getElementById('selectedDateTime').innerHTML = selectedDateTime;

            // Set the value of the input field in section 2
            document.getElementById('selectedDateInput').value = selectedDate;
            document.getElementById('selectedTimeInput').value = selectedTime;
 
            var section1 = document.getElementById('section_1');
            var section2 = document.getElementById('section_2');
            
            section1.style.display = 'none';   // Hide section_1
            section2.style.display = 'block'; // Show section_2
            
        }

        // Adding event listener to the "Book Meeting" button
        var bookMeetingButton = document.getElementById('bookMeetingBtn');
        bookMeetingButton.addEventListener('click', function() {
            showSection2(); // Call the function to show section_2 when the button is clicked
        });
    </script>

    <!-- back to previous section -->
    <script>
        // JavaScript function to handle section visibility
        function showSection1() {
            document.getElementById('section_1').style.display = 'block';
            document.getElementById('section_2').style.display = 'none';
        }
    </script>

    <!-- insert into database -->
    <script>
        // Function to handle form submission in section 2
        $(document).ready(function() {
            $('#myForm').submit(function(e) {
                e.preventDefault(); // Prevent the form from submitting via the browser

                // Disable the submit button to prevent multiple submissions
                $('#submitButton').prop('disabled', true);

                var formData = $(this).serialize(); // Get form data

                $.ajax({
                    type: 'POST',
                    url: 'request-schedule-a-new-demo',
                    data: formData,
                    success: function(response) {
                        console.log(response);
                        $('#successMessage').show(); // Show success message

                        // After showing the success message for a few seconds, reset the form and show section 1
                        setTimeout(function() {
                            $('#successMessage').hide(); // Hide the success message
                            $('#myForm')[0].reset(); // Reset the form
                            showSection1(); // Show section 1

                            // Enable the submit button after successful form submission
                            $('#submitButton').prop('disabled', false);
                        }, 3000); // Show section 1 after 3 seconds (example)

                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);

                        // Enable the submit button in case of an error
                        $('#submitButton').prop('disabled', false);
                    }
                });
            });
        });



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