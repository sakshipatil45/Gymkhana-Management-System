<?php
session_start();

// Database connection
include('../includes/connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the faculty is logged in and the selected game is in the session
if (!isset($_SESSION["assigned_id"]) || !isset($_SESSION["assigned_games"])) {
    // Redirect to the login page if not logged in
    header("Location: login.html");
    exit();
}

// Get the selected game from the session
$gameName = $_SESSION["assigned_games"];

// Fetch final students for the selected game, separated by gender
$sql_final_students = "SELECT roll, name, email, mobile, branch, year, gender, birthdate, parentsMobile
                       FROM finalstudents
                       WHERE ? IN (game1, game2, game3, game4, game5)
                       ORDER BY gender, roll";
$stmt_final_students = $conn->prepare($sql_final_students);
$stmt_final_students->bind_param("s", $gameName);
$stmt_final_students->execute();
$result_final_students = $stmt_final_students->get_result();

// Check if there are final students for the selected game
if ($result_final_students->num_rows > 0) {
    echo "<style>
    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        margin-bottom: 20px;
    }
    th, td {
        border: 2px solid #333;
        padding: 8px;
    }
    th {
        background-color: #f2f2f2;
    }
    h2, h3 {
        color: #333;
        text-align: center;
    }
    @media screen and (max-width: 600px) {
        table {
            font-size: 12px;
            overflow-x: auto;
        }
        th, td {
            padding: 6px;
        }
    }
  </style>";

    echo "<h2>Final Students for Game '{$gameName}':</h2>";

    // Display detailed information for each final student in separate tables based on gender
    $currentGender = '';
    while ($row_final_students = $result_final_students->fetch_assoc()) {
        if ($row_final_students['gender'] != $currentGender) {
            // Display a header for the new gender group
            if ($currentGender != '') {
                echo "</table>"; // Close the previous table
            }
            echo "<h3>" . ucfirst($row_final_students['gender']) . "s:</h3>";
            echo "<div style='overflow-x:auto;'>";
            echo "<table>";
            echo "<tr>";
            echo "<th>Roll</th>";
            echo "<th>Name</th>";
            echo "<th>Email</th>";
            echo "<th>Mobile</th>";
            echo "<th>Branch</th>";
            echo "<th>Year</th>";
            echo "<th>Gender</th>";
            echo "<th>Date of Birth</th>";
            echo "<th>Parents Mobile</th>";
            echo "</tr>";
            $currentGender = $row_final_students['gender'];
        }

        echo "<tr>";
        echo "<td>" . $row_final_students['roll'] . "</td>";
        echo "<td>" . $row_final_students['name'] . "</td>";
        echo "<td>" . $row_final_students['email'] . "</td>";
        echo "<td>" . $row_final_students['mobile'] . "</td>";
        echo "<td>" . $row_final_students['branch'] . "</td>";
        echo "<td>" . $row_final_students['year'] . "</td>";
        echo "<td>" . $row_final_students['gender'] . "</td>";
        echo "<td>" . $row_final_students['birthdate'] . "</td>";
        echo "<td>" . $row_final_students['parentsMobile'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
    echo "</div>";
} else {
    echo "<p>No final students for the game '{$gameName}'.</p>";
}

$stmt_final_students->close();

$conn->close();
?>
