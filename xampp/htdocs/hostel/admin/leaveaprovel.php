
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
	  </style>

</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">
<?php

if(isset($_POST['approval']))
	{   
@extract($_POST);

$dsql=mysqli_query($con,"update stud_leave set status='Approved' where id='$id' ");

echo ("<SCRIPT LANGUAGE='JavaScript'>
  alert('Succesfully Approved')
    </SCRIPT>");
	}

if(isset($_POST['cancel']))
	{   
@extract($_POST);

$dsql=mysqli_query($con,"update stud_leave set status='Canceled' where id='$id' ");

echo ("<SCRIPT LANGUAGE='JavaScript'>
  alert('Succesfully Canceled')
    </SCRIPT>");
	}
?>
<table>
			<tr>
			    <th align = "center">Sl No</th>
				<th align = "center">Stud ID</th>
				<th align = "center">Date</th>
				<th align = "center">Name</th>
				<th align = "center">Start Date</th>
				<th align = "center">End Date</th>
				<th align = "center">Total Days</th>
				<th align = "center">Reason</th>
				<th align = "center">Status</th>
				<th align = "center">Approval</th>
				<th align = "center">Cancel</th>
			</tr>


			<?php

				$sql = "Select * from stud_leave where status='Pending'";
				$res = mysqli_query($con, $sql);

                 $i=1;
				while ($st_leave = mysqli_fetch_assoc($res)) {
           echo "<form method='post' action=''  >";
               echo "<input type='hidden' name='sid' value= $st_leave[sid]>";
			   echo "<input type='hidden' name='id' value= $st_leave[id]>";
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
					echo "<td><span style='color: #ff0000';>".$st_leave['status']."</span></td>";
					else
					echo "<td>".$st_leave['status']."</td>";
					echo "<td>
					<Button class='btn-block' name='approval'>Approvel</Button></td>";
					echo "<td><Button style='background: #ff9797'; name='cancel'>Cancel</Button></td>";
					$i=$i+1;
					echo "</tr>";
	echo "</form>";
				}


			?>


		</table>











</body>
</html>