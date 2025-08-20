<?php
session_start();
error_reporting(E_ALL ^ E_DEPRECATED);
require_once('model/connect.php');

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Kiểm tra tài khoản admin
    $sql_admin = "SELECT * FROM admin WHERE username = '$username' AND password = md5('$password')";
    $res_admin = mysqli_query($conn, $sql_admin);

    if (mysqli_num_rows($res_admin) > 0) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'admin';
        while($row = mysqli_fetch_assoc($res_admin)) {
            $_SESSION['id-admin'] = $row['id'];
        }
        header("Location: ./admin/admin.php?ls=success");
        exit();
    }

    // Kiểm tra tài khoản user thường
    $sql_user = "SELECT * FROM users WHERE username = '$username' AND password = md5('$password')";
    $res_user = mysqli_query($conn, $sql_user);

    if (mysqli_num_rows($res_user) > 0) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'user';
        while($row = mysqli_fetch_assoc($res_user)) {
            $_SESSION['id-user'] = $row['id'];
        }
        header("Location: ./index.php?ls=success");
        exit();
    } else {
        $_SESSION['error'] = 'Tên đăng nhập hoặc mật khẩu không hợp lệ!';
        header("Location: ./login.php?error=wrong");
        exit();
    }
} else {
    // Nếu không submit thì quay lại login
    header("Location: ../user/login.php");
    exit();
}
?>