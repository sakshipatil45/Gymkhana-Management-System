<!-- scheduling_display.php --><?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  // Database connection
  include('../includes/connect.php');

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Fetch requirements data
  $sql = "SELECT * FROM tournament";
  $result = $conn->query($sql);

  $data = array();

  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
  }

  $conn->close(); 
  
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gymkhana Management System</title>
<style>
   <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h3 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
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
    </style>
</head>
<body>
  <div class="container">
    <h3>Schedule Tournament</h3>
    <table>
      <thead>
        <tr>
          <th>Tournament Name</th>
          <th>Date</th>
          <th>Venue</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
      <?php
        if (!empty($data)) {
          foreach ($data as $row) {
            echo "<tr>
                    <td>{$row['tournament_name']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['venue']}</td>
                    <td>{$row['time']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No scheduling available</td></tr>";
        }
      ?>
      </tbody>
    </table>
    <div class="download-btn">
        <a href="#" id="download-link" onclick="downloadPage()">Download</a>
    </div>
</div>

<script>
    function downloadPage() {
      // Hide the download button before downloading
      document.querySelector('.download-btn').style.display = 'none';

      var pageHtml = document.documentElement.outerHTML;
      var blob = new Blob([pageHtml], { type:'text/html'});
      var link = document.getElementById('download-link');
      link.setAttribute('href', URL.createObjectURL(blob));
      link.setAttribute('download', 'schedule.html');

      // Show the download button after downloading
      document.querySelector('.download-btn').style.display = 'block';
    }
  </script>


</body>
</html>
