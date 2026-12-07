<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Metas -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="author" content="" />

    <!-- Title  -->
    <title>Register</title>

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

    <!--Contents-->
    <main>

        <!-- ====== start domain search ====== -->
        <section id="solutions" class="domain-search style-9 section-padding">
            <div class="container">
                <div class="section-head text-center style-9 mb-80 wow fadeInUp">
                    <h6> Registration</h6>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-6 text-center">
                                <img src="assets/img/intra-logyc-logo.png" style="width:180px; height: 155px !important; margin: 5px auto;" alt="Your Image Description">
                            </div>
                        </div>
                        <br>
                        <div class="row justify-content-center">
                            
                            <div class="col-lg-6 mt-5 mt-lg-0 card" style="background: #fff;
                                    border: none;
                                    padding: 20px;
                                    box-shadow: 0 2px 8px #585858;
                                    border-radius: 5px;">
                    
                                <h2 class="text-center">Start Your Free Trial Now!</h2>
                                <hr>
                                <br>
                                <form method="post" role="form" class="php-email-form" id="signup-form">
                                    <div class="form-group mt-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" name="firstname" class="form-control" id="firstname" placeholder="First name" required>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="lastname" class="form-control" id="lastname" placeholder="Last name" required>
                                            </div>
                    
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="tel" class="form-control" name="phone" id="phone" placeholder="Phone number" required>
                                            </div>
                                        </div>
                                    </div>
                    
                                    <div class="form-group mt-3">
                                        <textarea class="form-control" name="message" rows="5" placeholder="Write about your usecase"></textarea>
                                    </div>
                                    
                                    <br>
                    
                                    <input type="checkbox" id="terms" name="terms" value="1">
                                    <label for="terms"> By clicking Sign up Now, you agree to our Terms of Service</label><br>
                    
                                    <br>

                                    <div class="my-3">
                                        <div id="response" class="alert" style="display: none;"></div>
                                    </div>
                    
                                    <div class="text-center">
                                        <button type="submit" class="butn bg-darkBlue2 btn-card border-0 rounded-3 text-white">Sign Up Now</button>
                                    </div>
                                </form>
                    
                            </div>
                        </div>
                    </div>

                </div>
               
            </div>
        </section>
        <!-- ====== end domain search ====== -->

        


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

    <!-- Include the necessary CSS and JavaScript files for the International Telephone Input plugin -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

    <!-- Add the script to initialize the International Telephone Input plugin -->
    <script>
        var input = document.querySelector("#phone");
        var iti = window.intlTelInput(input, {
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

        $(document).ready(function() {
            $('#signup-form').submit(function(e) {
                e.preventDefault(); // Prevent form submission

                // Get form data including the phone number and country code
                var formData = $(this).serializeArray();
                formData.push({ name: "countryCode", value: iti.getSelectedCountryData().dialCode });

                // AJAX request
                $.ajax({
                    type: 'POST',
                    url: 'request-signup', // PHP script to handle form data
                    data: formData,
                    success: function(response) {
                        // Handle the server response
                        if (response === "Success Register") {
                            $('#response').removeClass().addClass('alert alert-success').html(response).fadeIn();

                            // Redirect to another page after 3 seconds
                            setTimeout(function() {
                                window.location.href = 'Login'; // Redirect to another page
                            }, 3000);
                        } else {
                            $('#response').removeClass().addClass('alert alert-danger').html(response).fadeIn();
                        }
                    }
                });
            });
        });
    </script>

</body>

</html>