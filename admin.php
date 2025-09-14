<html>

<head>
  <title>Admin PAGE</title>
  <style type="text/css">
    body {
      background-color: black;
    }
  </style>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <!-- jQuery library -->
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>

  <!-- Popper JS -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

  <!-- Latest compiled JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body bgcolor="black">
  <div class="container">

    <nav class="navbar navbar-expand-sm">
      <!-- Brand/logo -->
      <a class="navbar-brand" href="#">
        <img src="images/logo1.jpg" alt="logo1" style="width:150px;">
      </a>

      <!-- Links -->
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link d" href="index.php">ADMIN</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d" href="reg.php">Registration</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d" href="contact.php">Contact</a>
        </li>
      </ul>
    </nav>

  </div>

  <div class="container">

    <?php

    $conn = mysqli_connect("localhost", "root", "", "iwd");

    $qry1 = "select * from reg1";

    $qry2 = mysqli_query($conn, $qry1);


    if (mysqli_num_rows($qry2) > 0) {
      echo "<table border='1'>";

      echo "<tr>";

      echo "<td>NAME</td>";
      echo "<td>EMAIL</td>";
      echo "<td>PASSWORD</td>";
      echo "</tr>";
      while ($row = mysqli_fetch_array($qry2)) {

        echo "<tr>";

        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['pass'] . "</td>";
        echo "</tr>";

      }
      echo "</table>";
    }

    ?>

  </div>
  <!--Footer-->
  <center>
    <div class="container bg-dark text-white d1 d2">
      <footer>
        <a href="https://www.facebook.com/"> <img src="facebook.png" height="25px" width="25px"> </a>
        <a href="https://www.instagram.com/"> <img src="instagram.png" height="25px" width="25px"> </a>
        <a href="https://twitter.com/"> <img src="twitter.png" height="25px" width="25px"> </a>

        © Copyright 2024, All Rights Reserved<br>
        E-mail:travel123@gmail.com
        &nbsp;&nbsp;

        Contact us:+91 **********</b></p>
      </footer>
    </div>
  </center>


</body>

</html>