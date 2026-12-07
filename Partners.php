<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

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
    <title>Partners</title>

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

    <?php include 'database/db.php'; ?>

    <style>
        /* contact flag */
        .iti__selected-flag{
        border-radius: 40% 0 0 40% !important;
        
        }
    </style>

</head>

<body class="home-style-11">

    
    <!-- ====== start sidemenu navbar ====== -->
    <?php include "include/sidemenu.php"; ?>
    <!-- ====== end sidemenu navbar ====== -->

    <!-- ====== start header ====== -->
    <header class="style-11">
        <div class="navs-container">
            <!-- ====== start top navbar ====== -->
            <?php include "include/top-navbar.php"; ?>
            <!-- ====== end top navbar ====== -->

            <!-- ====== start navbar ====== -->
            <?php include "include/navbar.php"; ?>
            <!-- ====== end navbar ====== -->

            <!-- ====== start hosting links ====== -->
            <?php include "include/hosting-link.php"; ?>
            <!-- ====== end hosting links ====== -->
            
        </div>
        <div class="container">
            <div class="content">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="info">
                            
                            <h1 class="text-white"> Become Our Partners </h1>
                            <p class="color-999 me-5 d-inline-block"> <i class="fal fa-check me-2"></i> Ready-to-use automations </p>
                            <p class="color-999 d-inline-block"> <i class="fal fa-check me-2"></i> Free 14-day trial </p>
                            <div class="btns mt-50">
                                <a href="#form-main" class="butn border-2 border-white border rounded-3 text-white mt-40">
                                    <span>Become a Partner </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="img">
                            <img src="assets/img/header/header_11_img.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- ====== end header ====== -->

    <!--Contents-->
    <main>

        <!-- ====== start features  ====== -->
        <section class="features style-11">
            <div class="container">
                <div class="content section-padding border-1 border-top brd-gray">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-lg-5">
                            <div class="info">
                                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                                    <h6> opportunity </h6>
                                    <h2> Partnership Opportunity </h2>
                                </div>
                                <ul>
                                    <li class="wow fadeInUp" data-wow-delay="0.1s">
                                        <img src="assets/img/icons/features/22.png" alt="" class="icon">
                                        <p> Show off your goods in elegant product cards and make more sales while chatting </p>
                                    </li>
                                    <li class="wow fadeInUp" data-wow-delay="0.2s">
                                        <img src="assets/img/icons/features/23.png" alt="" class="icon">
                                        <p> Qualify leads online with custom forms and AI chatbot automations </p>
                                    </li>
                                </ul>
                            </div>
                            
                        </div>
                        <div class="col-lg-6">
                            <div class="features-cards">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="cards-side">
                                            <div class="feat-card wow fadeInUp">
                                                <div class="icon">
                                                    <img src="assets/img/icons/features/24.png" alt="">
                                                </div>
                                                <h3> <span> Chatbot </span> Pro Intregrations </h3>
                                                <p> Automate customer service with AI support </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="cards-side">
                                            <div class="feat-card wow fadeInUp" data-wow-delay="0.2s">
                                                <div class="icon">
                                                    <img src="assets/img/icons/features/25.png" alt="">
                                                </div>
                                                <h3> <span> HelpDesk </span> Auto Generate </h3>
                                                <p> Support customers with tickets generate </p>
                                            </div>
                                            <div class="feat-card mt-30 wow fadeInUp" data-wow-delay="0.4s">
                                                <div class="icon">
                                                    <img src="assets/img/icons/features/26.png" alt="">
                                                </div>
                                                <h3> <span> Knowledgebase </span> Ready </h3>
                                                <p> Guide and educate customer in easy way </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <img src="assets/img/feat_11_pattern.png" alt="" class="pattern rotate-center">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end features  ====== -->


        <!-- ====== start integration ====== -->
        <section class="integration style-11">
            <div class="container">
                <div class="content">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class="icons wow zoomIn" data-wow-delay="0.2s">
                                <div class="logo">
                                    <img src="assets/img/logo_11_icon.png" alt="">
                                </div>
                                <img src="assets/img/integ/11.png" alt="" class="icon">
                                <img src="assets/img/integ/12.png" alt="" class="icon">
                                <img src="assets/img/integ/13.png" alt="" class="icon">
                                <img src="assets/img/integ/14.png" alt="" class="icon">
                                <img src="assets/img/integ/15.png" alt="" class="icon">
                                <img src="assets/img/integ/16.png" alt="" class="icon">
                                <img src="assets/img/integ_11_pattern.png" alt="" class="pattern_back rotate-center">
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="info section-padding wow fadeInUp" data-wow-delay="0.2s">
                                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                                    <h6 style="color: #fff !important;"> technology </h6>
                                    <h2 style="color: #fff !important;"> Technology Partner </h2>
                                </div>
                                <p class="mb-20"> Integrate ticketing system with your CRM, favorite apps, and management platforms to fully reflect your daily workflow. </p>
                                <p class=""> software is a tool that serves a wide range of customer support activities. You can organize messages, give assistance, & exchange information with customers at a single point of contact. The help desk uses tickets for communication. </p>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ====== end integration ====== -->

        <!-- ====== start contact ====== -->
        <section class="contact section-padding border-bottom border-1 brd-gray style-6" id="form-main">
            <div class="container">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <h6> partner </h6>
                    <h2> Become a Partner </h2>
                </div>
                <div class="content">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <form class="form" method="post">
                                <p class="text-center text-danger fs-12px mb-30">The field required is mark as *</p>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group mb-20">
                                            <input type="text" name="name" id="name" class="form-control" placeholder="First Name *" required> 
                                            <script>
                                                // Capitalize the first letter of each word in the input field
                                                document.getElementById('name').addEventListener('input', function () {
                                                    this.value = this.value.replace(/\b\w/g, function (l) {
                                                        return l.toUpperCase();
                                                    });
                                                });
                                            </script>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group mb-20">
                                            <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Last Name *" required> 
                                            <script>
                                                // Capitalize the first letter of each word in the input field
                                                document.getElementById('lastname').addEventListener('input', function () {
                                                    this.value = this.value.replace(/\b\w/g, function (l) {
                                                        return l.toUpperCase();
                                                    });
                                                });
                                            </script>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group mb-20">
                                            <select name="partner_type" id="partner_type" class="form-select" required>
                                            <option value="" selected disabled>Partner Type *</option>
                                                <?php

                                                // SQL query to retrieve partner from the database
                                                $sql = "SELECT * FROM tbl_partner"; // Modify 'partner' to your actual table name

                                                $result = $link2->query($sql);
                                                if ($result) {
                                                    if ($result->num_rows > 0) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            // Output each country as an <option> tag within the <select> dropdown
                                                            echo '<option value="' . $row["pt_id"] . '">' . $row["partner_type"] . '</option>';
                                                        }
                                                    } else {
                                                        echo '<option value="">No partner type found</option>';
                                                    }
                                                } else {
                                                    echo '<option value="">Error retrieving partner type</option>';
                                                }

                                                
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group mb-20">
                                            <input type="email" name="work_email" id="work_email" class="form-control" placeholder="Work Email *" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group mb-20">
                                            <input type="tel" name="hp" id="hp" class="form-control" style="width: 350px !important;" placeholder="Phone Number *" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group mb-20">
                                            <select name="country" id="country" class="form-select" required>
                                                <option value="" selected disabled>Country *</option>
                                                <?php

                                                    // SQL query to retrieve countries from the database
                                                    $sql = "SELECT * FROM tbl_countries"; // Modify 'Countries' to your actual table name

                                                    $result = $link2->query($sql);

                                                    if ($result) {
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                // Output each country as an <option> tag within the <select> dropdown
                                                                echo '<option value="' . $row["country_name"] . '">' . $row["country_name"] . '</option>';
                                                            }
                                                        } else {
                                                            echo '<option value="">No countries found</option>';
                                                        }
                                                    } else {
                                                        echo '<option value="">Error retrieving countries</option>';
                                                    }

                                                   
                                                ?>
                                            </select>

                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6">
                                        <div class="form-group mb-20">
                                            <input type="text" name="query" id="query" class="form-control" placeholder="Please enter your query *" required>
                                        </div>
                                    </div>
                                    
                                    <!-- alert message -->
                                    <div class="my-3">
                                        <div id="response"></div>
                                    </div>

                                    <div class="col-lg-12 text-center">
                                        <button type="submit" id="submitBtn" name="becomePartner" class="butn bg-darkBlue2 border-0 rounded-3 text-white">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <img src="assets/img/icons/contact_a.png" alt="" class="contact_a">
                    <img src="assets/img/icons/contact_message.png" alt="" class="contact_message">
                </div>
            </div>
        </section>
        <!-- ====== end contact ====== -->


        


       
    </main>
    <!--End-Contents-->

    <!-- ====== start footer ====== -->
    <?php include 'include/third-footer.php'; ?>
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

    <!-- Include the necessary CSS and JavaScript files for the International Telephone Input plugin -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

    <!-- Add the script to initialize the International Telephone Input plugin -->
    <script>
        $(document).ready(function () {
            var input = document.querySelector("#hp");
            if (input) {
                var iti = window.intlTelInput(input, {
                    initialCountry: "us",
                    separateDialCode: true,
                    preferredCountries: ["my", "us"],
                    geoIpLookup: function (callback) {
                        // Replace this URL with the endpoint that returns the user's IP information
                        $.get("https://ipinfo.io", function () {}, "jsonp").always(function (resp) {
                            var countryCode = (resp && resp.country) ? resp.country : "";
                            callback(countryCode);
                        });
                    },
                });

                // Listen for changes in the selected country code
                iti.promise.then(function () {
                    input.addEventListener('countrychange', function () {
                        var countryData = iti.getSelectedCountryData();
                        console.log(countryData);

                        var countryCode = countryData.dialCode;
                        $('#submitBtn').click(function (e) {
                            e.preventDefault(); // Prevent the default form submission
                            var name = $('#name').val();
                            var lastname = $('#lastname').val();
                            var partner_type = $('#partner_type').val();
                            var work_email = $('#work_email').val();
                            var hp = $('#hp').val();
                            var country = $('#country').val();
                            var query = $('#query').val();
                            var checkbox = $('#flexCheckDefault').is(':checked'); // boolean value

                            var submitButton = $(this);

                            // Disable the submit button to prevent multiple submissions
                            submitButton.attr('disabled', 'disabled');

                            $.ajax({
                                type: "POST",
                                url: "request-become-partner.php", // Change to your PHP script file
                                data: {
                                    name: name,
                                    lastname: lastname,
                                    partner_type: partner_type,
                                    work_email: work_email,
                                    hp: hp,
                                    country: country,
                                    query: query,
                                    countryCode: countryCode,
                                },
                                success: function (data) {
                                    var alertBox;
                                    if (name === "" || lastname === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Name field cannot be empty</div>';
                                        $('#response').html(alertBox);
                                        submitButton.removeAttr('disabled');
                                        return;
                                    } else if (partner_type === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Partner type field cannot be empty</div>';
                                        $('#response').html(alertBox);
                                        submitButton.removeAttr('disabled');
                                        return;
                                    }else if (work_email === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Email field cannot be empty</div>';
                                        $('#response').html(alertBox);
                                        submitButton.removeAttr('disabled');
                                        return;
                                    } else if (hp === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Phone Number field cannot be empty</div>';
                                        $('#response').html(alertBox);
                                        submitButton.removeAttr('disabled');
                                        return;
                                    } else if (country === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Country field cannot be empty</div>';
                                        $('#response').html(alertBox);
                                        submitButton.removeAttr('disabled');
                                        return;
                                    }else if (query === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Query field cannot be empty</div>';
                                        $('#response').html(alertBox);
                                        submitButton.removeAttr('disabled');
                                        return;
                                    }else {
                                        alertBox = '<div class="alert alert-success">' + data + '</div>';
                                        $('form').trigger("reset");
                                        $('#response').html(alertBox);
                                        submitButton.removeAttr('disabled');
                                    }
                                },
                                error: function (data) {
                                    var alertBox = '<div class="alert alert-danger" style="color: red;">' + data.responseText + '</div>';
                                    $('#response').html(alertBox);
                                    submitButton.removeAttr('disabled');
                                },
                            });
                        });
                    });
                });
            }
        });
    </script>

    
</body>

</html>