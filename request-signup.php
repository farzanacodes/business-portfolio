<?php
// Establish database connection
require_once 'database/db.php';

// Handling form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assign form values to variables
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];
    $password = '123456';
    $status = '2'; //awaiting approval
    $role = '2';
    
    // Extract the country code sent along with the form data
    $countryCode = $_POST['countryCode'];

    // Check if the checkbox is checked
    if (isset($_POST['terms']) && $_POST['terms'] == '1') {
        // Check if the email already exists in the database
        $check_stmt = $link1->prepare("SELECT email FROM user WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            // Email already exists, do not proceed with insertion
            echo "Email already exists. Please use a different email.";
        } else {
            // Generate a hashed password (you should use a proper password hashing method)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Prepare and bind the SQL statement for insertion
            $insert_stmt = $link1->prepare("INSERT INTO user (password, name, lastname, phone, country_code, email, role, status, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if(!$insert_stmt) {
                die("Error in prepare: " . $link1->error);
            }

            $insert_stmt->bind_param("sssssssss", $hashed_password, $firstname, $lastname, $phone, $countryCode, $email, $role, $status, $message);

            // Execute the insertion statement
            if ($insert_stmt->execute()) {
                // Insertion successful
                $user_id = mysqli_insert_id($link1); 

                $sql_com = "INSERT INTO comment (uc_id, c_status) VALUES ('$user_id', 'Awaiting Approval')";
                $sql_runc = mysqli_query($link1, $sql_com);

                echo "Success Register";
            } else {
                // Error in insertion
                echo "Error: " . $insert_stmt->error;
            }

            // Close insertion statement
            $insert_stmt->close();
        }

        // Close checking statement
        $check_stmt->close();
    } else {
        echo "Please agree to the Terms of Service.";
    }
}

// Close connection
$link1->close();
?>
