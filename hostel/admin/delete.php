<?php

//getting id of the data from url

if (isset($_GET['sid']))
{
$sid = $_GET['sid'];

//deleting the row from table
$result = mysqli_query($conn, "DELETE FROM stud WHERE sid=$sid");

header("Location:stud_details.php");
}
?>

