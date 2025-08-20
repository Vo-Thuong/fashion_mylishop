<?php
session_start();
require_once('model/connect.php'); // Kết nối CSDL

// Nếu chưa có giỏ hàng thì tạo rỗng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Lấy id sản phẩm từ URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$product_id = intval($_GET['id']);

// Lấy thông tin sản phẩm từ DB
$sql = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Sản phẩm không tồn tại!");
}

$product = mysqli_fetch_assoc($result);

// Kiểm tra xem sản phẩm đã có trong giỏ chưa
$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product_id) {
        $item['quantity'] += 1; // tăng số lượng
        $found = true;
        break;
    }
}
unset($item); // tránh lỗi khi dùng reference

// Nếu chưa có thì thêm mới
if (!$found) {
    $_SESSION['cart'][] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'quantity' => 1
    ];
}

// Quay lại giỏ hàng
header("Location: cart.php");
exit;
?>
