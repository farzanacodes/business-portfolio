<?php
    // Database connection parameters
    include "./database/db.php";

    // email setting
    require_once "email-setting.php";

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve form data and sanitize
        $name = mysqli_real_escape_string($link2, $_POST['fullname']);
        $email = mysqli_real_escape_string($link2, $_POST['contact_email']);
        $company_name = mysqli_real_escape_string($link2, $_POST['company_name']);
        $hp = mysqli_real_escape_string($link2, $_POST['hp']);
        $subject = mysqli_real_escape_string($link2, $_POST['subject']);
        $message = mysqli_real_escape_string($link2, $_POST['message']);
    
        // Check if country code is provided and remove plus sign if present
        $country_code = isset($_POST['country_code']) ? str_replace('+', '', mysqli_real_escape_string($link2, $_POST['country_code'])) : '';
    
        // Email header
        if($subject == "1"){
            $header_subject = "Enquiry";
            // Set header_subject to "Enquiry" if $subject is 1
        } else if($subject == "2"){
            $header_subject = "Feedback";
            // Set header_subject to "Feedback" if $subject is 2
        } else if($subject == "3"){
            $header_subject = "Compliant";
            // Set header_subject to "Compliant" if $subject is 3
        }

        if (empty($hp)) {
            echo "Phone number field cannot be empty";
        } else if (empty($name)) {
            echo "Name field cannot be empty";
        }else if (empty($email)) {
            echo "Email field cannot be empty";
        }else if (empty($subject)) {
            echo "Subject field cannot be empty";
        } else {

            // SQL query to insert data into tbl_contact
            $sql = "INSERT INTO tbl_contact (name, email, company_name, phone, subject, message";
            
            // Append country_code column if provided
            if (!empty($country_code)) {
                $sql .= ", country_code";
            }
            
            $sql .= ") VALUES ('$name', '$email', '$company_name', '$hp', '$subject', '$message'";
            
            // Append country code value if provided
            if (!empty($country_code)) {
                $sql .= ", '$country_code'";
            }
            
            $sql .= ")";
        
            if (mysqli_query($link2, $sql)) {
                // Send email
                try {
                    //Server settings
                    $mail->SMTPDebug = 0;                                 // Enable verbose debug output
                    $mail->isSMTP();                                      // Set mailer to use SMTP
                    $mail->Host = $smtp_server;                     // Specify main and backup SMTP servers
                    $mail->SMTPAuth = true;                               // Enable SMTP authentication
                    $mail->Username = $smtp_username;                 // SMTP username
                    $mail->Password = $smtp_password;                           // SMTP password
                    $mail->SMTPSecure = $smtp_secure;                            // Enable TLS encryption, `ssl` also accepted
                    $mail->Port = $port;                                    // TCP port to connect to
            
                    //Recipients
                    $mail->setFrom($email,$name);                  //email from
                    $mail->addAddress($smtp_username);                              //email to receive
            
                    //Content
                    $mail->isHTML(true);                                  // Set email format to HTML
                    $mail->Subject =  $header_subject;
                    $mail->Body    = '<!DOCTYPE html>
                        <html lang="en">
                            <head>
                            <title></title>
                            <meta charset="utf-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
                            </head>
                            <body style="background:#F7F3F3;font-family: Helvetica,Arial,sans-serif;padding-top:30px;">
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:20px;margin-bottom:20px;background:#fff;padding:10px 20px;text-align:left;">
                                
                                
                                <img src="'.$domainURL.'assets/img/intra-logyc-logo.png" style="width:150px !important;height:140px !important;display:block;margin-left:auto;margin-right:auto;margin-bottom:20px;">
            
                                
                                <p><strong>Name:</strong> '.$name.'</p>
                                <p><strong>Company Name:</strong> '.$company_name.'</p>
                                <p><strong>Phone:</strong> +'. $country_code . ' ' . $hp . '</p>
                                <p><strong>Message:</strong></p>
                                <pre style="background-color: #f4f4f4; padding: 10px;">'.$message.'</pre>
                            
                                </div>
            
                                <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
            
                                &copy; All Rights Reserved | Intra Logyc Sdn Bhd
                        
                                
                                </div>
                            
                            </body>
                        </html>';
            
                    $mail->send();
            
                    echo "Your message has been sent. Thank you!";
            
                } catch (Exception $e) {
                ?>
                    <?php echo $mail->ErrorInfo; ?>
                    <?php
                }

                // Insertion successful
                echo '<div class="my-3"><div id="response" class="alert alert-success">Your message has been sent. Thank you!</div></div>';
                
            } else {
                // Error in insertion
                echo '<div class="my-3"><div id="response" class="alert alert-danger">Error: ' . $sql . '<br>' . mysqli_error($link2) . '</div></div>';
            }
        }
    }

    // Close linkection
    mysqli_close($link2);
