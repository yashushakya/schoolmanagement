<?php
@session_start();
?>

<div class="topnav">
		<a class="active" href="index.php">Home</a>
		<a href="#about us">About Us</a>
		<a href="#contact us">Contact Us</a>
		<div class="dropdown">
			<button  class="dropbtn">Registration Form 
			<span class="caret"></span>
				
			</button>
			<div class="dropdown-content">
				<a href="teacherform.php">Teacher Registration</a>
				<a href="registration.php">Students Registration</a>
			</div>
		</div>
		<div class="dropdown">
			<button  class="dropbtn">School Management 
				<span class="caret"></span>
				
			</button>
			<div class="dropdown-content">
				<a href="">Feedback</a>
				<a href="">Academic</a>
				<a href="students_list.php">Students List</a>
				<a href="teacher_list.php">Teacher List</a>
			</div>
		</div>
		<div class="login">
			<?php

if(isset($_SESSION['username'])){
	echo "<span style='color:#FFF'>".$_SESSION['username']."</span>";
	 echo '<a class="login" href="dbconnection.php?task=logout">Logout</a>';
}else{
  echo '<a class="login" href="loginform.php">Admin Login</a>';
}
?>
		
		<img src="images/login.jpg" height="40" width="50;">
		</div>
	</div>