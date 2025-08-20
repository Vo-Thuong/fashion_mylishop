<?php
session_start();
require_once('model/connect.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['id-user'])) {
    header("location: login.php");
    exit();
}

$id = $_SESSION['id-user'];
$sql = "SELECT * FROM users WHERE id = '$id'";
$res = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Hồ sơ của tôi</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    .container {
        display: flex;
        width: 100%;
        max-width: 1200px;
        margin: 20px auto;
    }

    .sidebar {
        width: 250px;
        background: #fff;
        border-right: 1px solid #eee;
        padding: 20px;
        position: relative;

    }

    .sidebar ul {
        list-style: none;
    }

    .sidebar ul li {
        padding: 10px 0;
        cursor: pointer;
        color: #333;
    }

    .sidebar ul li:hover {
        color: #ee4d2d;
    }

    .sidebar ul li.active {
        color: #ee4d2d;
        font-weight: bold;
    }

    .profile {
        flex: 1;
        background: #fff;
        padding: 30px;
    }

    .profile h2 {
        margin-bottom: 10px;
    }

    .profile p {
        margin-bottom: 20px;
        color: #666;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .form-group input[type="text"],
    .form-group input[type="email"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .gender-group {
        display: flex;
        gap: 20px;
        margin-top: 5px;
    }

    .gender-group label {
        font-weight: normal;
    }

    .profile .save-btn {
        background: #ee4d2d;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
    }

    .profile .save-btn:hover {
        background: #d73211;
    }

    .avatar {
        text-align: center;
        margin-left: 40px;
    }

    .avatar img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
    }

    .avatar button {
        margin-top: 10px;
        padding: 8px 15px;
        border: 1px solid #ddd;
        background: #fff;
        cursor: pointer;
        border-radius: 4px;
    }

    .avatar button:hover {
        background: #f5f5f5;
    }
    </style>
</head>

<body>

    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <ul>
                <li class="active">Hồ Sơ</li>
                <li>Ngân Hàng</li>
                <li>Địa Chỉ</li>
                <li>Đổi Mật Khẩu</li>
                <li>Cài Đặt Thông Báo</li>
                <li>Thông Tin Cá Nhân</li>
                <li><a href="index.php" class="back-home">Trở về trang chủ</a></li>

            </ul>
        </div>
        <style>
        .back-home {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 6px 12px;
            border: 1px solid #333;
            border-radius: 6px;
            transition: 0.3s;
        }

        .back-home:hover {
            background-color: #333;
            color: #fff;
        }
        </style>

        <!-- Profile content -->
        <div class="profile">
            <h2>Hồ Sơ Của Tôi</h2>
            <p>Quản lý thông tin hồ sơ để bảo mật tài khoản</p>

            <form action="update-profile.php" method="post">
                <div style="display:flex; justify-content:space-between;">
                    <div style="flex:1; padding-right:20px;">
                        <div class="form-group">
                            <label>Tên đăng nhập</label>
                            <input type="text" value="<?php echo $user['username']; ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Tên</label>
                            <input type="text" name="fullname" value="<?php echo $user['fullname']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo $user['email']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="text" name="phone" value="<?php echo $user['phone']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Giới tính</label>
                            <div class="gender-group">
                                <label><input type="radio" name="gender" value="Nam"
                                        <?php if($user['gender']=="Nam") echo "checked"; ?>> Nam</label>
                                <label><input type="radio" name="gender" value="Nữ"
                                        <?php if($user['gender']=="Nữ") echo "checked"; ?>> Nữ</label>
                                <label><input type="radio" name="gender" value="Khác"
                                        <?php if($user['gender']=="Khác") echo "checked"; ?>> Khác</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Ngày sinh</label>
                            <input type="text" name="birthday" value="<?php echo $user['birthday']; ?>">
                        </div>
                        <button class="save-btn" type="submit">Lưu</button>
                    </div>

                    <!-- Avatar -->
                    <div class="avatar">
                        <img src="<?php echo $user['avatar'] ?? '../images/default.png'; ?>" alt="Avatar">
                        <br>
                        <button type="button">Chọn Ảnh</button>
                        <p style="font-size:12px; color:#999;">Dung lượng file tối đa 1 MB<br>Định dạng: JPEG, PNG</p>
                    </div>
                </div>
            </form>
        </div>
    </div>

</body>

</html>