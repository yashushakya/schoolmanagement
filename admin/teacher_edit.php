<?php 

include 'sideheader.php'; 
$teacher_id = $_GET['id'];
$data = getTeacherByid($teacher_id);
?>

<div class="con_form">

	<form method="post" enctype="multipart/form-data" action="../dbconnection.php">
		<p class="red">* required field</p>
		<div>
		<label>First Name</label>
		<input class="inputbox" type="text" name="firstname" id="firstname" value="<?php echo $data['firstname'];?>" placeholder="Enter First name">
		<em>*</em>
		</div>
		
		<div>
		<label>Last Name</label>
		<input class="inputbox" type="text" name="lastname" id="lastname" value="<?php echo $data['lastname'];?>" placeholder="Enter Last name">
		<em>*</em>
		</div>

		<div>
		<label>Father's Name</label>
		<input type="text" class="inputbox" name="fathername" id="fathername" value="<?php echo $data['father_name'];?>" placeholder="Enter father's Name">
		<span class="errormsg" id="fathernameerror">This is Required</span>
		<em>*</em>
		</div>
		<div>
		<label>Gender</label>
		<?php 
		$checked_gender1 = null;
		$checked_gender2 = null;

		if($data['gender'] == "male")
		{
			$checked_gender1 = "checked";
		}else{
			$checked_gender2 = "checked";
		}
		?>

		<input type="radio"  id="gender1" name="gender"<?php echo $checked_gender1; ?> value="male">Male			
		<input type="radio"  id="gender2" name="gender"<?php echo $checked_gender2; ?> value="female">Female
		<em>*</em>
		<span class="errormsg" id="gendererror">This is Required</span>
		</div>	
		<div>
		<label>Category</label>

		<?php 
		$selected_category1 = null;
		$category = array('gen'=>"GEN",'obc'=>"OBC",'sc'=>"SC",'st'=>"ST");

		?>

		<select name = "category" class="inputbox">
			<option value=""> Select Category </option>
			 
			 <?php
					$selected_category = null;
				   foreach ($category as $val => $label) {
					if($data['category']  == $val){
						$selected_category = "selected";
					}else{
						$selected_category = null;
					}

			 ?>
				<option <?php echo $selected_category; ?>  value="<?php echo $val; ?>"> <?php echo $label; ?> </option>
	

	<?php		
		}

          ?>

		</select><em>*</em>
		<span class="errormsg" id="categoryerror">This is Required</span>
		</div>
		<div>
		<label>E-mail</label>
		<input type="email" class="inputbox" name="email" value="<?php echo $data['email'];?>" id="email" placeholder="Enter E-mail">
		<em>*</em>
		<span class="errormsg" id="emailerror">This is Required</span>
		</div>
		<div>
		<label>Date of Birth</label>
<?php

$dateData =  explode("-", $data['dob']);
$day = $dateData[2];
$month = $dateData[1];
$year = $dateData[0];

?>	
		<select class="dropdown1"  name="dob_day" style="width:60px;">
			<option>Day</option>
			<?php 
			for ($i=1; $i<=31 ; $i++) { 
				
       if($day == $i)
       {
       	$daySelected = "selected";
       }else{
       	$daySelected = null;
       }


				if ($i<10) {
					echo "<option $daySelected  value='". "0$i"."'>". "0$i"."</option>";
				}
				else{
					echo "<option $daySelected  value='". $i."'>". $i."</option>";
				}
			}
			?>
			</select>

			<select name="dob_month" style="width:70px;">

			<option>Month</option>
			<?php 
			 
			$months = array("Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
			for ($i=1; $i<=12 ; $i++) { 

				if($month == $i)
		       {
		       	$monthSelected = "selected";
		       }else{
		       	$monthSelected = null;
		       }
				echo"<option $monthSelected value='". $i."'>". $months[$i-1]."</option>";
			}
			?>
			</select>
			<select name="dob_year" style="width:70px;">
			<option>Year</option>
			<?php 
			for ($i=2003; $i<=2025 ; $i++) { 

				if($year == $i)
		       {
		       	$yearSelected = "selected";
		       }else{
		       	$yearSelected = null;
		       }
				echo"<option $yearSelected value='". $i."'>". $i."</option>";
			}
			?>
			</select>
			<em>*</em>
			<span class="errormsg" id="doberror">This is Required</span>
	
		</div>
		<div>
		<label for="mob">Mob No.</label>
		<input type="number" name="mob" value="<?php echo $data['mob'];?>" class="inputbox" maxlength="10">
		</div>
		<div>
		<label for="subject">Subject</label>
		<input type="text" name="subject" value="<?php echo $data['subject'];?>" class="inputbox" placeholder="Enter subject">
		</div>


	<h1><center>Education details</center></h1>
	<div>
	<label for="qualification">Qualification</label>
	<input type="text" name="qualification" value="<?php echo $data['qualification'];?>" class="details" placeholder="Enter qualification">
	</div>
	<div>
	<label for="institute">Institute</label>
	<input type="text" name="institute" value="<?php echo $data['institute'];?>" class="details" placeholder="Enter institute">
	</div>
	<div>
	<label for="designation">Designation</label>
	<input type="text" name="designation" value="<?php echo $data['designation'];?>" class="details" placeholder="Enter designation">
	</div>
</div>
	<input type="hidden"  name="task" value="teacher_update">
	<input type="hidden"  name="id" value="<?php echo $data['id']; ?>">
<input type="submit" value="submit" class="btn" name="submit" id="submit">
<?php include 'footer.php'; ?>

