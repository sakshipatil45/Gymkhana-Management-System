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

        // Fetch detailed information for male and female students registered for the specified game
        $sql_registered_info = "SELECT u.gender, s.roll,s.email, u.name, u.branch, u.year, u.mobile, s.birthdate, s.parentsMobile, s.date 
                                FROM studentsignup s
                                INNER JOIN studentsignup u ON s.roll = u.roll 
                                WHERE '{$gameName}' IN (s.game1, s.game2, s.game3, s.game4, s.game5)
                                ORDER BY u.gender, s.date";

        $result_registered_info = $conn->query($sql_registered_info);

        // Check if there are registered students for the specified game
        if ($result_registered_info->num_rows > 0) {
            echo "<h2>Registered Students for Game '{$gameName}':</h2>";

            // Display common table for males
            echo "<h3>Males:</h3>";
            echo "<table>";
            echo "<tr><th>Roll</th><th>Name</th><th>Email</th><th>Branch</th><th>Year</th><th>Mobile NO</th><th>Date of Birth</th><th>Parents Mobile</th><th>Date of Registration</th></tr>";

            // Display detailed information for each registered male student
            while ($row_registered_info = $result_registered_info->fetch_assoc()) {
                if ($row_registered_info['gender'] === 'male') {
                    echo "<tr>";
                    echo "<td>" . $row_registered_info['roll'] . "</td>";
                    echo "<td>" . $row_registered_info['name'] . "</td>";
                    echo "<td>" . $row_registered_info['email'] . "</td>";
                    echo "<td>" . $row_registered_info['branch'] . "</td>";
                    echo "<td>" . $row_registered_info['year'] . "</td>";
                    echo "<td>" . $row_registered_info['mobile'] . "</td>";
                    echo "<td>" . $row_registered_info['birthdate'] . "</td>";
                    echo "<td>" . $row_registered_info['parentsMobile'] . "</td>";
                    echo "<td>" . $row_registered_info['date'] . "</td>";
                    echo "</tr>";
                }
            }

            echo "</table>";

            // Display common table for females
            echo "<h3>Females:</h3>";
            echo "<table>";
            echo "<tr><th>Roll</th><th>Name</th><th>Email</th><th>Branch</th><th>Year</th><th>Mobile NO</th><th>Date of Birth</th><th>Parents Mobile</th><th>Date of Registration</th></tr>";

            // Rewind the result set for females
            $result_registered_info->data_seek(0);

            // Display detailed information for each registered female student
            while ($row_registered_info = $result_registered_info->fetch_assoc()) {
                if ($row_registered_info['gender'] === 'female') {
                    echo "<tr>";
                    echo "<td>" . $row_registered_info['roll'] . "</td>";
                    echo "<td>" . $row_registered_info['name'] . "</td>";
                    echo "<td>" . $row_registered_info['email'] . "</td>";
                    echo "<td>" . $row_registered_info['branch'] . "</td>";
                    echo "<td>" . $row_registered_info['year'] . "</td>";
                    echo "<td>" . $row_registered_info['mobile'] . "</td>";
                    echo "<td>" . $row_registered_info['birthdate'] . "</td>";
                    echo "<td>" . $row_registered_info['parentsMobile'] . "</td>";
                    echo "<td>" . $row_registered_info['date'] . "</td>";
                    echo "</tr>";
                }
            }

            echo "</table>";
        } else {
            echo "<p>No students are currently registered for the game '{$gameName}'.</p>";
        }
    } else {
        // Display the game selection form
        ?>

        <h1>Select a Game</h1>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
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
