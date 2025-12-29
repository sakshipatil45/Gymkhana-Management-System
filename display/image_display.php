<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gymkhana Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
</head>
<body>
   <?php
      $imagesDir = "upload/";
      $images = glob($imagesDir . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);

      foreach ($images as $image) {
        echo '<a href="' . $image . '" data-lightbox="gymkhana-images" data-title="Submitted Image"><img src="' . $image . '" alt="Submitted Image" style="max-width: 300px; margin: 10px;"></a>';
      }
   ?>
</body>
</html>
