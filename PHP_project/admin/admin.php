<?php
require_once("../model/connect.php");

$category_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

$sql = "SELECT name, image, price, created, quantity, status 
        FROM products";
if ($category_id > 0) {
    $sql .= " WHERE category_id = $category_id";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin - Quản lý sản phẩm</title>
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        display: flex;
    }

    .sidebar {
        width: 220px;
        background: #2c3e50;
        color: white;
        min-height: 100vh;
        padding-top: 20px;
        position: fixed;
    }

    .sidebar a {
        display: block;
        padding: 12px 20px;
        color: white;
        text-decoration: none;
        transition: background 0.3s;
    }

    .sidebar a:hover {
        background: #34495e;
    }

    .content {
        flex: 1;
        padding: 20px;
        background: #ecf0f1;
        margin-left: 240px;
    }

    h2 {
        margin-bottom: 20px;
    }

    .card {
        display: flex;
        background: white;
        border-radius: 8px;
        margin-bottom: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .card img {
        width: 150px;
        object-fit: cover;
    }

    .card-details {
        padding: 15px;
        flex: 1;
    }

    .card-details h3 {
        margin: 0 0 10px;
        font-size: 18px;
        color: #2c3e50;
    }

    .card-details p {
        margin: 5px 0;
        font-size: 14px;
        color: #555;
    }

    .price {
        color: #e74c3c;
        font-weight: bold;
    }

    .status {
        font-weight: bold;
        color: green;
    }

    .status.out {
        color: red;
    }
    </style>
</head>

<body>
    <div class="sidebar">
        <a href="admin.php">Tất cả sản phẩm</a>
        <a href="admin.php?cat=1">Xem sản phẩm Nam</a>
        <a href="admin.php?cat=2">Xem sản phẩm Nữ</a>
        <a href="admin.php?cat=3">Xem Hàng mới về</a>
        <a href="accounts.php">Xem tất cả tài khoản</a>
        <a href="../search.php">Tìm kiếm sản phẩm</a>
        <a href="../admin/product-add.php">Thêm sản phẩm</a>
    </div>

    <div class="content">
        <h2>
            <?php 
                if ($category_id == 1) echo "Sản phẩm Nam";
                elseif ($category_id == 2) echo "Sản phẩm Nữ";
                elseif ($category_id == 3) echo "Hàng mới về";
                else echo "Tất cả sản phẩm";
            ?>
        </h2>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
            <img src="../<?php echo htmlspecialchars($row['image']); ?>"
                alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="card-details">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="price"><?php echo number_format($row['price'], 0, ',', '.'); ?> VNĐ</p>
                <p>Ngày tạo: <?php echo htmlspecialchars($row['created']); ?></p>
                <p>Số lượng: <?php echo $row['quantity']; ?></p>
                <p class="status <?php echo ($row['status'] == 0 ? 'out' : ''); ?>">
                    <?php if ($row['quantity'] > 0): ?>
                    <span style="color: green; font-weight: bold;">Còn hàng</span>
                    <?php else: ?>
                    <span style="color: red; font-weight: bold;">Hết hàng</span>
                    <?php endif; ?>

                </p>
            </div>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <p>Không có sản phẩm nào!</p>
        <?php endif; ?>
    </div>
</body>

</html>