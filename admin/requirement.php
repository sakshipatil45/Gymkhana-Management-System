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
         height: 100vh;
         margin: 0;
      }
      .container {
          width: 30%;
          max-width: 600px;
          margin: 0 auto;
          background-color: #fff;
          padding: 20px;
          border-radius: 8px;
          box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
          animation: fadeIn 1s ease-in-out;
      }
      @keyframes fadeIn {
          from { opacity: 0; transform: translateY(-20px); }
          to { opacity: 1; transform: translateY(0); }
      }
      h2 {
          text-align: center;
          color: #333;
      }
      .box {
          padding: 12px;
          width: 100%;
          margin: 15px 0px;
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
          margin-bottom: 8px;
          color: #333;
      }
      .gameDropdown {
      margin-bottom: 15px;
    } 
      input, select, textarea {
          padding: 8px;
          margin-bottom: 16px;
          box-sizing: border-box;
          border: 2px solid rgba(255, 255, 255, 0.2);
          border-radius: 8px;
          transition: border-color 0.3s ease; /* Added transition for better visual effect */
      }
      button {
          margin-top: 10px;
          background-color: #7a60ff;
          background: linear-gradient(to left, #7a60ff, #cd9ffa);
          color: #fff;
          padding: 10px 15px;
          border: none;
          border-radius: 4px;
          cursor: pointer;
          transition: background-color 0.3s ease;
      }
      button:hover {
          background-color: #6347ff; /* Darken the color on hover */
      }
      .add-material {
          margin-top: 10px;
          background-color: #28a745;
          color: #fff;
          padding: 10px 15px;
          border: none;
          border-radius: 4px;
          cursor: pointer;
          transition: background-color 0.3s ease;
      }
      .add-material:hover {
          background-color: #218838; /* Darken the color on hover */
      }
      .remove-material {
          margin-top: 10px;
          background-color: #dc3545;
          color: #fff;
          padding: 10px 15px;
          border: none;
          border-radius: 4px;
          cursor: pointer;
          transition: background-color 0.3s ease;
      }
      .remove-material:hover {
          background-color: #c82333; /* Darken the color on hover */
      }
      @media screen and (max-width: 768px) {
        .container {
            width: 80%;
        }
    }
    </style>
</head>
<body>
  <div class="container">
    <h2>Requirements</h2>
    <form action="requirement.php" method="post">
      <label for="tournamentName">Tournament Name:</label>
  <select class="gameDropdown" name="tournament_name" >
    <option value="">Select Game 1</option>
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
      <div id="materials-container">
        <div class="material-group">
          <label for="material">Material:</label>
          <textarea rows="4" class="box" name="tournament_material[]" required></textarea>

          <label for="quantity">Quantity:</label>
          <input type="text" class="box" name="tournament_quantity[]" required>

          <label for="cost">Cost:</label>
          <input type="text" class="box" name="tournament_cost[]" required>
          
          <button type="button" class="remove-material">Remove</button>
        </div>
      </div>
      
      <button type="button" id="add-material" class="add-material">Add Material</button>
      <button type="submit">Submit</button>
    </form>
  </div>

  <script>
    document.getElementById('add-material').addEventListener('click', function () {
      var container = document.getElementById('materials-container');
      var materialGroup = document.createElement('div');
      materialGroup.className = 'material-group';
      materialGroup.innerHTML = `
        <label for="material">Material:</label>
        <textarea rows="4" class="box" name="tournament_material[]" required></textarea>
        <label for="quantity">Quantity:</label>
        <input type="text" class="box" name="tournament_quantity[]" required>
        <label for="cost">Cost:</label>
        <input type="text" class="box" name="tournament_cost[]" required>
        <button type="button" class="remove-material">Remove</button>
      `;
      container.appendChild(materialGroup);
    });

    document.getElementById('materials-container').addEventListener('click', function (e) {
      if (e.target.classList.contains('remove-material')) {
        e.target.parentElement.remove();
      }
    });
  </script>
</body>
</html>
<?php
// Database connection
include('../includes/connect.php');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tournament_name = $_POST['tournament_name'];
    $tournament_materials = $_POST['tournament_material'];
    $tournament_quantities = $_POST['tournament_quantity'];
    $tournament_costs = $_POST['tournament_cost'];

    $errors = [];

    // Prepare an SQL statement for insertion
    $stmt = $conn->prepare("INSERT INTO tournament_requirement (tournament_name, material, quantity, cost) VALUES (?, ?, ?, ?)");

    foreach ($tournament_materials as $index => $material) {
        $quantity = $tournament_quantities[$index];
        $cost = $tournament_costs[$index];
        
        $stmt->bind_param("ssss", $tournament_name, $material, $quantity, $cost);

        if (!$stmt->execute()) {
            $errors[] = "Error: " . $stmt->error;
        }
    }

    if (empty($errors)) {
        echo '<script>alert("Requirements Added Successfully!");</script>';
        echo '<script>window.location.href = "facultyDashboard.php";</script>';
        exit();
    } else {
        echo "Errors occurred: " . implode(", ", $errors);
    }
}

$conn->close();
?>
