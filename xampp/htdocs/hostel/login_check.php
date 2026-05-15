<?php
	session_destroy();
	session_start();
	//Admin session
	if(isset($_SESSION['adm_ses']))
	{
		header("location:admin/");
	}
	
///*************************************************************************************************************************************************************************************************	
	if(isset($_SESSION['usr_ses']))
	{
		header("location:Stud/");
	}
	
	include_once("db.php");
///*************************************************************************************************************************************************************************************************	
	//admin form Submission
	if(isset($_POST['sub_adm']))
	{
		@extract($_POST);			//retriev ur information from form
		
  	session_destroy();
	session_start();
		echo $uname;
		echo $psw;
		$asql=mysqli_query($con,"select usn,psw from alogin where usn='$uname' and psw='$psw'") or die(mysqli_error());
		echo mysqli_num_rows($asql);
		if(mysqli_num_rows($asql)==1)
		{
			echo $auname;
			$_SESSION['sub_adm']=$uname;
			header("location:http://localhost/hostel/admin/index.php");		//redirection
		}
		else
		{
				echo ("<SCRIPT LANGUAGE='JavaScript'>
					 window.alert('Invalid Admin details.')
					window.location.href='./login1.html';
								</SCRIPT>");

			//$amsg="Login info is not Correct";
		}	
	}
///*************************************************************************************************************************************************************************************************
	if(isset($_POST['stud_log']))
	{
		@extract($_POST);
		
		echo $email;
		echo $psw;

		$usql=mysqli_query($con,"select email,psw from stud where email='$email' and psw=$psw and status='Active'") or die(mysqli_error());
		
		if(mysqli_num_rows($usql)==1)
		{
			$_SESSION['usr_ses']=$email;
			$_SESSION['sid']=$psw;
			header("location:stud/index.php");
		}
		else
		{
					echo ("<SCRIPT LANGUAGE='JavaScript'>
					 window.alert('User details invalid')
					window.location.href='./login1.html';
								</SCRIPT>");
			//$umsg="Login info is not Correct";
		}
	}
///*************************************************************************************************************************************************************************************************
?>