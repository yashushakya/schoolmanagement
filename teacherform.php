<?php
include 'header.php'; 
?>
<div class="main_container">
<h1><center>Teacher Registration form</center></h1>
<div class="con_form">

	<form method="post" enctype="multipart/form-data" action="dbconnection.php">
		<p class="red">* required field</p>
		<div>
		<label>First Name</label>
		<input class="inputbox" type="text" name="firstname" id="fname" placeholder="Enter First name">
		<em>*</em>
		</div>
		
		<div>
		<label>Last Name</label>
		<input class="inputbox" type="text" name="lastname" id="lname" placeholder="Enter Last name">
		<em>*</em>
		</div>

		<div>
		<label>Father's Name</label>
		<input type="text" class="inputbox" name="fathername" id="fathername" placeholder="Enter father's Name">
		<span class="errormsg" id="fathernameerror">This is Required</span>
		<em>*</em>
		</div>
		<div>
		<label>Gender</label>
		<input type="radio"  id="gender1" name="gender" value="male">Male			
		<input type="radio"  id="gender2" name="gender" value="female">Female
		<em>*</em>
		<span class="errormsg" id="gendererror">This is Required</span>
		</div>	
		<div>
		<label>Category</label>
		<select name = "category" class="inputbox">
			<option value=""> Select Category </option>
			<option value="gen"> GEN </option>
			<option value="obc"> OBC </option>
			<option value="sc"> SC </option>
			<option value="st"> ST </option>
		</select><em>*</em>
		<span class="errormsg" id="categoryerror">This is Required</span>
		</div>
		<div>
		<label>E-mail</label>
		<input type="email" class="inputbox" name="email" id="email" placeholder="Enter E-mail">
		<em>*</em>
		<span class="errormsg" id="emailerror">This is Required</span>
		</div>
		<div>
		<label>Date of Birth</label>
	
		<select class="dropdown1"  name="dob_day" style="width:60px;">
			<option>Day</option>
			<?php 
			for ($i=1; $i<=31 ; $i++) { 
				
				if ($i<10) {
					echo"<option value='". "0$i"."'>". "0$i"."</option>";
				}
				else{
					echo"<option value='". $i."'>". $i."</option>";
				}
			}
			?>
			</select>
			<select name="dob_month" style="width:70px;">
			<option>Month</option>
			<?php 
			$month = array("Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
			for ($i=1; $i<=12 ; $i++) { 
				echo"<option value='". $i."'>". $month[$i-1]."</option>";
			}
			?>
			</select>
			<select name="dob_year" style="width:70px;">
			<option>Year</option>
			<?php 
			for ($i=2003; $i<=2019 ; $i++) { 
				echo"<option value='". $i."'>". $i."</option>";
			}
			?>
			</select>
			<em>*</em>
			<span class="errormsg" id="doberror">This is Required</span>
	
		</div>
		<div>
		<label for="mob">Mob No.</label>
		<input type="number" name="mob" class="inputbox" maxlength="10">
		</div>
		<div>
		<label for="subject">Subject</label>
		<input type="text" name="subject" class="inputbox" placeholder="Enter subject">
		</div>


	<div>
	<label for="qualification">Qualification</label>
	<input type="text" name="qualification" class="details" placeholder="Enter qualification">
	</div>
	<div>
	<label for="institute">Institute</label>
	<input type="text" name="institute" class="details" placeholder="Enter institute">
	</div>
	<div>
	<label for="designation">Designation</label>
	<input type="text" name="designation" class="details" placeholder="Enter designation">
	</div>
</div>
	<input type="hidden"  name="task" value="teacher_register">
<label></label><input type="submit" value="submit" class="btn" name="submit" id="submit">
</div>
<?php include 'footer.php'; ?>


