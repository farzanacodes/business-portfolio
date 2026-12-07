<?php
// Replace with your database credentials
require_once "database/db.php";

// email setting
require_once "include/email-setting.php";

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escape user inputs for security
    $name = $link1->real_escape_string($_POST['name']);
    $lastname = $link1->real_escape_string($_POST['lastname']);
    $partner_type = $_POST['partner_type'];
    $work_email = $link1->real_escape_string($_POST['work_email']);
    $hp = $_POST['hp'];
    $country = $_POST['country'];
    $query = $link1->real_escape_string($_POST['query']);
    $countryCode = $_POST['countryCode'];

    $fullname = $name . ' ' . $lastname;

    $selectPt ="SELECT * FROM tbl_partner 
    WHERE pt_id='$partner_type'";
    $sqlPt = mysqli_query($link2, $selectPt);
    $rowPt = mysqli_fetch_assoc($sqlPt);
    $partner_types = $rowPt['partner_type'];



    // Check if all required fields are filled
    if (empty($name) || empty($lastname) || empty($partner_type) || empty($work_email) || empty($hp) || empty($query)) {
        echo "All fields are required";
    } else {
        // Prepare and bind the SQL statement
        $stmt = $link1->prepare("INSERT INTO user (name, lastname, country, phone, country_code, email, role, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $role = "2"; // Assuming 'role' and 'status' are predefined values
        $status = "0"; // Assuming 'role' and 'status' are predefined values
        $stmt->bind_param("ssssssss", $name, $lastname, $country, $hp, $countryCode, $work_email, $role, $status);

        // Execute the statement
        if ($stmt->execute()) {
            $last_id = $link1->insert_id; // Get the auto-generated ID of the last insert operation
            $status_partner = "3"; // Success submit

            // Prepare and bind the SQL statement for partner insertion
            $stmtpartner = $link1->prepare("INSERT INTO tbl_become_partner (useridbp, partner_type, query, status_partner) VALUES (?, ?, ?, ?)");
            $stmtpartner->bind_param("isss", $last_id, $partner_type, $query, $status_partner);

            // Execute the statement for partner insertion
            if ($stmtpartner->execute()) {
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
                    $mail->setFrom($from_email, $from_title);                  //email from
                    $mail->addAddress($smtp_username);                              //email to receive
            
                    //Content
                    $mail->isHTML(true);                                  // Set email format to HTML
                    $mail->Subject =  'Become A Partner';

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

                                <p>I hope you`re well. My name is '.$fullname.', and I`m reaching out 
                                to explore a potential partnership with your company. 
                                We`re interested in collaborating as a '.$partner_types.'.</p>

                                Here`s a bit about us:
                                <table style="border-collapse: collapse;">
                                    <tr>
                                        <td>*Partner Type</td>
                                        <td>: ' . $partner_types . '</td>
                                    </tr>
                                    <tr>
                                        <td>*Work email</td>
                                        <td>: '.$work_email.'</td>
                                    </tr>
                                    <tr>
                                        <td>*Phone</td>
                                        <td>: +'. $countryCode . ' ' . $hp . '</td>
                                    </tr>
                                    <tr>
                                        <td>*Query</td>
                                        <td>: ' . htmlspecialchars($query) . '</td>
                                    </tr>
                                </table>
                                <br>
                                <p>Thank you for considering our request.</p>
                              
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

            } else {
                echo "Error: " . $stmtpartner->error;
            }
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close prepared statement
        $stmt->close();
    }

    // Close database connection
    $link1->close();
}
?>
