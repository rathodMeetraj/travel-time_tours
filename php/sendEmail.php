<?php

  $conn = mysqli_connect("localhost", "root", "", "iwd");
  $qry1 = "insert into Booking(Name,Email,Country,package) values('$name','$email','$country','$packages')";
    $qry2 = mysqli_query($conn,$qry1);

    if ($qry1) 
      { 
        echo"<script>alert('Booking Confirm'); window.location='confetch.php'</script>";
      
      }
    else{
         echo"<scrit>alert('Booking Not done'); window.location='confetch.php'</script>";
        }
    ?>