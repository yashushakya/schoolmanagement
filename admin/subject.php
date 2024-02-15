<?php
include 'sideheader.php'; 
?>

<script>
 jQuery(document).ready(function($){
  var code = $("#code").val();
  if(isNaN(code)){
    alert("hello");
    return  false;

  }
  });
</script>
	<div class="con_form">
	<form method="post" enctype="multipart/form-data" action="../dbconnection.php">
<div class="subject">
 
	<div>
    <p class="red">* required field</p>
      <label>Subject</label>
      <select class="dropdown1" name="subject" required>
      <option value="">Select Subject</option>
      <?php
      $class = array("Hindi","English","Math","Science","Economics","Geography","History","Sanskrit","Biology","Civis","computer","Drawing","Music","Dance","Art & Craft");
      for($i=0;$i<15;$i++){
      	echo "<option value= '".$class[$i]."'>".$class[$i]."</option>";
      }
      ?>
      </select>
      <em>*</em>
    </div> 
    <span class="errormsg" id="fnameerror">This is Required</span>
    <div>
	<label>Subject Code</label>
	<input class="inputbox" type="text" id="code" name="code" required maxlength="4"> 
    <em>*</em>
    </div>
    <span class="errormsg" id="fnameerror">This is Required</span> 
    <div>
		<label></label>
        <input type="hidden"  name="task" value="subject_submit">
		<input type="submit" value="submit" class="btn" name="submit" id="submit">
	</div> 
</div>	   
</form>
