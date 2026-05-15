
<?php
	include_once("head.php");
	$ch=1;
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- <link rel="stylesheet" type="text/css" href="css/stylelogin.css"> -->
		<link rel="stylesheet" type="text/css" href="../css/styleapply.css">
	<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet">
	<title>Memo| Stud Panel | Student Governance</title>

	<style>
.button:hover {
  background-color: #ff0000; /* Green */
  color: white;
}
</style>
</head>


<body style="background: url('../image/studmain.jpg');background-size: 100%">



<?php
	function sname($sid)
{	
	global $con;
	
	$hidd = $con->query("select * from stud where sid=$sid");
	$row = $hidd->fetch_assoc();
	return $row['firstName'];
}


	if(isset($_POST['csave']))
	{
		@extract($_POST);

  //$lsql=mysqli_query($con,"insert into comp(cdate,sid,sname,reason) values('$cdate',$sid,'$sname','$reason')") ;

  $lsql=mysqli_query($con,"INSERT INTO `comp` ( `cdate`, `sid`, `sname`, `reason`) VALUES ('$cdate','$sid','$sname','$reason')") ;
		$ch=0;	
	}

//**********************************************************************************************************************
	if(isset($_POST['del']))
	{
		@extract($_POST);
     $lsql=mysqli_query($con,"delete from comp where sid='$sid' and cdate='$cdate'");

	 echo ("<SCRIPT LANGUAGE='JavaScript'>
  alert('Deleted Successfully..')
    </SCRIPT>");
    $ch=0;	
	}


		if(isset($_POST['accept']))
	{
		@extract($_POST);
      $ch=1;
	}
?>


<br>

<?php

			if($ch==1)	
			{
?>
	<div class="page-wrapper bg-blue p-t-80 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <center><strong><h3 class="title">Complents Solution</h3></strong></center>
                    <form method="POST" action= ' '>
                       <?php
	    $pdate=date_create($pdate); 
	$cdate=date_format($pdate,"Y-m-d"); 
                              print "<input type='hidden' name='cdate' value='$cdate'>";
						      print "<input type='hidden' name='sid' value='$stud[sid]'>";
                             
							$sname=sname($sid);
                             print "<input type='hidden' name='sname' value='$sname'>";
                            ?>
							<div class="col-2">
                            	<p> Date</p>
                                <div class="input-group">
								<input class="input--style-1" type="date"  disabled value=<?php echo "$cdate";?> placeholder="Date" name="cdate" required="required">
							</div>
								</div>
                 
                                <div class="input-group">
                                     <input class="input--style-1" type="text" disabled placeholder="sid" name="sid" value=<?php echo $stud['sid'];?> required="required">    
                                </div>
                 
                           <div class="col-2">
                            	<p> Type Here </p>
						<div class="input-group">
                          <?php print" <input class='input--style-1' type='text' name='reason' placeholder='reason';>"; ?>
                        </div>
                                  </div>       

                        <div class="p-t-20">
                            <center><button name="csave" class="btn btn--radius btn--green" type="submit">Submit</button></center>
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
   
<center><h3 class="title">Student Complents</h3></center> 
  <div class="table-wrapper-scroll-y my-custom-scrollbar">                                
		<table>
			<tr style="background-color:#f99ffb;">
				<th align = "center">Sl No</th>
				<th align = "center">Date</th>
				<th align = "center">look</th>
				<th align = "center">Memo</th>				
				<th align = "center">Reason</th>
				<th align = "center">Status</th>
				<th align = "center">Accept</th>
				<th align = "center">Delete</th>
			</tr>

			<?php
		$result = mysqli_query($con,"SELECT * from comp where sid='$sid' ");
                $i=0;
				while ($com = mysqli_fetch_assoc($result)) {
		       echo"<form method='POST' action= '' >";
						 print "<input type='hidden' name='cdate' value='$com[cdate]'>";
						 print "<input type='hidden' name='sid' value='$com[sid]'>";
						 print "<input type='hidden' name='reason' value='$com[reason]'>";

					$i+=1;
					echo "<tr>";
					echo "<td>".$i."</td>";
					echo "<td>".$com['cdate']."</td>";
					echo "<td>".$com['sid']."</td>";
					echo "<td>".$com['sname']."</td>";
					echo "<td>".$com['reason']."</td>";
					echo "<td>".$com['status']."</td>";
		
			

        echo "<td><Button class='btn btn--radius btn--Green' name='accept'>Accept</Button></td>";
            echo "<td><Button style='background: #ff9797'; class='btn btn--radius btn--red' name='del'>Delete</Button></td>";
            	echo "</tr>";
                     echo"</form>";
				}

		//echo "<td><a href='complents.php?ch=0'><strong>Accept</strong></a></td>";
			?>

		</table>
		
	</div>	

<?php
}
	?>





</body>
</html>