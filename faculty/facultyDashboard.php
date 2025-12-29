<?php
session_start();

// Database connection parameters
include('../includes/connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the faculty is logged in
if (!isset($_SESSION["assigned_id"]) || !isset($_SESSION["assigned_games"])) {
    // Redirect to the login page if not logged in
    header("Location: login.html");
    exit();
}

// Get the faculty ID from the session
$assignedID = $_SESSION["assigned_id"];

// Fetch assigned information from facultysignup
$assignedInfoQuery = "SELECT assigned_games FROM facultysignup WHERE assigned_id = '$assignedID'";
$assignedInfoResult = $conn->query($assignedInfoQuery);
$msg="";
if ($assignedInfoResult->num_rows > 0) {
    $row = $assignedInfoResult->fetch_assoc();
    $assignedGames = $row["assigned_games"];

} else {
    echo "<p>Assigned information not found for the faculty.</p>";
}
$gameName = $_SESSION["assigned_games"];

$conn->close();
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

.sidebar {
    float: left;
    width: 19%;
    height: auto;
    margin-left: 15px;
    margin: 6px 0px;
    padding-left: 10px;
    height: 100vh;
    box-shadow: rgb(0 0 0 / 15%) 0px 5px 15px 0px;
}
.sidebar.close {
  padding: 60px 0;
  width: 80px;
}
.sidebar::-webkit-scrollbar {
  display: none;
}
.menu_content {
  position: relative;
}
.menu_title {
  margin: 15px 0;
  padding: 0 20px;
  font-size: 18px;

}
.sidebar.close .menu_title {
  padding: 6px 30px;
}
.menu_title::before {
  color: var(--grey-color);
  white-space: nowrap;
}
.menu_dahsboard::before {
  content: "Main Menu";
}

.sidebar.close .menu_title::before {
  content: "";
  position: absolute;
  height: 2px;
  width: 18px;
  border-radius: 12px;
  background: var(--grey-color-light);
}
.menu_items {
  padding: 0;
  list-style: none;

}
.navlink_icon {
  position: relative;
 margin-left: 10px;
}
.navlink_icon::before {
  content: "";
  position: absolute;
  height: 100%;
  width: calc(100% + 100px);
  left: -20px;
}

.sidebar .nav_link {
  display: flex;
  align-items: center;
  width: 100%;
  padding: 4px 15px;
  border-radius: 8px;
  text-decoration: none;
  color: var(--grey-color);
  white-space: nowrap;
  border-bottom: 1px solid  #cd9ffa; 

}
.sidebar.close .navlink {
  display: none;
}
.nav-link:hover {
  color: var(--white-color);
  font-size:15px;
  background: var(--blue-color);
}
.sidebar.hoverable .collapse_sidebar {
  display: none;
}
.welcome{
  text-align: center; /* Center the text */
}

/* Responsive styles */
@media (min-width: 768px) {
  .welcome{
    text-align: left; /* Reset text-align for larger screens if needed */
    margin-left: 30%;
  }}
@media (max-width: 768px) {
    .sidebar {
      width: 48%;
      /* padding-top: 50px; */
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
        <li class="nav-item"> <a class="nav-link" href="facultylogout.php">Logout</a> </li>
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
    <!-- <a href="logout.php">Logout</a> -->
      <nav class="sidebar">
        <div class="menu_content">
          <ul class="menu_items">
            <div class="menu_title menu_dahsboard" style="background: #7a60ff;
            background: linear-gradient(to left, #7a60ff, #cd9ffa); color:white;">
          </div>
            <!-- start -->
            <li class="item">
              <div href="#" class="nav_link submenu_item">
                <span class="navlink_icon">
                  <i class="bx bx-home-alt"></i>
                </span>
                <span class="navlink"><a class="nav-link" href="index.html">Home</a></span>
                <i class="bx bx-chevron-right arrow-left"></i>
              </div>
            </li>
            
            <li class="item">
              <div href="#" class="nav_link submenu_item">
                <span class="navlink"><a class="nav-link" href="finalStudents.php">Final Students</a></span>
                <i class="bx bx-chevron-right arrow-left"></i>
              </div>
            </li>
            <li class="item">
              <div href="#" class="nav_link submenu_item">
                <span class="navlink"><a class="nav-link" href="displayFacultyInfo.php">Faculty Information</a></span>
                <i class="bx bx-chevron-right arrow-left"></i>
              </div>
            </li>
            <li class="item">
              <div href="#" class="nav_link submenu_item">
                <span class="navlink"><a class="nav-link" href="scheduling_display.php">Tournament Schedule</a></span>
                <i class="bx bx-chevron-right arrow-left"></i>
              </div>
            </li>
            <li class="item">
              <div href="#" class="nav_link submenu_item">
                <span class="navlink"><a class="nav-link" href="requirement.php">Tournament Requirement</a></span>
                <i class="bx bx-chevron-right arrow-left"></i>
              </div>
            </li>
            <li class="item">
              <div href="#" class="nav_link submenu_item">
                <span class="navlink"><a class="nav-link" href="image.php">Upload Images</a></span>
                <i class="bx bx-chevron-right arrow-left"></i>
              </div>
            </li>
            <li class="item">
              <div href="#" class="nav_link submenu_item">
                <span class="navlink"><a class="nav-link" href="achievement.php">Tournament Result</a></span>
                <i class="bx bx-chevron-right arrow-left"></i>
              </div>
            </li>
            <li class="item">
            <div href="#" class="nav_link submenu_item">
              <span class="navlink"><a class="nav-link" href="facultychange_password.php">Change Passwod</a></span>
              <i class="bx bx-chevron-right arrow-left"></i>
          </div>
          </li>
        <!-- Add more links as needed -->
    </ul>
            <!-- end -->
          </ul>
      </nav>
      <div>
      <h6 class="welcome" style="margin-top: 60px; margin-left:25%;">Welcome, <?php echo "You are assigned to the game: $gameName"; ?>!</h6>
<p class="welcome" style="margin-left:25%;">You are logged in.</p>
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

<script>

const sidebar = document.querySelector(".sidebar");
const sidebarClose = document.querySelector("#sidebar-close");
const menu = document.querySelector(".menu_items");

sidebarClose.addEventListener("click", () => sidebar.classList.toggle("close"));
</script>
  </body>
</html>
