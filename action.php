<?php

if(isset($_POST['submit'])){
	
	$name= $_POST['fname'];
	$lname=$_POST['lname'];
	$imgData = $_FILES['photo'];
	
	
	$photo_typename = $imgData['type'];
	if ($photo_typename=="image/jpeg" || $photo_typename == "image/png") {
		$photo_name = $imgData['name'];
		$photo_tmpname = $imgData['tmp_name'];
		$target_dir = "/schoolmgm/images/";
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

	}
	if ($uploadOk==0) {
		echo "Sorry your file was not uploaded <br>";
	}
	else{
		if (move_uploaded_file($photo_tmpname, $target_file)) {
			echo "The file ".basename($photo_name)." has been uploaded <br>";
		}
		else{
			echo "Sorry,there was an error uploading your file <br>";
		}
	}

	//$img_type = $_POST['photo'];
	/*if(!empty($name)){
		echo $name;
	}
	else{
		echo "Name is empty <br>";
	}
	if ($lname){
		echo $lname;
	}
	else{
		echo "Last Name is empty";

	}
	//echo $photo;*/
}
?>