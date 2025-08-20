<?php
require_once('model/connect.php');

// Lấy keyword từ ?q= hoặc ?keyword=
$keyword = '';
if (isset($_GET['q'])) {
    $keyword = trim($_GET['q']);
} elseif (isset($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sản phẩm</title>
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #ecf0f1;
    }

    .wrap {
        max-width: 1100px;
        margin: 20px auto;
        padding: 20px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .06);
    }

    h1 {
        margin: 0 0 15px;
    }

    form {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    input[type="text"] {
        flex: 1;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    button {
        padding: 10px 16px;
        border: 0;
        background: #2c3e50;
        color: #fff;
        border-radius: 6px;
        cursor: pointer;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 16px;
    }

    .card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
    }

    .thumb {
        width: 100%;
        height: 180px;
        object-fit: cover;
        display: block;
    }

    .card-body {
        padding: 12px 14px;
    }

    .name {
        font-weight: 600;
        margin: 0 0 6px;
        color: #2c3e50;
    }

    .price {
        color: #e74c3c;
        font-weight: 700;
        margin: 4px 0;
    }

    .meta {
        font-size: 13px;
        color: #666;
        margin: 2px 0;
    }

    .in-stock {
        color: green;
        font-weight: 700;
    }

    .out-stock {
        color: red;
        font-weight: 700;
    }

    .empty {
        padding: 16px;
        background: #f8f9fa;
        border: 1px dashed #ddd;
        border-radius: 8px;
    }
    </style>
</head>

<body>
    <div class="wrap">
        <h1>Tìm kiếm sản phẩm</h1>

        <form method="get" action="search.php">
            <input type="text" name="q" placeholder="Nhập tên sản phẩm..."
                value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit">Tìm kiếm</button>
        </form>

        <?php
    if ($keyword === '') {
        echo '<div class="empty">Không thể tìm kiếm được, vui lòng nhập từ khóa.</div>';
    } else {
        // Prepared statement an toàn
        $sql = "SELECT id, name, image, price, created, quantity, status 
                FROM products
                WHERE name LIKE ?";
        $stmt = $conn->prepare($sql);
        $like = "%{$keyword}%";
        $stmt->bind_param('s', $like);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            echo '<div class="grid">';
            while ($row = $result->fetch_assoc()) {
                // Nếu file search.php nằm ở gốc dự án và cột image lưu dạng "images/xxx.jpg" thì dùng trực tiếp:
                $imgSrc = htmlspecialchars($row['image']); 
                // Nếu file này nằm trong /admin/ thì dùng: "../" . $row['image']

                echo '<div class="card">';
                echo    '<img class="thumb" src="'. $imgSrc .'" alt="'. htmlspecialchars($row['name']) .'">';
                echo    '<div class="card-body">';
                echo        '<div class="name">'. htmlspecialchars($row['name']) .'</div>';
                echo        '<div class="price">'. number_format((float)$row['price'], 0, ',', '.') .' VNĐ</div>';
                echo        '<div class="meta">Ngày tạo: '. htmlspecialchars($row['created']) .'</div>';
                echo        '<div class="meta">Số lượng: '. (int)$row['quantity'] .'</div>';

                // Trạng thái theo quantity (tự động)
                if ((int)$row['quantity'] > 0) {
                    echo '<div class="in-stock">Còn hàng</div>';
                } else {
                    echo '<div class="out-stock">Hết hàng</div>';
                }

                echo    '</div>';
                echo '</div>';
            }
            echo '</div>';
        } else {
            echo '<div class="empty">Không tìm thấy sản phẩm nào khớp “'. htmlspecialchars($keyword) .'”.</div>';
        }
        $stmt->close();
    }
    ?>
    </div>
</body>

</html>