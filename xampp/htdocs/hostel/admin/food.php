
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
  $lsql=mysqli_query($con,"update food set breakfast='$breakfast',lanuch='$lanuch',dinner='$dinner' where days='$days'") ;

echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Food Menu Updated Succesfully ')
    window.location.href='foodreport.php';
    </SCRIPT>");
			
	}


	if(isset($_POST['fedit']))
	{
		@extract($_POST);

	}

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
                 <?php  print"<input type='text' name='days' value='$days'>";?>
            

    

						<div class="input-group">
						<p> BreakFast</p>
                          <?php print" <input class='input--style-1' type='text'  placeholder='Breakfast' name='breakfast' required='required' value='$breakfast'> ";?>
                        </div>     

								<div class="input-group">
								<p> Lunch</p>
                              <?php print"<input class='input--style-1' type='text'  placeholder='lunch' name='lanuch' required='required' value='$lanuch'"; ?> 
                                </div>  </div>


                        <div class="input-group">
						<p> Dinner</p>
                      <?php print" <input class='input--style-1' type='text' placeholder='Dinner' name='dinner' required='required' value='$dinner'> ";?>
                        </div>


                        
                        

                            <center><button name="save" class="btn btn--radius btn--green" type="submit">Submit</button></center>
     
                    </form>
                </div>
            </div>
        </div>
   </div>








</body>
</html>