<?php
include 'sideheader.php'; 

$id = $_GET['id'];
$teacherViewData = getteacherByid($id);
?>
<div class="view_data">
    	<div class="text-center">
    		<?php if($teacherViewData['photo'] == "" ){ ?>
    		
            <img src="../images/avatar.jpg" class="img-circle img-thumbnail" alt="No Image">
    		
          <?php  }else{ ?>
            <img src="<?php echo $teacherViewData['photo']; ?>" class="img-circle img-thumbnail" alt="avatar">
          <?php    } ?>
      </div>





    <div class="col-md-12">
        	<div class="col-md-6">
                <div class="field">
                <label>First Name :</label>
                <span><?php echo $teacherViewData['firstname']; ?> </span>
                </div>
                <div class="field">
                <label>Email :</label>
                <span><?php echo $teacherViewData['email']; ?> </span>
                </div>
                <div class="field">
                <label>Gender :</label>
                <span><?php echo $teacherViewData['gender']; ?> </span>
                </div>
                <div class="field">
                <label>Subject :</label>
                <span><?php echo $teacherViewData['subject']; ?> </span>
                </div>
                 <div class="field">
                <label>Designation :</label>
                <span><?php echo $teacherViewData['designation']; ?> </span>
                </div>
          </div>
                    
        <div class="col-md-6">
                <div class="field">
                <label>Last Name :</label>
                <span><?php echo $teacherViewData['lastname']; ?> </span>
                </div>
                <div class="field">
                <label>Date Of Birth :</label>
                <span><?php echo $teacherViewData['dob']; ?> </span>
                </div>
                <div class="field">
                <label>Category :</label>
                <span><?php echo $teacherViewData['category']; ?> </span>
                </div>
                <div class="field">
                <label>Qualification :</label>
                <span><?php echo $teacherViewData['qualification']; ?> </span>
                </div>
                <div class="field">
                <label>Institute :</label>
                <span><?php echo $teacherViewData['institute']; ?> </span>
                </div>
        </div>

    </div>
      <div class="clearfix">&nbsp;</div>

        <div class="back_button">
        <a  href="teacher_list.php"> back</a>
        </div>

  
</div>
