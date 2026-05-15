
<?php
	include_once("head.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/stylelogin.css">
	<link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet">
	<!-- Icons font CSS-->
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <!-- Font special for pages-->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i" rel="stylesheet">

    <!-- Vendor CSS-->
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="main.css" rel="stylesheet" media="all">

</head>
<body style="background: url('../image/studmain.jpg');background-size: 100%">


<div class="divider"></div>

    <!-- <form id = "registration" action="edit.php" method="POST"> -->
  <div class="page-wrapper bg-blue p-t-90 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <h2 class="title">My Profile Info 
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					
					<img src="../admin/<?php echo $stud['pic'];?>" height = 100px width = 100px border=1px ></h2>
                    <form method="POST" >

                        
                         
                    


                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                  <p>Name</p>
                                     <input class="input--style-1" type="text" name="Name" value="<?php echo  $stud['firstName'].  $stud['lastName'];?>" readonly >
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                  <p>Hostel SID</p>
                                    <input class="input--style-1" type="text" name="sid" value="<?php echo $stud['sid'];?>" readonly>
                                </div>
                            </div>
                        </div>





                        <div class="input-group">
                          <p>Email</p>
                            <input class="input--style-1" type="email"  name="email" value="<?php echo  $stud['email'];?>" readonly>
                        </div>

                           <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                <p>Usn</p>
                                    <input class="input--style-1" type="text" name="usnid" value="<?php echo $stud['usnid'];?>">
                                   
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                <p>Gender</p>
									<input class="input--style-1" type="text" name="gender" value="<?php echo $stud['gender'];?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="input-group">
                        <p>Contact No</p>
                            <input class="input--style-1" type="number" name="ph" value="<?php echo $stud['ph'];?>">
                        </div>

                        <div class="input-group">
                        <p>Room No</p>
                            <input class="input--style-1" type="number" name="rno" value="<?php echo $stud['rno'];?>">
                        </div>

                        
                         <div class="input-group">
                         <p>Address</p>
                            <input class="input--style-1" type="text"  name="address" value="<?php echo $stud['address'];?>">
                        </div>

                        <div class="input-group">
                        <p>Department</p>
                            <input class="input--style-1" type="text" name="dname" value="<?php echo $stud['dname'];?>">
                        </div>

                        <div class="input-group">
                        <p>Deposit</p>
                            <input class="input--style-1" type="text" name="deposit" value="<?php echo $stud['deposit'];?>">
                        </div>

                        <!-- <input type="hidden" name="sid" id="textField" value="<?php echo $sid;?>" required="required"><br><br>
                        <div class="p-t-20">
                            <button class="btn btn--radius btn--green" type="submit" name="update">Submit</button>
                        </div> -->
                        
                    </form>
                </div>
            </div>
        </div>
    </div>








</body>
</html>