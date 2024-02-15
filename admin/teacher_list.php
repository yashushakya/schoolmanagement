<?php
include 'sideheader.php'; 

/*$_COOKIE['msg'];
setcookie("msg","",time());*/
$teachersData =  getTeachers();
$total_pages = $teachersData[1];
$pageno = $teachersData[2];
 
?>


<h1 class="heading">
	<span class="left">
		<button name="add_new" class="add_btn"><a class="text_decoration" href="http://localhost/schoolmgm/teacherform.php">Add New</a></button>
	</span>Teachers List</h1>
<?php 
if ($teachersData[0]->num_rows>0) {

?>
	<TABLE border="1" class="table" >
		<THEAD>
			
		

		<tr>
				<th>S.No.</th>
				<th>Name</th>
			    <th>Gender</th>
				<th>DOB</th>
				<th>Subject</th>
				<th>Qualification</th>
				<th>Designation</th>
				<th>Edit</th>
				<th>Delete</th>
				<th>View</th>
			</tr>
		</THEAD>
		<TBODY>
<?php
if($_REQUEST['searchby'] != "" && $_REQUEST['search_field'] != "")
{
  $searchby= $_GET['searchby'];
  $search_field = $_GET['search_field'];
  $teacherData = getTeachers($searchby, $search_field);
  }else{
	$teacherData =  getTeachers();
 }


if($teachersData != null){
while ($rows = mysqli_fetch_array($teachersData[0])) {

?>

<tr>
				<td><?php echo $rows['id']; ?></td>
				<td><?php echo $rows['firstname']." ".$rows['lastname']; ?></td>
				<td><?php echo $rows['gender']; ?></td>
				<td><?php echo $rows['dob']; ?></td>
				<td><?php echo $rows['subject']; ?></td>
				<td><?php echo $rows['qualification']; ?></td>
				<td><?php echo $rows['designation']; ?></td>
			
			<td><a class="st_edit" href="teacher_edit.php?id=<?php echo $rows['id']; ?>"><img title="edit" class="action_icon" src="../images/edit1.png"></a></td>

			<td><a class="st_delete" href="../dbconnection.php?task=teacher_delete&id=<?php echo $rows['id']; ?>"> <img title="delete" class="action_icon" src="../images/delete.png " ></a></td>

			<td><a class="st_view" href="teacher_view.php?id=<?php echo $rows['id']; ?>"><img title="view" class="action_icon" src="../images/view.png"></a></td>
			</tr>

<?php
}

}
}
else {

	?>

		<div class="error_msg">
			No Records found
		</div>			
<?php			
}
?>		 
			
			</TBODY>
			</TABLE>
			<ul class="pagination">
        <li><a href="?pageno=1">First</a></li>
        <li class="<?php if($pageno <= 1){ echo 'disabled'; } ?>">
            <a href="<?php if($pageno <= 1){ echo '#'; } else { echo "?pageno=".($pageno - 1); } ?>">Prev</a>
        </li>


    <?php

      for($i=1; $i<=$total_pages; $i++){ 

        ?>

      <li class="<?php if($pageno == $i){ echo 'disabled'; } ?>">
            <a href="<?php
             if($pageno == $i){ echo '#'; }
             elseif($pageno > $i){
                 echo "?pageno=".($i);
             }
             else { 
                echo "?pageno=".($pageno + 1);
                 } ?>"><?php echo $i; ?></a>
        </li>

        <?php }  ?>
                <li class="<?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
            <a href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo "?pageno=".($pageno + 1); } ?>">Next</a>
        </li>
        <li><a href="?pageno=<?php echo $total_pages; ?>">Last</a></li>
    </ul>

			<?php include '../footer.php'; ?>