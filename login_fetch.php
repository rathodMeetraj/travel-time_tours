<?php
session_start();

$conn=mysqli_connect("localhost","root","","iwd");

$email=$_POST['t2'];
$pass=$_POST['t3'];

$quy="select * from reg1 where email='$email' and pass='$pass'";
$qry1=mysqli_query($conn,$quy);
$row=mysqli_fetch_array($qry1);
 
	if(is_array($row))
	{
		$_SESSION["email"]=$row['email'];
		$_SESSION["pass"]=$row['pass'];
	}
	else
	{
		echo "<script>alert('invalid username and password');window.location='login.php'</script>";
		
	}
	if (isset($_SESSION["email"]))
	 {
		echo "<script>alert('login sucessfully');window.location='admin.php'</script>";
	}
	
?>