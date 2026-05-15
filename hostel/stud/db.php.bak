<?php

/*$servername = "localhost";
$dBUsername = "root";
$dbPassword = "";
$dBName = "hostel";
$conn = mysqli_connect($servername, $dBUsername, $dbPassword, $dBName);
if(!$conn){
	echo "Databese Connection Failed";
}*/
	 //session_start();
   
	if(!isset($_SESSION['usr_ses']))
	{
		header("location:../");
	}
	else
	{
		$usr_ses=$_SESSION['usr_ses'];
		$sid=$_SESSION['sid'];
	}
	error_reporting(0);
	$con=mysqli_connect("localhost","root","") or die(mysqli_error());
	$db=mysqli_select_db($con,"hostel") or die(mysqli_error());
   
    $array = $con->query("select * from stud where sid ='$_SESSION[sid]'");
    $stud = $array->fetch_assoc();

	$base_path = "http://localhost/hostel";
    $result = mysqli_query($con,"SELECT * from memo where look='$_SESSION[sid]' or look='All'");
	$memo = mysqli_fetch_assoc($result);

?>