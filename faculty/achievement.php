<!-- result.php -->
<?php
// Database connection
include('../includes/connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tournament = $_POST["tournament"];
    $year = $_POST["year"];
    $result = $_POST["result"];

    // Insert data into database
    $sql = "INSERT INTO tournamentResult ( tournament_name,year,result) VALUES ('$tournament', $year, '$result')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to form with success message
        // header("Location:achievement.php?success=true");
        echo '<script>alert("Form Submitted Successfully!!");</script>';
       echo '<script>window.location.href = "facultyDashboard.php";</script>';
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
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
            background-color: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100vh;
            margin: 0;
        }
        .container {
            width: 30%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .box {
            padding: 12px;
            width: 100%;
            margin: 10px 0px;
            border: 1px solid black;
            outline: none;
            border-radius: 10px;
            box-sizing: border-box;
            transition: border-color 0.3s ease; /* Added transition for better visual effect */
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 8px;
            color: #333;
        }
        input, select {
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            transition: border-color 0.3s ease; /* Added transition for better visual effect */
        }
        button {
            margin-top: 10px;
            background-color: #7a60ff;
            background: linear-gradient(to left, #7a60ff, #cd9ffa);
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #6347ff; /* Darken the color on hover */
        }

        @media (max-width: 768px) {
            .container {
            width: 50%;
        }}

    </style>
</head>
<body>
    <div class="container">
        <h2>Game Result</h2>
        <?php
            // Check if the success message is set in the URL parameters
            if (isset($_GET['success']) && $_GET['success'] == 'true') {
                echo '<p style="color: green; text-align: center;">Form submitted successfully!</p>';
            }
        ?>
        <form action="#" method="post">
            <label for="tournament">Tournament Name:</label>
            <input type="text" id="tournament" class="box" name="tournament" required><br><br>

            <label for="tournament">Year:</label>
            <input type="number" id="year" class="box" name="year" required><br><br>

            <label for="result">Result:</label>
            <input type="text" id="result" class="box" name="result" required><br><br>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
