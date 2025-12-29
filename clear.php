<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Gymkhana Management System</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
<link rel="stylesheet" href="css/animate.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" integrity="sha384-WskhaSGFgHYWDcbwN70/dfYBj47jz9qbsMId/iRN3ewGhXQFZCSftd1LZCfmhktB" crossorigin="anonymous">
<link rel="stylesheet" type="text/css" href="style.css"/>
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.1.0/css/all.css" integrity="sha384-lKuwvrZot6UHsBSfcMvOkWwlCMgc0TaWr+30HWe3a4ltaBwTZhyTEggF5tJv8tbt" crossorigin="anonymous">
<!-- Font Google -->
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
<link rel="stylesheet" href="C:\xampp\htdocs\Project\Applight Free Website Template - Free-CSS.com\Applight\style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap");
    
.logoClass{
            max-width: 100%;
            height: auto;
            display: inline-block;
            vertical-align: middle;
            float : left;
            margin-left: 0;
            
        }
        .title {
            display: inline-block;
            margin: 0;
            font-size: 23px;
            vertical-align: middle;
            margin-left: 10px;
            margin-bottom: 10px;

        }
        .spanTitle{
          font-size:13px;
          margin-left: 10px;
          font-weight: lighter;
        }
          .image-container {
            display: flex;
            justify-content: space-between;
            max-width: 100%;
             margin: 100px; 
            flex-wrap: wrap;

        }

            img {
                max-width: 100%;
            height: auto;
        }

        .image-container > div {
            width: 30%; 
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .image-container > div img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease-in-out;
        }

        .image-container > div:hover img {
            transform: scale(1.1);
        }
                      
@media (max-width: 768px) {
    /* Responsive styling for smaller screens */
    .logoClass, .title {
                display: block;
                text-align: center;
                margin: 10px 0;
            }
    .navbar .container {
        text-align: center;
    }
    .image-container > div {
                width: 100%;
            }
    .logoClass {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }
    .title {
        font-size: 18px;
        margin: 10px 0;
    }

    .spanTitle {
        font-size: 12px;
        margin-left: 0;
    }
}

.form1 {
  position: relative;
  z-index: 1;
  background: #FFFFFF;
  max-width: 360px;
  margin: 0 auto 100px;
  padding: 45px;
  text-align: center;
  box-shadow: 0 15px 20px 0 rgba(0, 0, 0, 0.2), 0 5px 5px 0 rgba(0, 0, 0, 0.24);
  margin-top:200px;
}
</style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />
</head>
<body>
    
  <nav class="navbar navbar-expand-lg">
    <div class="container"> 
      <img src="images/college.png" alt="collegeLogo" class="logoClass">
       <h3 id="mainHeading" class="title" style="color: white;">Government Polytechnic Kolhapur<br><span class="spanTitle">(First Autonomous Institute of Government of Maharashtra)</span><br>
      <span class="spanSubtitle" style="color:  #5f0099 !important;">Gymkhana Management System</span></h3>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"> <span class="fas fa-bars"></span> </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"> <a class="nav-link" href="index.html" >Home</a> </li>
          <li class="nav-item"> <a class="nav-link" href="adminlogout.php">Logout</a> </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- End Navbar --> 
  <!-------Banner Start------->
  <section class="banner" data-scroll-index='0' style="margin-bottom: 40px;">
    <div class="banner-overlay">
      <div class="container">
        <div class="row">
          <div class="col-md-8 col-sm-12">
          </div>
        </div>
      </div>
    </div>
  </section>
        <div class="form1">
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <div>
              <h4>Select which record you want to delete</h4>
                <button type="submit" name="delete" value="student">Student</button>
                <button type="submit" name="delete" value="faculty">Faculty</button>
            </div>
        </form>
            </div>
    </body>
    
    <footer class="footer-copy"   style="bottom: 0; position: relative; width: 100%; display:flex;">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <p>2024 &copy; Gymkhana Management System<br ><b style="color: white;">Designed & Developed by Department of Information Technology</b></p>
            </div>
          </div>
        </div>
      </footer>
    </html>
    <?php
include('includes/connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["delete"])) {
        $delete = $_POST["delete"];

        if ($delete == "student") {
            $table = 'studentsignup';
            $table1 = 'finalstudents';

            // SQL statements for deleting all records from the specified tables
            $student_signup = "DELETE FROM $table";
            $final_students = "DELETE FROM $table1";

            // Execute the deletion
            if ($conn->query($student_signup) === TRUE && $conn->query($final_students) === TRUE) {
                echo '<script>alert("All student records deleted successfully");</script>';
            } else {
                echo "Error: " . $conn->error;
            }
        } elseif ($delete == "faculty") {
            $table2 = 'facultysignup';

            // SQL statement for deleting all records from the specified table
            $faculty_signup = "DELETE FROM $table2";

            // Execute the deletion
            if ($conn->query($faculty_signup) === TRUE) {
                echo '<script>alert("All faculty records deleted successfully");</script>';
            } else {
                echo "Error: " . $conn->error;
            }
        }

        // Close the database connection
        $conn->close();
        echo '<script>
            setTimeout(function(){
                window.location.href = "admin_dashboard.html";
            }, 900);
        </script>';
    }
}
?>
