<?php
session_start();

// Get user ID from session
$user_id = $_SESSION['roll'];

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Connect to your database (replace with your database credentials)
  include('includes/connect.php');
  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Get selected games from the form
  $selectedGames = isset($_POST['games']) ? $_POST['games'] : [];

  // Update the database with the selected games
  $sql = "UPDATE studentsignup SET game1 = ?, game2 = ?, game3 = ?, game4 = ?, game5 = ? WHERE roll = ?";
  $stmt = $conn->prepare($sql);

  // Bind parameters
  $stmt->bind_param("ssssss", $selectedGames[0], $selectedGames[1], $selectedGames[2], $selectedGames[3], $selectedGames[4], $user_id);

  // Execute the statement
  $stmt->execute();

  // Close statement and connection
  $stmt->close();
  $conn->close();

  // Redirect to a success page or the dashboard
  header("Location: studentDashboard.php");
  exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gymkhana Management System</title>
<style>
    .gameDropdown {
      margin-bottom: 15px;
    } 
    #gameForm {
      justify-content: space-between;
      margin-top: 100px;
      margin-left: 30%;
      padding: 200px;
    } 
    .error-message {
      color: red;
    }
  </style>
</head>
<body>

<!-- Game Dropdowns -->
<form id="gameForm" onsubmit="return validateAndSubmit()">
  <label for="dropdown1">1st Priority:</label>
  <select class="gameDropdown" onchange="updateDropdowns(this)">
  <option value="" disabled selected>Select Game 1</option>
    <option>CHESS</option>
    <option>CARROM</option>
    <option>BADMINTON</option>
    <option>TENNIS</option>
    <option>WRESTLING</option>
    <option>KHO-KHO</option>
    <option>CRICKET</option>
    <option>VOLLYBALL</option>
    <!-- Add more options as needed -->
  </select>
<br>
  <label for="dropdown2">2nd Priority :</label>
  <select class="gameDropdown" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 2</option>
    <option>CHESS</option>
    <option>CARROM</option>
    <option>BADMINTON</option>
    <option>TENNIS</option>
    <option>WRESTLING</option>
    <option>KHO-KHO</option>
    <option>CRICKET</option>
    <option>VOLLYBALL</option>
    <!-- Add more options as needed -->
  </select>
<br>
  <label for="dropdown3">3rd Priority :</label>
  <select class="gameDropdown" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 3</option>
    <option>CHESS</option>
    <option>CARROM</option>
    <option>BADMINTON</option>
    <option>TENNIS</option>
    <option>WRESTLING</option>
    <option>KHO-KHO</option>
    <option>CRICKET</option>
    <option>VOLLYBALL</option>
    <!-- Add more options as needed -->
  </select>
  <br>
  <label for="dropdown4">4th Priority :</label>
  <select class="gameDropdown" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 4</option>
    <option>CHESS</option>
    <option>CARROM</option>
    <option>BADMINTON</option>
    <option>TENNIS</option>
    <option>WRESTLING</option>
    <option>KHO-KHO</option>
    <option>CRICKET</option>
    <option>VOLLYBALL</option>
    <!-- Add more options as needed -->
  </select>
<Br>
  <label for="dropdown5">5th Priority :</label>
  <select class="gameDropdown" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 5</option>
    <option>CHESS</option>
    <option>CARROM</option>
    <option>BADMINTON</option>
    <option>TENNIS</option>
    <option>WRESTLING</option>
    <option>KHO-KHO</option>
    <option>CRICKET</option>
    <option>VOLLYBALL</option>
    <!-- Add more options as needed -->
  </select>
  <br>
  
  <button type="submit">Register</button>
</form>

<div id="registrationLimitError" class="error-message"></div>

<script>
  function updateDropdowns(selectedDropdown) {
    var selectedOption = selectedDropdown.value;
    var allDropdowns = document.getElementsByClassName("gameDropdown");

    for (var i = 0; i < allDropdowns.length; i++) {
      var currentDropdown = allDropdowns[i];

      if (currentDropdown !== selectedDropdown) {
        for (var j = 0; j < currentDropdown.options.length; j++) {
          if (currentDropdown.options[j].value === selectedOption) {
            currentDropdown.options[j].remove();
          }
        }
      }
    }
  }

  function validateAndSubmit() {
    var selectedGames = document.querySelectorAll('.gameDropdown');
    var selectedGamesCount = 0;

    selectedGames.forEach(function (dropdown) {
      if (dropdown.value !== '') {
        selectedGamesCount++;
      }
    });

    if (selectedGamesCount > 5) {
      document.getElementById('registrationLimitError').innerText = 'You cannot register more than 5 games!';
      return false;
    } else {
      document.getElementById('registrationLimitError').innerText = '';
      return true;
    }
  }
</script>

</body>
</html>
