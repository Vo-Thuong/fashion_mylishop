<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "fashion_mylishop";

// Kết nối
$conn = mysqli_connect($servername, $username, $password, $database);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>
