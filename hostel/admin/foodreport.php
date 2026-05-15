<?php
include_once("head.php");

?>

<html>
<head>
	<title>Payment Report |  Admin Panel | Stud Details</title>
	<link rel="stylesheet" type="text/css" href="css/styleview.css">

	<style>
	img {
  border-radius: 50%;
}

.my-custom-scrollbar {
position: relative;
height: 480px;
overflow: auto;
}
.table-wrapper-scroll-y {
display: block;
}
tr
{

}
	</style>
</head>
<body>

<br>



<div class="table-wrapper-scroll-y my-custom-scrollbar">

		<table>
			<tr style="background-color:#f99ffb;">
				<th align = "center">Sl No</th>
				<th align = "center">Date</th>
				<th align = "center">Breakfast</th>
				<th align = "center">Lunch</th>
				<th align = "center">Dinner</th>
	
			</tr>

			<?php
		$result = mysqli_query($con,"SELECT * from food");
                $i=0;
				while ($stud = mysqli_fetch_assoc($result)) {
					$i+=1;
					echo "<tr>";
					echo "<td>".$i."</td>";
					echo "<td>".$stud['fdate']."</td>";
					echo "<td>".$stud['breakfast']."</td>";
					echo "<td>".$stud['lanuch']."</td>";
					echo "<td>".$stud['dinner']."</td>";

				}


			?>

		</table>
		
	</div>	
</body>
</html>