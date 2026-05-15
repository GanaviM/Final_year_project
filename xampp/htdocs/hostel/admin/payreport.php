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
 <form  action="" method="post" >
<strong>
Student Hostel Id :
</strong><input type="text" name="ser" placeholder="Search...">
<Button  class="Search"  name='search'class="button" >Search</Button>  
</form>


<?php
	if(isset($_POST['search']))
	{
		@extract($_POST);
         $result = mysqli_query($con,"SELECT * from payment where sid like '$ser'");
	}
    else
		$result = mysqli_query($con,"SELECT * from payment");
	

		
	?>
<div class="table-wrapper-scroll-y my-custom-scrollbar">

		<table>
			<tr style="background-color:#f99ffb;">
				<th align = "center">Sl No</th>
				<th align = "center">Bill_no</th>
				<th align = "center">Date</th>
				<th align = "center">Sid</th>
				<th align = "center">Name</th>
				<th align = "center">Amt</th>
				<th align = "center">Status</th>
				<th align = "center">#</th>
			</tr>

			<?php
	
                $i=0;
				while ($stud = mysqli_fetch_assoc($result)) {
					$i+=1;
					     echo"<form method='POST' action= 'http://localhost/hostel/admin/billprint.php' >";
						 print "<input type='hidden' name='bill_no' value='$stud[bill_no]'>";

					echo "<tr>";
					echo "<td>".$i."</td>";
					echo "<td>".$stud['bill_no']."</td>";
					echo "<td>".$stud['date']."</td>";
					echo "<td>".$stud['sid']."</td>";
					echo "<td>".$stud['sname']."</td>";
					echo "<td>".$stud['amt']."</td>";
					echo "<td>".$stud['status']."</td>";
					echo "<td><input type='Submit' class='btn btn--radius btn--Green' name='bprint' value='Print'></td>";
					echo "</tr>";
					echo "</form>";
				}


			?>

		</table>
		
	</div>	
</body>
</html>