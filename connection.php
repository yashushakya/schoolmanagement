<?php
$servername="localhost";
$username="root";
$password="";
$conn=New MySQLi ($servername,$username,$password);
if ($conn->connect_error){
	die ("connection failed:".$conn->connect_error);
}
//echo "connected successfully";
$sql="CREATE DATABASE myDB";
if ($conn->query($sql) ===TRUE)
{
	echo "Database created succesfully";
}
else {
	echo "Error creating database:".$conn->error;
}
$sql="CREATE TABLE MyStudent(
	id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	firstname VARCHAR(30) NOT NULL,
	lastname VARCHAR(30) NOT NULL,
	email VARCHAR(50),
	reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
	)";
if ($conn->query ($sql)=== TRUE){
	echo "Table MyStudent created succesfully";
}
else{
	echo "error creating table:".$conn->error;
}
$conn->close();
?>
