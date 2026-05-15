<?php

/*$servername = "localhost";
$dBUsername = "root";
$dbPassword = "";
$dBName = "hostel";
$conn = mysqli_connect($servername, $dBUsername, $dbPassword, $dBName);
if(!$conn){
	echo "Databese Connection Failed";
}*/


	error_reporting(0);
	$con=mysqli_connect("localhost","root","") or die(mysqli_error());
	$db=mysqli_select_db($con,"hostel") or die(mysqli_error());



?>