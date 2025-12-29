<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            padding: 0;
        }

        h2 {
            color: #4CAF50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        td.branch,
        td.year {
            max-width: 50px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        h3 {
            color: #333;
            margin-top: 20px;
        }

        p {
            color: #333;
            margin-top: 20px;
        }

        @media screen and (max-width: 600px) {
            th,
            td {
                font-size: 12px;
                padding: 6px;
            }
        }
    </style>
</head>

<body>

    <?php
    session_start();

    // Database connection
    include("../includes/connect.php");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if the faculty is logged in
    if (!isset($_SESSION["assigned_id"]) || !isset($_SESSION["assigned_games"])) {
        // Redirect to faculty home page if not logged in
        header("Location: facultyDashboard.php");
        exit();
    }

    // Fetch detailed information for students registered for the specified game, separated by gender
    $gameName = $_SESSION["assigned_games"];
    $sql_registered_info = "SELECT u.gender, s.roll, u.name, u.branch, u.year, u.mobile, s.birthdate, s.parentsMobile, s.date 
                            FROM studentsignup s 
                            INNER JOIN studentsignup u ON s.roll = u.roll 
                            WHERE '{$gameName}' IN (s.game1, s.game2, s.game3, s.game4, s.game5)
                            ORDER BY u.gender, s.date";

    $result_registered_info = $conn->query($sql_registered_info);

    // Check if there are registered students for the specified game
    if ($result_registered_info->num_rows > 0) {
        echo "<h2>Registered Students for Game '{$gameName}':</h2>";

        // Initialize variables for separate tables
        $malesTable = [];
        $femalesTable = [];

        // Collect information for separate tables
        while ($row_registered_info = $result_registered_info->fetch_assoc()) {
            if ($row_registered_info['gender'] == 'Male') {
                $malesTable[] = $row_registered_info;
            } elseif ($row_registered_info['gender'] == 'Female') {
                $femalesTable[] = $row_registered_info;
            }
        }

        // Display table for males
        if (!empty($malesTable)) {
            echo "<h3>Males:</h3>";
            echo "<table>";
            echo "<tr><th>Roll</th><th>Name</th><th>Branch</th><th>Year</th><th>Mobile NO</th><th>Date of Birth</th><th>Parents Mobile</th><th>Date of Registration</th></tr>";
            foreach ($malesTable as $row) {
                echo "<tr>";
                echo "<td>{$row['roll']}</td>";
                echo "<td>{$row['name']}</td>";
                echo "<td>{$row['branch']}</td>";
                echo "<td>{$row['year']}</td>";
                echo "<td>{$row['mobile']}</td>";
                echo "<td>{$row['birthdate']}</td>";
                echo "<td>{$row['parentsMobile']}</td>";
                echo "<td>{$row['date']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        // Display table for females
        if (!empty($femalesTable)) {
            echo "<h3>Females:</h3>";
            echo "<table>";
            echo "<tr><th>Roll</th><th>Name</th><th>Branch</th><th>Year</th><th>Mobile NO</th><th>Date of Birth</th><th>Parents Mobile</th><th>Date of Registration</th></tr>";
            foreach ($femalesTable as $row) {
                echo "<tr>";
                echo "<td>{$row['roll']}</td>";
                echo "<td>{$row['name']}</td>";
                echo "<td>{$row['branch']}</td>";
                echo "<td>{$row['year']}</td>";
                echo "<td>{$row['mobile']}</td>";
                echo "<td>{$row['birthdate']}</td>";
                echo "<td>{$row['parentsMobile']}</td>";
                echo "<td>{$row['date']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<p>No students are currently registered for the game '{$gameName}'.</p>";
    }

    $conn->close();
    ?>

</body>

</html>
