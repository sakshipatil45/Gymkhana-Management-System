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
$sql = "SELECT  srNo,name,email,roll,mobile,branch,year,gender,assigned_id,game1,game2,game3,game4,game5,birthdate,parentsMobile,date  FROM finalstudents";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>SR No.</th><th>NAME</th><th>EMAIL</th><th>ROLLNO</th><th>MOBILE</th><th>BRANCH</th><th>YEAR</th><th>GENDER</th><th>ASSIGNED ID</th><th>GAME1</th><th>GAME2</th><th>GAME3</th><th>GAME4</th><th>GAME5</th><th>BIRTHDATE</th><th>PARENTS MOBILE NO</th><th>DATE</th></tr>";
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["srNo"]. "</td><td>" . $row["name"]. "</td><td>" . $row["email"]. "</td><td>" . $row["roll"]. "</td><td>" . $row["mobile"]. "</td><td>" . $row["branch"]. "</td><td>" . $row["year"]. "</td><td>" . $row["gender"]. "</td><td>" . $row["assigned_id"]. "</td><td>" . $row["game1"]. "</td><td>" . $row["game2"]. "</td><td>" . $row["game3"]. "</td><td>" . $row["game4"]. "</td><td>" . $row["game5"]. "</td><td>" . $row["birthdate"]. "</td><td>" . $row["parentsMobile"]. "</td><td>" . $row["date"]. "</td></tr>";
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
      link.setAttribute('download', 'FinalStudentInfo.html');

      // Show the download button after downloading
      document.querySelector('.download-btn').style.display = 'block';
    }
  </script>

</body>
</html>
