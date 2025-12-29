<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming you have a database connection, replace the placeholders with your actual database credentials
    include('../includes/connect.php');

    // Check the connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Assuming you have a session variable named 'user_id' for the logged-in user
    $user_id = $_SESSION['roll'];

    // Check if the user is already registered
    $gamesRegisteredQuery = "SELECT * FROM studentsignup WHERE roll = '$user_id'";
    $gamesRegisteredResult = $conn->query($gamesRegisteredQuery);

    if ($gamesRegisteredResult->num_rows > 0) {
        // User is already registered, fetch their current game registrations
        $row = $gamesRegisteredResult->fetch_assoc();
        $userGames = array_filter([$row['game1'], $row['game2'], $row['game3'], $row['game4'], $row['game5']]);
        
        if (!empty($userGames)) {
            // User has already registered games, display an error message
            echo '<script>alert("You are already registered for games");</script>';
        } else {
            // Retrieve selected games from the form
            $game1 = $_POST['game1'] ?? null;
            $game2 = $_POST['game2'] ?? null;
            $game3 = $_POST['game3'] ?? null;
            $game4 = $_POST['game4'] ?? null;
            $game5 = $_POST['game5'] ?? null;
            $dob = $_POST['dob'] ?? null;
            $parentsMobile = $_POST['parentsMobile'] ?? null;

            // Update the database with the selected games, date of birth, and parents mobile
            $sql = "UPDATE studentsignup SET game1 = '$game1', game2 = '$game2', game3 = '$game3', game4 = '$game4', game5 = '$game5', birthdate = '$dob', parentsMobile = '$parentsMobile', date = current_timestamp() WHERE roll = '$user_id'";

            // Perform the query
            if ($conn->query($sql) === TRUE) {
                echo '<script>alert("Games registered successfully!");</script>';
            } else {
                // Print the error message
                echo "Error updating record: " . $conn->error;
            }
        }
    } else {
        // User is not found, display an appropriate error message
        echo "Error: User not found!";
    }

    // Close the database connection
    $conn->close();

    // Redirect after displaying the messages with a delay of 2 seconds
    echo '<script>
            setTimeout(function(){
                window.location.href = "gameRegistration_display.php";
            }, 2000);
          </script>';
}
?>

<!DOCTYPE html>
<html lang="en">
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
        display:flex;
    }
    .image-container > div {
            width: 100%; 
            display:flex;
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
  
  
.gameDropdown {
      margin-bottom: 15px;
    } 
    #gameForm {
      justify-content: space-between;
      margin-top: 0px;
      margin-left: 30%;
      padding: 100px;
    } 
    .register{
      width: 100px;
      margin:5px;
      border-radius:5px solid;
	    border: 2px solid #8e1efc;
    	border-radius: 7px;
	    display: inline-block;
	    font-size: 18px;
    }
    .register:hover{
	  color:#ffffff;
	    text-decoration:none;
      cursor: pointer;
      background: #7a60ff;
     	background-color:  linear-gradient(to left, #7a60ff, #cd9ffa);
    }
    @media (min-width: 768px) {
  #gameForm {
    margin-left: auto;
    margin-right: auto;
    margin-top:auto;
    max-width: 500px; /* Adjust max-width as needed */
  }
}
@media (max-width: 768px) {
    /* Responsive styling for smaller screens */
    .navbar .container {
        text-align: center;
    }
}
.data{
  border:2px solid black;
}

