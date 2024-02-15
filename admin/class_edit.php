<?php
include 'sideheader.php';
$id = $_GET['id'];
$Data = getClassByid($id);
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
						$class_value = $Data['class_name'];
						$className = array('nursery' =>"Nursery", 'kg1' =>"Kg1",'kg2' =>"Kg2");
						foreach ($className as $key => $class) {
							if ($class_value== $key) {
								$select = "selected";
							}else{$select = "";}
						echo "<option value = '".$key."' ".$select."> $class </option>";
						}

						for ($i=1; $i<13 ; $i++) { 
							if ($class_value== $i) {
								$select = "selected";
							}else{$select = "";}
						echo "<option value = '".$i."' ".$select."> $i </option>";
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
					$section_value = $Data['section'];
					$section = array("A","B","C");
					foreach ($section as $key => $sec) {
						if ($section_value== $sec) {
								$select = "selected";
							}else{$select = "";} 
						echo "<option value='".$sec."' ".$select.">$sec</option>";
					}
					
					?>

				</select>
				</td>
		</tr>
		<tr>
			<td>
		<input type="hidden"  name="task" value="class_update">
		<input type="hidden"  name="id" value="<?php echo $Data['id']; ?>">
		<label></label>
		</td>
		<td>
		<input type="submit" value="submit" class="btn" name="submit" id="submit">
		</td>
		</table>
	</form>
</div>