<?php
// Kiểm tra kết nối database trước khi sử dụng
if (!isset($conn)) {
    require_once('connect.php');
}
?>
<header class="sticky-top bg-white shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="index.php">
                <img src="./images/logohong.png" alt="MyLiShop Logo" height="50">
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Main Navigation -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php?category=1">Thời trang nam</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php?category=2">Thời trang nữ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php?category=3">Hàng mới về</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Liên hệ</a>
                    </li>
                </ul>

                <!-- Search and Cart -->
                <div class="d-flex">
                    <form class="d-flex me-3" action="search.php" method="get">
                        <input class="form-control me-2" type="search" name="q" placeholder="Tìm kiếm..."
                            aria-label="Search">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>

                    <div class="dropdown">
                        <a href="#" class="btn btn-outline-primary position-relative" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if(isset($_SESSION['username'])): ?>
                            <li><a class="dropdown-item" href="profile.php">Tài khoản</a></li>
                            <li><a class="dropdown-item" href="login.php">Đăng xuất</a></li>
                            <?php else: ?>
                            <li><a class="dropdown-item" href="login.php">Đăng nhập</a></li>
                            <li><a class="dropdown-item" href="register.php">Đăng ký</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <a href="cart.php" class="btn btn-outline-primary ms-2 position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if($cart_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $cart_count ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>