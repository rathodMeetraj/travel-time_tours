<!DOCTYPE html>
<html>

<head>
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

  <title></title>
</head>

<body>

  <div class="container">

    <nav class="navbar navbar-expand-sm">
      <!-- Brand/logo -->
      <a class="navbar-brand" href="#">
        <img src="images/logo1.jpg" alt="logo1" style="width:150px;">
      </a>

      <!-- Links -->
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link d" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d" href="reg.php">Registration</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d" href="contact.php">Booking</a>
        </li>
        <li class="nav-item">
          <a class="nav-link d" href="packages and services.php">Packages and services</a>
        </li>
      </ul>
    </nav>

  </div>



  <div class="container-fluid bg-dark">

    <div class="container">


      <div id="demo" class="carousel slide" data-ride="carousel">

        <!-- Indicators -->
        <ul class="carousel-indicators">
          <li data-target="#demo" data-slide-to="0" class="active"></li>
          <li data-target="#demo" data-slide-to="1"></li>
          <li data-target="#demo" data-slide-to="2"></li>
        </ul>

        <!-- The slideshow -->
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="images/im2.jpg" alt="Los Angeles" width="1100" height="500">
          </div>
          <div class="carousel-item">
            <img src="images/im3.jpg" alt="Chicago" width="1100" height="500">
          </div>
          <div class="carousel-item">
            <img src="images/im1.jpg" alt="New York" width="1100" height="500">
          </div>
        </div>

        <!-- Left and right controls -->
        <a class="carousel-control-prev" href="#demo" data-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" href="#demo" data-slide="next">
          <span class="carousel-control-next-icon"></span>
        </a>
      </div>
    </div>

  </div>

  <div class="container">


    <div class="row align-items-center d1">

      <div class="col-sm-3"><img src="images/tl1.jpg" height="250" width="250">
        <h5 class="d1">Thailand</h5><button type="button" class="btn btn-primary">View Full set</button>
      </div>
      <div class="col-sm-3"><img src="images/sing.jpg" height="250" width="250">
        <h5 class="d1">Singapore</h5><button type="button" class="btn btn-primary">View Full set</button>
      </div>
      <div class="col-sm-3"><img src="images/dubai.jpg" height="250" width="250">
        <h5 class="d1">Dubai</h5><button type="button" class="btn btn-primary">View Full set</button>
      </div>
      <div class="col-sm-3"><img src="images/haw.jpg" height="250" width="250">
        <h5 class="d1">Hawaii</h5><button type="button" class="btn btn-primary">View Full set</button>
      </div>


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