</style>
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
        <li class="nav-item"> <a class="nav-link" href="student_logout.php">Logout</a> </li>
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
            background: linear-gradient(to left, #7a60ff, #cd9ffa);"></div>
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
            <!-- end -->

            <!-- duplicate this li tag if you want to add or remove  navlink with submenu -->
            <!-- start -->
            <li class="item">
              <div href="#" class="nav_link submenu_item">
                <span class="navlink_icon">
                  <i class="bx bx-grid-alt"></i>
                </span>
                <span class="navlink"><a class="nav-link" href="gameRegistration.php">Game Registration</a></span>
                <i class="bx bx-chevron-right arrow-left"></i>
              </div>
            </li>
          
          </ul>
      </nav>


<!-- Game Dropdowns -->
<form id="gameForm" action="<?php $_PHP_SELF; ?>" method="post">
  <label for="dropdown1">1st Priority:</label>
  <select class="gameDropdown" name="game1" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 1</option>
    <option>KABADDI</option>
    <option>KHO-KHO</option>
    <option>VOLLEYBALL</option>
    <option>BASKETBALL</option>
    <option>HOCKEY</option>
    <option>FOOTBALL</option>
    <option>BADMINTON</option>
    <option>TABLE TENNIS</option>
    <option>CRICKET</option>
    <option>CARROM</option>
    <option>4x100m RELAY</option>
    <option>CHESS</option>
    <option>WRESTLING</option>
  
    <!-- Add more options as needed -->
  </select>
  <br>
  <label for="dropdown2">2nd Priority:</label>
  <select class="gameDropdown" name="game2" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 2</option>
    <option>KABADDI</option>
    <option>KHO-KHO</option>
    <option>VOLLEYBALL</option>
    <option>BASKETBALL</option>
    <option>HOCKEY</option>
    <option>FOOTBALL</option>
    <option>BADMINTON</option>
    <option>TABLE TENNIS</option>
    <option>CRICKET</option>
    <option>CARROM</option>
    <option>4x100m RELAY</option>
    <option>CHESS</option>
    <option>WRESTLING</option>
  </select>
  <br>
  <label for="dropdown3">3rd Priority:</label>
  <select class="gameDropdown" name="game3" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 3</option>
    <option>KABADDI</option>
    <option>KHO-KHO</option>
    <option>VOLLEYBALL</option>
    <option>BASKETBALL</option>
    <option>HOCKEY</option>
    <option>FOOTBALL</option>
    <option>BADMINTON</option>
    <option>TABLE TENNIS</option>
    <option>CRICKET</option>
    <option>CARROM</option>
    <option>4x100m RELAY</option>
    <option>CHESS</option>
    <option>WRESTLING</option>
  </select>
  <br>
  <label for="dropdown4">4th Priority:</label>
  <select class="gameDropdown" name="game4" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 4</option>
    <option>KABADDI</option>
    <option>KHO-KHO</option>
    <option>VOLLEYBALL</option>
    <option>BASKETBALL</option>
    <option>HOCKEY</option>
    <option>FOOTBALL</option>
    <option>BADMINTON</option>
    <option>TABLE TENNIS</option>
    <option>CRICKET</option>
    <option>CARROM</option>
    <option>4x100m RELAY</option>
    <option>CHESS</option>
    <option>WRESTLING</option>
    <!-- Add more options as needed -->
  </select>
  <br>
  <label for="dropdown5">5th Priority:</label>
  <select class="gameDropdown" name="game5" onchange="updateDropdowns(this)">
    <option value="" disabled selected>Select Game 5</option>
    <option>KABADDI</option>
    <option>KHO-KHO</option>
    <option>VOLLEYBALL</option>
    <option>BASKETBALL</option>
    <option>HOCKEY</option>
    <option>FOOTBALL</option>
    <option>BADMINTON</option>
    <option>TABLE TENNIS</option>
    <option>CRICKET</option>
    <option>CARROM</option>
    <option>4x100m RELAY</option>
    <option>CHESS</option>
    <option>WRESTLING</option>
  </select>
  <br>
  <label for="dob">Date of Birth:</label><br>
  <input class="data" type="date" name="dob" required>
  <br>
  
  <label for="parentsMobile">Parents' Mobile Number:</label>
  <input class="data" type="tel" name="parentsMobile" placeholder="Enter mobile number" pattern="[0-9]{10}" required>
  <br>
  <button type="submit" class="register">Register</button>
</form>


<footer class="footer-copy"   style="bottom: 0; position: fixed; width: 100%; display:flex;">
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
  function updateDropdowns(selectedDropdown) {
    // Get the selected option value
    var selectedOption = selectedDropdown.value;

    // Remove the selected option from other dropdowns
    var allDropdowns = document.getElementsByClassName("gameDropdown");

    for (var i = 0; i < allDropdowns.length; i++) {
      var currentDropdown = allDropdowns[i];

      // Remove the selected option from other dropdowns
      if (currentDropdown !== selectedDropdown) {
        for (var j = 0; j < currentDropdown.options.length; j++) {
          if (currentDropdown.options[j].value === selectedOption) {
            currentDropdown.options[j].remove();
          }
        }
      }
    }
  }
</script>

</body>
</html>
