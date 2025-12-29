<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Create a PHPMailer instance
$mail = new PHPMailer(true);

ini_set("SMTP", "localhost");

// Database connection details
include('../includes/connect.php');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $username = $_POST['assigned_id'];
    $result = mysqli_query($conn, "SELECT * FROM facultysignup WHERE assigned_id='" . $_POST['assigned_id'] . "'");
    $row = mysqli_fetch_assoc($result);
    
    if ($row) {
        $to = $row['email'];
        $subject = "Password Recovery";
        $message = "Dear Faculty,<br><br>Your password is: " . $row['assigned_password'];
        $headers = "From: password@studentstutorial.com";

        try {
            // Send email using PHPMailer
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'pandurangtarange@gmail.com'; // Replace with your Gmail email
            $mail->Password   = 'xfukdxrlkrorvhlc';  // Replace with your Gmail password
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;

            // Set the recipient email address
            $mail->addAddress($to);

            // Set other email parameters
            $mail->setFrom('pandurangtarange@gmail.com', 'gymkhana'); // Replace with your Gmail email and your name
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;

            $mail->send();
            echo "Password sent to your email address $to";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo 'Invalid username';
    }
}
?>

<!DOCTYPE HTML>
<html>
<head>
<style type="text/css">
 input {
     border: 1px solid olive;
     border-radius: 5px;
 }

 h1 {
     color: darkgreen;
     font-size: 22px;
     text-align: center;
 }
</style>
<title>Gymkhana Management System</title>
</head>
<body>
    <h1>Forgot Password</h1>
    <form action='' method='post'>
        <table cellspacing='5' align='center'>
            <tr><td>Enter Username:</td><td><input type='text' name='assigned_id'/></td></tr>
            <tr><td></td><td><input type='submit' name='submit' value='Submit'/></td></tr>
        </table>
    </form>
</body>
</html>
