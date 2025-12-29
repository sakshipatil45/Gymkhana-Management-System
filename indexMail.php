<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Require PHPMailer files
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$mail = new PHPMailer(true);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Retrieve form data
    $full_name = $_POST['full-name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $message = $_POST['message'];

    try {
        // Set up PHPMailer
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Set the SMTP server to send through
        $mail->SMTPAuth   = true;             // Enable SMTP authentication
        $mail->Username   = '';               // SMTP write your email
        $mail->Password   = '';               // SMTP password
        $mail->SMTPSecure = 'ssl';            // Enable implicit SSL encryption
        $mail->Port       = 465;

        // Set email parameters
        $to = ''; // Replace with your email address
        $mail->setFrom($email, $full_name);
        $mail->addAddress($to);
        $mail->addReplyTo($email, $full_name);

        // Set email content
        $mail->isHTML(true);
        $mail->Subject = 'New Form Submission'; // Define the subject here
        $mail->Body    = "Full Name: $full_name<br>Email: $email<br>Mobile: $mobile<br>Message: $message";

        // Send email
        $mail->send();
        echo "Email sent successfully!";
    } 
    catch (Exception $e) {
        echo "Failed to send email. Error: {$mail->ErrorInfo}";
    }
}
?>
