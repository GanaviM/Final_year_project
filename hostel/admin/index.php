

<link rel="stylesheet" href="css/style1.css">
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
<?php
	include_once("head.php");?>
 <br><br>	
 


<table width="80%" align="center">
<tr>
<?php
 $array2 = $con->query("select count(*) from stud");
 $row2 = $array2->fetch_assoc();
  ?>
	<td id="division4">
  <center><span style="padding: 3px"><strong>Student </strong> </span></center>
<div class="divider"></div>
    <a href="stud_details.php"><img src="image/1.jpg" style="width: 155px;height: 122px;" class='img-thumbnail'>   </a> 
		<div class="divider"></div>
		  <br><br>
  <span style="padding: 3px"><strong>Student Present  : </strong>
<strong><span class="pull-right" style="color:red;margin-right: 3px"><?php echo $row2['count(*)']; ?></span></span></strong>
</td>

<td >
&nbsp;
</td>	

	
<td id="division4">
<?php
 $array2 = $con->query("select count(*) from stud_leave where status='Approved'");
 $row2 = $array2->fetch_assoc();
  ?>
    <center><span style="padding: 3px"><strong>Leave Aprovel </strong> </span></center>
<div class="divider"></div>
    <a href="http://localhost/hostel/admin/leaveaprovel.php"><img src="image/2.jpg" style="width: 155px;height: 122px;" class='img-thumbnail'>   </a> 
		<div class="divider"></div>
		  <br><br>
  <span style="padding: 0px"><strong>No of Stud Leave : </strong>
<strong><span class="pull-right" style="color:red;margin-right: 1px"><?php echo $row2['count(*)']; ?></span></span></strong>
</td>	

<td >
&nbsp;
</td>	
<td id="division4">
<?php
 $array2 = $con->query("select count(*) from memo where status='Waiting'");
 $row2 = $array2->fetch_assoc();
  ?>
    <center><span style="padding: 3px"><strong>Admin Memo </strong> </span></center>
<div class="divider"></div>
    <a href="http://localhost/hostel/admin/memo.php"><img src="image/3.jpg" style="width: 155px;height: 122px;" class='img-thumbnail'>   </a> 
		<div class="divider"></div>
		  <br><br>
  <span style="padding: 3px"><strong>Memo Waiting  : </strong>
<strong><span class="pull-right" style="color:red;margin-right: 3px"><?php echo $row2['count(*)']; ?></span></span></strong>
</td>	
<td >
&nbsp;
</td>	
<td id="division4">
<?php
 $array2 = $con->query("select count(*) from comp where status='Pending'");
 $row2 = $array2->fetch_assoc();
  ?>
    <center><span style="padding: 3px"><strong>Complents </strong> </span></center>

<div class="divider"></div>
    <a href="complents.php"><img src="image/5.jpg" style="width: 155px;height: 122px;" class='img-thumbnail'>   </a> 
		<div class="divider"></div>
		  <br><br>
  <span style="padding: 3px"><strong>Stud Complents: </strong>
<strong><span class="pull-right" style="color:red;margin-right: 3px"><?php echo $row2['count(*)']; ?></span></span></strong>
</td>	
</tr>
</table>



	<div style="margin-top: 75px">
	<strong>
	<center><canvas id="myCanvas" align='center' width="700%" height="40%" style="border:1px solid #ffffff;">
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
ctx.fillText('Welcome to Admin Hostel MCE Project', 10, 30);
</script>

		<p style="font-family: 'Lobster', cursive; font-size: 30px ; text-align: center;">DashBoard</p>
	</div>
	<div style="margin-down: 50px">
		<p style="font-family: 'Lucida Calligraphy', sans-serif; font-size: 20px ; text-align: center;margin-down: 50px;"><marquee>Hostel Mantainence Project. Memo: <?php 
		echo $memo['reson'] ;?></marquee></p>
	</div>


		<script type="text/javascript">
  $(document).ready(function(){$(".rightAccount").click(function(){$(".account").fadeToggle();});});
</script>
	
</body>
</html>