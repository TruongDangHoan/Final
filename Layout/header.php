<?php
// Cấu hình múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once('config.php');
require_once('database/dbhelper.php');
require_once('utils/utility.php');

// Get wishlist data for logged in users
$wishlistCount = 0;
$wishlistItems = [];
if (isset($_COOKIE['tendangnhap'])) {
    $tendangnhap = $_COOKIE['tendangnhap'];
    $userSql = "SELECT id_user FROM user WHERE tendangnhap = ?";
    $userResult = executeSingleResult($userSql, [$tendangnhap]);

    if ($userResult) {
        $userId = $userResult['id_user'];

        // Get wishlist count
        $countSql = "SELECT COUNT(*) as count FROM wishlist WHERE id_user = ?";
        $countResult = executeSingleResult($countSql, [$userId]);
        $wishlistCount = $countResult ? $countResult['count'] : 0;

        // Get wishlist items (limited to 5 for dropdown preview)
        $wishlistSql = "SELECT w.product_id, p.title, p.price, p.thumbnail 
                        FROM wishlist w 
                        INNER JOIN product p ON w.product_id = p.id 
                        WHERE w.id_user = ? 
                        ORDER BY w.created_at DESC 
                        LIMIT 5";
        $wishlistItems = executeResult($wishlistSql, [$userId]);
    }
}

// Add cart fetching after wishlist
$cartCount = 0;
$cartItems = [];
$cartTotal = 0;
if (isset($userId)) {
    $cartSql = "SELECT c.*, p.title, p.price, p.thumbnail FROM cart c JOIN product p ON c.product_id = p.id WHERE c.user_id = ? ORDER BY c.added_at DESC LIMIT 5";
    $cartItems = executeResult($cartSql, [$userId]);

    $countSql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
    $countResult = executeSingleResult($countSql, [$userId]);
    $cartCount = $countResult['total'] ?? 0;

    foreach ($cartItems as $item) {
        $cartTotal += $item['quantity'] * $item['price'];
    }
}
?>
<!doctype html>
<html class="no-js" lang="">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Latest compiled and minified CSS -->
    <!-- favicon
    ============================================ -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico">
    <!-- google fonts -->
    <link href='https://fonts.googleapis.com/css?family=Poppins:400,300,500,600,700' rel='stylesheet' type='text/css'>
    <!-- all css here -->
    <!-- bootstrap v3.3.6 css -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- animate css -->
    <link rel="stylesheet" href="css/animate.css">
    <!-- pe-icon-7-stroke -->
    <link rel="stylesheet" href="css/pe-icon-7-stroke.min.css">
    <!-- jquery-ui.min css -->
    <link rel="stylesheet" href="css/jquery-ui.min.css">
    <!-- Image Zoom CSS
    ============================================ -->
    <link rel="stylesheet" href="css/img-zoom/jquery.simpleLens.css">
    <!-- meanmenu css -->
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <!-- nivo slider CSS
    ============================================ -->
    <link rel="stylesheet" href="lib/css/nivo-slider.css" type="text/css" />
    <link rel="stylesheet" href="lib/css/preview.css" type="text/css" media="screen" />
    <!-- owl.carousel css -->
    <link rel="stylesheet" href="css/owl.carousel.css">
    <!-- font-awesome css -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- style css -->
    <link rel="stylesheet" href="css/style_1.css">
    <!-- responsive css -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- unified wishlist & cart styles -->
    <link rel="stylesheet" href="css/wishlist-cart-unified.css">
    <!-- modernizr css -->
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    <!-- jQuery library -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <!-- Popper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <!-- Latest compiled JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>


    <script src="https://kit.fontawesome.com/1147679ae7.js" crossorigin="anonymous"></script><!--link lấy icon -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <title>LuxeAura - Luxury Fashion</title>
</head>

<body></body>
<!-----------------------MODERN HEADER ----------------------------------------->
<div id="preloder">
    <div class="loader"></div>
</div>

