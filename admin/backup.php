
<?php
include('../includes/connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Array of tables you want to download
$tables = array("table1", "table2", "table3");

// Loop through tables
foreach ($tables as $table) {
  // Fetch data from table
  $sql = "SELECT * FROM $table";
  $result = $conn->query($sql);

  // Generate CSV file for each table
  $filename = $table . ".csv";
  $file = fopen($filename, "w");

  // Write headers
  $headers = array();
  while ($row = $result->fetch_assoc()) {
    if (empty($headers)) {
      $headers = array_keys($row);
      fputcsv($file, $headers);
    }
    fputcsv($file, $row);
  }

  fclose($file);

  // Download the CSV file
  header("Content-type: application/csv");
  header("Content-Disposition: attachment; filename=$filename");
  readfile($filename);

  // Delete the CSV file after download
  unlink($filename);
}

$conn->close();
?>
