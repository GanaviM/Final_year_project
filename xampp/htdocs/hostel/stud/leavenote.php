
<?php
	include_once("head.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- <link rel="stylesheet" type="text/css" href="css/stylelogin.css"> -->
		<link rel="stylesheet" type="text/css" href="../css/styleapply.css">
	<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet">
	<title>Apply Leave | Stud Panel | Student Governance</title>
</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">

<?php
	if(isset($_POST['leave']))
	{
@extract($_POST);
 $ssql=mysqli_query($con,"select * from stud where sid='$sid' ");
$st = mysqli_fetch_assoc($ssql);
$sname=$st['firstName']." ". $st['lastName'];

$ldate=(new DateTime())->format('Y-m-d');
  $lsql=mysqli_query($con,"insert into stud_leave (sid,ldate,sname,start,end,reason,status) values('$sid','$ldate','$sname','$start','$end','$reason','Pending')") or die(mysqli_error());

	 echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Succesfully Registered')
    window.location.href='leavereport.php';
    </SCRIPT>");
			
					/*echo ("<SCRIPT LANGUAGE='JavaScript'>
				   window.alert('Invalid Data')
					window.location.href='javascript:history.go(-1)';
					</SCRIPT>");*/
		
	}


?>




<div class="divider"></div>
	<div class="page-wrapper bg-blue p-t-100 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <h2 class="title">Apply Leave Form</h2>
                    <form method="POST">

                    <?php print"<input type='hidden' name=sid   value='$sid'>";?>
                        <div class="input-group">
                            <input class="input--style-1" type="text" placeholder="Reason" name="reason" required="required">
                        </div>


                        <div class="row row-space">
                            <div class="col-2">
                            	<p>Start Date</p>
                                <div class="input-group">
                                    <input class="input--style-1" type="date" placeholder="start" name="start" required="required">
                                   
                                </div>
                            </div>

                            <div class="col-2">
                            	<p>End Date</p>
                                <div class="input-group">
                                    <input class="input--style-1" type="date" placeholder="end" name="end" required="required">
                                   
                                </div>
                            </div>
                        </div>
                        

                        <div class="p-t-20">
                            <button name="leave" class="btn btn--radius btn--green" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
		









</body>
</html>