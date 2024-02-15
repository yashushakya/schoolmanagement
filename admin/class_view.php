<?php
include 'sideheader.php';
$id = $_GET['id'];
$data = getClassByid($id);
?>
<table class="center_form" border="1">
	<tr>
		<td>Class Name</td>
		<td><?php echo $data['class_name']; ?></td>
	</tr>	
	<tr>
		<td>Section</td>
		<td><?php echo $data['section']; ?></td>
	</tr>
	<tr>
		<td></td>
		<td><div class="btn"><a href="http://localhost/schoolmgm/admin/subject_list.php" class="text_decoration back_btn">BACK</a></div></td>
	</tr>
	
</table>