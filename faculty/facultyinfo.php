<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h4 {
            color: #333; /* Set text color */
            text-align: center; /* Center align the text */
            border-bottom: 2px solid #7a60ff; /* Add a border at the bottom with the accent color */
            padding-bottom: 10px; /* Add some padding at the bottom */
        }
        table {
            width: 100%;
            max-width: 1200px;
            border-collapse: collapse;
            margin: auto;
            margin-bottom: 20px;
            white-space: nowrap; /* Prevent text wrapping */
            overflow-x: auto; /* Enable horizontal scrolling */
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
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
        
    @media screen and (max-width: 600px) {
        table {
            white-space: nowrap;
            overflow-x: auto;
        }

        th, td {
            font-size: 14px;
            padding: 8px;
        }
    }
    </style>
    <title>Gymkhana Management System</title>
</head>
<body>
<h4>Faculty SignUp Information</h4>
<?php
include('../includes/connect.php');
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Replace this with your actual SQL query
$sql = "SELECT  srNo,name,email,mobile,gender,departement,game,assigned_id,assigned_password,assigned_games,date  FROM facultysignup";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>SR No.</th><th>NAME</th><th>EMAIL</th><th>MOBILE</th><th>GENDER</th><th>DEPARTEMENT</th><th>GAME</th><th>ASSIGNED_ID</th><th>ASSIGNED_PASSWORD</th><th>ASSIGNED_GAMES</th><th>DATE</th></tr>";
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["srNo"]. "</td><td>" . $row["name"]. "</td><td>" . $row["email"]. "</td><td>" . $row["mobile"]. "</td><td>" . $row["gender"]. "</td><td>" . $row["departement"]. "</td><td>" . $row["gender"]. "</td><td>" . $row["game"]. "</td><td>" . $row["assigned_id"]. "</td><td>" . $row["assigned_password"]. "</td><td>" . $row["assigned_games"]. "</td><td>" . $row["date"]. "</td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>

<div class="download-btn">
        <a href="#" id="download-link" onclick="downloadPage()">Download</a>
    </div>
<script>
    function downloadPage() {
      // Hide the download button before downloading
      document.querySelector('.download-btn').style.display = 'none';

      var pageHtml = document.documentElement.outerHTML;
      var blob = new Blob([pageHtml], { type:'text/html'});
      var link = document.getElementById('download-link');
      link.setAttribute('href', URL.createObjectURL(blob));
      link.setAttribute('download', 'facultySignupInfo.html');

      // Show the download button after downloading
      document.querySelector('.download-btn').style.display = 'block';
    }
  </script>

</body>
</html>
