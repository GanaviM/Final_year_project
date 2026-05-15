
<?php
	include_once("head.php");
	$ch=0;
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- <link rel="stylesheet" type="text/css" href="css/stylelogin.css"> -->
		<link rel="stylesheet" type="text/css" href="../css/styleapply.css">
	<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet">
	<title>Memo| Stud Panel | Student Governance</title>
</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">


<?php
	if(isset($_POST['memo']))
	{
		@extract($_POST);
if($look=="All")
		{
	$msg=$status+'/'+$sid;
$result = mysqli_query($con,"update memo set status = '$msg' where look=$look and date='$date'");
		}
else
$result = mysqli_query($con,"update memo set status = 'Checked' where look=$look and date='$date'");

	}
?>

<br>
   
<center><strong>Memo Declared</strong></center> 
<br>
  <div class="table-wrapper-scroll-y my-custom-scrollbar">                                
		<table>
			<tr style="background-color:#f99ffb;">
				<th align = "center">Sl No</th>
				<th align = "center">Date</th>
				<th align = "center">look</th>
				<th align = "center">Memo</th>
				
				<th align = "center">Status</th>
				<th align = "center">#</th>
	
			</tr>

			<?php
		$result = mysqli_query($con,"SELECT * from memo where look=$stud[sid] or look='All'");
                $i=0;
				while ($stud1 = mysqli_fetch_assoc($result)) {
		       echo"<form method='POST' action= '' >";
						 print "<input type='hidden' name='date' value='$stud1[date]'>";
						 print "<input type='hidden' name='look' value='$stud1[look]'>";
						 print "<input type='hidden' name='sid' value='$stud[sid]'>";
					$i+=1;
					echo "<tr>";
					echo "<td>".$i."</td>";
					echo "<td>".$stud1['date']."</td>";
					echo "<td>".$stud1['look']."</td>";
					echo "<td>".$stud1['reson']."</td>";
					echo "<td>".$stud1['status']."</td>";
									
            echo "<td><Button style='background: #ff9797'; class='btn btn--radius btn--red' name='memo'>Checked</Button></td>";
            	echo "</tr>";
                     echo"</form>";
				}


			?>

		</table>
		
	</div>	







</body>
</html>