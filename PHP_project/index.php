<?php
session_start();
require_once('model/connect.php');


// Initialize cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion MyLiShop - Thời trang nam nữ</title>
    <meta name="description" content="Cửa hàng thời trang MyLiShop - Chuyên các sản phẩm thời trang nam nữ chất lượng">

    <!-- Favicon -->
    <link rel="icon" href="images/logohong.png" type="image/png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <a href="#" class="btn btn-primary back-to-top position-fixed bottom-0 end-0 m-3 rounded-circle">
        <i class="fas fa-arrow-up"></i>
    </a>



    <div class="container-fluid p-0">
        <?php
        $bg_result = mysqli_query($conn, "SELECT image FROM slides WHERE id=1 LIMIT 1");
        if ($bg_row = mysqli_fetch_assoc($bg_result)) {
            echo '<img src="'.htmlspecialchars($bg_row['image']).'" class="w-100" alt="Background" style="height: 300px; object-fit: cover;">';
        }
        ?>
    </div>


    <?php include("model/header.php"); ?>

    <main class="container my-5">

        <?php include("model/slide.php"); ?>


        <?php include("model/banner.php"); ?>


        <?php
     
        $categories = [
            ['id' => 3, 'name' => 'Sản phẩm mới'],
            ['id' => 1, 'name' => 'Thời Trang Nam'],
            ['id' => 2, 'name' => 'Thời Trang Nữ']
        ];
        
        foreach ($categories as $category) {
            $products = [];
            $query = "SELECT id, name, image, price FROM products 
                     WHERE category_id = {$category['id']} AND status = 0 
                     ORDER BY created DESC LIMIT 4";
            $result = mysqli_query($conn, $query);
            
            while ($row = mysqli_fetch_assoc($result)) {
                $products[] = $row;
            }
            
            if (!empty($products)) {
        ?>
        <section class="mb-5">
            <h2 class="text-center mb-4 fw-bold"><?= htmlspecialchars($category['name']) ?></h2>
            <div class="row g-4">
                <?php foreach ($products as $product) { ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top"
                            alt="<?= htmlspecialchars($product['name']) ?>" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-danger fw-bold"><?= number_format($product['price']) ?> đ</p>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                <a href="addcart.php?id=<?= $product['id'] ?>"
                                    class="btn btn-sm btn-outline-primary me-md-2">
                                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                                </a>
                                <a href="detail.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-info-circle"></i> Chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </section>
        <?php
            }
        }
        ?>
    </main>

    <!-- Partner Brands -->
    <section class="container mb-5">
        <h2 class="text-center mb-4 fw-bold">Hãng Thời Trang Nổi Tiếng</h2>
        <?php include("model/partner.php"); ?>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <?php include("model/footer.php"); ?>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Custom JS -->
    <script src="js/mylishop.js"></script>
</body>

</html>