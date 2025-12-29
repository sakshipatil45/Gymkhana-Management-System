<!--admin_login.php -->

<?php
session_start();

// Database connection details
include('../includes/connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["pass"];

    // Validate the credentials
    $query = "SELECT * FROM adminlogin WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Valid admin credentials
        $adminData = $result->fetch_assoc();

        // Store admin data in session (you can store specific details you need)
        $_SESSION["email"] = $adminData["email"];
        $_SESSION["password"] = $adminData["pass"];

        // Redirect to admin dashboard or perform other actions
        header("Location: admin_dashboard.html");
        exit();
    } else {
        $errorMessage = "Invalid credentials. Please try again.";
    }

    $stmt->close();
    $conn->close();
}
?>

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

          header .anchor img{
            width: 134px;
            margin-top: 4px;
          }
          .login-page {
            background:transparent;
            width: 360px;
            padding: 8% 0 0;
            margin: auto;
          }
          .login-page img {
            width: 200px;
            height: 100px;
            margin: 0 auto;
            margin-bottom: 20px;
          }
          .login-page .form .login{
            margin-top: -31px;
            margin-bottom: 26px;
          }
          .form {
            position: relative;
            z-index: 1;
            background: #FFFFFF;
            max-width: 350px;
            margin: 0 auto 100px;
            padding: 45px;
            text-align: center;
            box-shadow: 0 15px 20px 0 rgba(0, 0, 0, 0.2), 0 5px 5px 0 rgba(0, 0, 0, 0.24);
          }
         .form input {
            font-family: "Roboto", sans-serif;
            outline: 0;
            background: #f2f2f2;
            width: 100%;
            border: 0;
            margin: 0 0 15px;
            padding: 15px;
            box-sizing: border-box;
            font-size: 14px;
          }
          .form .msg {
            font-size: 12px;
            text-align: center;
           }
          .form .loginBtn {
            font-family: "Roboto", sans-serif;
            text-transform: uppercase;
            outline: 0;
            background: #7a60ff;
	          background: linear-gradient(to left, #7a60ff, #cd9ffa);
            width: 100%;
            border: 0;
            padding: 15px;
            color: #FFFFFF;
            font-size: 14px;
            -webkit-transition: all 0.3 ease;
            transition: all 0.3 ease;
            cursor: pointer;
          }
          .login-header .heading2{
            decoration:none;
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
<title> Gymkhana Management System </title>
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
        <li class="nav-item"> <a class="nav-link" href="admin_login.php">Login</a> </li>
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


<div class="login-page">
	<div style="margin: 0px auto; display: flex;">
    </div>
      <div class="form">
        <div class="login">
          <div class="login-header">
            <h3 class="heading2">LOGIN</h3>
            <p>Please enter your credentials to login.</p>
          </div>
        </div>

        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST" class="login-form">
          <input type="email" placeholder="email" name="email" required />
          <input type="password" placeholder="password" name="pass" required />
		      
          <p class="msg"><a class="anchor" href="adminforgot_pass.php">Forgot your password?</a></p>

          <button class="loginBtn">login</button>
        </form>
        <?php
          if(isset($errorMessage)){
            echo '<p style="color:red;">'.$errorMessage.'</p>';
          }
        ?>
      </div>
    </div>

    <footer class="footer-copy"   style="bottom: 0; position: relative; width: 100%; display:flex;">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <p>2024 &copy; Gymkhana Management System<br ><b style="color: white;">Designed & Developed by Department of Information Technology</b></p>
      </div>
    </div>
  </div>
</footer>
    
    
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
  <script>
    window.addEventListener('scroll', function () {
    var header = document.querySelector('h3');
    var heading = document.getElementById('mainHeading');
    var scrollPosition = window.scrollY;
  
    if (scrollPosition > 50) {
        heading.style.color = '	grey'; // White
    } else {
        heading.style.color = 'white'; // White
    }
  });
  </script>
</body>
</html>
