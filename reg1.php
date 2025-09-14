<?php

$conn=mysqli_connect("localhost","root" ,"" ,"iwd");
$nm=$_POST['t1'];
$email=$_POST['t2'];
$pass=$_POST['t3'];

$qry="insert into reg1(name,email,pass)values('$nm','$email','$pass')";
$qry1=mysqli_query($conn,$qry);
if ($qry1) 
{
	echo "<script>alert('insert yes');window.location='reg.php';</script>";
}
else
{
	echo "<script>alert('not inserted');window.location='reg.php';</script>";;
}

?>