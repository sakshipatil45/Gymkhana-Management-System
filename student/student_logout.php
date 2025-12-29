<?php
   session_start();
   if(isset($_SESSION['roll'])){
    echo '<script>alert("Logout Successfully!!");</script>';
    echo '<script>window.location.href = "index.html";</script>';
    session_destroy();
   }
   else{
       header('location: index.html');
   }
?>
