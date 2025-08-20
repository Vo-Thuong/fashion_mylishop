<?php
session_start();
require_once('model/connect.php');

// Nếu chưa có giỏ hàng thì tạo rỗng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xóa sản phẩm
if (isset($_GET['remove'])) {
    $id_remove = intval($_GET['remove']);
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $id_remove) {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reset index
    header("Location: cart.php");
    exit;
}

// Cập nhật số lượng
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $id) {
                $_SESSION['cart'][$key]['quantity'] = max(1, intval($qty)); // không cho dưới 1
            }
        }
    }
    header("Location: cart.php");
    exit;
}

// Lấy dữ liệu sản phẩm trong giỏ hàng
$cart_items = $_SESSION['cart'];
$total_price = 0;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - MyLiShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <?php include("model/header.php"); ?>

    <div class="container my-5">
        <h2 class="mb-4 fw-bold text-center">Giỏ hàng của bạn</h2>

        <?php if (empty($cart_items)) { ?>
        <div class="alert alert-warning text-center">Giỏ hàng trống!</div>
        <?php } else { ?>
        <form method="post">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Hình ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item) {
                                $subtotal = $item['price'] * $item['quantity'];
                                $total_price += $subtotal;
                            ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($item['image']) ?>"
                                    alt="<?= htmlspecialchars($item['name']) ?>" width="80"></td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td class="text-danger fw-bold"><?= number_format($item['price']) ?> đ</td>
                            <td>
                                <input type="number" name="qty[<?= $item['id'] ?>]"
                                    value="<?= intval($item['quantity']) ?>" min="1" class="form-control text-center"
                                    style="width:80px;">
                            </td>
                            <td class="fw-bold"><?= number_format($subtotal) ?> đ</td>
                            <td>
                                <a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Xóa sản phẩm này?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Tổng cộng:</th>
                            <th class="text-danger fw-bold"><?= number_format($total_price) ?> đ</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Tiếp tục mua sắm</a>
                <div>
                    <button type="submit" name="update_qty" class="btn btn-primary"><i class="fas fa-sync-alt"></i> Cập
                        nhật</button>
                    <a href="./pay.php" class="btn btn-success"><i class="fas fa-credit-card"></i> Thanh toán</a>
                </div>
            </div>
        </form>
        <?php } ?>
    </div>

    <?php include("model/footer.php"); ?>
</body>

</html>