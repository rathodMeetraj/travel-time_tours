<?php

$conn=mysqli_connect("localhost","root","","project_travel");
$nm=$_POST['nm'];
$email=$_POST['Email'];
$pass=$_POST['pass'];

$qry="insert into reg(nm,Email,pass)value('$nm','$Email','$pass')";
$qry1=mysqli_qurery($conn,$qry);
if ($qry1) 
{
	echo "<script>alter('insert yes');window.location='reg.php';</script>";
}
else
{
	echo "no insert";
}

?>