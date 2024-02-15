<?php
include 'sideheader.php';
$id = $_GET['id'];
$data = getSubjectByid($id);

?>

	<div class="con_form">
	<form method="post" enctype="multipart/form-data" action="../dbconnection.php">
<div class="subject">
 
	<div>
      <label>Subject</label>
      <select class="dropdown1" name="subject">
      <option>Select Subject</option>
      <?php
      $class = array("Hindi","English","Math","Science","Economics","Geography","History","Sanskrit","Biology","Civis","computer","Drawing","Music","Dance","Art & Craft");

      for($i=0;$i<15;$i++){
        $class_data = $data['subject'];
        if ($class_data == $class[$i]) {
          $selected = "selected";
        }
        else{
           $selected = "";
        }
      	echo "<option $selected value= '".$class[$i]."'>".$class[$i]."</option>";
      }
      ?>
      </select>
    </div> 
    <div>
	<label>Subject Code</label>
	<input class="inputbox" type="number" value="<?php echo $data['subject_code']; ?>" name="code"> 
    </div> 
    <div>
		<label></label>
        <input type="hidden"  name="task" value="subject_update">
        <input type="hidden"  name="id" value="<?php echo $data['id']; ?>">
		<input type="submit" value="submit" class="btn" name="submit" id="submit">
	</div> 
</div>	   
</form>
