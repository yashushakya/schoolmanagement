<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin</title>
<link rel="stylesheet" href="css/admin_css.css">
<link rel="stylesheet" href="css/themify-icons.css">
<link rel="stylesheet" href="../css/style.css">
    <script type="text/javascript" src="../js/jquery.min.js"></script>
<script type="text/javascript">
/*jQuery(document).ready(function($){
$(".nav li").click(function(){
$(this).removeClass("active");
});

});*/
</script>
</head>
<?php
include '../dbconnection.php';
?>
<div class="col-md-12">
    <div class="col-md-2">
        <div class="sidebar_admin">
            <div class="logo">
            <a href="" class="simple_text">School Management</a>
            </div>
            <hr>
            <ul class="nav">
                <li class="active">
                    <a href="adminhome.php">
                        <i class="ti-dashboard"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li>
                    <a href="students_list.php">
                        <i class="ti-user"></i>
                        <p>Students</p>
                    </a>
                </li>
                <li>
                    <a href="feescollection_view.php">
                        <i class="ti-wallet"></i>
                        <p>FeeCollection</p>
                    </a>
                </li>
                <li>
                    <a href="teacher_list.php">
                        <i class="ti-home"></i>
                        <p>Teachers</p>
                    </a>
                </li>
                <li>
                    <a href="class_list.php">
                        <i class="ti-crown"></i>
                        <p>Classes</p>
                    </a>
                </li>
                <li>
                    <a href="sessions_view.php">
                        <i class="ti-key"></i>
                        <p>Sessions</p>
                    </a>
                </li>
                <li>
                    <a href="notices_view.php">
                        <i class="ti-announcement"></i>
                        <p>Notices</p>
                    </a>
                </li>
                 <li>
                    <a href="schoolmoney_view.php">
                        <i class="ti-write"></i>
                        <p>FeeStructure</p>
                    </a>
                </li>
                <li>
                    <a href="classattendance_view.php">
                        <i class="ti-bar-chart-alt"></i>
                        <p>Attendance</p>
                    </a>
                </li>
                <li>
                    <a href="subject_list.php">
                        <i class="ti-bar-chart-alt"></i>
                        <p>Subjects</p>
                    </a>
                </li>

            </ul>
        </div>
    </div>
    <div id="mainpanel" class="col-md-10">
        <div class="main-panel">
            <div class="col-md-12">
                <div class="col-md-9">
                <div class="main_logo">School Management System</div>
                </div>
                <div class="col-md-3">
                    <!-- <div>
                    <a href="" class="admin_login">
                        <i class="ti-user"></i>
                        <p>Admin</p>
                    </a>
                    </div> -->
                    <div id="admin_login" class="dropdown">
                        <button class="admin_btn"><i class="ti-user"></i>
                        <?php
                        if(isset($_SESSION['username'])){
                            echo "<p class='admin_name'>".$_SESSION['username']."</p><span class='caret'></span>";

                        }else{
                          echo '<p class="admin_name">Admin</a><span class="caret"></span>';
                        }
                        ?>                       
                        </button>
                        <div class="admin_content">
                            <a href="../dbconnection.php?task=logout">Sign out</a>
                        </div>
                    </div>
                </div>
            </div>
                <hr>
                <?php
                include 'message.php';
                ?>