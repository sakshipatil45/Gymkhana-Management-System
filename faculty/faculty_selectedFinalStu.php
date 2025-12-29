<?php
session_start();

// Database connection
include('../includes/connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the faculty is logged in
if (!isset($_SESSION["assigned_id"])) {
    // Redirect to the login page if not logged in
    header("Location: login.html");
    exit();
}

// Get the faculty ID from the session
$assignedID = $_SESSION["assigned_id"];

// Process the form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["selectedGame"])) {
    $selectedGame = $_POST["selectedGame"];

    // Store the selected game in the session
    $_SESSION["assigned_games"] = $selectedGame;

    // Redirect to the page that will display final students
    header("Location: display_final_students.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gymkhana Management System</title>
</head>
<body>

<div>
    <h1>Select a Game</h1>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="selectedGame">Choose a game:</label>
        <select name="selectedGame" id="selectedGame">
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
        </select>

        <br>

        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>
