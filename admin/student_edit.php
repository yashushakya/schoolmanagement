<?php 
 include 'sideheader.php'; 
$student_id = $_GET['id'];
$data = getstudentByid($student_id);

?>


	<div class="con_form">
	<form method="post" enctype="multipart/form-data" action="../dbconnection.php">
		<p class="red">* required field</p>
		<div>
		<label>First Name</label>
		<input class="inputbox" type="text" name="fname" value="<?php echo $data['firstname'];?>" id="fname" placeholder="Enter first name">
		<em>*</em>
		</div>
		<span class="errormsg" id="fnameerror">This is Required</span>
		<div>
		<label>Last Name</label>
		<input type="text" class="inputbox" name="lname" id="lname" value="<?php echo $data['lastname'];?>" placeholder="Enter last name">
		<span class="errormsg" id="lnameerror">This is Required</span>
		<em>*</em>
		</div>
		<div>
		<label>E-mail</label>
		<input type="email" class="inputbox" name="email" value="<?php echo $data['email'];?>" id="email" placeholder="Enter E-mail">
		<em>*</em>
		<span class="errormsg" id="emailerror">This is Required</span>
		</div>

		<div>
		<label>Class</label>
		<select class="dropdown1" name="class" value="<?php echo $data['class'];?>">
		<option>Select Class</option>	
		<?php
		for ($i=1;$i<=12;$i++){
			$class= $data['class'];

			if ($class==$i) {
				$select="selected";
			}
			else{
				$select="";
			}
			echo "<option $select value='".$i."'>" .$i."</option>";
		}
		?>
		</select>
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
		<input type="radio"  id="gender1" name="gender" <?php echo $checked_gender1; ?> value="male">Male			
		<input type="radio"  id="gender2" name="gender" <?php echo $checked_gender2; ?> value="female">Female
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
		<label for="mob">Mob No.</label>
		<input type="number" name="number" class="inputbox" value="<?php echo $data['mobile_number'];?>" maxlength="10">
		</div>
		<div>
		<label for="address" style="vertical-align:top;">Address</label>
		<textarea id="address" name="address" cols="23" rows="5"><?php echo $data['address'];?></textarea>
		</div>
		<div>
		<label for="subject">Subject</label>
		 <select class="dropdown1" name="subject">
      <option>Select Subject</option>
      <?php
      $class = array("Hindi","English","Math","Science","Economics","Geography","History","Sanskrit","Biology","Civis","computer","Drawing","Music","Dance","Art & Craft");

      foreach ($class as $key => $sub) {
      	echo "<option value= '".$sub."'>".$sub."</option>";
      
      }
      ?>
      </select>
		</div>
		<div>
		<label for="photo">Photo:</label>
		<input type="file" class="inputbox" name="photo" id="photo" required value="<?php $data['photo'] ?>">
		</div>
		<div>
		<?php $src = $data['photo'] ?>

			<img src="../<?php echo $src; ?>" height="200" width="200">
		</div>

       <div>
		<label ></label>


		<input type="hidden"  name="task" value="student_update">
		<input type="hidden"  name="id" value="<?php echo $data['id']; ?>">
		<input type="submit" value="Submit" class="btn" name="submit" id="submit">
		</div>
		
</form>
</div>
	

