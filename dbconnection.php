<?php
session_start();
$servername="localhost";
$dbusername="root";
$dbpassword="";
$dbname  ="schoolmgm";
  
error_reporting(0);

 $conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);


if ($conn->connect_error){
	die ("connection failed:".$conn->connect_error);
}



if(@$_REQUEST['task'] != "")
   $task =  $_REQUEST['task'];
else
	$task = null;




/*switch ($task) {
	case 'student_register':
	student_register();
		break;
	
	case 'student_update':
	student_update();
		break;

	case 'student_delete':
	student_delete();
		break;


	default:
		echo "no action performed";
		break;
}
*/




//echo "connected successfully";
//$sql="CREATE DATABASE myDB";
/*$sql_query="CREATE DATABASE schoolmgm";

if ($conn->query($sql_query) ===TRUE)
{
	echo "Database created succesfully";
}
else {
	echo "<br>Error creating database:  ".$conn->error;
}*/


/*
$table_query   =   "CREATE TABLE students (
	id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	firstname VARCHAR(30) NOT NULL,
	lastname VARCHAR(30) NOT NULL,
	email VARCHAR(50),
	dob date , 
	reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
	)";


if ($conn->query($table_query) === TRUE){
	echo "Table MyStudent created succesfully";
}
else{
	echo "<br>error creating table:  ".$conn->error;
}
*/
function pagination($table,$where=null){

global $servername;
global $dbusername;
global $dbpassword;
global $dbname;


$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);
	if (isset($_GET['pageno'])) {
            $pageno = $_GET['pageno'];
        } else {
            $pageno = 1;
        }

        $no_of_records_per_page = 6;
        $offset = ($pageno-1) * $no_of_records_per_page;
         $total_pages_sql = "SELECT COUNT(*) FROM $table $where";
        $result = mysqli_query($conn,$total_pages_sql);

         $total_rows = mysqli_fetch_array($result)[0];
    
         $total_pages = ceil($total_rows / $no_of_records_per_page);
   
        $sql = "SELECT * FROM $table $where LIMIT $offset, $no_of_records_per_page";

        $res_data = mysqli_query($conn,$sql);
        $data =  array($res_data,$total_pages,$pageno);
        return $data;
}

if($task == "student_register"){
	
 $fname = $_POST['fname'];
 $lname = $_POST['lname'];
 $email = $_POST['email'];
 $class = $_POST['class'];
 $dd    = $_POST['dob_day'];
 $mm    = $_POST['dob_month'];
 $yyyy   = $_POST['dob_year'];
 $gender = $_POST['gender'];
 $category = $_POST['category'];
 $number = $_POST['number'];
 $address = $_POST['address'];
 $subject = $_POST['subject'];
 $dbpassword =$_POST['password'];

    $imgData = $_FILES['photo'];
	$photo_typename = $imgData['type'];
	if ($photo_typename=="image/jpeg" || $photo_typename == "image/png") {
		$photo_name = rand().$imgData['name'];
		$photo_tmpname = $imgData['tmp_name'];
		$target_dir = "images/";
		$target_file = $target_dir.basename($photo_name);
		echo "<br>";
		$uploadOk = 1;
		//echo $imgFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));//check if image file is a actual image or fake image 
		//$check = getimagesize($photo_tmpname);
		//print_r($check);
		if (file_exists($target_file)) {
			echo "sorry file already exists <br>";

			$uploadOk = 0;

		}
	
	}
	else{
		$uploadOk = 0;
		echo "Please upload appropriate file";

	}
	if ($uploadOk==0) {
		echo "Sorry your file was not uploaded <br>";
	}
	else{
		if (move_uploaded_file($photo_tmpname, $target_file)) {
			echo "The file ".basename($photo_name)." has been uploaded <br>";


		$sql = "INSERT INTO students(firstname,lastname,email,class,dob,gender,category,mobile_number,address,subject,photo) VALUES ('".$fname."' , '".$lname."' , '".$email."','".$class."','".$yyyy.$dd.$mm."','".$gender."','".$category."','".$number."','".$address."','".$subject."', '".$target_file."')";

		if ($conn->query($sql) === TRUE){
			setcookie("msg","success_msg",time()+(02));
			header('Location:http://localhost/schoolmgm/registration.php');


		$sql = "INSERT INTO users(username,password,status,level) VALUES ('".$email."' , '".$dbpassword."' ,'0','2')";

		if ($conn->query($sql) === FALSE){
			echo "<br> error:  " . $sql . $conn->error;
		}

		}
		else{
			echo "<br> error:  " . $sql . $conn->error;
		}





		}
		else{
			echo "Sorry,there was an error uploading your file <br>";
		}
	}

}



