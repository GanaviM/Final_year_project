
<?php
	include_once("head.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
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
	  tr:hover {background-color: #ffffff;}
	  .my-custom-scrollbar {
position: relative;
height: 400px;
overflow: auto;
}
.table-wrapper-scroll-y {
display: block;
}

	  </style>

</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">
<br>

 <form  action="" method="post" >
<table style= "width: 30%;  background-color: #ffffff;">
<tr>
	<td><strong>Search : </strong></td>
	<td><input type="text" style="outline: #4CAF50 solid 2px;"name="ser" placeholder="Search..."></td>
	<td><Button  class="Search"  name='search'class="button" >Search</Button>  </td>
</tr>
</table>
  </form>

 <?php
if(isset($_POST['search']))
	{
   @extract($_POST);
$res = mysqli_query($con,"SELECT * from stud_leave where firstName like '$ser%' ");
	}
else
	$res = mysqli_query($con,"Select * from stud_leave ");
	?>


<div class='table-wrapper-scroll-y my-custom-scrollbar'>
<table style="border: 2px solid black;">
			<tr>
			    <th align = "center">Sl No</th>
				<th align = "center">Date</th>
				<th align = "center">Stud ID</th>
				<th align = "center">Name</th>
				<th align = "center">Start Date</th>
				<th align = "center">End Date</th>
				<th align = "center">Total Days</th>
				<th align = "center">Reason</th>
				<th align = "center">Status</th>
				
			
			</tr>

			<?php


	

                 $i=1;
				while ($st_leave = mysqli_fetch_assoc($res)) {

			   $ssql = "Select * from stud where sid='$st_leave[sid]'";
				$res1 = mysqli_query($con, $ssql);
				$stud = mysqli_fetch_assoc($res1);

					$date1 = new DateTime($st_leave['start']);
					$date2 = new DateTime($st_leave['end']);
					
					$interval = $date1->diff($date2);
					//$interval = $date1->diff($date2);

					echo "<tr>";
					echo "<td>".$i."</td>";
					echo "<td>".$stud['sid']."</td>";
					print "<td>$st_leave[ldate]</td>";
					echo "<td>".$stud['firstName']." ".$stud['lastName']."</td>";
					
					echo "<td>".$st_leave['start']."</td>";
					echo "<td>".$st_leave['end']."</td>";
					echo "<td>".$interval->days."</td>";
					echo "<td>".$st_leave['reason']."</td>";
					if($st_leave['status']=='Pending')
					echo "<td><span style='color: #0000cc';>".$st_leave['status']."</span></td>";
					else
						if($st_leave['status']=='Approved')
					echo "<td><span style='color: #339900';>".$st_leave['status']."</td>";
					else
						echo "<td><span style='color: #ff0000';>".$st_leave['status']."</td>";
					$i=$i+1;
					echo "</tr></div>";
				}


			?>


		</table>











</body>
</html>