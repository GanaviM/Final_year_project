<?php

require_once ('db.php');
echo "rasddddddddddddd23333";  
if(isset($_POST['stud_ins']))
	{   
@extract($_POST);

$gender = $_POST['gender']; 
$firstname = $_POST['firstName'];
$lastName = $_POST['lastName'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$address = $_POST['address'];
$usnid = $_POST['usnid'];
$rno = $_POST['rno'];
$dept = $_POST['dept'];
$dep = $_POST['dep'];
$admin = $_POST['admin'];
$files = $_FILES['file'];
$filename = $files['name'];
$filrerror = $files['error'];
$filetemp = $files['tmp_name'];
$fileext = explode('.', $filename);
$filecheck = strtolower(end($fileext));
$fileextstored = array('png' , 'jpg' , 'jpeg');

$dsql=mysqli_query($conn,"SELECT * FROM students order by sid desc");
        $d_arr=mysqli_fetch_assoc($dsql);
		$sid=$d_arr['sid']+1;

echo $sid;
echo $gender ;
echo $firstname ;
echo $lastName ;
echo $email ;
echo $contact ;
echo $address ;
echo $usnid ;
echo $rno ;
echo $dept;
echo $dep ;
echo $admin ;
echo $files;


if(in_array($filecheck, $fileextstored))
	{

    $destinationfile = 'images/'.$filename;
    move_uploaded_file($filetemp, $destinationfile);
echo $destinationfile;
echo "1111111111111111111111111111";
$ins = mysqli_query($conn,"INSERT INTO students(sid, admin,`firstName`, `lastName`, `email`, `gender`, `contact`, `rno`,  `address`, usnid,`dept`, `dep`, `pic`) VALUES ($sid,'$admin','$firstname','$lastName','$email','$gender','$contact',$rno,'$address','$usnid','$dept',$dep,'$destinationfile')");


if(!$ins){
    
    echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Succesfully Registered66333')"
    );
    //window.location.href='..//viewemp.php';</SCRIPT>"header("Location: ..//aloginwel.php");
}

else{
 /*  echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Failed to Registere')
    window.location.href='javascript:history.go(-1)';
    </SCRIPT>");*/
}

}

else{
	echo "22222222222222222222222222222";
 $sql = "INSERT INTO students(sid, admin,`firstName`, `lastName`, `email`, `gender`, `contact`, `rno`,  `address`, usnid,`dept`, `dep`, `pic`) VALUES ($sid,'$admin','$firstname','$lastName','$email','$gender','$contact',$rno,'$address','$usnid','$dept',$dep,'images/no.jpg')";    
$result = mysqli_query($conn, $sql);

if(($result) == 1){
    
    echo ("<SCRIPT LANGUAGE='JavaScript'>
    window.alert('Succesfully Registered6322')
    window.location.href='..//viewemp.php';
    </SCRIPT>");
    //header("Location: ..//aloginwel.php");
}

// else{
//     echo ("<SCRIPT LANGUAGE='JavaScript'>
//     window.alert('Failed to Registere')
//     window.location.href='javascript:history.go(-1)';
//     </SCRIPT>");
// }
}

	}




?>