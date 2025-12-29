<?php 
include('../includes/connect.php');
function fetchFacultyInfo() {
    global $conn;

    $sql = "SELECT * FROM facultysignup WHERE assigned_id = ''";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<form method='post'>";
        echo "<table border:'1'>";
        echo "<tr><th>Name</th><th>Email</th><th>Mobile</th><th>Gender</th><th>Department</th><th>Games</th><th>Assign ID</th><th>Assign Password</th><th>Assign Games</th></tr>";

        // Output data of each row
        while ($row = $result->fetch_assoc()) {
            $facultyEmail = $row["email"];

            echo "<tr>";
            echo "<td>" . $row["name"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["mobile"] . "</td>";
            echo "<td>" . $row["gender"] . "</td>";
            echo "<td>" . $row["department"] . "</td>";
            echo "<td>" . $row["game"] . "</td>";
            echo "<td><input type='text' name='assigned_ids[" . $facultyEmail . "]'></td>";
            echo "<td><input type='password' name='assigned_passwords[" . $facultyEmail . "]'></td>";
            echo "<td><select name='assigned_games[" . $facultyEmail . "][]' multiple>";
            
            // Add options for games (modify this based on your games)
            echo "<option value='kho-kho'>kho-kho</option>";
            echo "<option value='Volleyball'>Volleyball</option>";
            echo "<option value='Kabaddi'>Kabaddi</option>";
            echo "<option value='Football'>Football</option>";
            echo "<option value='Chess'>Chess</option>";
            echo "<option value='Carrom'>Carrom</option>";
            echo "<option value='Wrestling'>Wrestling</option>";

            echo "</select></td>";
            echo "</tr>";
        }

        echo "</table>";
        echo "<input type='submit' name='assign' value='Assign ID, Password, and Games'>";
        echo "</form>";

        // Handle form submission
        if (isset($_POST['assign'])) {
            handleFormSubmission();
        }
    } else {
        echo "No unassigned faculty information found.";
    }
}

// Function to check if faculty email has been assigned
function isFacultyAssigned($facultyEmail) {
    global $conn;

    // Check if the 'assigned_id' field is not empty for the given faculty email
    $sqlCheckAssigned = "SELECT assigned_id FROM facultysignup WHERE email=?";
    $stmtCheckAssigned = $conn->prepare($sqlCheckAssigned);
    $stmtCheckAssigned->bind_param("s", $facultyEmail);
    $stmtCheckAssigned->execute();
    $stmtCheckAssigned->store_result();

    return $stmtCheckAssigned->num_rows > 0;
}


?>
<?php
// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Require PHPMailer files

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
// Function to handle form submission
function handleFormSubmission() {
    global $conn;

    if (isset($_POST['assign'])) {
        foreach ($_POST['assigned_ids'] as $facultyId => $assignedId) {
            $assignedPassword = $_POST['assigned_passwords'][$facultyId];
            $assignedGames = implode(', ', $_POST['assigned_games'][$facultyId]);

           // Update the facultysignup table with assigned ID, password, and games
            $sqlUpdate = "UPDATE facultysignup SET assigned_id=?, assigned_password=?, assigned_games=? WHERE email=?";
                $update_stmt = $conn->prepare($sqlUpdate);
            $update_stmt->bind_param("ssss", $assignedId, $assignedPassword, $assignedGames, $facultyId);
            $update_stmt->execute();

// Send email to the faculty
// Send email to the faculty
sendEmail([$facultyId], $assignedId, $assignedPassword, $assignedGames);

        }

        echo "ID, Password, and Games assigned successfully! Emails sent to the faculty.";
    }
}

// Function to send email using PHPMailer
// Function to send email using PHPMailer
function sendEmail($facultyIds, $assignedId, $assignedPassword, $assignedGames) {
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

        // Loop through faculty email addresses
        foreach ($facultyIds as $facultyId) {
            // Recipients
            $mail->clearAddresses();  // Clear previous addresses
            $mail->setFrom('pandurangtarange@gmail.com', 'gymkhana');  // Replace with your email and name
            $mail->addAddress($facultyId);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Assignment of ID, Password, and Games';
            $mail->Body = "Dear Faculty,<br><br>Your ID: $assignedId<br>Password: $assignedPassword<br>Assigned Games: $assignedGames<br><br>Thank you.";

            // Send the email
            $mail->send();
        }

        echo "ID, Password, and Games assigned successfully! Emails sent to the faculty.";
    } catch (Exception $e) {
        echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gymkhana Management System</title>
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        input[type="text"],
        input[type="password"] {
            width: 80px;
            padding: 5px;
        }

        select[multiple] {
            width: auto;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2>Faculty Information</h2>

    <?php
    // Display faculty information
    fetchFacultyInfo();
    ?>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
