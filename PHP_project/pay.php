<?php
// pay.php

// Giả lập giỏ hàng (thường dữ liệu sẽ lấy từ session hoặc database)
$cart = [
    ["name" => "Sản phẩm A", "price" => 150000],
    ["name" => "Sản phẩm B", "price" => 250000]
];

// Tính tổng tiền
$total = array_sum(array_column($cart, "price"));

$step = isset($_POST['step']) ? $_POST['step'] : 1;

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, #74ebd5, #ACB6E5);
        margin: 0;
        padding: 0;
    }

    .container {
        width: 600px;
        background: #fff;
        padding: 30px;
        margin: 50px auto;
        border-radius: 15px;
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.2);
        animation: fadeIn 1s ease;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
        color: #555;
    }

    input,
    select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: 0.3s;
    }

    input:focus,
    select:focus {
        border-color: #74b9ff;
        outline: none;
        box-shadow: 0px 0px 8px rgba(116, 185, 255, 0.5);
    }

    .btn {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 20px;
        border: none;
        border-radius: 10px;
        background: #00b894;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn:hover {
        background: #019875;
        transform: scale(1.05);
    }

    .order-summary {
        margin-top: 20px;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 10px;
        background: #f9f9f9;
    }

    .payment-options label {
        margin: 10px 0;
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .payment-options input {
        margin-right: 10px;
    }

    .success {
        text-align: center;
        font-size: 20px;
        color: green;
        font-weight: bold;
        animation: pop 1s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pop {
        0% {
            transform: scale(0.5);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    </style>
</head>

<body>

    <div class="container">
        <?php if ($step == 1): ?>
        <h2>Thông tin địa chỉ</h2>
        <form method="post">
            <label>Họ và tên:</label>
            <input type="text" name="fullname" required>

            <label>Số điện thoại:</label>
            <input type="text" name="phone" required>

            <label>Tỉnh/Thành phố:</label>
            <input type="text" name="city" required>

            <label>Quận/Huyện:</label>
            <input type="text" name="district" required>

            <label>Phường/Xã:</label>
            <input type="text" name="ward" required>

            <label>Tên đường/Tòa nhà/Số nhà:</label>
            <input type="text" name="address" required>

            <input type="hidden" name="step" value="2">
            <button type="submit" class="btn"><i class="fas fa-check"></i> Xác nhận địa chỉ mặc định</button>
        </form>

        <?php elseif ($step == 2): ?>
        <h2>Đơn hàng của bạn</h2>
        <div class="order-summary">
            <?php foreach ($cart as $item): ?>
            <p><?= htmlspecialchars($item['name']) ?> - <?= number_format($item['price']) ?>đ</p>
            <?php endforeach; ?>
            <hr>
            <strong>Tổng tiền: <?= number_format($total) ?>đ</strong>
        </div>
        <form method="post">
            <input type="hidden" name="step" value="3">
            <button type="submit" class="btn"><i class="fas fa-credit-card"></i> Thanh toán ngay</button>
        </form>

        <?php elseif ($step == 3): ?>
        <h2>Chọn phương thức thanh toán</h2>
        <form method="post">
            <div class="payment-options">
                <label><input type="radio" name="payment" value="zalopay" required> Thanh toán qua ZaloPay</label>
                <label><input type="radio" name="payment" value="momo"> Thanh toán qua MoMo</label>
                <label><input type="radio" name="payment" value="cod"> Thanh toán khi nhận hàng (COD)</label>
            </div>
            <input type="hidden" name="step" value="4">
            <button type="submit" class="btn">Xác nhận thanh toán</button>
        </form>

        <?php elseif ($step == 4): ?>
        <h2 class="success"><i class="fas fa-check-circle"></i> Đặt hàng thành công!</h2>
        <p style="text-align:center;">Cảm ơn bạn đã mua hàng. Chúng tôi sẽ liên hệ và giao hàng sớm nhất!</p>
        <?php endif; ?>
    </div>

</body>

</html>