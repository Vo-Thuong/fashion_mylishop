<?php
	require_once('model/connect.php');

	if (isset($_GET['error'])) {
		$error = "Vui lòng kiểm tra lại tài khoản hoặc mật khẩu của bạn!";
	}
	else {
		$error = "";
	}

	if (isset($_GET['rs'])) {
		echo "<script type=\"text/javascript\">alert(\"Bạn đã đăng ký thành công!\");</script>";
		echo "<script type=\"text/javascript\">alert(\"Vui lòng đăng nhập để mua hàng!\");</script>";
	}
	if (isset($_GET['rf'])) {
		echo "<script type=\"text/javascript\">alert(\"Đăng ký thất bại!\");</script>";
	}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MyLiShop Fashion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="./images/logohong.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css'>

    <script src='./js/wow.js'></script>
    <script type="text/javascript" src="./js/mylishop.js"></script>
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <link rel="stylesheet" type="text/css" href="./css/bootstrap.min.css">

</head>
<script>
// Lấy trạng thái đăng nhập từ PHP
var isLoggedIn = <?php echo isset($_SESSION['username']) ? 'true' : 'false'; ?>;

// Hàm xử lý thêm vào giỏ
function addToCart(productId) {
    if (!isLoggedIn) {
        alert("⚠️ Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng!");
        window.location.href = "login.php"; // chuyển hướng đến trang đăng nhập
    } else {
        // Nếu đã đăng nhập thì chuyển hướng đến giỏ hàng (hoặc xử lý ajax)
        window.location.href = "cart.php?action=add&id=" + productId;
    }
}
</script>