if($task == "teacher_register"){

 $firstname = $_POST['firstname'];
 $lastname = $_POST['lastname'];
 $fathername = $_POST['fathername'];
 $email = $_POST['email'];
 $dd    = $_POST['dob_day'];
 $mm    = $_POST['dob_month'];
 $yyyy   = $_POST['dob_year'];
 $gender = $_POST['gender'];
 $category = $_POST['category'];
 $number = $_POST['mob'];
 $subject = $_POST['subject'];
 $qualification = $_POST['qualification'];
 $institute = $_POST['institute'];
 $designation = $_POST['designation'];


$sql = "INSERT INTO teachers(firstname,lastname,gender,category,father_name,email,dob,mob,subject,qualification,institute,designation) VALUES ('".$firstname."','".$lastname."','".$gender."','".$category."','".$fathername."','".$email."','".$yyyy.$dd.$mm."','".$number."','".$subject."','".$qualification."','".$institute."','".$designation."')";

		if ($conn->query($sql) === TRUE){
		setcookie("msg","success_msg",time()+(02));

		header('Location: http://localhost/schoolmgm');
		}
		else{
			echo "<br> error:  " . $sql . $conn->error;
		}
}


if($task == "student_delete"){

 	$id = $_REQUEST['id'];
  $sql = " DELETE FROM students WHERE id=".$id."";


		if ($conn->query($sql) === TRUE){
		echo "your data has been succesfully deleted.";

		header('Location: http://localhost/schoolmgm/admin/students_list.php');
		}
		else{
			echo "<br> error:  " . $sql . $conn->error;
		}

}

if($task == "student_update"){

 $id = $_REQUEST['id'];
 $fname = $_POST['fname'];
 $lname = $_POST['lname'];
 $email = $_POST['email'];
 $dd    = $_POST['dob_day'];
 $mm    = $_POST['dob_month'];
 $yyyy   = $_POST['dob_year'];
 $gender = $_POST['gender'];
 $category = $_POST['category'];
 $number = $_POST['number'];
 $address = $_POST['address'];
 $subject = $_POST['subject'];


    $imgData = $_FILES['photo'];
	$photo_typename = $imgData['type'];

if($imgData['name']){


	if ($photo_typename=="image/jpeg" || $photo_typename == "image/png") {
		$photo_name = $imgData['name'];
		$photo_tmpname = $imgData['tmp_name'];
		$target_dir = "images/";
		$target_file = $target_dir.basename($photo_name);
		echo "<br>";
		$uploadOk = 1;
		//echo $imgFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));//check if image file is a actual image or fake image 
		//$check = getimagesize($photo_tmpname);
		//print_r($check);
		if (file_exists($target_file)) {
			echo "sorry file already exists <br>";
			$uploadOk = 0;

		}
	
	}
	else{
		echo "Please upload a correct file";
		header('Location:http://localhost/schoolmgm/admin/student_edit.php?id=<?php echo $id; ?>');
		$uploadOk = 0;

	}
	if ($uploadOk==0) {
		//echo "Sorry your file was not uploaded <br>";
	}
	else{
		if (move_uploaded_file($photo_tmpname, $target_file)) {
			echo "The file ".basename($photo_name)." has been uploaded <br>";

			$sql = "UPDATE students SET firstname = '$fname',lastname='$lname',email = '$email',dob = '$yyyy.$mm.$dd',gender = '$gender',category = '$category',mobile_number = '$number',address = '$address',subject = '$subject',photo = '$target_file' 
		       WHERE id=".$id."";


		if ($conn->query($sql) === TRUE){
		setcookie("msg","update_msg",time()+(02));
		header('Location : http://localhost/schoolmgm/admin/students_list.php');
		}
		else{
			echo "<br> error:  " . $sql . $conn->error;
		}		
		}
		else{
			echo "Sorry,there was an error uploading your file <br>";
		}
	}

}else{

			  $sql = "UPDATE students SET firstname = '$fname',lastname='$lname',email = '$email',dob = '$yyyy.$mm.$dd',gender = '$gender',category = '$category',mobile_number = '$number',address = '$address',subject = '$subject' 
		       WHERE id=".$id."";


		if ($conn->query($sql) === TRUE){
		setcookie("msg","update_msg",time()+(02));

		header('Location : http://localhost/schoolmgm/admin/students_list.php');
		
		}
		else{  
			echo "<br> error:  " . $sql . $conn->error;
		}
}

}

