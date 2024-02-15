<?php
include 'sideheader.php';
?>

<div class="con_form">

	<form method="post" enctype="multipart/form-data" action="../dbconnection.php">
		<table border="1" class="center_form">
			<tr>
				<td>
					<label>Class Name</label>
				</td>
				<td>
					<select class="dropdown1" name="class_name" required>
						<option value="">Select</option>
						<?php 
						$className = array('nursery' =>"Nursery", 'kg1' =>"Kg1",'kg2' =>"Kg2");
						foreach ($className as $key => $class) {
						echo "<option value = '".$key."'> $class </option>";
						}
						for ($i=1; $i<13 ; $i++) { 
						echo "<option value = '".$i."'> $i </option>";
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td><label>Section</label></td>
				<td><select class="dropdown1" name="section" required>
					<option value="">Select</option>
					<?php 
					$section = array("A","B","C");
					foreach ($section as $key => $sec) {
						echo "<option value='".$sec."'>$sec</option>";
					}
					
					?>

				</select>
				</td>
		</tr>
		<tr>
			<td>
		<input type="hidden"  name="task" value="class_submit">
		<label></label>
		</td>
		<td>
		<input type="submit" value="submit" class="btn" name="submit" id="submit">
		</td>
		</table>
	</form>
</div>