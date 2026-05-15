
<!DOCTYPE html>
<html>
<head>
	<title>Student Login</title>
<link rel="stylesheet" type="text/css" href="css/stylelogin.css">

</head>
<body style="background: url('image/studmain.jpg');background-size: 100%">
	

<header>
		<nav>
			<h1>Hostel Management System</h1>
			<ul id="navli">
				<li><a class="homeblack" href="login1.html">HOME</a></li>
				<li><a class="homered" href="login.html">Student Login</a></li>
				<li><a class="homeblack" href="login1.html">Admin Login</a></li>
				
			</ul>
		</nav>



		
	
	</header>
	<div class="divider"></div>

	<div class="loginbox">
    <img src="image/avatar.png" class="avatar">
        <h1>Login Here</h1>
        <form action="http://localhost/Emp/process/eprocess.php" method="POST">
            <p>Email</p>
            <input type="text" name="mailuid" placeholder="Enter Email Address" required="required">
            <p>Password</p>
            <input type="password" name="pwd" placeholder="Enter Password" required="required">
            <input type="submit" name="login-submit" value="Login">
           
        </form>
        
    </div>


</body>
</html>

<?php 

if (isset($_POST['login'])) 
{
	$user = $_POST['email'];
    $pass = $_POST['password'];
    $con = new mysqli('localhost','root','','store');

    $result = $con->query("select * from users where email='$user' AND password='$pass'");
    if($result->num_rows>0)
    {	
    	session_start();
    	$data = $result->fetch_assoc();
    	$_SESSION['userId']=$data['id'];
      $_SESSION['bill'] = array();
    	header('location:index.php');
      }
    else
    {
     	echo 
     	"<script>
     		\$(document).ready(function(){\$('#error').slideDown().html('Login Error! Try again.').delay(3000).fadeOut();});
     	</script>
     	";
    }
}

 ?>