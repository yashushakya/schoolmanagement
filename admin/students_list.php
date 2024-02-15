<?php
include 'sideheader.php'; 
?>
<?php
/*
$cookie_msg="msg";
$cookie_value2="auth";
setcookie($msg,$msg_value2,time()+(86400*10));

if(!isset($_SESSION['username'])){
	header("Location: http://localhost/schoolmgm/loginform.php?msg=auth");
}
else{
print_r($studentData);
*/

?>	

	<h1 class="heading">STUDENTS LIST</h1>

	<div class="search_box col-md-12">
		<div class="col-md-6">
		<form action="">
	<label>Search</label> 
	<input class="search_field" name="search_field" type="text">
	</div>
	<div class="col-md-6">
		<label>Search By</label> 
		<input type="radio" value="name" name="searchby">Name
		<input type="radio" value="mobile" name="searchby">Mobile
		<input type="radio" value="class" name="searchby">Class
	<input type="submit" class="search_button" value="search">

</div>
	</form>
	</div>
<div class="student_list_container">
	<TABLE border="1" class="table">
		<THEAD>
		
		<tr>
				<th>S.No.</th>
				<th>Name</th>
				<th>Class</th>
				<th>DOB</th>
				<th>Category</th>
				<th>Mob</th>
				<th>Subject</th>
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
  $studentData = getStudents($searchby, $search_field);
  $total_pages = $studentData[1];
	$pageno = $studentData[2];

}else{
	$studentData =  getStudents();
	$total_pages = $studentData[1];
	$pageno = $studentData[2];
}


if($studentData != null){
while ($rows = mysqli_fetch_array($studentData[0])) {
?>

<tr>
				<td><?php echo $rows['id']; ?></td>
				<td><?php echo $rows['firstname']." ".$rows['lastname']; ?></td>
				<td><?php echo $rows['class']; ?></td>
				<td><?php echo $rows['dob']; ?></td>
				<td><?php echo $rows['category']; ?></td>
				<td><?php echo $rows['mobile_number']; ?></td>
				<td><?php echo $rows['subject']; ?></td>
			
			<td><a class="st_edit" href="student_edit.php?id=<?php echo $rows['id']; ?>"><img title="edit" class="action_icon" src="../images/edit1.png"></a></td>
			<td><a class="st_delete" href="../dbconnection.php?task=student_delete&id=<?php echo $rows['id']; ?>"><img title="delete" class="action_icon" src="../images/delete.png " ></a></td>
			<td><a class="st_view" href="student_view.php?id=<?php echo $rows['id']; ?>"><img title="view" class="action_icon" src="../images/view.png"></a></td>
			</tr>

<?php
}

}

?>		
			
			</TBODY>
			</TABLE>
</div>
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
            $searchby= $_GET['searchby'];
  			$search_field = $_GET['search_field'];
            if($_REQUEST['searchby'] != "" && $_REQUEST['search_field'] != ""){
            	if($pageno == $i){ echo '#'; }
             elseif($pageno > $i){
                 echo "?pageno=".($i)."&search_field=".($search_field)."&searchby=".($searchby);
             }
             else { 
                echo "?pageno=".($pageno + 1)."&search_field=".($search_field)."&searchby=".($searchby);
                 }
            	}
            	else{
             if($pageno == $i){ echo '#'; }
             elseif($pageno > $i){
                 echo "?pageno=".($i);
             }
             else { 
                echo "?pageno=".($pageno + 1);
                 } }?>"><?php echo $i; ?></a>
        </li>

        <?php }  ?>
                <li class="<?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
            <a href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo "?pageno=".($pageno + 1); } ?>">Next</a>
        </li>
        <li><a href="?pageno=<?php echo $total_pages; ?>">Last</a></li>
    </ul>