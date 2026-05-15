
<?php
	include_once("head.php");
?>	
<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1">


	

<style>
#division4{
	height: 100px;
	width:  100px;
	border: 2px solid black;
	border-radius: 20px;
	background-color:#ffffff;
	margin: 30px;
	padding: 10px 30px;
}
</style>

</head>
<body style="background: url('');background-size: 100%">
<br>





	<div style="margin-top: 50px">
	<strong>
	<center><canvas id="myCanvas" align='center' width="500%" height="30%" style="border:1px solid #ffffff;">
	</canvas></center>

	<script type="text/javascript">
var c = document.getElementById("myCanvas");
var ctx = c.getContext("2d");
ctx.font = "32px Verdana";
// Create gradient
var gradient = ctx.createLinearGradient(0, 0, c.width, 0);
gradient.addColorStop("0.1", "#ff0000");  <!-- magenta -->
gradient.addColorStop("0.5", "blue");
gradient.addColorStop("0.3", "#339900");
// Fill with gradient
ctx.fillStyle = gradient;
ctx.fillText('Welcome to Hostel MS Project', 10, 30);
</script>
<br>
	  <p style="font-family: 'Lobster'; font-size: 30px ; text-align: center;">Student Login User :<?php echo $stud['firstName']; ?> </p>
	</div>
	<br>
    <div style="margin-down: 100px">
	<center><img src="../admin/<?php echo $stud['pic'];?>" height = 150px width = 150px></center>
	</div>
	<br><br><br>
	<div style="margin-down: 100px">
		<p style="font-family: 'Lucida Calligraphy', sans-serif; font-size: 20px ; text-align: center;margin-down: 50px;"><marquee>Hostel Mantainence Project. Student Login : <?php echo $stud['email']."Memo :".$memo['reson']; ?>... - Hassan</marquee></p>
	</div>



	

			
</body>
</html>