<?php

//$sql = "SELECT * FROM `stud` WHERE 1";
//$result = mysqli_query($con, $sql);

	include_once("head.php");

if(isset($_POST['vacated']))
{
@extract($_POST);

$result = mysqli_query($con, "UPDATE stud SET `Status`='Vacated' rno=0 WHERE sid=$sid");
	echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert(' Student Vacated Successfully...')
    window.location.href='stud_details.php';
    </SCRIPT>");

}

if(isset($_POST['update']))
{
@extract($_POST);

$files = $_FILES['pic'];
$filename = $files['name'];
$filrerror = $files['error'];
$filetemp = $files['tmp_name'];
$fileext = explode('.', $filename);
$filecheck = strtolower(end($fileext));
$fileextstored = array('png' , 'jpg' , 'jpeg');
if(in_array($filecheck, $fileextstored))
	{
    $destinationfile = 'images/'.$filename;
    move_uploaded_file($filetemp, $destinationfile);
	}
$result = mysqli_query($con, "UPDATE stud SET `firstName`='$firstName',`lastName`='$lastName',email='$email',ph='$ph',`gender`='$gender',`address`='$address',usnid='$usnid',rno=$rno,deposit=$deposit,dname='$dname' WHERE sid=$sid");

	echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Succesfully Updated')
    window.location.href='stud_details.php';
    </SCRIPT>");
	
}



	$sid = (isset($_GET['sid']) ? $_GET['sid'] : '');
	$sql = "SELECT * from stud WHERE sid=$sid";
	$result = mysqli_query($con, $sql);
	if($result)
		{
	while($res = mysqli_fetch_assoc($result))
	{
	
$firstname = $res['firstName'];
$lastName = $res['lastName'];
$email = $res['email'];
$ph = $res['ph'];
$address = $res['address'];
$usnid = $res['usnid'];
$rno = $res['rno'];
$gender = $res['gender']; 
$dname = $res['dname'];
$deposit = $res['deposit'];
$admin = $res['admin'];
$pic = $res['pic'];

	}
         }

?>

<head>
	<title>Update Student | Admin Panel</title>

    <!-- Icons font CSS-->
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <!-- Font special for pages-->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i" rel="stylesheet">
    <!-- Vendor CSS-->
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="css/main.css" rel="stylesheet" media="all">
</head>

	<form  action="" method="POST"> 
  <div class="page-wrapper bg-blue p-t-100 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
				<div class="row row-space">
	
                    <div class="input-group">
                    <h2 class="title">Update Info</h2>
                        </div>

					    <div class="col-2">
                    <div class="input-group">
					<p> Reg Date :</p>
                   <input class="input--style-1"  type="date" name="admin" required="required" value="<?php echo $admin;?>" >
                      </div> </div> 


                            <div class="col-2">
                                <div class="input-group">
                                     <input class="input--style-1" type="text" name="firstName" value="<?php echo $firstname;?>" >
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
                                    <input class="input--style-1" type="text" name="lastName" value="<?php echo $lastName;?>">
                                </div>
                            </div>
                        </div>



                        <div class="input-group">
                            <input class="input--style-1" type="email"  name="email" value="<?php echo $email;?>">
                        </div>
                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                    <input class="input--style-1" type="text" name="usnid" value="<?php echo $usnid;?>">
                                   
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="input-group">
									<input class="input--style-1" type="text" name="gender" value="<?php echo $gender;?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <input class="input--style-1" type="number" name="ph" value="<?php echo $ph;?>">
                        </div>

                        <div class="input-group">
                            <input class="input--style-1" type="number" name="rno" value="<?php echo $rno;?>">
                        </div>

                        
                         <div class="input-group">
                            <input class="input--style-1" type="text"  name="address" value="<?php echo $address;?>">
                        </div>

                        <div class="input-group">
                            <input class="input--style-1" type="text" name="dname" value="<?php echo $dname;?>">
                        </div>

                        <div class="input-group">
                            <input class="input--style-1" type="text" name="deposit" value="<?php echo $deposit;?>">
                        </div>
						<div class="input-group">
                            <input class="input--style-1" type="file" placeholder="file" name="pic"><?php echo $pic;?>
                        </div>

                        <input type="hidden" name="sid" id="textField" value="<?php echo $sid;?>" required="required"><br><br>
                        <div class="p-t-20">
                            <button class="btn btn--radius btn--green" type="submit" name="update">Submit</button>
							<button class="btn btn--radius btn--green" type="submit" name="vacated">Vacated</button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>


     <!-- Jquery JS-->
    <!-- <script src="vendor/jquery/jquery.min.js"></script>
   
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/datepicker/moment.min.js"></script>
    <script src="vendor/datepicker/daterangepicker.js"></script>

   
    <script src="js/global.js"></script> -->
</body>
</html>
