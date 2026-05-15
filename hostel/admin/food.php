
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
	<title>Food Menu | Stud Panel | Student Governance</title>
</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">

<?php
	if(isset($_POST['save']))
	{
		@extract($_POST);

  $lsql=mysqli_query($con,"insert into food (fdate,breakfast,lanuch,dinner) values('$fdate','$breakfast','$lanuch','$dinner')") or die(mysqli_error());

	 echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Bill Payed Succesfully ')
    window.location.href='foodreport.php';
    </SCRIPT>");
			
					/*echo ("<SCRIPT LANGUAGE='JavaScript'>
				   window.alert('Invalid Data')
					window.location.href='javascript:history.go(-1)';
					</SCRIPT>");*/	
	}


?>





<br>

<?php
	$pdate=date_create($pdate); 
	$pdate=date_format($pdate,"Y-m-d"); 
?>

	<div class="page-wrapper bg-blue p-t-80 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <center><h3 class="title">Food Menu</h3></center>
                    <form method="POST">

            
                            <div class="col-2">
                            	<p> Date</p>
                                <div class="input-group">
								<input class="input--style-1" type="date" value=<?php echo "$pdate";?> placeholder="fdate" name="fdate" required="required">
							</div>
								</div>
                 
                                <div class="input-group">
                                     <input class="input--style-1" type="text"  placeholder="Beak Fast" name="breakfast" required="required">    
                                </div>
                 
    
						<div class="input-group">
                            <input class="input--style-1" type="text"  placeholder="lunch" name="lanuch" required="required">
                        </div>

                        <div class="input-group">
                            <input class="input--style-1" type="text" placeholder="Dinner" name="dinner" required="required">
                        </div>


                        
                        

                        <div class="p-t-20">
                            <center><button name="save" class="btn btn--radius btn--green" type="submit">Submit</button></center>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>








</body>
</html>