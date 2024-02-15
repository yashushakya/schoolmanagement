<?php include 'header.php'; 
$subject = getSubjects();
$className = getClass();

?>
    <div class="main_container">
    	<h1><center>Student Registration form</center></h1>
	<div class="con_form">
	<form method="post" enctype="multipart/form-data" action="dbconnection.php">
		<p class="red">* required field</p>
		<div>
		<label>First Name</label>
		<input class="inputbox" type="text" name="fname" id="fname" placeholder="Enter first name">
		<em>*</em>
		</div>

		<span class="errormsg" id="fnameerror">This is Required</span>


	
		<div>	


		<label>Last Name</label>
		<input type="text" class="inputbox" name="lname" id="lname" placeholder="Enter last name">
		<span class="errormsg" id="lnameerror">This is Required</span>
		<em>*</em>
		</div>
		<div>
		<label>E-mail</label>
		<input type="email" class="inputbox" name="email" id="email" placeholder="Enter E-mail">
		<em>*</em>
		<span class="errormsg" id="emailerror">This is Required</span>
		</div>
		<div>
		<label>Class</label>
		<select class="dropdown1" name="class">
		<option>Select Class</option>	
		<?php
		while ($rows = $className[0]->fetch_assoc()) {
  
      	echo "<option value= '".$rows['class_name']."'>".$rows['class_name']."</option>";
		}
		?>
	</select>
	</div>
		<div>
		<label>Password</label>
		<input type="password" class="inputbox" name="password" id="password">
		</div>
		<div>
		<label>Confirm Password</label>
		<input type="password" class="inputbox" name="confirm_password" id="confirm_password">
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
		<label for="mob">Mob No.</label>
		<input type="number" name="number" class="inputbox" maxlength="10">
		</div>
		<div>
		<label for="address" style="vertical-align:top;">Address</label>
		<textarea id="address" name="address" cols="23" rows="5"></textarea>
		</div>
		<div>
      <label>Subject</label>
      <select class="dropdown1" name="subject">
      <option>Select Subject</option>
      <?php
  

      while ($row = $subject[0]->fetch_assoc()) {
  
      	echo "<option value= '".$row['subject_code']."'>".$row['subject']."</option>";
      
      
  	  }
      ?>
      </select>
</div> 
		<div>
		<label for="photo">Photo:</label>
		<input type="file" class="inputbox" name="photo" id="photo">

		</div>

       <div>
		<label ></label>


		<input type="hidden"  name="task" value="student_register">
		<input type="submit" value="submit" class="btn" name="submit" id="submit">
		</div>
		
</form>
</div>
	
<?php include 'footer.php'; ?>