<!-- Top Bar -->
<div class="header-top-bar">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6">
                <div class="header-top-left">
                    <div class="header-info-item">
                        <i class="fa fa-phone" style="color: #d4af37;"></i>
                        <span>Hotline: (+84) 1900 xxx xxx</span>
                    </div>
                    <div class="header-info-item">
                        <i class="fa fa-clock-o" style="color: #d4af37;"></i>
                        <span>T2-CN: 8:00 AM - 10:00 PM</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="header-top-right">
                    <div class="header-social">
                        <a href="#" class="social-link"><i class="fa fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fa fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fa fa-youtube"></i></a>
                    </div>
                    <div class="header-auth">
                        <?php
                        if (isset($_COOKIE['tendangnhap'])) {
                            $user_admin = $_COOKIE['tendangnhap'];
                            $query = "SELECT * FROM user WHERE tendangnhap='$user_admin'";
                            $result = mysqli_query($mysqli, $query);

                            if ($result && mysqli_num_rows($result) > 0) {
                                $user = mysqli_fetch_assoc($result);
                                echo '<div class="user-menu">
                                        <a href="#" class="user-link">
                                            <i class="fa fa-user" style="color: #d4af37;"></i>
                                            <span>' . $_COOKIE['tendangnhap'] . '</span>
                                            <i class="fa fa-angle-down"></i>
                                        </a>
                                        <div class="user-dropdown">';
                                if ($user['role'] == 'admin') {
                                    echo '<a href="admin/index.php"><i class="fa fa-dashboard"></i>Admin Panel</a>';
                                }
                                echo '<a href="profile.php"><i class="fa fa-user"></i>Thông tin cá nhân</a>
                                      <a href="changePass.php"><i class="fa fa-key"></i>Đổi mật khẩu</a>
                                      <a href="history_product.php"><i class="fa fa-history"></i>Lịch sử đơn hàng</a>
                                      <a href="mailbox.php"><i class="fa fa-envelope"></i>Hộp thư</a>
                                      <div class="dropdown-divider"></div>
                                      <a href="logout.php" class="logout-link"><i class="fa fa-sign-out"></i>Đăng xuất</a>
                                    </div>
                                  </div>';
                            }
                        } else {
                            echo '<a href="login.php" class="auth-link"><i class="fa fa-sign-in"></i>Đăng nhập</a>
                                  <a href="signup.php" class="auth-link"><i class="fa fa-user-plus"></i>Đăng ký</a>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="modern-header">
    <div class="container">
        <div class="header-main">
            <!-- Logo -->
            <div class="header-logo">
                <a href="index.php">
                    <h1 class="logo-text">LuxeAura</h1>
                    <span class="logo-tagline">Luxury Fashion</span>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="header-nav desktop-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Trang chủ</a>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="#" class="nav-link">
                            Sản phẩm <i class="fa fa-angle-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <?php
                                $sql = "SELECT * from category";
                                $result = executeResult($sql);
                                foreach ($result as $item) {
                                    echo '<a href="shop.php?id_category=' . $item['id'] . '" class="dropdown-link">
                                            <i class="fa fa-tag" style="color: #d4af37;"></i>' . $item['name'] . '
                                          </a>';
                                }
                                ?>
                                <div class="dropdown-divider"></div>
                                <a href="shop.php" class="dropdown-link featured">
                                    <i class="fa fa-star" style="color: #d4af37;"></i>Tất cả sản phẩm
                                </a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="#" class="nav-link">
                            Bộ sưu tập <i class="fa fa-angle-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <?php
                                $sql = "SELECT * from collections";
                                $result = executeResult($sql);
                                foreach ($result as $item) {
                                    echo '<a href="collection.php?id_sanpham=' . $item['id'] . '" class="dropdown-link">
                                            <i class="fa fa-diamond" style="color: #d4af37;"></i>' . $item['name'] . '
                                          </a>';
                                }
                                ?>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="blog.php" class="nav-link">
                            Blog <i class="fa fa-angle-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-content">
                                <a href="blog.php" class="dropdown-link">
                                    <i class="fa fa-newspaper-o" style="color: #d4af37;"></i>Tất cả bài viết
                                </a>
                                <a href="blog.php?category=fashion" class="dropdown-link">
                                    <i class="fa fa-tshirt" style="color: #d4af37;"></i>Thời trang
                                </a>
                                <a href="blog.php?category=style" class="dropdown-link">
                                    <i class="fa fa-star" style="color: #d4af37;"></i>Phong cách
                                </a>
                                <a href="blog.php?category=care" class="dropdown-link">
                                    <i class="fa fa-heart" style="color: #d4af37;"></i>Chăm sóc
                                </a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="AboutUs.php" class="nav-link">Về chúng tôi</a>
                    </li>
                    <li class="nav-item">
                        <a href="contact_us.php" class="nav-link">Liên hệ</a>
                    </li>
                </ul>
            </nav>

            <!-- Header Actions -->
            <div class="header-actions">
                <!-- Search -->
                <div class="header-search">
                    <button class="search-toggle"><i class="fa fa-search"></i></button>
                    <div class="search-form">
                        <form action="shop.php" method="GET">
                            <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." class="search-input">
                            <button type="submit" class="search-submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                </div>

                <!-- Wishlist -->
                <div class="header-wishlist">
                    <a href="wishlist.php" class="wishlist-toggle">
                        <i class="fa fa-heart"></i>
                        <span class="wishlist-count">
                            <?= $wishlistCount ?>
                        </span>
                    </a>
                    <div class="wishlist-dropdown">
                        <div class="wishlist-header">
                            <h3>Sản phẩm yêu thích</h3>
                        </div>
                        <div class="wishlist-content">
                            <?php
                            if (count($wishlistItems) > 0) {
                                foreach ($wishlistItems as $item) {
                                    echo '<div class="wishlist-item">
                                            <div class="item-image">
                                                <img src="admin/product/' . $item['thumbnail'] . '" alt="' . $item['title'] . '">
                                            </div>
                                            <div class="item-details">
                                                <h4><a href="single_product.php?id=' . $item['product_id'] . '">' . $item['title'] . '</a></h4>
                                                <div class="item-price">
                                                    <span class="price">' . number_format($item['price'], 0, ',', '.') . ' VNĐ</span>
                                                </div>
                                            </div>
                                            <button class="remove-item" onclick="removeFromWishlist(' . $item['product_id'] . ')">
                                                <i class="fa fa-times"></i>
                                            </button>
                                          </div>';
                                }
                                echo '<div class="wishlist-footer">
                                        <div class="wishlist-actions">
                                            <a href="wishlist.php" class="btn btn-primary">Xem tất cả</a>
                                        </div>
                                      </div>';
                            } else {
                                if (isset($_COOKIE['tendangnhap'])) {
                                    echo '<div class="wishlist-empty">
                                            <i class="fa fa-heart"></i>
                                            <p>Chưa có sản phẩm yêu thích</p>
                                            <a href="shop.php" class="btn btn-primary">Khám phá ngay</a>
                                          </div>';
                                } else {
                                    echo '<div class="wishlist-empty">
                                            <i class="fa fa-heart"></i>
                                            <p>Đăng nhập để xem sản phẩm yêu thích</p>
                                            <a href="login.php" class="btn btn-primary">Đăng nhập</a>
                                          </div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Shopping Cart -->
                <div class="header-cart">
                    <a href="shopping-cart.php" class="cart-toggle">
                        <i class="fa fa-shopping-cart"></i>
                        <span class="cart-count">
                            <?= $cartCount ?>
                        </span>
                    </a>
                    <div class="cart-dropdown">
                        <div class="cart-header">
                            <h3>Giỏ hàng của bạn</h3>
                        </div>
                        <div class="cart-content">
                            <?php if (isset($userId) && !empty($cartItems)) { ?>
                                <?php foreach ($cartItems as $item) { ?>
                                    <div class="cart-item">
                                        <div class="item-image">
                                            <img src="admin/product/<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>">
                                        </div>
                                        <div class="item-details">
                                            <h4><?= $item['title'] ?></h4>
                                            <div class="item-size">
                                                <span class="size-label">Size: <strong><?= $item['size'] ?></strong></span>
                                            </div>
                                            <div class="item-price">
                                                <span class="quantity"><?= $item['quantity'] ?> x </span>
                                                <span class="price"><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</span>
                                            </div>
                                        </div>
                                        <button class="remove-item" onclick="deleteCart(<?= $item['product_id'] ?>, '<?= $item['size'] ?>')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                <?php } ?>
                                <div class="cart-footer">
                                    <div class="cart-total">
                                        <span>Tổng cộng: <strong><?= number_format($cartTotal, 0, ',', '.') ?> VNĐ</strong></span>
                                    </div>
                                    <div class="cart-actions">
                                        <a href="shopping-cart.php" class="btn btn-outline">Xem giỏ hàng</a>
                                        <a href="checkout_product.php" class="btn btn-primary">Thanh toán</a>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <div class="cart-empty">
                                    <i class="fa fa-shopping-cart"></i>
                                    <?php if (isset($userId)) { ?>
                                        <p>Giỏ hàng trống</p>
                                        <a href="shop.php" class="btn btn-primary">Mua sắm ngay</a>
                                    <?php } else { ?>
                                        <p>Đăng nhập để xem giỏ hàng</p>
                                        <a href="login.php" class="btn btn-primary">Đăng nhập</a>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div class="mobile-nav">
        <div class="mobile-nav-content">
            <div class="mobile-nav-header">
                <h3>Menu</h3>
                <button class="mobile-nav-close">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <ul class="mobile-menu">
                <li><a href="index.php">Trang chủ</a></li>
                <li class="has-submenu">
                    <a href="#">Sản phẩm <i class="fa fa-angle-down"></i></a>
                    <ul class="submenu">
                        <?php
                        $sql = "SELECT * from category";
                        $result = executeResult($sql);
                        foreach ($result as $item) {
                            echo '<li><a href="shop.php?id_category=' . $item['id'] . '">' . $item['name'] . '</a></li>';
                        }
                        ?>
                    </ul>
                </li>
                <li class="has-submenu">
                    <a href="#">Bộ sưu tập <i class="fa fa-angle-down"></i></a>
                    <ul class="submenu">
                        <?php
                        $sql = "SELECT * from collections";
                        $result = executeResult($sql);
                        foreach ($result as $item) {
                            echo '<li><a href="collection.php?id_sanpham=' . $item['id'] . '">' . $item['name'] . '</a></li>';
                        }
                        ?>
                    </ul>
                </li>
                <li class="has-submenu">
                    <a href="#">Blog <i class="fa fa-angle-down"></i></a>
                    <ul class="submenu">
                        <li><a href="blog_1.php">7 Tips phối đồ Varsity Jacket</a></li>
                        <li><a href="blog_2.php">Văn hóa đường phố</a></li>
                        <li><a href="blog_3.php">Thông tin chương trình</a></li>
                    </ul>
                </li>
                <li><a href="AboutUs.php">Về chúng tôi</a></li>
                <li><a href="contact_us.php">Liên hệ</a></li>
            </ul>
        </div>
    </div>
</header>

<!-- Header Styles -->
<style>
    /* Header Top Bar */
    .header-top-bar {
        background: linear-gradient(135deg, #1a1a1a 0%, #000000 100%);
        color: #fff;
        padding: 8px 0;
        font-size: 13px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.2);
    }

    .header-top-left {
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .header-info-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .header-info-item i {
        font-size: 12px;
    }

    .header-top-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 20px;
    }

    .header-social {
        display: flex;
        gap: 10px;
    }

    .social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .social-link:hover {
        background: #d4af37;
        color: #000;
        transform: translateY(-2px);
    }

    .header-auth {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .auth-link {
        color: #ccc;
        text-decoration: none;
        font-size: 12px;
        transition: color 0.3s ease;
    }

    .auth-link:hover {
        color: #d4af37;
    }

    .user-menu {
        position: relative;
    }

    .user-link {
        color: #fff;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: color 0.3s ease;
    }

    .user-link:hover {
        color: #d4af37;
    }

    .user-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background: #fff;
        min-width: 200px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 9999;
        margin-top: 10px;
    }

    .user-menu:hover .user-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .user-dropdown a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        color: #333;
        text-decoration: none;
        transition: background 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    .user-dropdown a:hover {
        background: #f8f9fa;
        color: #d4af37;
    }

    .user-dropdown .logout-link {
        color: #dc3545;
    }

    .dropdown-divider {
        height: 1px;
        background: #f0f0f0;
        margin: 5px 0;
    }

    /* Main Header */
    .modern-header {
        background: #fff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 9998;
    }

    .header-main {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 0;
        gap: 30px;
    }

    /* Logo */
    .header-logo a {
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .logo-text {
        color: #d4af37;
        font-family: 'Poppins', sans-serif;
        font-weight: bold;
        font-size: 28px;
        margin: 0;
        letter-spacing: 2px;
    }

    .logo-tagline {
        color: #666;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: -5px;
    }

    /* Navigation */
    .desktop-nav {
        flex: 1;
        display: flex;
        justify-content: center;
    }

    .nav-menu {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 40px;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        color: #333;
        text-decoration: none;
        font-weight: 500;
        font-size: 15px;
        padding: 10px 0;
        transition: color 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .nav-link:hover {
        color: #d4af37;
    }

    .dropdown-menu {
        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
        background: #fff !important;
        min-width: 250px !important;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1) !important;
        border-radius: 8px !important;
        opacity: 0 !important;
        visibility: hidden !important;
        transform: translateY(-10px) !important;
        transition: all 0.3s ease !important;
        z-index: 9999 !important;
        margin-top: 10px !important;
        pointer-events: none !important;
    }

    .has-dropdown:hover .dropdown-menu {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
        pointer-events: auto !important;
    }

    .dropdown-content {
        padding: 15px 0;
    }

    .dropdown-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .dropdown-link:hover {
        background: #f8f9fa;
        color: #d4af37;
        transform: translateX(5px);
    }

    .dropdown-link.featured {
        font-weight: 600;
        color: #d4af37;
    }

    /* Header Actions */
    .header-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .header-search {
        position: relative;
    }

    .search-toggle {
        background: none;
        border: none;
        color: #333;
        font-size: 18px;
        cursor: pointer;
        padding: 8px;
        transition: color 0.3s ease;
    }

    .search-toggle:hover {
        color: #d4af37;
    }

    .search-form {
        position: absolute;
        top: 100%;
        right: 0;
        background: #fff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        width: 300px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 9999;
        margin-top: 10px;
    }

    .header-search:hover .search-form {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .search-form form {
        display: flex;
        margin: 0;
    }

    .search-input {
        flex: 1;
        border: none;
        padding: 12px 15px;
        outline: none;
        border-radius: 8px 0 0 8px;
    }

    .search-submit {
        background: #d4af37;
        border: none;
        color: #fff;
        padding: 12px 15px;
        cursor: pointer;
        border-radius: 0 8px 8px 0;
        transition: background 0.3s ease;
    }

    .search-submit:hover {
        background: #b8941f;
    }

    .action-link {
        position: relative;
        color: #333;
        text-decoration: none;
        font-size: 18px;
        transition: color 0.3s ease;
    }

    .action-link:hover {
        color: #d4af37;
    }

    .count,
    .cart-count,
    .wishlist-count {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #d4af37;
        color: #fff;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    /* Cart Dropdown */
    .header-cart {
        position: relative;
    }

    .cart-toggle {
        color: #333;
        text-decoration: none;
        font-size: 18px;
        position: relative;
        transition: color 0.3s ease;
    }

    .cart-toggle:hover {
        color: #d4af37;
    }

    /* Wishlist Dropdown */
    .header-wishlist {
        position: relative;
    }

    .wishlist-toggle {
        color: #333;
        text-decoration: none;
        font-size: 18px;
        position: relative;
        transition: color 0.3s ease;
    }

    .wishlist-toggle:hover {
        color: #d4af37;
    }

    .wishlist-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background: #fff;
        width: 350px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 9999;
        margin-top: 10px;
    }

    .header-wishlist:hover .wishlist-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .wishlist-header {
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .wishlist-header h3 {
        margin: 0;
        font-size: 16px;
        color: #333;
    }

    .wishlist-content {
        max-height: 300px;
        overflow-y: auto;
    }

    .wishlist-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .wishlist-item .item-image img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 5px;
    }

    .wishlist-item .item-details {
        flex: 1;
    }

    .wishlist-item .item-details h4 {
        margin: 0 0 5px 0;
        font-size: 14px;
        color: #333;
    }

    .wishlist-item .item-details a {
        color: #333;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .wishlist-item .item-details a:hover {
        color: #d4af37;
    }

    .wishlist-item .item-price {
        color: #666;
        font-size: 13px;
    }

    .wishlist-footer {
        padding: 15px 20px;
        border-top: 1px solid #f0f0f0;
    }

    .wishlist-actions {
        text-align: center;
    }

    .wishlist-empty {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .wishlist-empty i {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .cart-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background: #fff;
        width: 350px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 9999;
        margin-top: 10px;
    }

    .header-cart:hover .cart-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .cart-header {
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .cart-header h3 {
        margin: 0;
        font-size: 16px;
        color: #333;
    }

    .cart-content {
        max-height: 300px;
        overflow-y: auto;
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .item-image img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 5px;
    }

    .item-details {
        flex: 1;
    }

    .item-details h4 {
        margin: 0 0 5px 0;
        font-size: 14px;
        color: #333;
    }

    .item-size {
        margin-bottom: 5px;
    }

    .size-label {
        font-size: 12px;
        color: #666;
    }

    .size-label strong {
        color: #d4af37;
    }

    .item-price {
        color: #666;
        font-size: 13px;
    }

    .remove-item {
        background: none;
        border: none;
        color: #999;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .remove-item:hover {
        color: #dc3545;
    }

    .cart-footer {
        padding: 15px 20px;
        border-top: 1px solid #f0f0f0;
    }

    .cart-total {
        text-align: center;
        margin-bottom: 15px;
        font-size: 16px;
    }

    .cart-actions {
        display: flex;
        gap: 10px;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 13px;
        text-align: center;
        transition: all 0.3s ease;
        flex: 1;
    }

    .btn-outline {
        border: 1px solid #d4af37;
        color: #d4af37;
        background: transparent;
    }

    .btn-outline:hover {
        background: #d4af37;
        color: #fff;
    }

    .btn-primary {
        background: #d4af37;
        color: #fff;
        border: 1px solid #d4af37;
    }

    .btn-primary:hover {
        background: #b8941f;
    }

    .cart-empty {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .cart-empty i {
        font-size: 48px;
        margin-bottom: 15px;
    }

    /* Mobile Menu */
    .mobile-menu-toggle {
        display: none;
        flex-direction: column;
        background: none;
        border: none;
        cursor: pointer;
        padding: 5px;
    }

    .mobile-menu-toggle span {
        width: 25px;
        height: 3px;
        background: #333;
        margin: 3px 0;
        transition: all 0.3s ease;
    }

    .mobile-nav {
        position: fixed;
        top: 0;
        right: -100%;
        width: 100%;
        height: 100vh;
        background: rgba(0, 0, 0, 0.8);
        z-index: 9999;
        transition: right 0.3s ease;
    }

    .mobile-nav.active {
        right: 0;
    }

    .mobile-nav-content {
        position: absolute;
        right: 0;
        top: 0;
        width: 300px;
        height: 100%;
        background: #fff;
        padding: 20px;
        overflow-y: auto;
    }

    .mobile-nav-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .mobile-nav-close {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
    }

    .mobile-menu {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .mobile-menu li {
        margin-bottom: 10px;
    }

    .mobile-menu a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 0;
        color: #333;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .mobile-menu a:hover {
        color: #d4af37;
    }

    .submenu {
        list-style: none;
        margin: 0;
        padding: 0 0 0 20px;
        display: none;
    }

    .submenu.active {
        display: block;
    }

    .submenu a {
        font-weight: normal;
        font-size: 14px;
        color: #666;
    }

    /* Override any conflicting styles */
    .nav-item.has-dropdown .dropdown-menu {
        display: block !important;
        float: none !important;
        transform: none !important;
        -webkit-transform: translateY(-10px) !important;
        -moz-transform: translateY(-10px) !important;
        -ms-transform: translateY(-10px) !important;
        -o-transform: translateY(-10px) !important;
    }

    .nav-item.has-dropdown:hover .dropdown-menu {
        -webkit-transform: translateY(0) !important;
        -moz-transform: translateY(0) !important;
        -ms-transform: translateY(0) !important;
        -o-transform: translateY(0) !important;
        transform: translateY(0) !important;
    }

    /* Force dropdown to show on hover - override all conflicts */
    .desktop-nav .nav-menu .nav-item.has-dropdown:hover .dropdown-menu {
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
        pointer-events: auto !important;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .desktop-nav {
            display: none;
        }

        .mobile-menu-toggle {
            display: flex;
        }

        .header-top-bar {
            padding: 5px 0;
            font-size: 12px;
        }

        .header-top-left,
        .header-top-right {
            gap: 15px;
        }

        .header-info-item:last-child {
            display: none;
        }
    }

    @media (max-width: 767px) {
        .header-actions {
            gap: 15px;
        }

        .header-wishlist {
            display: none;
        }

        .search-form {
            width: 250px;
        }

        .cart-dropdown {
            width: 300px;
        }
    }

    @media (max-width: 480px) {
        .header-top-bar {
            display: none;
        }

        .header-main {
            padding: 10px 0;
        }

        .logo-text {
            font-size: 24px;
        }

        .search-form {
            width: 200px;
        }

        .cart-dropdown {
            width: 250px;
        }

        .mobile-nav-content {
            width: 250px;
        }
    }
</style>

<!-- jquery latest version -->
<script src="js/vendor/jquery-1.12.0.min.js"></script>
<!-- bootstrap js -->
<script src="js/bootstrap.min.js"></script>
<!-- parallax js -->
<script src="js/parallax.min.js"></script>
<!-- owl.carousel js -->
<script src="js/owl.carousel.min.js"></script>
<!-- Img Zoom js -->
<script src="js/img-zoom/jquery.simpleLens.min.js"></script>
<!-- meanmenu js -->
<script src="js/jquery.meanmenu.js"></script>
<!-- jquery.countdown js -->
<script src="js/jquery.countdown.min.js"></script>
<!-- Nivo slider js
    ============================================ -->
<script src="lib/js/jquery.nivo.slider.js" type="text/javascript"></script>
<script src="lib/home.js" type="text/javascript"></script>
<!-- jquery-ui js -->
<script src="js/jquery-ui.min.js"></script>
<!-- sticky js -->
<script src="js/sticky.js"></script>
<!-- plugins js -->
<script src="js/plugins.js"></script>
<!-- main js -->
<script src="js/main.js"></script>

<script type="text/javascript">
    function removeFromWishlist(productId) {
        $.post('api/wishlist.php', {
            'action': 'remove',
            'product_id': productId
        }, function(data) {
            // Handle both JSON string and object responses
            const response = typeof data === 'string' ? JSON.parse(data) : data;
            if (response.success) {
                showHeaderNotification(response.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showHeaderNotification(response.message, 'error');
            }
        });
    }

    function showHeaderNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `header-notification ${type}`;
        notification.innerHTML = `
            <i class="fa fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
            <span>${message}</span>
        `;

        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : '#dc3545'};
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideInHeader 0.3s ease;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOutHeader 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Add animation keyframes for header notifications
    const headerStyle = document.createElement('style');
    headerStyle.textContent = `
        @keyframes slideInHeader {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutHeader {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(headerStyle);

    // Mobile menu toggle
    $(document).ready(function() {
        $('.mobile-menu-toggle').click(function() {
            $('.mobile-nav').addClass('active');
        });

        $('.mobile-nav-close, .mobile-nav').click(function(e) {
            if (e.target === this) {
                $('.mobile-nav').removeClass('active');
            }
        });

        // Mobile submenu toggle
        $('.mobile-menu .has-submenu > a').click(function(e) {
            e.preventDefault();
            $(this).siblings('.submenu').toggleClass('active');
            $(this).find('i').toggleClass('fa-angle-down fa-angle-up');
        });
    });

    function deleteCart(productId, size) {
        $.post('api/cookie.php', {
            'action': 'delete',
            'id': productId,
            'size': size
        }, function(data) {
            const response = typeof data === 'string' ? JSON.parse(data) : data;
            if (response.success) {
                showHeaderNotification(response.message || 'Đã xóa sản phẩm khỏi giỏ hàng', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showHeaderNotification(response.message || 'Lỗi khi xóa sản phẩm', 'error');
            }
        });
    }
</script>

</html>