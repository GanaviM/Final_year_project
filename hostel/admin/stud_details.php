<?php
include_once("head.php");
$sql = "SELECT * from stud";
$result = mysqli_query($con, $sql);

?>

<html>
<head>
	<title>View Stud |  Admin Panel | Stud Details</title>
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

	</style>
</head>
<body>
<?php
if (isset($_GET['sid']))
{

$sid = $_GET['sid'];

 mysqli_query($con, "DELETE FROM stud WHERE sid=$sid");
 mysqli_query($con, "DELETE FROM stud_leave WHERE sid=$sid");
 mysqli_query($con, "DELETE FROM memo WHERE sid=$sid");
 mysqli_query($con, "DELETE FROM comp WHERE sid=$sid");

$sql = "SELECT * from stud";
$result = mysqli_query($con, $sql);
}
?>
<br>
 <form  action="" method="post" >
<strong>
<select name="sertype">
	<option value="na" selected>Name
	<option value="ph">Contact No
	<option value="room">Room No
</select>
</strong><input type="text" name="ser" placeholder="Search...">
<Button  class="Search"  name='search'class="button" >Search</Button>  
 </form>

 <?php
if(isset($_POST['search']))
	{
   @extract($_POST);
if($sertype=="na")
$result = mysqli_query($con,"SELECT * from stud where firstName like '$ser%' ");
else
   if($sertype=="ph")
$result = mysqli_query($con,"SELECT * from stud where ph ='$ser' ");
else
   if($sertype=="room")
$result = mysqli_query($con,"SELECT * from stud where rno ='$ser' ");
	}
	?>
<div class="table-wrapper-scroll-y my-custom-scrollbar">
		<table>
			<tr>

				<th align = "center">Stud.ID</th>
				<th align = "center">Picture</th>
				<th align = "center">Name</th>
				<th align = "center">Email</th>
				<th align = "center">Room No</th>
				<th align = "center">Gender</th>
				<th align = "center">Contact</th>
				<th align = "center">Usid</th>
				<th align = "center">Address</th>
				<th align = "center">Department</th>
			   <th align = "center">Edit</th>		
				<th align = "center">Delete</th>
			</tr>

			<?php
				while ($stud = mysqli_fetch_assoc($result)) {
					echo "<tr>";
					echo "<td>".$stud['sid']."</td>";
					echo "<td><img src='".$stud['pic']."' height = 60px width = 60px></td>";
					echo "<td>".$stud['firstName']." ".$employee['lastName']."</td>";
					
					echo "<td>".$stud['email']."</td>";
					echo "<td>".$stud['rno']."</td>";
					echo "<td>".$stud['gender']."</td>";
					echo "<td>".$stud['ph']."</td>";
					echo "<td>".$stud['usnid']."</td>";
					echo "<td>".$stud['address']."</td>";
					echo "<td>".$stud['dname']."</td>";
				   echo "<td><a href=\"edit.php?sid=$stud[sid]\">Edit</a></td>"; 
		
					echo "<td> <a href='http://localhost/hostel/admin/stud_details.php?sid=$stud[sid]' onClick='return confirm('Are you sure you want to delete?')'>Delete</a></td>";

				}


			?>

		</table>
		
	</div>
</body>
</html>