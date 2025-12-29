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
    header("Location: facultyHome.php");
    exit();
}

// Get the game name and faculty ID from the session
$gameName = $_SESSION["assigned_games"];
$assignedID = $_SESSION["assigned_id"];

// Check if the faculty is associated with the selected game
$check_association_query = "SELECT * FROM facultysignup WHERE assigned_id = '$assignedID' AND assigned_games = '$gameName'";
$check_association_result = $conn->query($check_association_query);

if ($check_association_result->num_rows > 0) {
    // Faculty is associated with the game, proceed to fetch students

    // Fetch male students
    $sql_students_male = "SELECT s.roll, s.name, s.email, s.branch, s.year, s.game1, s.game2, s.game3, s.game4, s.game5, s.mobile, s.birthdate, s.parentsMobile, s.date
                          FROM studentsignup s
                          WHERE ('$gameName' IN (s.game1, s.game2, s.game3, s.game4, s.game5))
                          AND s.gender = 'Male'
                          AND NOT EXISTS (SELECT 1 FROM finalstudents f WHERE f.roll = s.roll AND (f.game1 = '$gameName' OR f.game2 = '$gameName' OR f.game3 = '$gameName' OR f.game4 = '$gameName' OR f.game5 = '$gameName'))";
   
    // Fetch female students
    $sql_students_female = "SELECT s.roll, s.name, s.email, s.branch, s.game1, s.game2, s.game3, s.game4, s.game5, s.year, s.mobile, s.birthdate, s.parentsMobile, s.date
                            FROM studentsignup s
                            WHERE ('$gameName' IN (s.game1, s.game2, s.game3, s.game4, s.game5))
                            AND s.gender = 'Female'
                            AND NOT EXISTS (SELECT 1 FROM finalstudents f WHERE f.roll = s.roll AND (f.game1 = '$gameName' OR f.game2 = '$gameName' OR f.game3 = '$gameName' OR f.game4 = '$gameName' OR f.game5 = '$gameName'))";

    $result_students_male = $conn->query($sql_students_male);
    $result_students_female = $conn->query($sql_students_female);

    function displayTable($result, $gender, $gameName, $selectedStudents) {
        echo "<h2>Select Students for Finalization - Game '{$gameName}' ($gender):</h2>";
        echo "<form action=\"facultySelectedStu.php\" method=\"post\">";
        echo "<table>";
        echo "<tr><th></th><th>Select</th><th>Priority</th><th>Roll</th><th>Name</th><th>Email</th><th>Branch</th><th>Year</th><th>Mobile NO</th><th>Date Of Birth</th><th>Parents Mobile</th><th>Date of Registration</th></tr>";
$counter = 0;
        while ($row_student = $result->fetch_assoc()) {
            $counter+=1;
            $isChecked = in_array($row_student['roll'], $selectedStudents) ? 'checked' : '';
            if($row_student['game1'] == strtoupper($gameName)){
                $priority = 1;

            echo "<tr>";
            echo "<td><input type=\"text\" name=\"selectedGamesPriority[]\" value=\"{$priority}\" hidden></td>";
            echo "<td><input type=\"checkbox\" name=\"selectedStudents[]\" value=\"{$row_student['roll']}\" $isChecked></td>";
            echo "<td>" . $priority. "</td>";
            echo "<td>" . $row_student['roll'] . "</td>";
            echo "<td>" . $row_student['name'] . "</td>";
            echo "<td>" . $row_student['email'] . "</td>";
            echo "<td>" . $row_student['branch'] . "</td>";
            echo "<td>" . $row_student['year'] . "</td>";
            echo "<td>" . $row_student['mobile'] . "</td>";
            echo "<td>" . $row_student['birthdate'] . "</td>";
            echo "<td>" . $row_student['parentsMobile'] . "</td>";
            echo "<td>" . $row_student['date'] . "</td>";
            echo "</tr>";
        }
        else if($row_student['game2'] == strtoupper($gameName)){
            $priority = 2;
            echo "<tr>";
            
            echo "<td><input type=\"text\" name=\"selectedGamesPriority[]\" value=\"{$priority}\" hidden></td>";
            echo "<td><input type=\"checkbox\" name=\"selectedStudents[]\" value=\"{$row_student['roll']}\" $isChecked></td>";
            echo "<td>" . $priority. "</td>";
            echo "<td>" . $row_student['roll'] . "</td>";
            echo "<td>" . $row_student['name'] . "</td>";
            echo "<td>" . $row_student['email'] . "</td>";
            echo "<td>" . $row_student['branch'] . "</td>";
            echo "<td>" . $row_student['year'] . "</td>";
            echo "<td>" . $row_student['mobile'] . "</td>";
            echo "<td>" . $row_student['birthdate'] . "</td>";
            echo "<td>" . $row_student['parentsMobile'] . "</td>";
            echo "<td>" . $row_student['date'] . "</td>";
            echo "</tr>";
        }
        else if($row_student['game3'] == strtoupper($gameName)){
            $priority = 3;
            echo "<tr>";
            echo "<td><input type=\"text\" name=\"selectedGamesPriority[]\" value=\"{$priority}\" hidden></td>";
            echo "<td><input type=\"checkbox\" name=\"selectedStudents[]\" value=\"{$row_student['roll']}\" $isChecked></td>";
            echo "<td>" . $priority. "</td>";
            echo "<td>" . $row_student['roll'] . "</td>";
            echo "<td>" . $row_student['name'] . "</td>";
            echo "<td>" . $row_student['email'] . "</td>";
            echo "<td>" . $row_student['branch'] . "</td>";
            echo "<td>" . $row_student['year'] . "</td>";
            echo "<td>" . $row_student['mobile'] . "</td>";
            echo "<td>" . $row_student['birthdate'] . "</td>";
            echo "<td>" . $row_student['parentsMobile'] . "</td>";
            echo "<td>" . $row_student['date'] . "</td>";
            echo "</tr>";
        }
        else if($row_student['game4'] == strtoupper($gameName)){
            $priority = 4;
            echo "<tr>";
            echo "<td><input type=\"text\" name=\"selectedGamesPriority[]\" value=\"{$priority}\" hidden></td>";
            echo "<td><input type=\"checkbox\" name=\"selectedStudents[]\" value=\"{$row_student['roll']}\" $isChecked></td>";
            echo "<td>" . $priority. "</td>";
            echo "<td>" . $row_student['roll'] . "</td>";
            echo "<td>" . $row_student['name'] . "</td>";
            echo "<td>" . $row_student['email'] . "</td>";
            echo "<td>" . $row_student['branch'] . "</td>";
            echo "<td>" . $row_student['year'] . "</td>";
            echo "<td>" . $row_student['mobile'] . "</td>";
            echo "<td>" . $row_student['birthdate'] . "</td>";
            echo "<td>" . $row_student['parentsMobile'] . "</td>";
            echo "<td>" . $row_student['date'] . "</td>";
            echo "</tr>";
        }
        else if($row_student['game5'] == strtoupper($gameName)){
            $priority = 5;
            echo "<tr>";
            echo "<td><input type=\"text\" name=\"selectedGamesPriority[]\" value=\"{$priority}\" hidden></td>";
            echo "<td><input type=\"checkbox\" name=\"selectedStudents[]\" value=\"{$row_student['roll']}\" $isChecked></td>";
            echo "<td>" . $priority. "</td>";
            echo "<td>" . $row_student['roll'] . "</td>";
            echo "<td>" . $row_student['name'] . "</td>";
            echo "<td>" . $row_student['email'] . "</td>";
            echo "<td>" . $row_student['branch'] . "</td>";
            echo "<td>" . $row_student['year'] . "</td>";
            echo "<td>" . $row_student['mobile'] . "</td>";
            echo "<td>" . $row_student['birthdate'] . "</td>";
            echo "<td>" . $row_student['parentsMobile'] . "</td>";
            echo "<td>" . $row_student['date'] . "</td>";
            echo "</tr>";
        }
    }

        echo "</table>";
        echo "<input type=\"submit\" name=\"assign\" value=\"Submit\">";
        echo "</form>";
       
    }

    $selectedStudents = [];

    if ($result_students_male->num_rows > 0) {
        displayTable($result_students_male, 'Male', $gameName, $selectedStudents);
    } else {
        echo "<p>No boys are currently available for the game '{$gameName}'.</p>";
    }

    if ($result_students_female->num_rows > 0) {
        displayTable($result_students_female, 'Female', $gameName, $selectedStudents);
    } else {
        echo "<p>No girls are currently available for the game '{$gameName}'.</p>";
    }

} else {
    // Faculty is not associated with the selected game
    echo "<p>You are not authorized to access students for the game '{$gameName}'.</p>";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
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

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        td.branch, td.year {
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

        /* Responsive styles */
        @media screen and (max-width: 600px) {
            th, td {
                font-size: 12px;
                padding: 6px;
            }
        }
    </style>
</head>
<body>
</body>
</html>
