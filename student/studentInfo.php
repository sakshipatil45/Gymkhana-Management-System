<?php
session_start();
$user_id = $_SESSION['roll'];

// Retrieve user information from the database
include('../includes/connect.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user information
$sql_user = "SELECT * FROM studentsignup WHERE roll = '$user_id'";    
$result_user = $conn->query($sql_user);

if ($result_user->num_rows > 0) {
    $row_user = $result_user->fetch_assoc();
    $name = $row_user['name'];
    $email = $row_user['email'];
    $mobile = $row_user['mobile'];
    $gender = $row_user['gender'];
    $year = $row_user['year'];
    $branch = $row_user['branch'];
    $dob = $row_user['birthdate'];
    $parentsMobile = $row_user['parentsMobile'];
    
    // Fetch game registration information
    $sql_games = "SELECT game1, game2, game3, game4, game5 FROM studentsignup WHERE roll = '$user_id'";
    $result_games = $conn->query($sql_games);
    $games = $result_games->fetch_assoc();

    // Check if there are no games registered
    if (empty(array_filter($games))) {
        $error_message = "You are not registered for any games.";
    }
}

$conn->close();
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
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        h3 {
            margin-top: 20px;
            color: #333;
            margin-left:140px;
        }

        li {
            margin-bottom: 10px;
        }

        .error-message {
            color: red;
            text-align: center;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
        .user_info{
          list-style: none;
            padding: 0;
            margin: 0;
            margin-left:190px;
        }
    </style>
</head>
<body>
    <h3>Welcome, <?php echo $name; ?>!</h3>

    <h3>User Information:</h3>
    <ul class="user_info">
        <li><strong>User ID:</strong> <?php echo $user_id; ?></li>
        <li><strong>Name:</strong> <?php echo $name; ?></li>
        <li><strong>Email:</strong> <?php echo $email; ?></li>
        <li><strong>Mobile:</strong> <?php echo $mobile; ?></li>
        <li><strong>Gender:</strong> <?php echo $gender; ?></li>
        <li><strong>Year:</strong> <?php echo $year; ?></li>
        <li><strong>Branch:</strong> <?php echo $branch; ?></li>
        <li><strong>Date of Birth:</strong> <?php echo $dob; ?></li>
        <li><strong>Parents Mobile:</strong> <?php echo $parentsMobile; ?></li>

    </ul>

    <?php if (isset($error_message)) { ?>
        <p class="error-message"><?php echo $error_message; ?></p>
    <?php } else { ?>
        <h3>You are Registered for Games:</h3>
        <table>
            <tr>
                <th>Priority</th>
                <th>Game</th>
            </tr>
            <?php for ($i = 0; $i < 5; $i++) { ?>
                <tr>
                    <td><?php echo "Game " . ($i + 1); ?></td>
                    <td><?php echo $games["game" . ($i + 1)]; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</body>
</html>
