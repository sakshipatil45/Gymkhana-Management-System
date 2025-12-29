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
        h2{
           text-align: center; 
        }

        form {
            max-width: 400px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            font-size:20px;
        }

        .success {
            color: green;
            margin-bottom: 10px;
            font-size:20px;
        }
    </style>
    <script>
    function validatePassword() {
        var currentPassword = document.getElementById("current_password").value;
        var newPassword = document.getElementById("new_password").value;
        var confirmPassword = document.getElementById("confirm_password").value;

        var alertDiv = document.getElementById("alert");

        if (newPassword !== confirmPassword) {
            alertDiv.innerHTML = "<div class='error'>New password and confirm password do not match.</div>";
            return false;
        } else if (currentPassword === newPassword) {
            alertDiv.innerHTML = "<div class='error'>New password is same as the old password. Please set different password! </div>";
            return false;
        } else {
            alertDiv.innerHTML = "";
            return true;
        }
    }
</script>
</head>
<body>
    <h2>Change Password</h2>
    <?php
    session_start();

    // Database connection details
    include('../includes/connect.php');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $successMessage = "";
    $errorMessage = "";
    
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_password"])) {
        $currentPassword = $_POST["current_password"];
        $newPassword = $_POST["new_password"];
        $confirmPassword = $_POST["confirm_password"];
        
        try {
            // Reset errorMessage to clear any previous error message
            $errorMessage = "";
    
            // Validate the current password
            $query = "SELECT * FROM facultysignup WHERE assigned_id = ? AND assigned_password = ?";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                throw new Exception("Database error: " . $conn->error);
            }
            $stmt->bind_param("ss", $_SESSION["assigned_id"], $currentPassword);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if ($result->num_rows == 1) {
                // Current password is correct
                if ($newPassword == $confirmPassword) {
                    // Check if the old and new passwords are the same
                    if ($currentPassword == $newPassword) {
                        throw new Exception("New password is the same as the old password. Please set a different password!");
                    }
    
                    // Update the password
                    $updateQuery = "UPDATE facultysignup SET assigned_password = ? WHERE assigned_id = ?";
                    $updateStmt = $conn->prepare($updateQuery);
                    if (!$updateStmt) {
                        throw new Exception("Database error: " . $conn->error);
                    }
                    $updateStmt->bind_param("ss", $newPassword, $_SESSION["assigned_id"]);
                    $updateStmt->execute();
    
                    $successMessage = "Password updated successfully!!";
                    echo '<script>alert("Password Updated Successfully!!");</script>';
                echo '<script>window.location.href = "facultyDashboard.php";</script>';
                } else {
                    throw new Exception("New password and confirm password do not match.");
                }
            } else {
                throw new Exception("Incorrect old password. Please try again.");
            }
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
        } finally {
            $stmt->close();
            if (isset($updateStmt)) {
                $updateStmt->close();
            }
        }
    }
?>
    <!-- Display the success message outside of the PHP block -->
    <?php if (!empty($successMessage)) : ?>
        <div class="success"><?= $successMessage ?></div>
    <?php endif; ?>

    <!-- Display the error message outside of the PHP block -->
    <?php if (!empty($errorMessage)) : ?>
        <div class="error"><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="post" onsubmit="return validatePassword();">
        <label for="current_password">Current Password:</label>
        <input type="password" name="current_password" required>

        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required>

        <label for="confirm_password">Confirm New Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <input type="submit" name="change_password" value="Change Password">
    </form>
    <div id="alert" class="alert"></div>
</body>
</html>
