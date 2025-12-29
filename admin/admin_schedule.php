<!-- admin_schedule.php -->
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
            height: 90vh;
            margin: 0;
        }
        .container {
            width: 50%;
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }
        h3 {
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
            margin-top: 10px;
            color: #555;
        }
        input,
        button {
            margin-top: 5px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #7a60ff;
            background: linear-gradient(to left, #7a60ff, #cd9ffa);
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #6347ff; /* Darken the color on hover */
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
    </style>
</head>
<body>
    <div class="container">
        <h3>Schedule New Tournament</h3>
        <?php
            // Check if the success message is set in the URL parameters
            // if (isset($_GET['success']) && $_GET['success'] == 'true') {
            //     echo '<p style="color: green; text-align: center;">Schedule Submitted Successfully!</p>';
            // }

            // Database connection
            include('../includes/connect.php');

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Process form submission
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $tournament_name = $_POST['tournament_name'];
                $tournament_date = $_POST['tournament_date'];
                $tournament_venue = $_POST['tournament_venue'];
                $tournament_time = $_POST['tournament_time'];

                // Use backticks to handle column names with spaces
                $sql = "INSERT INTO tournament (tournament_name,date,venue,time) VALUES ('$tournament_name', '$tournament_date', '$tournament_venue', '$tournament_time')";

                if ($conn->query($sql) === TRUE) {
                    // header("Location: admin_schedule.php?success=true");
                    echo '<script>alert("Tournament Scheduled Successfully!!");</script>';
                   echo '<script>window.location.href = "admin_dashboard.html";</script>';
                    exit();
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }

            $conn->close();
        ?>
        <form action="#" method="post">
            <label for="tournament_name">Tournament Name:</label>
            <input type="text" id="tournament_name" class="box" name="tournament_name" required>

            <label for="tournament_date">Date:</label>
            <input type="date" id="tournament_date" class="box" name="tournament_date" required>

            <label for="tournament_venue">Venue:</label>
            <input type="text" id="tournament_venue" class="box" name="tournament_venue" required>

            <label for="tournament_time">Time:</label>
            <input type="time" id="tournament_time" class="box" name="tournament_time" required>

            <button type="submit">Schedule Tournament</button>
        </form>
    </div>
</body>
</html>