if ($task == "subject_submit"){
  $subject= $_POST['subject'];
  $code= $_POST['code'];

 $sql = "INSERT INTO subject(subject,subject_code) VALUES ('".$subject."','".$code."')";

 if($conn->query($sql)=== TRUE){
setcookie("msg","success_msg",time()+(02));

header('Location: http://localhost/schoolmgm/admin/subject_list.php');

 }
 else {
 	echo "<br> error:  " . $sql . $conn->error;
 }
}
if($task=="subject_update"){
	$id = $_REQUEST['id'];
	$subject= $_POST['subject'];
  	$code= $_POST['code'];

  	 $sql = "UPDATE subject SET subject = '$subject', subject_code = 
  	'$code' WHERE id = ".$id."";



  	if($conn->query($sql)===TRUE){
  	setcookie("msg","update_msg",time()+(02));
  	header('Location: http://localhost/schoolmgm/admin/subject_list.php');
  	}
  	else{
  		echo $conn->connect_error;
  	}
}

if ($task == "subject_delete"){
	$id = $_GET['id'];

	$sql =" DELETE FROM subject WHERE id = ".$id."";

	 if($conn->query($sql)===TRUE){
	 	header('Location: http://localhost/schoolmgm/admin/subject_list.php');
	 }
	 else{
	 	echo $conn->connect_error;
	 }

}
function getSubjects()
{

global $servername;
global $dbusername;
global $dbpassword;
global $dbname;


$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

if ($conn->connect_error){
	die ("connection failed:".$conn->connect_error);
}

  $sql = "SELECT * FROM subject";

  $result = $conn->query($sql);	

  if($result->num_rows >0)
  {
  	 $table = "subject";
  	 $res_data = pagination($table);
     return $res_data;
  }else{
  	return null;
  }
}

function getSubjectByid($id){ 
global $servername;
global $dbusername;
global $dbpassword;
global $dbname;

$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

 $sql = "SELECT * FROM subject where id=".$id."";

  $result = $conn->query($sql);	

  if($result->num_rows >0)
  {

$rows = $result->fetch_assoc();

  	 return $rows;
  }else{
  	return null;
  }

}
function getstudentByid($id){
global $servername;
global $dbusername;
global $dbpassword;
global $dbname;

$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

/*if ($conn->connect_error){
	die ("connection failed:".$conn->connect_error);
}
*/


 $sql = "SELECT * FROM students where id=".$id."";

  $result = $conn->query($sql);	

  if($result->num_rows >0)
  {

$rows = $result->fetch_assoc();

  	 return $rows;
  }else{
  	return null;
  }


}

function getStudents($searchby=null,$search_field=null)
{

global $servername;
global $dbusername;
global $dbpassword;
global $dbname;


$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

if ($conn->connect_error){
	die ("connection failed:".$conn->connect_error);
}
	
  
  $where = "where ";
  if ($searchby=="name" && $search_field !="") {
  	$where .= "firstname ='".$search_field."' || lastname = '".$search_field."'";
  }
   elseif ($searchby=="mobile"  && $search_field !="") {
  	$where .= "mobile_number =".$search_field."";
  }
  elseif ($searchby=="class"  && $search_field !="")
  {
  		$where .= "class =".$search_field.""; 
  }
  else{
  	$where = "";
  	
  }



  $sql = "SELECT * FROM students $where";

  $result = $conn->query($sql);	


  if($result->num_rows >0)
  {

  	 $table = "students";
  	 $res_data = pagination($table,$where);
     return $res_data;

  }else{
  	return null;
  }


}
if ($task == "class_submit"){
  $class= $_POST['class_name'];
  $section= $_POST['section'];

 $sql = "INSERT INTO class (class_name,section) VALUES ('".$class."','".$section."')";

 if($conn->query($sql)=== TRUE){
setcookie("msg","success_msg",time()+(02));

header('Location: http://localhost/schoolmgm/admin/class_list.php');

 }
 else {
 	echo "<br> error:  " . $sql . $conn->error;
 }
}
if($task=="class_update"){
	$id = $_REQUEST['id'];
	$class= $_POST['class_name'];
  	$section= $_POST['section'];

  	 $sql = "UPDATE class SET class_name = '$class', section = 
  	'$section' WHERE id = ".$id."";



  	if($conn->query($sql)===TRUE){
  	setcookie("msg","update_msg",time()+(02));
  	header('Location: http://localhost/schoolmgm/admin/class_list.php');
  	}
  	else{
  		echo $conn->connect_error;
  	}
}
if ($task == "class_delete"){
	$id = $_GET['id'];

	$sql =" DELETE FROM class WHERE id = ".$id."";

	 if($conn->query($sql)===TRUE){
	 	setcookie("msg","delete_msg",time()+(02));
	 	header('Location: http://localhost/schoolmgm/admin/class_list.php');
	 }
	 else{
	 	echo $conn->connect_error;
	 }

}
function getClass(){

global $servername;
global $dbusername;
global $dbpassword;
global $dbname;


$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

if ($conn->connect_error){
	die ("connection failed:".$conn->connect_error);
}

  $sql = "SELECT * FROM class";

  $result = $conn->query($sql);	

  if($result->num_rows >0)
  {
  	$table = "class";
  	 $res_data = pagination($table);
     return $res_data;
  }else{
  	return null;
  }
}
function getClassByid($id){ 
global $servername;
global $dbusername;
global $dbpassword;
global $dbname;

$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

 $sql = "SELECT * FROM class where id=".$id."";

  $result = $conn->query($sql);	

  if($result->num_rows >0)
  {

$rows = $result->fetch_assoc();

  	 return $rows;
  }else{
  	return null;
  }

}
if($task == "teacher_update"){

 $id = $_POST['id'];
 $firstname = $_POST['firstname'];
 $lastname = $_POST['lastname'];
 $fathername = $_POST['fathername'];
 $email = $_POST['email'];
 $dd    = $_POST['dob_day'];
 $mm    = $_POST['dob_month'];
 $yyyy   = $_POST['dob_year'];
 $gender = $_POST['gender'];
 $category = $_POST['category'];
 $number = $_POST['mob'];
 $subject = $_POST['subject'];
 $qualification = $_POST['qualification'];
 $institute = $_POST['institute'];
 $designation = $_POST['designation'];


$sql = "UPDATE teachers SET firstname ='$firstname',lastname = '$lastname',gender='$gender',category ='$category' ,father_name='$fathername',email='$email',dob='0000-00-00',mob='$number',subject='$subject',qualification='$qualification',institute='$institute',designation='$designation' WHERE id=".$id."";
		if ($conn->query($sql) === TRUE){

		setcookie("msg","update_msg",time()+(02));
  		header('Location: http://localhost/schoolmgm/admin/teacher_list.php');
		}
		else{
			echo "<br> error:  " . $sql . $conn->error;
		}
}





