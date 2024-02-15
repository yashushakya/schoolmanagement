<?php
include 'sideheader.php';
$classData = getClass();
$total_pages = $classData[1];
$pageno = $classData[2];
?>
<h1 class="heading"><span class="left">
		<button name="add_new" class="add_btn"><a class="text_decoration" href="class_form.php">Add New</a></button>
	</span> Class List </h1>
	<?php
if ($classData[0]->num_rows>0) {
	
?>
<table border="1" class="table">
	<tr>
		<th>S.No</th>
		<th>Class Name</th>
		<th>Section</th>
		<th>Edit</th>
		<th>Delete</th>
		<th>View</th>
		
	</tr>

	<?php
	while ($rows = $classData[0]->fetch_assoc()) {
	?>
		<tr>
				<td><?php echo $rows['id']; ?></td>
				<td><?php echo $rows['class_name']; ?></td>
				<td><?php echo $rows['section'] ?></td>
				<td><a class="text_decoration" href="class_edit.php?id=<?php echo $rows['id']; ?>"><img title="edit" class="action_icon" src="../images/edit1.png"></a></td>

				<td><a class="text_decoration" href="../dbconnection.php?task=class_delete&id=<?php echo $rows['id'] ?>"><img title="delete" class="action_icon" src="../images/delete.png " ></a></td>

				<td><a class="text_decoration" href="class_view.php?id=<?php echo $rows['id'] ?>"><img title="view" class="action_icon" src="../images/view.png"></a></td>
				
		</tr>
		<?php

	}?>

</table>
<?php
}
else{
	echo "<div class='error_msg'>
			No Records found
		</div>";
}
?>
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