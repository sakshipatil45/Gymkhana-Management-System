
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gymkhana Management System</title>
</head>
<body>

<h1>Select a Game</h1>

<form action="display.php" method="POST">
  <label for="game">Choose a game:</label>
  <select name="game" id="game">
    <option value="CHESS">Chess</option>
    <option value="CARROM">Carrom</option>
    <option value="BADMINTON">Badminton</option>
    <!-- Add more options as needed -->
  </select>

  <br>

  <button type="submit">Submit</button>
</form>

</body>
</html>
