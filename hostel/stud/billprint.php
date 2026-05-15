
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
	<title>Payment Leave | Stud Panel | Student Governance</title>
</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">



<?php
	if(isset($_POST['bprint']))
	{
		@extract($_POST);

  $result=mysqli_query($con,"select * from payment where bill_no=$bill_no ") ;
    $stud = mysqli_fetch_assoc($result);

	}


?>



	<div class="page-wrapper bg-blue p-t-100 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <h2 class="title">Fees Payment</h2>
                    <form method="POST">
           
                 <div class="row row-space">
                            <div class="col-2">
                            	<p>Bill No  :<?php echo $stud['bill_no'];?> </p>
                                
                            </div>
								<div class="col-2">
                            	&nbsp;
         
                            </div></div>


						<div class="input-group">
                          &nbsp;
                        </div>
						<div class="input-group">
                           Bill Date : <?php echo $stud['date'];?>
                        </div>
						<div class="input-group">
                           Stud Name  : <?php echo $stud['sname'];?>
                        </div>

                        <div class="input-group">
                           Bill Amt : <?php echo $stud['amt'];?>
                        </div>

							<div class="input-group">
                            Payment Recived 
                        </div>
                        
                        

                        <div class="p-t-20">
                            <button name="paye" onclick="window.print()" class="btn btn--radius btn--green" type="submit">Print</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
		








</body>
</html>