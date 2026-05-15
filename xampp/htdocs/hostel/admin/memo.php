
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

if (isset($_GET['ch']))
{
  $ch=1;
}


	if(isset($_POST['save']))
	{
		@extract($_POST);

  $lsql=mysqli_query($con,"insert into memo (date,reson,look) values('$date','$memo','$look')") or die(mysqli_error());
		$ch=0;	

	}

//*****************************************************************************************************
	if(isset($_POST['del']))
	{
		@extract($_POST);
     $lsql=mysqli_query($con,"delete from memo where look='$look' and date='$date'");

	 echo ("<SCRIPT LANGUAGE='JavaScript'>
  alert('Deleted Successfully..')
    </SCRIPT>");
    $ch=0;	
	}

	
?>


<br>

<?php
	$pdate=date_create($pdate); 
	$pdate=date_format($pdate,"Y-m-d"); 
			if($ch==1)	
			{
?>
	<div class="page-wrapper bg-blue p-t-80 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <center><h3 class="title">Memo Issued</h3></center>
                    <form method="POST">

            
                            <div class="col-2">
                            	<p> Date</p>
                                <div class="input-group">
								<input class="input--style-1" type="date" value=<?php echo "$pdate";?> placeholder="fdate" name="date" required="required">
							</div>
								</div>
                 
                                <div class="input-group">
                                     <input class="input--style-1" type="text"  placeholder="sid" name="look=ALL"  required="required">    
                                </div>
                 
    
						<div class="input-group">
                            <input class="input--style-1" type="text"  placeholder="Memo" name="memo" required="required">
                        </div>
                                        

                        <div class="p-t-20">
                            <center>
							
							<button name="save" style='background: #ff9797;' class="btn btn--radius btn--green" type="submit">Submit</button></center>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php
	}
else
{
?>
<a href="memo.php?ch=1">New Memo</a>
   
<center><h3 class="title">Memo Declared</h3></center> 
  <div class="table-wrapper-scroll-y my-custom-scrollbar">                                
		<table>
			<tr style="background-color:#f99ffb;">
				<th align = "center">Sl No</th>
				<th align = "center">Date</th>
				<th align = "center">Stud_ID</th>
				<th align = "center">Memo</th>
				
				<th align = "center">Status</th>
				<th align = "center">Delete</th>
	
			</tr>

			<?php
		$result = mysqli_query($con,"SELECT * from memo");
                $i=0;
				while ($stud = mysqli_fetch_assoc($result)) {
		       echo"<form method='POST' action= '' >";
						 print "<input type='hidden' name='date' value='$stud[date]'>";
						 print "<input type='hidden' name='look' value='$stud[look]'>";
					$i+=1;
					echo "<tr>";
					echo "<td>".$i."</td>";
					echo "<td>".$stud['date']."</td>";
					echo "<td>".$stud['look']."</td>";
					echo "<td>".$stud['reson']."</td>";
					echo "<td>".$stud['status']."</td>";
									
            echo "<td><Button style='background: #ff9797'; class='btn btn--radius btn--red' name='del'>Delete</Button></td>";
            	echo "</tr>";
                     echo"</form>";
				}


			?>

		</table>
		
	</div>	

<?php
}
	?>





</body>
</html>