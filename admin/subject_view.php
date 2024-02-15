<?php
include 'sideheader.php';
$id = $_GET['id'];
$data = getSubjectByid($id);
?>

<!-- <div class="col-md-12">
<div class="col-md-6"> 
<label>SUBJECT : </label>
<span><?php //echo $data['subject']; ?></span>
</div>
<div class="col-md-6">
<label>SUBJECT CODE :</label>
 <span><?php //echo $data['subject_code']; ?></span>
</div>
</div> -->
<table class="center_form" border="1">
	<tr>
		<td>SUBJECT</td>
		<td><?php echo $data['subject']; ?></td>
	</tr>	
	<tr>
		<td>SUBJECT CODE</td>
		<td><?php echo $data['subject_code']; ?></td>
	</tr>
	<tr>
		<td></td>
		<td><div class="btn"><a href="http://localhost/schoolmgm/admin/subject_list.php" class="text_decoration back_btn">BACK</a></div></td>
	</tr>
	
</table>