<body>
    <!-- header -->
    <header>
        <div class="container-fluid header_top wow bounceIn" data-wow-delay="0.1s">
            <div class="col-sm-10 col-md-10">
                <div class="header_top_left"> <span><i class="fa fa-phone"></i></span> <span>01697 450 200 | 0926 055
                        983</span>&nbsp;&nbsp;&nbsp; <span><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                    <span>admin@mylishop.com.vn</span>
                </div>
            </div>
            <div class="col-sm-2 col-md-2">
                <div class="header_top_right">
                    <a href="https://www.facebook.com/" target="_blank" title="facebook"><i
                            class="fa fa-facebook"></i></a>
                    <a href="https://twitter.com/" target="_blank" title="twitter"><i class="fa fa-twitter"></i></a>
                    <a href="https://www.rss.com/" target="_blank" title="rss"><i class="fa fa-rss"></i></a>
                    <a href="https://www.youtube.com/" target="_blank" title="youtube"><i class="fa fa-youtube"></i></a>
                    <a href="https://plus.google.com/" target="_blank" title="google"><i
                            class="fa fa-google-plus"></i></a>
                    <a href="https://linkedin.com/" target="_blank" title="linkedin"><i class="fa fa-linkedin"></i></a>
                </div>
            </div>
            <div class="clear-fix"></div>
        </div>
        <!-- /header-top -->
        <!-- Menu  header -->
        <div class="container">
            <!-- Logo -->
            <div class="title">
                <a href="../index.php" title="MyLiShop"> <img src="./images/logohong.png" width="260px;"
                        height="180px;">
                </a>
            </div>
            <!-- /logo -->
            <div class="col-sm-12 col-md-12 account">
                <div class="row">
                    <?php
	                    if(isset($_SESSION['username']))
	                    {
                	?>
                    <i class="fa fa-user fa-lg"></i>
                    <span><?php echo $_SESSION['username']?></span> &nbsp;
                    <span><i class="fa fa-sign-out"></i><a href="user/logout.php"> Đăng xuất </a></span>
                    <?php   }
	                    else {
                ?>
                    <i class="fa fa-user fa-lg"></i>
                    <a href="login.php"> Đăng nhập </a> &nbsp;
                    <i class="fa fa-users fa-lg"></i>
                    <a href="register.php"> Đăng ký </a>
                    <?php
	                    }
	                ?>
                </div>
            </div>
            <div class="clearfix"></div>

            <!-- Menu -->
            <nav class="navbar navbar-default" role="navigation">
                <div class="container-fluid">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse"
                            data-target="#bs-example-navbar-collapse-1"> <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span>
                        </button>
                    </div>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav">
                            <li><a href="../index.php">Trang Chủ</a>
                            </li>
                            <li><a href="../introduceshop.php">Dịch Vụ</a>
                            </li>
                            <li class="dropdown"> <a href="#" class="dropdown-toggle" data-toggle="dropdown">Sản Phẩm <b
                                        class="fa fa-caret-down"></b></a>
                                <ul class="dropdown-menu">
                                    <li><a href="../fashionboy.php"><i class="fa fa-caret-right"></i> Thời Trang Nam</a>
                                    </li>
                                    <li class="divider"></li>
                                    <li><a href="../fashiongirl.php"><i class="fa fa-caret-right"></i> Thời Trang Nữ</a>
                                    </li>
                                    <li class="divider"></li>
                                    <li><a href="../newproduct.php"><i class="fa fa-caret-right"></i> Hàng Mới Về</a>
                                    </li>
                                </ul>
                            </li>
                            <li><a href="../lienhe.php">Liên Hệ</a>
                            </li>
                        </ul>
                        <ul class="nav navbar-nav navbar-right">
                            <form role="search" action="/search">
                                <div class="input-group header-search">
                                    <input type="text" maxlength="50" name="query" id="searchs" class="form-control"
                                        placeholder="Nhập từ khóa..." style="font-size: 14px;">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default btn-search" type="submit"><span
                                                class="fa fa-search"></span>
                                        </button>
                                    </span>
                                </div>
                                <!-- /input-group -->
                                <div class="cart-total">
                                    <a class="bg_cart" href="/cart" title="Giỏ hàng">
                                        <button type="button" class="btn header-cart"><span
                                                class="fa fa-shopping-cart"></span> &nbsp;<span id="cart-total">0</span>
                                            sản phẩm</button>
                                    </a>
                                    <div class="mini-cart-content shopping_cart">

                                    </div>
                                </div>
                            </form>
                        </ul>
                    </div>
                    <!-- /.navbar-collapse -->
                </div>
                <!-- /.container-fluid -->
            </nav>
        </div>
        <!-- /Menu ngang header -->
    </header>
    <!-- /header -->

    <!-- Main -->
    <main class="container" style="margin-top: 30px; margin-bottom: 50px;">
        <h2 class="text-center">Sản phẩm thời trang</h2>
        <div class="row">
            <?php
            // Truy vấn lấy dữ liệu sản phẩm
            $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 8";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-sm-6 col-md-3">
                <div class="card" style="margin-bottom: 20px; border:1px solid #ddd; padding:10px; border-radius:8px;">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>"
                        style="width:100%; height:250px; object-fit:cover; border-radius:8px;">
                    <h4 style="margin-top:10px;"><?php echo $row['name']; ?></h4>
                    <p style="color:red; font-weight:bold;"><?php echo number_format($row['price']); ?> VNĐ</p>
                    <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-block">Xem chi tiết</a>
                    <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="btn btn-success btn-block"
                        class="fas fa-cart-plus">Thêm
                        vào giỏ</a>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>Chưa có sản phẩm nào!</p>";
            }
        ?>
        </div>
    </main>


    <div class="container" style="margin-top: 40px;">
        <div class="row">
            <!-- col-md-offset-4: Di chuyển cột sang bên phải -->
            <div class="col-sm-6 col-md-4 col-md-offset-4">
                <div class="panel panel-danger">
                    <div class="panel-heading">
                        <center>
                            <h4><strong> ĐĂNG NHẬP VÀO TÀI KHOẢN </strong></h4>
                        </center>
                        <p style="color: red;"><?php echo $error; ?></p>
                    </div><!-- /panel-heading -->

                    <div class="panel-body">
                        <form action="login-back.php" method="post" name="form-login" accept-charset="utf-8">
                            <div class="row">
                                <div class="col-sm-12 col-md-10 col-md-offset-1">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-user fa-lg"></i></span>
                                            <input type="text" name="username" class="form-control"
                                                placeholder="Tên đăng nhập của bạn" required />
                                        </div>
                                    </div><!-- /form-group -->

                                    <div class="form-group">
                                        <div class="input-form">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-lock fa-lg"></i></span>
                                                <input type="password" name="password" class="form-control"
                                                    placeholder="Mật khẩu của bạn" required />
                                            </div>
                                        </div>
                                    </div><!-- /form-group -->

                                    <div class="form-group">
                                        <input type="submit" name="submit" class="btn btn-info btn-block btn-lg"
                                            value="Đăng nhập">
                                    </div><!-- /form-group -->
                                </div><!-- /col -->
                            </div><!-- /row -->
                        </form>
                    </div><!-- /panel-body -->

                    <div class="panel-footer">
                        <p>Nếu bạn chưa có tài khoản. Vui lòng <a href="register.php" onclick=""> Đăng ký </a></p>
                    </div><!-- /panel-footer -->

                </div><!-- /panel-danger -->
            </div><!-- /col -->
        </div><!-- /row -->
    </div><!-- /container -->
    <script src="js/mylishop.js"></script>
</body>

</html>