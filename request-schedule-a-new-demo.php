<?php
// Replace with your database credentials
require_once "database/db.php";

// email setting
require_once "include/email-setting.php";

// Process form data when form is submitted via AJAX
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email']; // Assuming there's an 'email' field in the form
    $website_url = $_POST['website_url']; // Assuming there's a 'website_url' field in the form
    $platforms = $_POST['platforms']; // Assuming there's a 'platforms' field in the form
    $privacy = $_POST['privacy']; // Assuming there's a 'privacy' field in the form
    $selected_date = $_POST['selected_date'];
    $selected_time = $_POST['selected_time'];

    // Prepare and bind the SQL statement
    $stmt = $link2->prepare("INSERT INTO tbl_schedule_demo (firstname, lastname, email, website_url, platforms, privacy, selected_date, selected_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    // Check if the statement was prepared successfully
    if ($stmt) {
        // Bind parameters to the SQL statement
        $stmt->bind_param("ssssssss", $firstname, $lastname, $email, $website_url, $platforms, $privacy, $selected_date, $selected_time);

        // Execute the prepared statement
        if ($stmt->execute()) {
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
                $mail->setFrom($email, $email);                  //email from
                $mail->addAddress($smtp_username);                              //email to receive
        
                //Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject =  "Request to Schedule Demo";
                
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
        
                            <p>Hello Admin, </p>

                            <p>I hope you`re well. My name is '. $firstname . ' ' . $lastname . ', and I would like to confirm our 
                            demo scheduled at:</p>

                            <hr>
                            <table style="border-collapse: collapse;">
                                <tr>
                                    <td>*Date</td>
                                    <td>: ' . $selected_date . '</td>
                                </tr>
                                <tr>
                                    <td>*Time</td>
                                    <td>: '.$selected_time.'</td>
                                </tr>
                            </table>
                            <hr>
                            <br>
                            Participant Information
                            <table style="border-collapse: collapse;">
                                <tr>
                                    <td>*Email</td>
                                    <td>: '.$email.'</td>
                                </tr>
                                <tr>
                                    <td>*Website URL</td>
                                    <td>: '.$website_url.'</td>
                                </tr>
                                <tr>
                                    <td>*Platforms</td>
                                    <td>: '.$platforms.'</td>
                                </tr>
                            </table>
                            <br>
                            <p>Please let me know if you need any further information from my side or if there are any changes to the schedule.
                            <br><br>
                            Thank you, and I look forward to the demo!</p>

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
            
            echo "Data inserted successfully";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error: " . $link2->error;
    }

    // Close the database connection
    $link2->close();
}
?>
