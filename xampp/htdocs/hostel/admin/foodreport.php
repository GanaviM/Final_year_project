<?php
include_once("head.php");

?>

<html>
<head>
	<title>Payment Report |  Admin Panel | Stud Details</title>
	<link rel="stylesheet" type="text/css" href="css/styleview.css">
		<link rel="stylesheet" type="text/css" href="../css/styleapply.css">
	<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet">

	<style>
		 button {
      width: 100px;
      padding: 5px;
      border: none;
      border-radius: 5px; 
      background: #83fe9e;
      font-size: 16px;
      color: #a91b74;
      cursor: pointer;
      }
	.btn-block {
      margin-top: 0px;
      text-align: center;
      }
      button:hover {
      background: #00d900;
	  color: #fff;
      cursor: pointer;
	  }

.table1  {
  border: 1px solid black;
  border-radius: 10px;
}
</style>
	</style>
</head>
<body>

<br>


<div class="page-wrapper bg-blue p-t-80 p-b-100 font-robo">

<center>Food Menu</center>

		<table class="table1" width="80%">
			<tr style="background-color:#f99ffb;">
				<th align = "center">Sl No</th>
				<th align = "center">Day</th>
				<th align = "center">Breakfast</th>
				<th align = "center">Lunch</th>
				<th align = "center">Dinner</th>
				<th align = "center">#</th>
	
			</tr>

			<?php
		$result = mysqli_query($con,"SELECT * from food");
					
					for($i=1;$i<=7;$i++)
					{
						$stud = mysqli_fetch_assoc($result);
							
                     print"<form method='POST' action='http://localhost/hostel/admin/food.php'> ";
				     print"<input type='hidden' name='days' value='$stud[days]'>";
				     print"<input type='hidden' name='Breakfast' value='$stud[breakfast]'>";
				     print"<input type='hidden' name='Lunch' value='$stud[lanuch]'>";
					 print"<input type='hidden' name='Dinner' value='$stud[dinner]'>";
					echo "<tr>";
					echo "<td>".$i."</td>";
					echo "<td><strong>".$stud['days']."</strong></td>";
					echo "<td>".$stud['breakfast']."</td>";
					echo "<td>".$stud['lanuch']."</td>";
					echo "<td>".$stud['dinner']."</td>";

					echo "<td><Button class='btn-block' style='border-radius: 10px'; name='fedit'>Edit</Button></td>";
					echo"</tr>";
					 print"</form>";
				}


			?>

		</table>
		</div>
			</div>



</body>
</html>