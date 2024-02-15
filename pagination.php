<html>
<head>
    <title>Pagination</title>
    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body>
    <?php

        if (isset($_GET['pageno'])) {
            $pageno = $_GET['pageno'];
        } else {
            $pageno = 1;
        }

        $no_of_records_per_page = 2;
        $offset = ($pageno-1) * $no_of_records_per_page;

        $conn = mysqli_connect("localhost","root","","schoolmgm");
        // Check connection
        if (mysqli_connect_errno()){
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            die();
        }

        $total_pages_sql = "SELECT COUNT(*) FROM students";
        $result = mysqli_query($conn,$total_pages_sql);
         $total_rows = mysqli_fetch_array($result)[0];
    
         $total_pages = ceil($total_rows / $no_of_records_per_page);

        $sql = "SELECT * FROM students LIMIT $offset, $no_of_records_per_page";

        $res_data = mysqli_query($conn,$sql);
?>
    <TABLE border="1" >
        <THEAD>
            
        

        <tr>
                <th>S.No.</th>
                <th>Name</th>
                <th>E-mail</th>
                <th>DOB</th>
                <th>Category</th>
                <th>Mob</th>
                <th>Subject</th>
                <th colspan="3">Action</th>
            </tr>
        </THEAD>
        <TBODY>

<?php
        while($rows = mysqli_fetch_array($res_data)){
            ?>
<tr>
                <td><?php echo $rows['id']; ?></td>
                <td><?php echo $rows['firstname']." ".$rows['lastname']; ?></td>
                <td><?php echo $rows['email']; ?></td>
                <td><?php echo $rows['dob']; ?></td>
                <td><?php echo $rows['category']; ?></td>
                <td><?php echo $rows['mobile_number']; ?></td>
                <td><?php echo $rows['subject']; ?></td>
            
            <td><a class="st_edit" href="student_edit.php?id=<?php echo $rows['id']; ?>">Edit</a></td>
            <td><a class="st_delete" href="../dbconnection.php?task=student_delete&id=<?php echo $rows['id']; ?>">Delete</a></td>
            <td><a class="st_view" href="student_view.php?id=<?php echo $rows['id']; ?>">View</a></td>
            </tr>       
       <?php  }
        mysqli_close($conn);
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
</body>
</html>