    <footer class="style-9" id="contact">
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
                            var fullname = $('#fullname').val();
                            console.log(fullname);
                            var contact_email = $('#contact_email').val();
                            var company_name = $('#company_name').val();
                            var hp = $('#hp').val();
                            var subject = $('#subject').val();
                            var message = $('#message').val();

                            var submitButton = $(this);

                            // Disable the submit button to prevent multiple submissions
                            submitButton.attr('disabled', 'disabled');

                            $.ajax({
                                type: "POST",
                                url: "request-contact", // Change to your PHP script file
                                data: {
                                    fullname: fullname,
                                    contact_email: contact_email,
                                    company_name: company_name,
                                    hp: hp,
                                    subject: subject,
                                    message: message,
                                    country_code: countryCode
                                },
                                success: function (data) {
                                    var alertBox;
                                    if ($('#fullname').val() === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Name field cannot be empty</div>';
                                        $('#response').html(alertBox); // show response from the PHP script in the div with id 'response'.
                                        // Enable the submit button after the form is submitted
                                        submitButton.removeAttr('disabled');
                                        return;
                                    } else if ($('#contact_email').val() === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Email field cannot be empty</div>';
                                        $('#response').html(alertBox); // show response from the PHP script in the div with id 'response'.
                                        // Enable the submit button after the form is submitted
                                        submitButton.removeAttr('disabled');
                                        return;
                                    } else if ($('#subject').val() === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Subject field cannot be empty</div>';
                                        $('#response').html(alertBox); // show response from the PHP script in the div with id 'response'.
                                        // Enable the submit button after the form is submitted
                                        submitButton.removeAttr('disabled');
                                        return;
                                    } else if ($('#hp').val() === "") {
                                        alertBox = '<div class="alert alert-danger" style="color: red;">Phone Number field cannot be empty</div>';
                                        $('#response').html(alertBox); // show response from the PHP script in the div with id 'response'.
                                        // Enable the submit button after the form is submitted
                                        submitButton.removeAttr('disabled');
                                        return;
                                    } else {
                                        alertBox = '<div class="alert alert-success">' + data + '</div>';
                                        $('form').trigger("reset"); // clear the form
                                        $('#response').html(alertBox); // show response from the PHP script in the div with id 'response'.
                                        // Enable the submit button after the form is submitted
                                        submitButton.removeAttr('disabled');
                                    }
                                },

                                error: function (data) {
                                    var alertBox = '<div class="alert alert-danger" style="color: red;">' + data.responseText + '</div>';
                                    $('#response').html(alertBox); // show response from the PHP script in the div with id 'response'.
                                    // Enable the submit button after the form is submitted
                                    submitButton.removeAttr('disabled');
                                },
                            });
                        });
                    });
                });
            }
        });
    </script>