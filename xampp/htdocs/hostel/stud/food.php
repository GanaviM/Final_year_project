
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
    $pdate=date_create($pdate); 
	$fdate=date_format($pdate,"Y-m-d"); 

  $lsql=mysqli_query($con,"select * from  food where days = '$days'");
  $food = mysqli_fetch_assoc($lsql);

?>





<br>

<?php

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
								<input class="input--style-1" type="date" disabled value=<?php echo "$fdate";?> placeholder="fdate" name="fdate" required="required">
							</div>
								</div>
                 
                                <div class="input-group">
                                   <?php  print"<input class='input--style-1' type='text'  placeholder='Breakfast - puliogre, Coffee and milk' name='breakfast' value='$food[dinner]'> ";  ?>
                                </div>
                 
    
						<div class="input-group">
						    <?php  print"<input class='input--style-1' type='text'  placeholder='Lunch - Rice samber, happala' name='lunch' value='$food[breakfast]'>  "; ?>
                   
                        </div>

                        <div class="input-group">
						    <?php  print"<input class='input--style-1' type='text'  placeholder='Dinner - gee rice and curry' name='dinner' value='$food[lanuch]'> "; ?>
                          
                        </div></div>
         
                        

                        <!-- <div class="p-t-20">
                            <center><button name="save" class="btn btn--radius btn--green" type="submit">Submit</button></center>
                        </div> -->
                    </form>
                </div>
            </div>
        </div>
    </div>








</body>
</html>