?>
    
    <footer class="style-9" id="contact">

        <!-- ====== start contact ====== -->
       
        <!-- ====== end contact ====== -->

        <div class="container">
        
            <div class="content">
                <div class="row gx-0 justify-content-between">
                    <div class="col-lg-3 col-sm-6">
                        <h5 class="foot-title"> About Intra Logyc </h5>
                        <div class="links">
                            <ul class="d-flex flex-wrap">
                                <li class="w-50"> 
                                    <a href="About"> Who We Are </a>
                                </li>
                                <li class="w-50"> 
                                    <a href="Career"> Careers </a>
                                </li>
                                
                                <li class="w-50"> 
                                    <a href="Contact"> Contact </a>
                                </li>
                                <li class="w-50"> 
                                    <a href="Faq"> FAQ Page </a>
                                </li>
                                <li class="w-50"> 
                                    <a href="Our Clients"> Our Clients </a>
                                </li>
                                
                                <li class="w-50"> 
                                    <a href="Partners"> Join Us <small class="text-uppercase bg-blue7 text-white py-1 px-3 rounded-pill ms-1 lh-1"> hiring </small> </a>
                                </li>
                                <li class="w-50"> 
                                    <a href="Sales-Team"> Sales Team </a>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <h5 class="foot-title"> Services </h5>
                        <div class="links">
                            <ul class="">
                                <li> <a href="IT-Security-Solutions"> IT Security Solutions  </a> </li>
                                <li> <a href="IT-Related-Products"> IT Related Products  </a> </li>
                                <li> <a href="Technology-Consulting"> Technology Consulting  </a> </li>
                                <li> <a href="Services-&-Maintenance"> Services & Maintenance </a> </li>
                                <li> <a href="Web-Development"> Web Development  </a> </li>
                                <li> <a href="Cloud-Hosting"> Cloud Hosting  </a> </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <h5 class="foot-title"> Solutions </h5>
                        <div class="links">
                            <ul>
                                <li> <a href="SOAR"> Security Orchestration, Automation and Response  </a> </li>
                                <li> <a href="PAC"> Proxy Auto-Configuration  </a> </li>
                                <li> <a href="ITSM"> IT Service Management  </a> </li>
                                <li> <a href="NAC"> Network Access Control  </a> </li>
                                <li> <a href="DRW"> Digital Remote Workspace   </a> </li>
                                <li> <a href="IAM"> Identity and Access Management </a> </li>
                                <li> <a href="Solutions" style="margin-top: 20px !important;">View More <i class="fas fa-arrow-right r-arrow ms-2"></i> </a> </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <h5 class="foot-title"> Others </h5>
                        <div class="links">
                            <ul>
                                <li> <a href="Services"> My Products </a> </li>
                                <li> <a href="Our-Plans"> Our Plans </a> </li>
                                <li> <a href="https://selfcare.intralogyc.cloud/register.php"> Create Account </a> </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="foot">
                <div class="row align-items-center">
                    <div class="col-lg-2 border-1 border-end brd-light">
                        <a class="navbar-brand pe-4" href="Home">
                            <img src="assets/img/intra-logyc-logo.png" alt="" style="height: 80px;">
                        </a>
                    </div>
                    <div class="col-lg-7">
                        <div class="info ps-4">
                        <p class="mb-1">Copyright © <?php echo date('Y'); ?> Intralogyc Sdn Bhd, All Rights Reserved.</p>
                            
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- JavaScript code for AJAX form submission -->
    <script>
        $(document).ready(function() {
            $('#submitBtn').click(function(e) {
                e.preventDefault(); // Prevent default form submission behavior

                // Perform form validation
                if (!validateForm()) {
                    return false; // Exit if validation fails
                }

                // Disable the submit button to prevent multiple submissions
                $(this).prop('disabled', true);

                // Serialize form data
                var formData = $('.form').serialize();

                // Send AJAX request
                $.ajax({
                    type: 'POST',
                    url: '#',
                    data: formData,
                    success: function(response) {
                        // Display success message within the footer section
                        $('#response').html('<div class="alert alert-success">Your message has been sent. Thank you!</div>');

                        // Clear form fields
                        $('.form')[0].reset(); // Reset the form to clear input fields

                        // Re-enable the submit button
                        $('#submitBtn').prop('disabled', false);
                    },
                    error: function(xhr, status, error) {
                        // Display error message within the footer section
                        $('#response').html('<div class="alert alert-danger">Error: ' + xhr.responseText + '</div>');

                        // Re-enable the submit button
                        $('#submitBtn').prop('disabled', false);
                    }
                });
            });

            // Function to validate form fields
            function validateForm() {
                var isValid = true;

                $('.form-control[required], select[required], textarea[required]').each(function() {
                    if ($(this).val().trim() === '') {
                        isValid = false;
                        $(this).addClass('is-invalid'); // Add a visual indication for empty required fields
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                // Check if the required checkbox is checked
                $('.form-check-input[required]').each(function() {
                    if (!$(this).is(':checked')) {
                        isValid = false;
                        $(this).addClass('is-invalid'); // Add a visual indication for unchecked required checkboxes
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });

                return isValid;
            }


        });
    </script>

    <!-- ====== start to top button ====== -->
    <a href="#" class="to_top bg-gray rounded-circle icon-40 d-inline-flex align-items-center justify-content-center">
        <i class="bi bi-chevron-up fs-6 text-dark"></i>
    </a>
    <!-- ====== end to top button ====== -->

    
    <!-- WhatsApp button start -->
    <div class="whatsapp-btn-wrapper">
        <a href="https://wa.me/601156555665" target="_blank" class="whatsapp-btn" data-tooltip="Chat with us on WhatsApp">
        <img src="assets/img/icons/WhatsApp_icon.png" alt="WhatsApp" />
        </a>
    </div>
    <!-- WhatsApp button end -->

    <!-- Vertical Floating Request Quote Button -->
    <a href="javascript:void(0);" class="floating-quote-vertical" onclick="openQuoteForm()">
        REQUEST A QUOTE
    </a>

    <!-- Quote Popup -->
    <div id="quotePopup" class="quote-popup">
        <div class="quote-popup-content">
            <span class="close-btn" onclick="closeQuoteForm()">&times;</span>

            <h3>Request a quote</h3>
            <br>
            <form action="quote-submit.php" method="POST" id="quoteForm">

                <input type="text" name="full_name" placeholder="Full Name *" required>

                <input type="email" name="email" placeholder="Business Email *" required>

                <!-- Company Name -->
                <input type="text" name="company" placeholder="Company Name *" required>

                <!-- Country -->
                <select name="country" required>
                    <option>Select Country *</option>
                    <option value="AF">Afghanistan</option>
                    <option value="AX">Åland Islands</option>
                    <option value="AL">Albania</option>
                    <option value="DZ">Algeria</option>
                    <option value="AS">American Samoa</option>
                    <option value="AD">Andorra</option>
                    <option value="AO">Angola</option>
                    <option value="AI">Anguilla</option>
                    <option value="AQ">Antarctica</option>
                    <option value="AG">Antigua and Barbuda</option>
                    <option value="AR">Argentina</option>
                    <option value="AM">Armenia</option>
                    <option value="AW">Aruba</option>
                    <option value="AU">Australia</option>
                    <option value="AT">Austria</option>
                    <option value="AZ">Azerbaijan</option>
                    <option value="BS">Bahamas</option>
                    <option value="BH">Bahrain</option>
                    <option value="BD">Bangladesh</option>
                    <option value="BB">Barbados</option>
                    <option value="BY">Belarus</option>
                    <option value="BE">Belgium</option>
                    <option value="BZ">Belize</option>
                    <option value="BJ">Benin</option>
                    <option value="BM">Bermuda</option>
                    <option value="BT">Bhutan</option>
                    <option value="BO">Bolivia (Plurinational State of)</option>
                    <option value="BA">Bosnia and Herzegovina</option>
                    <option value="BW">Botswana</option>
                    <option value="BV">Bouvet Island</option>
                    <option value="BR">Brazil</option>
                    <option value="IO">British Indian Ocean Territory</option>
                    <option value="BN">Brunei Darussalam</option>
                    <option value="BG">Bulgaria</option>
                    <option value="BF">Burkina Faso</option>
                    <option value="BI">Burundi</option>
                    <option value="CV">Cabo Verde</option>
                    <option value="KH">Cambodia</option>
                    <option value="CM">Cameroon</option>
                    <option value="CA">Canada</option>
                    <option value="BQ">Caribbean Netherlands</option>
                    <option value="KY">Cayman Islands</option>
                    <option value="CF">Central African Republic</option>
                    <option value="TD">Chad</option>
                    <option value="CL">Chile</option>
                    <option value="CN">China</option>
                    <option value="CX">Christmas Island</option>
                    <option value="CC">Cocos (Keeling) Islands</option>
                    <option value="CO">Colombia</option>
                    <option value="KM">Comoros</option>
                    <option value="CG">Congo</option>
                    <option value="CD">Congo, Democratic Republic of the</option>
                    <option value="CK">Cook Islands</option>
                    <option value="CR">Costa Rica</option>
                    <option value="HR">Croatia</option>
                    <option value="CU">Cuba</option>
                    <option value="CW">Curaçao</option>
                    <option value="CY">Cyprus</option>
                    <option value="CZ">Czech Republic</option>
                    <option value="CI">Côte d'Ivoire</option>
                    <option value="DK">Denmark</option>
                    <option value="DJ">Djibouti</option>
                    <option value="DM">Dominica</option>
                    <option value="DO">Dominican Republic</option>
                    <option value="EC">Ecuador</option>
                    <option value="EG">Egypt</option>
                    <option value="SV">El Salvador</option>
                    <option value="GQ">Equatorial Guinea</option>
                    <option value="ER">Eritrea</option>
                    <option value="EE">Estonia</option>
                    <option value="SZ">Eswatini (Swaziland)</option>
                    <option value="ET">Ethiopia</option>
                    <option value="FK">Falkland Islands (Malvinas)</option>
                    <option value="FO">Faroe Islands</option>
                    <option value="FJ">Fiji</option>
                    <option value="FI">Finland</option>
                    <option value="FR">France</option>
                    <option value="GF">French Guiana</option>
                    <option value="PF">French Polynesia</option>
                    <option value="TF">French Southern Territories</option>
                    <option value="GA">Gabon</option>
                    <option value="GM">Gambia</option>
                    <option value="GE">Georgia</option>
                    <option value="DE">Germany</option>
                    <option value="GH">Ghana</option>
                    <option value="GI">Gibraltar</option>
                    <option value="GR">Greece</option>
                    <option value="GL">Greenland</option>
                    <option value="GD">Grenada</option>
                    <option value="GP">Guadeloupe</option>
                    <option value="GU">Guam</option>
                    <option value="GT">Guatemala</option>
                    <option value="GG">Guernsey</option>
                    <option value="GN">Guinea</option>
                    <option value="GW">Guinea-Bissau</option>
                    <option value="GY">Guyana</option>
                    <option value="HT">Haiti</option>
                    <option value="HM">Heard Island and Mcdonald Islands</option>
                    <option value="HN">Honduras</option>
                    <option value="HK">Hong Kong</option>
                    <option value="HU">Hungary</option>
                    <option value="IS">Iceland</option>
                    <option value="IN">India</option>
                    <option value="ID">Indonesia</option>
                    <option value="IR">Iran</option>
                    <option value="IQ">Iraq</option>
                    <option value="IE">Ireland</option>
                    <option value="IM">Isle of Man</option>
                    <option value="IL">Israel</option>
                    <option value="IT">Italy</option>
                    <option value="JM">Jamaica</option>
                    <option value="JP">Japan</option>
                    <option value="JE">Jersey</option>
                    <option value="JO">Jordan</option>
                    <option value="KZ">Kazakhstan</option>
                    <option value="KE">Kenya</option>
                    <option value="KI">Kiribati</option>
                    <option value="KP">Korea, North</option>
                    <option value="KR">Korea, South</option>
                    <option value="XK">Kosovo</option>
                    <option value="KW">Kuwait</option>
                    <option value="KG">Kyrgyzstan</option>
                    <option value="LA">Lao People's Democratic Republic</option>
                    <option value="LV">Latvia</option>
                    <option value="LB">Lebanon</option>
                    <option value="LS">Lesotho</option>
                    <option value="LR">Liberia</option>
                    <option value="LY">Libya</option>
                    <option value="LI">Liechtenstein</option>
                    <option value="LT">Lithuania</option>
                    <option value="LU">Luxembourg</option>
                    <option value="MO">Macao</option>
                    <option value="MK">Macedonia North</option>
                    <option value="MG">Madagascar</option>
                    <option value="MW">Malawi</option>
                    <option value="MY">Malaysia</option>
                    <option value="MV">Maldives</option>
                    <option value="ML">Mali</option>
                    <option value="MT">Malta</option>
                    <option value="MH">Marshall Islands</option>
                    <option value="MQ">Martinique</option>
                    <option value="MR">Mauritania</option>
                    <option value="MU">Mauritius</option>
                    <option value="YT">Mayotte</option>
                    <option value="MX">Mexico</option>
                    <option value="FM">Micronesia</option>
                    <option value="MD">Moldova</option>
                    <option value="MC">Monaco</option>
                    <option value="MN">Mongolia</option>
                    <option value="ME">Montenegro</option>
                    <option value="MS">Montserrat</option>
                    <option value="MA">Morocco</option>
                    <option value="MZ">Mozambique</option>
                    <option value="MM">Myanmar (Burma)</option>
                    <option value="NA">Namibia</option>
                    <option value="NR">Nauru</option>
                    <option value="NP">Nepal</option>
                    <option value="NL">Netherlands</option>
                    <option value="AN">Netherlands Antilles</option>
                    <option value="NC">New Caledonia</option>
                    <option value="NZ">New Zealand</option>
                    <option value="NI">Nicaragua</option>
                    <option value="NE">Niger</option>
                    <option value="NG">Nigeria</option>
                    <option value="NU">Niue</option>
                    <option value="NF">Norfolk Island</option>
                    <option value="MP">Northern Mariana Islands</option>
                    <option value="NO">Norway</option>
                    <option value="OM">Oman</option>
                    <option value="PK">Pakistan</option>
                    <option value="PW">Palau</option>
                    <option value="PS">Palestine</option>
                    <option value="PA">Panama</option>
                    <option value="PG">Papua New Guinea</option>
                    <option value="PY">Paraguay</option>
                    <option value="PE">Peru</option>
                    <option value="PH">Philippines</option>
                    <option value="PN">Pitcairn Islands</option>
                    <option value="PL">Poland</option>
                    <option value="PT">Portugal</option>
                    <option value="PR">Puerto Rico</option>
                    <option value="QA">Qatar</option>
                    <option value="RE">Reunion</option>
                    <option value="RO">Romania</option>
                    <option value="RU">Russian Federation</option>
                    <option value="RW">Rwanda</option>
                    <option value="BL">Saint Barthelemy</option>
                    <option value="SH">Saint Helena</option>
                    <option value="KN">Saint Kitts and Nevis</option>
                    <option value="LC">Saint Lucia</option>
                    <option value="MF">Saint Martin</option>
                    <option value="PM">Saint Pierre and Miquelon</option>
                    <option value="VC">Saint Vincent and the Grenadines</option>
                    <option value="WS">Samoa</option>
                    <option value="SM">San Marino</option>
                    <option value="ST">Sao Tome and Principe</option>
                    <option value="SA">Saudi Arabia</option>
                    <option value="SN">Senegal</option>
                    <option value="RS">Serbia</option>
                    <option value="CS">Serbia and Montenegro</option>
                    <option value="SC">Seychelles</option>
                    <option value="SL">Sierra Leone</option>
                    <option value="SG">Singapore</option>
                    <option value="SX">Sint Maarten</option>
                    <option value="SK">Slovakia</option>
                    <option value="SI">Slovenia</option>
                    <option value="SB">Solomon Islands</option>
                    <option value="SO">Somalia</option>
                    <option value="ZA">South Africa</option>
                    <option value="GS">South Georgia and the South Sandwich Islands</option>
                    <option value="SS">South Sudan</option>
                    <option value="ES">Spain</option>
                    <option value="LK">Sri Lanka</option>
                    <option value="SD">Sudan</option>
                    <option value="SR">Suriname</option>
                    <option value="SJ">Svalbard and Jan Mayen</option>
                    <option value="SE">Sweden</option>
                    <option value="CH">Switzerland</option>
                    <option value="SY">Syria</option>
                    <option value="TW">Taiwan</option>
                    <option value="TJ">Tajikistan</option>
                    <option value="TZ">Tanzania</option>
                    <option value="TH">Thailand</option>
                    <option value="TL">Timor-Leste</option>
                    <option value="TG">Togo</option>
                    <option value="TK">Tokelau</option>
                    <option value="TO">Tonga</option>
                    <option value="TT">Trinidad and Tobago</option>
                    <option value="TN">Tunisia</option>
                    <option value="TR">Turkey (Türkiye)</option>
                    <option value="TM">Turkmenistan</option>
                    <option value="TC">Turks and Caicos Islands</option>
                    <option value="TV">Tuvalu</option>
                    <option value="UM">U.S. Outlying Islands</option>
                    <option value="UG">Uganda</option>
                    <option value="UA">Ukraine</option>
                    <option value="AE">United Arab Emirates</option>
                    <option value="GB">United Kingdom</option>
                    <option value="US">United States</option>
                    <option value="UY">Uruguay</option>
                    <option value="UZ">Uzbekistan</option>
                    <option value="VU">Vanuatu</option>
                    <option value="VA">Vatican City Holy See</option>
                    <option value="VE">Venezuela</option>
                    <option value="VN">Vietnam</option>
                    <option value="VG">Virgin Islands, British</option>
                    <option value="VI">Virgin Islands, U.S</option>
                    <option value="WF">Wallis and Futuna</option>
                    <option value="EH">Western Sahara</option>
                    <option value="YE">Yemen</option>
                    <option value="ZM">Zambia</option>
                    <option value="ZW">Zimbabwe</option>
                </select>

                <!-- Phone -->
                <input type="text" name="phone" placeholder="Phone Number">

                <!-- Interest In -->
                <select name="interest" required>
                    <option>Interest In *</option>
                    <option value="Managed Security Services">Managed Security Services</option>
                    <option value="Cloud Solutions">Cloud Solutions</option>
                    <option value="Digital Transformation">Digital Transformation</option>
                    <option value="IT Consulting">IT Consulting</option>
                </select>

                <textarea name="message" placeholder="Describe your needs *" rows="4"></textarea>

                <p class="privacy-text">
                    Intra Logyc will use your contact details to share information about our products and services.
                    You can unsubscribe at any time. See our Privacy Policy for more information.
                </p>

                <!-- Google reCAPTCHA -->
                <div class="g-recaptcha mb-15" 
                    data-sitekey="6LeMSnksAAAAAGuHZ-Tx7dbKsxTXOZXzjgFU2i57"></div>

                <button type="submit">Submit Request</button>

            </form>
        </div>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        function openQuoteForm() {
            document.getElementById("quotePopup").style.display = "flex";
        }

        function closeQuoteForm() {
            document.getElementById("quotePopup").style.display = "none";
        }

        /* Close when clicking outside form */
        window.onclick = function(event) {
            let popup = document.getElementById("quotePopup");
            if (event.target === popup) {
                popup.style.display = "none";
            }
        }
    </script>

    <!-- Header scrollbar exits -->
    <script>
        window.addEventListener("scroll", function() {
            const navbar = document.querySelector(".navs-container");
            
            if (window.scrollY > 120) {
                navbar.classList.add("sticky");
            } else {
                navbar.classList.remove("sticky");
            }
        });
    </script>



   




    