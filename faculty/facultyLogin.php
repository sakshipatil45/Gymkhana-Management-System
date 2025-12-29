<!-- login.php -->
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Database connection parameters
include('../includes/connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$error_message="";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $assignedID = $_POST["assignedID"];
    $password = $_POST["password"];
    
    $query = "SELECT * FROM facultysignup WHERE assigned_id='$assignedID' AND assigned_password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $gameName = $row["assigned_games"];

        // Set session variables
        $_SESSION['assigned_id'] = $assignedID;
        $_SESSION['assigned_games'] = $gameName;
        $_SESSION['assigned_password']=$password;
        echo "assigned_id: " . $_SESSION["assigned_id"];
echo "assigned_games: " . $_SESSION["assigned_games"];

        // Redirect the faculty member to the appropriate game page
        header("Location: facultyDashboard.php");
        exit();
    } else {
        $error_message = "Invalid credentials. Please try again.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Gymkhana Manahement System</title>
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
            float: left;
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

.modal-content {
      background-color: #fefefe;
      margin: 9% auto 15% auto; /* 5% from the top, 15% from the bottom and centered */
      border: 1px solid #888;
      width: 80%; /* Could be more or less, depending on screen size */
      box-shadow: 0 15px 20px 0 rgba(0, 0, 0, 0.2), 0 5px 5px 0 rgba(0, 0, 0, 0.24);

    }
    .error{
        text-align:center;
        margin-top:2%;
    }
        form {
            margin-top:200px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 310px;
            width: 80%;
        }
        input{
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
         .msg {
            font-size: 12px;
            text-align: center;
           }
        .button {
            background: #7a60ff;
	        background: linear-gradient(to left, #7a60ff, #cd9ffa);
             padding: 10px;
            border-radius: 4px;
            cursor: pointer; 
            text-align:center;
            justify-content:center;
            
        }
        
@media (max-width: 768px) {
    /* Responsive styling for smaller screens */
    .navbar .container {
        text-align: center;
    }

   
}
button {
            background: #7a60ff;
            background: linear-gradient(to left, #7a60ff, #cd9ffa);
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #45a049;
        }
        
</style>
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
        <li class="nav-item"> <a class="nav-link" href="facultyLogin.php">Login</a> </li>
        <li class="nav-item"> <a class="nav-link" href="contact.html" >Contact</a> </li>
        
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

    <p class="error"><?php echo $error_message; ?> </p>

    <form action="<?php $_PHP_SELF; ?>" method="post" class="modal-content">
    <div class="form-container">
    <h3>Login</h3>
        <hr>
        <label for="userid">User ID:</label>
        <input type="text" id="userid" name="assignedID" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <p class="msg"><a class="anchor" href="facultyforgot_pass.php">Forgot your password?</a></p>

        <input type="submit" value="Login" class="button">
    </div>
    </form>
           
<footer class="footer-copy" style="bottom: 0; position: fixed; width: 100%;">
    <div class="container-fluid">
      <div class="row">
      <div class="col-md-12">
        <p>2024 &copy; Gymkhana Management System<br ><b style="color: white; font-weight:">Designed & Developed by Department of Information Technology</b></p>
      </div>
      </div>
    </div>
  </footer>
  <script>
  window.addEventListener('scroll', function () {
    var header = document.querySelector('h3');
    var heading = document.getElementById('mainHeading');
    var scrollPosition = window.scrollY;
  
    // You can adjust the scroll threshold and colors as needed
    if (scrollPosition > 50) {
        heading.style.color = '	grey'; // White
    } else {
        heading.style.color = 'white'; // White
    }
  });
  </script>
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> 
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js" integrity="sha384-smHYKdLADwkXOn1EmN1qk/HfnUcbVRZyYmZ4qpPea6sjB/pTJ0euyQp0Mk8ck+5T" crossorigin="anonymous"></script> 
  <script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script> 
  <!-- scrollIt js --> 
  <script src="js/scrollIt.min.js"></script> 
  <script src="js/wow.min.js"></script> 
  <script>
      wow = new WOW();
      wow.init();
  $(document).ready(function(e) {
  
      $('#video-icon').on('click',function(e){
      e.preventDefault();
      $('.video-popup').css('display','flex');
      $('.iframe-src').slideDown();
      });
      $('.video-popup').on('click',function(e){
      var $target = e.target.nodeName;
      var video_src = $(this).find('iframe').attr('src');
      if($target != 'IFRAME'){
      $('.video-popup').fadeOut();
      $('.iframe-src').slideUp();
      $('.video-popup iframe').attr('src'," ");
      $('.video-popup iframe').attr('src',video_src);
      }
      });
  
      $('.slider').bxSlider({
      pager: false
      });
  });
      
  $(window).on("scroll",function () {
  
      var bodyScroll = $(window).scrollTop(),
      navbar = $(".navbar");
      
      if(bodyScroll > 50){
      $('.navbar-logo img').attr('src','images/logo-black.png');
      navbar.addClass("nav-scroll");
  
  }else{
      $('.navbar-logo img').attr('src','images/logo.png');
      navbar.removeClass("nav-scroll");
  }
  
  });
  $(window).on("load",function (){
      var bodyScroll = $(window).scrollTop(),
      navbar = $(".navbar");
      
      if(bodyScroll > 50){
      $('.navbar-logo img').attr('src','images/logo-black.png');
      navbar.addClass("nav-scroll");
      }else{
      $('.navbar-logo img').attr('src','images/logo-white.png');
      navbar.removeClass("nav-scroll");
      }
  
      $.scrollIt({
      
      easing: 'swing',      // the easing function for animation
      scrollTime: 900,       // how long (in ms) the animation takes
      activeClass: 'active', // class given to the active nav element
      onPageChange: null,    // function(pageIndex) that is called when page is changed
      topOffset: -63
      });
  });
  
  </script>
</body>
</html>
