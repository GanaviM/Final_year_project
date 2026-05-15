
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
	<title>Payment Leave | Stud Panel | Student Governance</title>
</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">

<?php
	if(isset($_POST['paye']))
	{
		@extract($_POST);

  $lsql=mysqli_query($con,"insert into payment (bill_no,date,sid,sname,amt) values($bill_no,'$date','$sid','sname',$amt)") or die(mysqli_error());

	 echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Bill Payed Succesfully ')
    window.location.href='payreport.php';
    </SCRIPT>");
			
					/*echo ("<SCRIPT LANGUAGE='JavaScript'>
				   window.alert('Invalid Data')
					window.location.href='javascript:history.go(-1)';
					</SCRIPT>");*/	
	}


	if(isset($_POST['billgen']))
	{
				@extract($_POST);



$ssql=mysqli_query($con,"select * from stud where sid=$sid") or die(mysqli_error());
$stud = mysqli_fetch_assoc($ssql);


$bsql=mysqli_query($con,"select max(bill_no) 'bill' from payment") or die(mysqli_error());
$bill = mysqli_fetch_assoc($bsql);
$bill1=$bill['bill']+1;

$ch=1;
	}

?>





<br>
<?php
if($ch==0)
{?>

	<div class="page-wrapper bg-blue p-t-100 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <h2 class="title">Enter the Student ID :</h2>
                    <form action=" " method="POST">

                  <div class="input-group">
                            <input class="input--style-1" type="text" placeholder="sid" name="sid" required="required">
                        </div>



                        <div class="p-t-20">
                            <button name="billgen" class="btn btn--radius btn--green" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
		
<?php
}

else
if($ch==1)
{
	$pdate=date_create($pdate); 
	$pdate=date_format($pdate,"Y-m-d"); 
?>

	<div class="page-wrapper bg-blue p-t-80 p-b-8 font-robo">
        <div class="wrapper wrapper--w400">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <h2 class="title">Fees Payment</h2>
                    <form method="POST">

                    <?php print"<input type='hidden' name=sid   value='$sid'>";
					     print"<input type='hidden' name=bill_no   value='$bill1'>";
						 print"<input type='hidden' name=sname   value='$stud[firstName]'>";
					
					
					?>
           
                 <div class="row row-space">
                            <div class="col-2">
                            	<p>Bill No</p>
                                <div class="input-group">
							 <input class="input--style-1" type="text" value=<?php echo "$bill1";?> placeholder="Bill No" name="billno" required="required">

								</div>
                            </div>
								<div class="col-2">
                            	<p>Bill Date</p>
                                <div class="input-group">
                                    <input class="input--style-1" type="date" value=<?php echo "$pdate";?> placeholder="end" name="date" required="required">
                                   
                                </div>
                            </div>
                        </div>

						<div class="input-group">
                            <input class="input--style-1" type="text" value=<?php echo $stud['firstName'];?> placeholder="name" name="name" required="required">
                        </div>


                        <div class="input-group">
                            <input class="input--style-1" type="text" placeholder="Amt" name="amt" required="required">
                        </div>


                        
                        

                        <div class="p-t-20">
                            <button name="paye" class="btn btn--radius btn--green" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
		
<?php
}?>








</body>
</html>