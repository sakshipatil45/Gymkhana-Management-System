<?php
session_start();
// Database connection
include('../includes/connect.php');

function sendMailToPlayer($studentEmail, $studentName, $gameName){
sendEmail($studentEmail, $studentName, $gameName);
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the faculty is logged in
if (!isset($_SESSION["assigned_id"]) || !isset($_SESSION["assigned_games"])) {
    // Redirect to the login page if not logged in
    header("Location: facultyLogin.html");
    exit();
}

// Get the faculty ID and game name from the session
$assignedID = $_SESSION["assigned_id"];
$gameName = $_SESSION["assigned_games"];


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Require PHPMailer files

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Process the form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["selectedStudents"])) {
    $selectedStudents = $_POST["selectedStudents"];
    $selectedGamePriority = $_POST['selectedGamesPriority'];
    $finalStudents = array();
    $emails = array();
   
    
    // Check if there are selected students
    if (!empty($selectedStudents)) {
      
              
        
        for($i=0;$i<count($selectedStudents);$i++) {
            $counter = 0;
            $studentRoll = $selectedStudents[$i];
            // Your existing code for updating the database goes here...
            // Fetch student information
            $fetch_student_query = "SELECT * FROM studentsignup WHERE roll = ?";
            $fetch_student_stmt = $conn->prepare($fetch_student_query);
            $fetch_student_stmt->bind_param("s", $studentRoll);
            $gamePriority = $selectedGamePriority[$i];
            $fetch_student_stmt->execute();
            $fetch_student_result = $fetch_student_stmt->get_result();

            if ($fetch_student_result->num_rows > 0) {
                $counter+=1;
                $studentInfo = $fetch_student_result->fetch_assoc();
                $studentName = $studentInfo['name'];
                $studentEmail = $studentInfo['email'];
                $student_mob = $studentInfo['mobile'];
                $student_branch = $studentInfo['branch'];  
                $student_year = $studentInfo['year'];
                $student_gender = $studentInfo['gender'];
                $student_parentsMobile = $studentInfo['parentsMobile'];
                $student_birthdate = $studentInfo['birthdate'];
                $student_game1 = $studentInfo['game1'];
                $student_game2 = $studentInfo['game2'];
                $student_game3 = $studentInfo['game3'];
                $student_game4 = $studentInfo['game4'];
                $student_game5 = $studentInfo['game5'];
                $insert_query = '';

                if($gamePriority == 1){
                    $check_final_student_query = "SELECT *FROM finalstudents WHERE roll = $studentRoll ";
                    $final_student_result = mysqli_query($conn,$check_final_student_query);
                    if(!mysqli_num_rows($final_student_result) > 0){
                        $insert_query = "INSERT INTO finalstudents
                    (name,email,roll,mobile,branch,year,gender,game1,birthdate,parentsMobile)
                    VALUES ('$studentName','$studentEmail','$studentRoll','$student_mob','$student_branch','$student_year','$student_gender','$student_game1','$student_birthdate','$student_parentsMobile')";
                            // Send email to the selected student
                        array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                        else{
                            $insert_query = "UPDATE  finalstudents SET game1 = '$student_game1' WHERE roll = $studentRoll";
                            // Send email to the selected student
                            
                            array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                }
                else if($gamePriority == 2){
                    $check_final_student_query = "SELECT *FROM finalstudents WHERE roll = $studentRoll ";
                    $final_student_result = mysqli_query($conn,$check_final_student_query);
                    if(!mysqli_num_rows($final_student_result) > 0){
                        $insert_query = "INSERT INTO finalstudents
                    (name,email,roll,mobile,branch,year,gender,game2,birthdate,parentsMobile)
                    VALUES ('$studentName','$studentEmail','$studentRoll','$student_mob','$student_branch','$student_year','$student_gender','$student_game2','$student_birthdate','$student_parentsMobile')";
                            // Send email to the selected student
                        
                        array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                        else{
                            $insert_query = "UPDATE  finalstudents SET game2 = '$student_game2' WHERE roll = $studentRoll";
                            // Send email to the selected student
                            
                            array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                }
                else if($gamePriority == 3){
                    $check_final_student_query = "SELECT *FROM finalstudents WHERE roll = $studentRoll ";
                    $final_student_result = mysqli_query($conn,$check_final_student_query);
                    if(!mysqli_num_rows($final_student_result) > 0){
                        $insert_query = "INSERT INTO finalstudents
                    (name,email,roll,mobile,branch,year,gender,game3,birthdate,parentsMobile)
                    VALUES ('$studentName','$studentEmail','$studentRoll','$student_mob','$student_branch','$student_year','$student_gender', '$student_game3','$student_birthdate','$student_parentsMobile')";
                            // Send email to the selected student
                        
                        array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                        else{
                            $insert_query = "UPDATE  finalstudents SET game3 = '$student_game3' WHERE roll = $studentRoll";
                            // Send email to the selected student
                            
                            array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                }
                else if($gamePriority == 4){
                    $check_final_student_query = "SELECT *FROM finalstudents WHERE roll = $studentRoll";
                    $final_student_result = mysqli_query($conn,$check_final_student_query);
                    if(!mysqli_num_rows($final_student_result) > 0){
                        $insert_query = "INSERT INTO finalstudents
                    (name,email,roll,mobile,branch,year,gender,game4,birthdate,parentsMobile)
                    VALUES ('$studentName','$studentEmail','$studentRoll','$student_mob','$student_branch','$student_year','$student_gender','$student_game4','$student_birthdate','$student_parentsMobile')";
                        // Send email to the selected student
                        
                        array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                        else{
                            $insert_query = "UPDATE finalstudents SET game4 = '$student_game1' WHERE roll = $studentRoll";
                            // Send email to the selected student
                            
                            array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                }
                else if($gamePriority == 5){
                    $check_final_student_query = "SELECT *FROM finalstudents WHERE roll = $studentRoll";
                    $final_student_result = mysqli_query($conn,$check_final_student_query);
                    if(!mysqli_num_rows($final_student_result) > 0){
                        $insert_query = "INSERT INTO finalstudents
                    (name,email,roll,mobile,branch,year,gender,game5,birthdate,parentsMobile)
                    VALUES ('$studentName','$studentEmail','$studentRoll','$student_mob','$student_branch','$student_year','$student_gender','$student_game5','$student_birthdate','$student_parentsMobile')";
                        // Send email to the selected student
                        
                        array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                        else{
                            $insert_query = "UPDATE  finalstudents SET game5 = '$student_game1' WHERE roll = $studentRoll";
                            // Send email to the selected student
                            
                            array_push($emails,[$studentEmail,$studentName,$gameName]);
                        }
                }
                

                
            }
            mysqli_query($conn,$insert_query);
        }

        foreach($emails as $email){
            //print_r($email);
            $studentGmail = $email[0];
            $studentName = $email[1];
            $studentGameName = $email[2];
            sendEmail($studentGmail,$studentName,$studentGameName);
        }
    } else {
        echo "No students selected for finalization.";
    }
}
$conn->close();

function sendEmail($to, $studentName, $gameName) {
    // Create a PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();                               // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';         // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                      // Enable SMTP authentication
        $mail->Username   = 'pandurangtarange@gmail.com';  // SMTP username (your email)
        $mail->Password   = 'xfukdxrlkrorvhlc';          // SMTP password
        $mail->SMTPSecure = 'ssl';                     // Enable implicit SSL encryption
        $mail->Port       = 465;                       // TCP port to connect to

        // Recipients
        $mail->setFrom('pandurangtarange@gmail.com', 'Gymkhana');  // Replace with your email and name
        $mail->addAddress($to, $studentName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'You are selected for this game';
        $mail->Body = "Dear $studentName,<br><br>You are selected for game: $gameName<br><br>Thank you.";

        $mail->send();

        echo "Email sent successfully to $studentName.";
    } catch (Exception $e) {
        echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

?>
