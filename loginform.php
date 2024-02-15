<?php include 'header.php'; ?>
<div class="main_container">
<form action="dbconnection.php" method="post">
  <div class="imgcontainer">
    <img src="images/img_avatar2.png" alt="Avatar" class="avatar">
  </div>
  <div class="contain">
     <label for="uname"><b>Login as </b></label>
     <div>
     <input type="radio" name="login_as" id="login_as1" checked value="user"> User
     <input type="radio" name="login_as" id="login_as2" value="admin"> Admin
  </div>

    <label for="uname"><b>Username</b></label>
    <input type="text" class="login_input" placeholder="Enter Username" name="username" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" class="login_input" placeholder="Enter Password" name="password" required>

    <button class="submit_button" type="submit">Login</button>
    <label>
      <input type="checkbox" checked="checked" name="remember">Remember me
    </label>
  </div>

  <div>
    <input type="hidden" name="task" value="login">
    <button type="button" class="cancelbtn">Cancel</button>
    <span class="psw">Forgot <a href="#">password?</a></span>
  </div>
</form>
</div>