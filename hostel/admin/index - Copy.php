
<?php
	include_once("head.php");
?>	
	

	<div style="margin-top: 175px">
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

		<p style="font-family: 'Lobster', cursive; font-size: 30px ; text-align: center;">Your One Stop Soloution</p>
	</div>
	<div style="margin-down: 100px">
		<p style="font-family: 'Lucida Calligraphy', sans-serif; font-size: 20px ; text-align: center;margin-down: 50px;"><marquee>Hostel Mantainence Project. Your one stop solution... - Hassan</marquee></p>
	</div>

	<br><br><br><br>

	<center><a href=""><img src="../image/adv4.gif" width="728" height="90" border="0" alt=""></a>
       
	</center>
			
</body>
</html>