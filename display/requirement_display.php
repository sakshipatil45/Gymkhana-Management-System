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
            width:50%;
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

        // Escape the game name to prevent SQL injection
        $gameName = $conn->real_escape_string($gameName);

        // Fetch detailed information for the specified game
        $sql_registered_info = "SELECT tournament_name, material, quantity, cost 
                                FROM tournament_requirement 
                                WHERE tournament_name = '$gameName'";

        // Debugging: Print the query
        //echo "<p>Debug SQL Query: $sql_registered_info</p>";

        $result_registered_info = $conn->query($sql_registered_info);

        // Check if there are requirements for the specified game
        if ($result_registered_info->num_rows > 0) {
            echo "<h2>Requirements for Game '{$gameName}':</h2>";

            // Display table headers
            echo "<table>";
            echo "<tr><th>Material</th><th>Quantity</th><th>Cost</th></tr>";

            // Display detailed information
            while ($row_registered_info = $result_registered_info->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row_registered_info['material'] . "</td>";
                echo "<td>" . $row_registered_info['quantity'] . "</td>";
                echo "<td>" . $row_registered_info['cost'] . "</td>";
                echo "</tr>";
            }

            echo "</table>";
            

        } else {
            echo "<p>No requirements are currently needed for the game '{$gameName}'.</p>";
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
