<!DOCTYPE html>
<html>

<head <a href="reg1.php">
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

  <title>Registration</title>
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
            <img src="images/sl1.jpg" alt="Los Angeles" width="1100" height="500">
          </div>
          <div class="carousel-item">
            <img src="images/sl2.jpg" alt="Chicago" width="1100" height="500">
          </div>
          <div class="carousel-item">
            <img src="images/sl3.jpg" alt="">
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


    <section class="vh-100 bg-image"
      style="background-image: url('https://mdbcdn.b-cdn.net/img/Photos/new-templates/search-box/img4.webp');">
      <div class="mask d-flex align-items-center h-100 gradient-custom-3">
        <div class="container h-100">
          <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-12 col-md-9 col-lg-7 col-xl-6">
              <div class="card" style="border-radius: 15px;">
                <div class="card-body p-5">
                  <h2 class="text-uppercase text-center mb-5">Create an account</h2>

                  <form method="POST" action="reg1.php">

                    <div class="form-outline mb-4">
                      <input type="text" id="form3Example1cg" class="form-control form-control-lg" name="t1" />
                      <label class="form-label" for="form3Example1cg">Your Name</label>
                    </div>

                    <div class="form-outline mb-4">
                      <input type="email" id="form3Example3cg" class="form-control form-control-lg" name="t2" />
                      <label class="form-label" for="form3Example3cg">Your Email</label>
                    </div>

                    <div class="form-outline mb-4">
                      <input type="password" id="form3Example4cg" class="form-control form-control-lg" name="t3" />
                      <label class="form-label" for="form3Example4cg">Password</label>
                    </div>





                    <div class="d-flex justify-content-center">
                      <input type="submit" name="s1">
                    </div>




                  </form>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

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