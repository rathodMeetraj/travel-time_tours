x
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,700' rel='stylesheet' type='text/css'>

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="style.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

	<!-- jQuery library -->
	<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>

	<!-- Popper JS -->
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

	<!-- Latest compiled JavaScript -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

	<title>Contact</title>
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
					<a class="nav-link d" href="contact.php">Contact</a>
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
						<img src="images/br.jpg" alt="Los Angeles" width="1100" height="500">
					</div>
					<div class="carousel-item">
						<img src="images/nepal.jpg" alt="Chicago" width="1100" height="500">
					</div>
					<div class="carousel-item">
						<img src="images/nz.jpg" alt="New York" width="1100" height="500">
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


		<div class="row justify-content-center">
			<div class="col-md-12">
				<div class="wrapper">
					<div class="row no-gutters mb-5">
						<div class="col-md-7">
							<div class="contact-wrap w-100 p-md-5 p-4">
								<h3 class="mb-4">Booking</h3>
								<div id="form-message-warning" class="mb-4"></div>
								<div id="form-message-success" class="mb-4">

								</div>
								<form method="POST" id="contactForm" name="contactForm" class="contactForm">
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label class="label" for="name">Full Name</label>
												<input type="text" class="form-control" name="name" id="name"
													placeholder="Name">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="label" for="email">Email Address</label>
												<input type="email" class="form-control" name="email" id="email"
													placeholder="Email">
											</div>
										</div>
										</br></br>
										<div class="col-md-12">
											<div class="form-group">
												<label class="label" for="county">Country</label>
												<select name="country" id="country">
													<option value="dubai">Dubai</option>
													<option value="Singapore">Singapore</option>
													<option value="thailand">Thailand</option>
													<option value="hawaii">Hawaii</option>
												</select>
											</div>
											<div class="col-md-12">
												<div class="form-group">
													<label class="label" for="#" id="packages">Packages</label>
													<br>
													<input type="radio" value="true" name="D1">2 Night 3 DAYS <br>
													<input type="radio" value="false" name="D1">4 Night 5 Days<br>
													<input type="radio" value="false" name="D1">6 Night 7 DAYS<br>
												</div>
											</div>
											<div class="col-md-12">
												<div class="form-group">
													<input type="submit" value="Book Now" class="btn btn-primary">
													<div class="submitting"></div>
												</div>
											</div>
										</div>
								</form>
							</div>
							<div class="col-md-5 d-flex align-items-stretch">
								<iframe
									src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3720.1316212120732!2d72.80809377513366!3d21.18692968050232!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04e7a11b23ebb%3A0xd03ee745964bd64a!2sGovernment%20Polytechnic%20For%20Girls!5e0!3m2!1sen!2sin!4v1687836502440!5m2!1sen!2sin "
									width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
									referrerpolicy="no-referrer-when-downgrade" width="600" height="550"
									style="border:0;" allowfullscreen="" loading="lazy"
									referrerpolicy="no-referrer-when-downgrade"></iframe>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="dbox w-100 text-center">
									<div class="icon d-flex align-items-center justify-content-center">
										<span class="fa fa-map-marker"></span>
									</div>
									<div class="text">
										<p><span>Address:</span> Navdi Bandar Rd, beside Jolly Plaza, Kharwawad, Athwa
											Gate, Surat, Gujarat 395001</p>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="dbox w-100 text-center">
									<div class="icon d-flex align-items-center justify-content-center">
										<span class="fa fa-phone"></span>
									</div>
									<div class="text">
										<p><span>Phone:</span> <a href="tel://1234567920">
												+91 8200618920</a></p>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="dbox w-100 text-center">
									<div class="icon d-flex align-items-center justify-content-center">
										<span class="fa fa-paper-plane"></span>
									</div>
									<div class="text">
										<p><span>Email:</span> <a
												href="mailto:info@yoursite.com">travel123@gmail.com</a></p>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="dbox w-100 text-center">
									<div class="icon d-flex align-items-center justify-content-center">
										<span class="fa fa-globe"></span>
									</div>
									<div class="text">
										<p><span>Website</span> <a href="#">www.Travel.com</a></p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		</section>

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

	<script src="js/jquery.min.js"></script>
	<script src="js/popper.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.validate.min.js"></script>
	<script
		src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
	<script src="js/google-map.js"></script>
	<script src="js/main.js"></script>
</body>

</html>