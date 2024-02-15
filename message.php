
<div class="msg-box" id="msg-box">
<?php
error_reporting(0);
echo $msg = $_COOKIES['msg'];

if ($msg==1) {
?>  
<div class="success_msg" id="msg_close">
	<span>You are authorised successfully
	 <input type="button" onclick="document.getElementById('msg_close').style.display='none';" class="msg_close" data-dismiss="alert" value="&times;" aria-label="Close">
	</span>
</div>
<?php } 

if($msg=="auth"){
?>
<div class="error_msg">
	<p>You are not authorised to view this page</p>
</div>
<?php } ?>
</div>
