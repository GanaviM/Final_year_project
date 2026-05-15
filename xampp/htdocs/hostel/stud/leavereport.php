
<?php
	include_once("head.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="../css/styleapply.css">

	<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet">
	
</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">


<table>
			<tr>
			    <th align = "center">Sl No</th>
				<th align = "center">Stud ID</th>
				<th align = "center"> </th>
				<th align = "center">Name</th>
				<th align = "center">Start Date</th>
				<th align = "center">End Date</th>
				<th align = "center">Total Days</th>
				<th align = "center">Reason</th>
				<th align = "center">Status</th>
			</tr>


			<?php


				$sql = "Select * from stud_leave where sid='$sid'";
				$result = mysqli_query($con, $sql);

                 $i=1;
				while ($st_leave = mysqli_fetch_assoc($result)) {
					$date1 = new DateTime($st_leave['start']);
					$date2 = new DateTime($st_leave['end']);
					$interval = $date1->diff($date2);
					//$interval = $date1->diff($date2);

					echo "<tr>";
					echo "<td>".$i."</td>";
					echo "<td>".$stud['sid']."</td>";
					echo "<td>".$st_leave['ldate']."</td>";
					echo "<td>".$stud['firstName']." ".$stud['lastName']."</td>";
					
					echo "<td>".$st_leave['start']."</td>";
					echo "<td>".$st_leave['end']."</td>";
					echo "<td>".$interval->days."</td>";
					echo "<td>".$st_leave['reason']."</td>";
					echo "<td>".$st_leave['status']."</td>";
					$i=$i+1;
					echo "</tr>";
				}


			?>


		</tabl