function getTeacherByid($id){ 
global $servername;
global $dbusername;
global $dbpassword;
global $dbname;

$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

 $sql = "SELECT * FROM teachers where id=".$id."";

  $result = $conn->query($sql);	

  if($result->num_rows >0)
  {

$rows = $result->fetch_assoc();

  	 return $rows;
  }else{
  	return null;
  }

}

if($task == "teacher_delete"){

 	$id = $_GET['id'];
  $sql = " DELETE FROM teachers WHERE id=".$id."";


		if ($conn->query($sql) === TRUE){
		setcookie("msg","delete_msg",time()+(02));

		header('Location: http://localhost/schoolmgm/admin/teacher_list.php');
		}
		else{
			echo "<br> error:  " . $sql . $conn->error;
		}

}


function getTeachers($searchby=null,$search_field=null)
{

global $servername;
global $dbusername;
global $dbpassword;
global $dbname;


$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

if ($conn->connect_error){
	die ("connection failed:".$conn->connect_error);
}
$where = "where ";
  if ($searchby=="name" && $search_field !="") {
  	$where .= "firstname ='".$search_field."' || lastname = '".$search_field."'";
  }
   elseif ($searchby=="mobile"  && $search_field !="") {
  	$where .= "mobile_number =".$search_field."";
  }
  
  else{
  	$where = "";
  	
  }

  $sql = "SELECT * FROM teachers";

  $result = $conn->query($sql);	

  if($result->num_rows >0)
  {
  	$table = "teachers";
  	 $res_data = pagination($table);
     return $res_data;
  }else{
  	return null;
  }
}

if($task ==  "login")
{
 


 function login($login_as, $username, $password){
global $servername;
global $dbusername;
global $dbpassword;
global $dbname;

$conn = new mysqli($servername,$dbusername,$dbpassword, $dbname);

$sql = "SELECT * FROM users where username= '".$username."' AND password = '".$password."'";

  $result = $conn->query($sql);	

  if($result->num_rows >0)
  {

$rows = $result->fetch_assoc();

  	 return $rows;
  }else{
  	return null;
  }
 
 }
 

 $login_as = $_POST['login_as'];
 $username = $_POST['username'];
 $password = $_POST['password']; 
 
$result  = login($login_as, $username, $password);

if(count($result)>0){
if($result['status'] == 1){


if($result['level'] == 1){
 // echo "you are admin";

$_SESSION["username"] = $username;
//$_SESSION["password"] = $password;   
$msg="msg";
$msg_value=1;
setcookie($msg,$msg_value,time()+(10*1000));
header("Location: http://localhost/schoolmgm/admin/adminhome.php");

  }else{
 echo "you are student";
  }
}else{
	echo "Your profile has been deactivated.";
}
}else{
	echo "Your username or password incorrect.";
	header("Location: http://localhost/schoolmgm?msg=1");
}

}

if($task ==  "logout")
{
 session_unset();	
 session_destroy();

header("Location: http://localhost/schoolmgm");
}


$conn->close();
?>
