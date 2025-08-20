<?php
session_start();
require_once('model/connect.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['id-user'])) {
    header("location: login.php");
    exit();
}

$id = $_SESSION['id-user'];

// Lấy dữ liệu từ form
$fullname = $_POST['fullname'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';
$gender   = $_POST['gender'] ?? '';
$birthday = $_POST['birthday'] ?? '';

// Cập nhật database
$sql = "UPDATE users 
        SET fullname='$fullname', email='$email', phone='$phone', gender='$gender', birthday='$birthday'
        WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    // Sau khi lưu thành công quay lại profile
    header("Location: profile.php?update=success");
} else {
    echo "Lỗi: " . mysqli_error($conn);
}
?>