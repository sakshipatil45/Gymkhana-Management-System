<?php 
  
   // Database connection details
   include('../includes/connect.php');
  
      // Check connection
      if (!$conn) {
          die("Connection failed: " . mysqli_connect_error());
      }


  // Function to sanitize input
  function sanitizeInput($input) {
      global $conn;
      return mysqli_real_escape_string($conn, trim($input));
  }
  
  // Function to validate form data
  function validateForm($name,$email,$roll,$mobile,$gender,$pass,$confirm_pass) {
      $errors = [];
      if (empty($name)) {
        $errors[] = "Name is required.";
    }
      if (empty($email)) {
        $errors[] = "Email is required.";
    }

    // Validate username
    if (empty($roll)) {
      $errors[] = "Roll number is required.";
  }
  // Validate mobile
  if (empty($mobile)) {
    $errors[] = "Mobile number is required.";
}
      // Validate password
      if (empty($pass)) {
          $errors[] = "Password is required.";
      }
      // Validate username
      if (empty($confirm_pass)) {
        $errors[] = "Confirm password is required.";
    }
      return $errors;
  }
  
  // Function to check if user exists in the database
  function userExists($roll, $conn) {
      $username = sanitizeInput($roll);
      $query = "SELECT * FROM `studentSignup` WHERE roll='$roll'";
      $result = mysqli_query($conn, $query);
      return (mysqli_num_rows($result) > 0);
  }  
  // Process form submission
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Get form data
      $name=$_POST["name"];
      $email=$_POST["email"];
      $roll=$_POST["roll"];
      $mobile=$_POST["mobile"];
      $branch=$_POST["dropdown"];
      $year=$_POST["dropdown1"];
      $gender=$_POST["gender"];
      $pass=($_POST["pass"]);
      $confirm_pass= ($_POST["psw-confirm"]);

      // Validate input (add more validation as needed)
      if ($pass !== $confirm_pass) {
          echo '<script>alert("Password and Confirm password do not match");</script>';
          
      }
  
      // Validate form data
      $errors = validateForm($name,$email,$roll,$mobile,$gender,$pass,$confirm_pass);
  
      if (empty($errors)) {
          // Check if user exists
          if (userExists($roll, $conn)) {
              echo '<script>alert("User already exists!");</script>';
              // Add your code for displaying a pop-up message
          } else {
              
            $name = sanitizeInput($name);
            $email = sanitizeInput($email);
            $roll = sanitizeInput($roll);
            $mobile = sanitizeInput($mobile);
            $branch = sanitizeInput($branch);
            $gender = sanitizeInput($gender);
            $year = sanitizeInput($year);
            $pass = sanitizeInput($pass);
            $confirm_pass = sanitizeInput($confirm_pass);
  
              $insertQuery="INSERT INTO `studentSignup` (`name`,`email`, `roll`,`mobile`, `branch`, `year`,`gender`,`pass`,`conPass`) VALUES ('$name','$email','$roll','$mobile','$branch','$year','$gender','$pass',' $confirm_pass')";
              $result = mysqli_query($conn, $insertQuery);
  
              if ($result) {
                echo '<script>alert("User successfully registered!");</script>'; 
                echo '<script>window.location.href = "userLogin.php";</script>';            
                   // Add your code for successful registration
                  // $user_data = "$name|$email|$roll|$mobile|$branch|$year|$gender|$pass|$confirm_pass\n";
                  // file_put_contents('users.txt', $user_data, FILE_APPEND);
                  //echo '<script>alert("Logout Successfully!!");</script>';
                  //echo '<script>window.location.href = "userLogin.php";</script>';
                  // header("Location: userLogin.php");
          exit();
              } else {
                  echo "Error: " . mysqli_error($conn);
                    echo '<script>alert("please sign in again")</script>';
                }
          }
      } else {
          // Display validation errors
          foreach ($errors as $error) {
              echo $error . '<br>';
          }
      }
  }
  // Close the database connection
  mysqli_close($conn);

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
      margin: 5% auto 15% auto; /* 5% from the top, 15% from the bottom and centered */
      border: 1px solid #888;
      width: 90%; /* Could be more or less, depending on screen size */
      box-shadow: 0 15px 20px 0 rgba(0, 0, 0, 0.2), 0 5px 5px 0 rgba(0, 0, 0, 0.24);

    }
    form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="radio"] {
            margin-right: 4px;
            width: 18px;
            height: 18px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            border: 2px solid #4caf50;
            border-radius: 50%;
            outline: none;
            cursor: pointer;
        }

        input[type="radio"]:checked {
            background-color: #4caf50;
        }

        .inline-group {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
        }

        .inline-group div {
            flex: 1 1 calc(50% - 8px);
        }

        .gender-group {
            display: flex;
            align-items: center;
            margin-bottom: 16px; /* Adjust the margin as needed */
        }

        .gender-group label {
            margin-right: 8px; /* Adjust the margin as needed */
        }

        .gender-group div {
            display: flex;
            align-items: center;
        }

        .gender-group input[type="radio"] {
            margin-right: 4px;
        }

        .gender-group input[type="radio"]:last-child {
            margin-right: 0;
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

        @media (max-width: 600px) {
            .inline-group div {
                /* flex: 1 1 100%; */
                width:300px;
            }
            .gender-group {
                margin-bottom: 0; /* Reset margin for smaller screens */
            }
        }

    </style>
    <title>Signup Form</title>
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
        <li class="nav-item"> <a class="nav-link" href="userSignup.php">Sign Up</a> </li>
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

    <form action="<?php $_PHP_SELF; ?>" method="post" class="modal-content" onsubmit="return validateForm()">
    <div class="form-container">
    <h3>Sign Up</h3>
        <hr>
    <div class="inline-group">
            <div>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
        </div>

        <div class="inline-group">
            <div>
                <label for="roll">Roll No:</label>
                <input type="tel" id="roll" name="roll" required>
            </div>
            <div>
                <label for="mobile">Mobile:</label>
                <input type="tel" id="mobile" name="mobile" required>
            </div>
            <div class="gender-group">
                <label>Gender:</label>
                <div>
                    <input type="radio" id="male" name="gender" value="male" required>
                    <label for="male">Male</label>
                    <input type="radio" id="female" name="gender" value="female" required>
                    <label for="female">Female</label>
                </div>
            </div>
        </div>

        <div class="inline-group">
            <div>
                <label for="year">Select Year:</label>
                <select id="year" name="dropdown1" required>
                <option value="FY">FY</option>
                    <option value="SY">SY</option>
                    <option value="TY">TY</option>
                    
                </select>
            </div>
            <div>
                <label for="department">Department:</label>
                <select id="department" name="dropdown" required>
                    <option value="IT">IT</option>
                    <option value="ENTC">ENTC</option>
                    <option value="EE">EE</option>
                    <option value="ME">ME</option>
                    <option value="CIVIL">CIVIL</option>
                    <option value="META">META</option>
                    
                </select>
            </div>
            
        </div>
        <div class="inline-group">
            <div>
                <label for="password">Password:</label>
                <input type="password" id="password" name="pass" required>
            </div>
            <div>
                <label for="Confirm Password">Confirm Password:</label>
                <input type="password" id="password" name="psw-confirm" required>
            </div>
        </div>

        <button type="submit" name="signup" style="margin-bottom: 10px;">Sign Up</button>
        <div class="container login">
            <p>Already have an account? <a href="userLogin.php">Login</a>.</p>
            </div>
    </div>
    </form>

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
        function validateForm() {
            var name = document.getElementById("name").value;
            var mobile = document.getElementById("mobile").value;
            var email = document.getElementById("email").value;
            var rollno = document.getElementById("roll").value;

            

            // Check if the roll number contains exactly 6 digits
            if (!/^\d{6}$/.test(rollno)) {
              alert("Roll number must contain exactly 6 digits.");
             return false;
            }
    // Validate Full Name Structure (assuming First Middle Last format)
    var nameParts = name.split(" ");
    if (nameParts.length !== 3) {
        alert("Invalid full name. Please enter First Middle Last.");
        return false;
    }

    var [firstName, middleName, lastName] = nameParts;

    // Perform additional validation if needed for each name part
    var nameRegex = /^[a-zA-Z]+$/;
    if (!nameRegex.test(firstName) || !nameRegex.test(middleName) || !nameRegex.test(lastName)) {
      alert("Invalid full name. Please enter First Middle Last.");
        return false;
    }

            // Email Validation
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert("Invalid email address");
                return false;
            }

            // Mobile Number Validation (assuming 10 digits)
            var mobileRegex = /^[0-9]{10}$/;
            if (!mobileRegex.test(mobile)) {
                alert("Invalid mobile number");
                return false;
            }


            return true;
        }
    </script>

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
