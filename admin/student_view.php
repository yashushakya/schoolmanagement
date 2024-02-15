<?php
include 'sideheader.php'; 

$id = $_GET['id'];
$studentViewData = getstudentByid($id);
?>
<div class="view_data">
    	<div class="text-center">
    		<?php if($studentViewData['photo'] == "" ){ ?>
    		
            <img src="../images/avatar.jpg" class="img-circle img-thumbnail" alt="No Image">
    		
          <?php  }else{ ?>
            <img src="<?php echo $studentViewData['photo']; ?>" class="img-circle img-thumbnail" alt="avatar">
          <?php    } ?>
      </div>





    <div class="col-md-12">
        	<div class="col-md-6">
                <div class="field">
                <label>First Name :</label>
                <span><?php echo $studentViewData['firstname']; ?> </span>
                </div>
                <div class="field">
                <label>Email :</label>
                <span><?php echo $studentViewData['email']; ?> </span>
                </div>
                <div class="field">
                <label>Gender :</label>
                <span><?php echo $studentViewData['gender']; ?> </span>
                </div>
                <div class="field">
                <label>Subject :</label>
                <span><?php echo $studentViewData['subject']; ?> </span>
                </div>
          </div>
                    
        <div class="col-md-6">
                <div class="field">
                <label>Last Name :</label>
                <span><?php echo $studentViewData['lastname']; ?> </span>
                </div>
                <div class="field">
                <label>Date Of Birth :</label>
                <span><?php echo $studentViewData['dob']; ?> </span>
                </div>
                <div class="field">
                <label>Category :</label>
                <span><?php echo $studentViewData['category']; ?> </span>
                </div>
                <div class="field">
                <label>Class :</label>
                <span><?php echo $studentViewData['class']; ?> </span>
                </div>
        </div>

    </div>
      <div class="clearfix">&nbsp; </div>

        <div class="back_button">
        <a  href="students_list.php"> back</a>
        </div>

  
</div>
