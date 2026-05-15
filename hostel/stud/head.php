<?php
	session_start();

	if(!isset($_SESSION['usr_ses']))
	{
		header("location:../");
	}
	else
	{
		$usr_ses=$_SESSION['usr_ses'];
	}
	
	include_once("db.php");
?>


<!DOCTYPE>
<html>
    <head>
    	<title>Hostel Management System</title>

	<link rel="stylesheet" type="text/css" href="css/stylelogin.css">
	<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/styleindex.css">
	<link rel="stylesheet" type="text/css" href="../css/styleapply.css">
<style>
.footer {
  position: fixed;
  left: 0;
  bottom: 0;
  margin: 0px;
  float: right;
  width: 100%;
  padding: 0px;
  background: #141114;
  /*background: #008489;*/
  height: 35px;
  color: white;
  text-align: center;
}


.dropdown-content {
  display: none;
  position: absolute;
  background-color: #000000;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  float: none;
  color: #ffffff;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
  text-align: left;
}

.dropdown-content a:hover {
  background-color: #000;
}

.dropdown:hover .dropdown-content {
  display: block;
}

</style>

</head>
<body>
	<header>
  <nav>
			<h1> <img src="../image/log1.png" width="30" height="30" border="0" alt="">Hostel Management System </h1>
            <ul id="navli">
                <li><a class="homeblack" href="index.php">HOME</a></li>   
					<li><div class="dropdown"><a class="homeblack" href="food.php">Food Menu </a></li>
					   <li><a class="homeblack" href="profile.php">Profile</a></li>

					   <li><div class="dropdown"><a class="homeblack"> Leave Details </a>
					  <div  class="dropdown-content">
					  <a class="homeblack" href="leavenote.php">Leave Note</a>
					  <a class="homeblack" href="leavereport.php">Leave Report</a>
					   </div></div>
					   </li>

                  <li><div class="dropdown"><a class="homeblack"> Utilites Details </a>
					  <div  class="dropdown-content">
					  <a class="homeblack" href="payreport.php">Fees Payments</a>
					  <a class="homeblack" href="memorep.php">Memo Reports</a>
					  <a class="homeblack" href="complents.php">Complents</a>
					   </div></div>
					   </li>


                <li><a class="homeblack" href="logout.php">Log Out</a></li>
            </ul>
        </nav>
    </header>
	<div class="divider"></div>
 	</header>






<!--footer -->
	<div class="footer" > 
		<p>© 2022  All Rights Reserved |Design by MCE Collage of Engg  <font size="2" color="">Ph : :9844438331</font></p>
	 </div> 
<!--/footer -->
