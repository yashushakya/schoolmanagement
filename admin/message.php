<?php
error_reporting(0);
$msg = $_COOKIE['msg'];

if ($msg=="success_msg" ) {
	?>
<div>
	<p class="success_msg"> Data has been inserted successfully </p>
</div>
<?php
}
if ($msg=="update_msg" ) {
	?>
<div>
	<p class="success_msg"> Data has been updated successfully </p>
</div>
<?php
}
if ($msg=="delete_msg" ) {
	?>
<div>
	<p class="success_msg"> Data has been deleted successfully </p>
</div>
<?php
}
?>
