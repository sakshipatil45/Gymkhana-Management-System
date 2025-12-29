<?php
   session_start();
   if(isset($_SESSION['email'])){
    echo '<script>alert("Logout Successfully!!");</script>';
    echo '<script>window.location.href = "index.html";</script>';
    session_destroy();
    
   }
   else{
       header('location: index.html');
   }
?>l
