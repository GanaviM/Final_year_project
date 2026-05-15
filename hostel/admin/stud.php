
<?php
	include_once("head.php");

?>
<!DOCTYPE html>
<html>

<head>
    <!-- Title Page-->
    <title>Add Student | Admin Panel</title>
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

<body>
<!-- //********************************************************************************************** -->
<?php
if(isset($_POST['stud_ins']))
	{   
@extract($_POST);

$files = $_FILES['file'];
$filename = $files['name'];
$filrerror = $files['error'];
$filetemp = $files['tmp_name'];
$fileext = explode('.', $filename);
$filecheck = strtolower(end($fileext));
$fileextstored = array('png' , 'jpg' , 'jpeg');

$dsql=mysqli_query($con,"SELECT * FROM stud order by sid desc") or die(mysqli_query());
        $d_arr=mysqli_fetch_assoc($dsql);
		$sid=$d_arr['sid']+1;
if(in_array($filecheck, $fileextstored))
	{

    $destinationfile = 'images/'.$filename;
    move_uploaded_file($filetemp, $destinationfile);

$ins = mysqli_query($con,"INSERT INTO stud (sid,admin,firstName,lastName,email,ph, gender,address,usnid,rno,dname,deposit,pic) VALUES ($sid,'$admin','$firstName','$lastName','$email','$ph','$gender','$address','$usnid',$rno,'$dname',$deposit,'$destinationfile')")or die(mysqli_query());
			if(!$ins)
			{
				 echo ("<SCRIPT LANGUAGE='JavaScript'>
						window.alert('unSuccesfully Registered')window.location.href='javascript:history.go(-1)'; </SCRIPT>");
				$mmsg="<strong><center><font size='' color='#ff0000'><strong>Student Details unsucessfully...</strong></font></center></strong>";
			}
			else
			{
				   echo ("<SCRIPT LANGUAGE='JavaScript'>
					window.alert('Succesfully Registered')
					 window.location.href='http://localhost/hostel/admin/stud_details.php';
						</SCRIPT>");
				
			}

	}
else
		{
$ins = mysqli_query($con,"INSERT INTO stud (sid,admin,firstName,lastName,email,ph, gender,address,usnid,rno,dname,deposit,pic) VALUES($sid,'$admin','$firstName','$lastName','$email','$ph','$gender','$address','$usnid',$rno,'$dname',$deposit,'image/no.jpg')")or die(mysqli_query());
			if(!$ins)
			{
				 echo ("<SCRIPT LANGUAGE='JavaScript'>
						window.alert('unSuccesfully Registered')window.location.href='javascript:history.go(-1)'; </SCRIPT>");
				$mmsg="<strong><center><font size='' color='#ff0000'><strong>Student Details unsucessfully...</strong></font></center></strong>";
			}
			else
			{
				   echo ("<SCRIPT LANGUAGE='JavaScript'>
					window.alert('Succesfully Registered')
					 window.location.href='http://localhost/hostel/admin/stud_details.php';
						</SCRIPT>");
				
			}


		}
}
?>
<!-- <--********************************************************************************************** --> 

<?php $admin=(new DateTime())->format('Y-m-d');?>
    <form action=" " method="POST" enctype="multipart/form-data">
	<center><span><?php if(isset($mmsg)){ echo $mmsg; } ?></span></center>
	<div class="page-wrapper bg-blue p-t-100 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
				
				<div class="row row-space">
	
                    <div class="input-group">
					
                    <h2 class="title">Registration Info</h2>
                        </div>
                          

                    <div class="col-2">
                    <div class="input-group">
					<p> Reg Date :</p>
                       <input class="input--style-1"  type="date" name="admin" value=<?php echo "$admin";?>>
                      </div> </div> </div>

                        <div class="row row-space">
                            <div class="col-2">
                                <div class="input-group">
                                     <input class="input--style-1" type="text" placeholder="First Name" name="firstName" required="required">
                                </div>
                            </div>



                            <div class="col-2">
                                <div class="input-group">
                                    <input class="input--style-1" type="text" placeholder="Last Name" name="lastName" required="required">
                                </div>
                            </div>
                     </div>

 
                        <div class="input-group">
                            <input class="input--style-1" type="email" placeholder="Email" name="email" required="required">
                        </div>  



                        <div class="row row-space">
						
                       <div class="col-2">
                       <div class="input-group">
                            <input class="input--style-1" type="text" placeholder="USNID" name="usnid" required="required">
                        </div></div>

                            

                            <div class="col-2">
                                <div class="input-group">
                                    <div class="rs-select2 js-select-simple select--no-search">
                                        <select name="gender" required="required">
                                            <option  selected="selected">GENDER</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        <div class="select-dropdown"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
 
                        <div class="input-group">
                            <input class="input--style-1" type="text" placeholder="Contact Number" name="ph" required="required" >
                        </div>
                   
				     <div class="input-group">
                            <input class="input--style-1" type="number" placeholder="Room No" name="rno" required="required" >
                        </div>

                        <div class="input-group">
                            <input class="input--style-1" type="text" placeholder="Address" name="address" required="required">
                        </div>

                            <br><br>
                        <div class="input-group">
                            <input class="input--style-1" type="text" placeholder="Department" name="dname" required="required">
                        </div>

                        <div class="input-group">
                            <input class="input--style-1" type="number" placeholder="Advance Deposit Amt" name="deposit">
                        </div>

                        <div class="input-group">
                            <input class="input--style-1" type="file" placeholder="file" name="file">
                        </div>

                        <div class="p-t-20">
                            <input type="submit" class="btn btn--radius btn--green" name='stud_ins' >
							<span><?php if(isset($mmsg)){ echo $mmsg; } ?></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>    
    <!-- Jquery JS-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <!-- Vendor JS-->
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/datepicker/moment.min.js"></script>
    <script src="vendor/datepicker/daterangepicker.js"></script>

    <!-- Main JS-->
    <script src="js/global.js"></script>

</body>

</html>
<!-- end document-->