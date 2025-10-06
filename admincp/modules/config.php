<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "quan_ly_kho"; 

// $servername = "sql311.infinityfree.com"; 
// $username = "if0_40042298"; 
// $password = "xGfNiRnsfg"; 
// $dbname = "if0_40042298_quan_ly_kho"; 
// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>