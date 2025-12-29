<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gymkhana Management System</title>
        <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1, h2, h3 {
            color: #333;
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
            background-color: #f2f2f2;
        }

        .container {
            margin: 20px;
        }

        /* Responsive styles */
        @media screen and (max-width: 600px) {
            table {
                font-size: 12px; /* Adjust font size for smaller screens */
            }

            th, td {
                padding: 6px; /* Adjust cell padding for smaller screens */
            }
        }
        .download-btn {
            text-align: center;
            margin-top: 20px;
        }
        .download-btn a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #7a60ff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container">
    <?php
    // Database connection
    include('../includes/connect.php');
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Handle the submitted game selection form
        $gameName = $_POST['game'];

        // Use a switch statement to determine the column based on the selected game
        switch ($gameName) {
            case 'KABADDI':
            case 'KHO-KHO':
            case 'VOLLEYBALL':
            case 'BASKETBALL':
            case 'HOCKEY':
            case 'FOOTBALL':
            case 'BADMINTON':
            case 'TABLE TENNIS':
            case 'CRICKET':
            case 'CARROM':
            case '4x100m RELAY':
            case 'CHESS':
            case 'WRESTLING':
                // Fetch detailed information for students registered for the specified game, separated by gender
                $sql_registered_info = "SELECT u.gender, s.roll, u.name, u.branch, u.year, u.mobile, s.birthdate, s.parentsMobile, s.date 
                                        FROM finalstudents s
                                        INNER JOIN studentsignup u ON s.roll = u.roll 
                                        WHERE '{$gameName}' = s.game1
                                           OR '{$gameName}' = s.game2
                                           OR '{$gameName}' = s.game3
                                           OR '{$gameName}' = s.game4
                                           OR '{$gameName}' = s.game5
                                        ORDER BY u.gender, s.date";

                $result_registered_info = $conn->query($sql_registered_info);

                // Check if there are registered students for the specified game
                if ($result_registered_info->num_rows > 0) {
                    echo "<h3>Final Students for Game '{$gameName}':</h3>";

                    // Display detailed information for each registered student, separated by gender
                    $currentGender = '';
                    while ($row_registered_info = $result_registered_info->fetch_assoc()) {
                        if ($row_registered_info['gender'] != $currentGender) {
                            // Display a header for the new gender group
                            if ($currentGender != '') {
                                echo "</table>"; // Close the previous table
                            }
                            echo "<h3>" . ucfirst($row_registered_info['gender']) . "s:</h3>";
                            echo "<table>";
                            echo "<tr><th>Roll</th><th>Name</th><th>Branch</th><th>Year</th><th>Mobile NO</th><th>Date of Birth</th><th>Parents Mobile</th><th>Date of Registration</th></tr>";
                            $currentGender = $row_registered_info['gender'];
                        }

                        echo "<tr>";
                        echo "<td>" . $row_registered_info['roll'] . "</td>";
                        echo "<td>" . $row_registered_info['name'] . "</td>";
                        echo "<td>" . $row_registered_info['branch'] . "</td>";
                        echo "<td>" . $row_registered_info['year'] . "</td>";
                        echo "<td>" . $row_registered_info['mobile'] . "</td>";
                        echo "<td>" . $row_registered_info['birthdate'] . "</td>";
                        echo "<td>" . $row_registered_info['parentsMobile'] . "</td>";
                        echo "<td>" . $row_registered_info['date'] . "</td>";
                        echo "</tr>";
                    }

                    echo "</table>";
                } else {
                    echo "<p>No students are currently available for the game '{$gameName}'.</p>";
                }
                break;
            
            default:
                echo "<p>Invalid game selection.</p>";
                break;
        }
    } else {
        // Display the game selection form
        ?>

        <h1>Select a Game</h1>

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <label for="game">Choose a game:</label>
            <select name="game" id="game">
                <option>KABADDI</option>
                <option>KHO-KHO</option>
                <option>VOLLEYBALL</option>
                <option>BASKETBALL</option>
                <option>HOCKEY</option>
                <option>FOOTBALL</option>
                <option>BADMINTON</option>
                <option>TABLE TENNIS</option>
                <option>CRICKET</option>
                <option>CARROM</option>
                <option>4x100m RELAY</option>
                <option>CHESS</option>
                <option>WRESTLING</option>
                <!-- Add more options as needed -->
            </select>

            <br>

            <button type="submit">Submit</button>
        </form>

        <?php
    }

    // Close the database connection
    $conn->close();
    ?>
</div>


</body>
</html>
