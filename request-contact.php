<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


// Replace with your database credentials
require_once "database/db.php";

// email setting
require_once "include/email-setting.php";

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $link2 -> real_escape_string($_POST['fullname']);
    $email = $_POST['contact_email'];
    $company_name = $link2 -> real_escape_string($_POST['company_name']);
    $hp = $_POST['hp'];
    $subject = $_POST['subject'];
    $message = $link2 -> real_escape_string($_POST['message']);
    $country_code = $_POST['country_code'];
    $send_email = "1";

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
        
    // Prepare and bind the SQL statement
    $stmt = $link2->prepare("INSERT INTO tbl_contact (name, email, company_name, phone, subject, message, country_code, send_email) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $company_name, $hp, $subject, $message, $country_code, $send_email);

    // Execute the statement
    if ($stmt->execute() === TRUE) {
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
            $mail->Subject = 'Thank You for Reaching Out - Intralogyc Support: ' . $header_subject;

            // Get the current year
            $currentYear = date("Y");
            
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
    
                        <p>Dear Admin, </p>

                        <p>We`ve received a message from a customer that requires your attention. Here are the details:</p>

                        <table style="border-collapse: collapse;">
                            <tr>
                                <td>*Name</td>
                                <td>: ' . $name . '</td>
                            </tr>
                            <tr>
                                <td>*Email</td>
                                <td>: ' . $email . '</td>
                            </tr>
                            <tr>
                                <td>*Company Name</td>
                                <td>: '.$company_name.'</td>
                            </tr>
                            <tr>
                                <td>*Phone</td>
                                <td>: +'. $country_code . ' ' . $hp . '</td>
                            </tr>
                            <tr>
                                <td>*Subject Type</td>
                                <td>: '.$header_subject.'</td>
                            </tr>
                            <tr>
                                <td>*Message</td>
                                <td>: ' . htmlspecialchars($message) . '</td>
                            </tr>
                        </table>
                        <br>
                        <p>If you`d like me to handle the initial response or provide further information, feel free to let me know.
                        I can be reached at ' . $email . ' or by phone at +'. $country_code . ' ' . $hp . '.</p>
                        <p>Thank you for your assistance!</p>
                        </div>
    
                        <div style="display:block;max-width:500px;width:calc(100% - 30px);margin-left:auto;margin-right:auto;margin-top:10px;margin-bottom:20px;background:#ddd;padding:10px 20px;text-align:center;color:#684c8c;">
    
                        &copy; '.$currentYear.' Intralogyc Sdn Bhd, All Rights Reserved.
                
                        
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
    
        // echo "New record created successfully";
    } else {
        echo "Error: " . $stmt . "<br>" . $link2->error;
    }

    $stmt->close();
    }
}

$link2->close();
?>
