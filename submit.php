<?php

// Sample database connection parameters
include('includes/connect.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle game registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Assuming you have a way to identify the logged-in user
    $userId = $_POST['userId'];

    // Fetch user signup data
    $checkUserQuery = "SELECT * FROM studentsignup WHERE roll = '$userId'";
    $result = $conn->query($checkUserQuery);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Check if the user has already registered five games
        if (!empty($row['game1']) && !empty($row['game2']) && !empty($row['game3']) && !empty($row['game4']) && !empty($row['game5'])) {
            echo json_encode(['message' => 'You have already registered five games.']);
        } else {
            // User has not registered five games, proceed to update game priorities
            $games = array_filter($_POST, function ($key) {
                return strpos($key, 'game') !== false;
            }, ARRAY_FILTER_USE_KEY);

            // Build the SQL query
            $sql = "UPDATE user_signup SET ";
            foreach ($games as $key => $value) {
                $sql .= "$key = '$value', ";
            }
            $sql = rtrim($sql, ', '); // Remove the trailing comma
            $sql .= " WHERE roll = '$userId'";

            // Perform the database update
            if ($conn->query($sql) === TRUE) {
                echo json_encode(['message' => 'Game registration successful.']);
            } else {
                echo json_encode(['message' => 'Error updating game registration.']);
            }
        }
    } else {
        // User is not registered, insert new data
        $games = array_filter($_POST, function ($key) {
            return strpos($key, 'game') !== false;
        }, ARRAY_FILTER_USE_KEY);

        // Build the SQL query
        $sql = "INSERT INTO user_signup (id, ";
        $columns = implode(", ", array_keys($games));
        $values = implode("', '", array_values($games));
        $sql .= "$columns) VALUES ('$userId', '$values')";

        // Perform the database insertion
        if ($conn->query($sql) === TRUE) {
            echo json_encode(['message' => 'Game registration successful.']);
        } else {
            echo json_encode(['message' => 'Error updating game registration.']);
        }
    }
}

// Close the database connection
$conn->close();

?>
