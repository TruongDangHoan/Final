<?php
require_once('config.php');
require_once('database/config.php');
require_once('database/dbhelper.php');
if (isset($_POST['submit'])) {
    $tendangnhap = $_POST['tendangnhap'];
    $matkhau = $_POST['matkhau'];
    $sql = "SELECT * FROM user WHERE tendangnhap='" . $tendangnhap . "' AND matkhau='" . $matkhau . "' LIMIT 1";
    $row = mysqli_query($mysqli, $sql);
    $count = mysqli_num_rows($row);
    if ($count > 0) {
        $user = mysqli_fetch_assoc($row);
        if ($user['role'] == 'admin') {
            // $_SESSION['submit'] = $tendangnhap;
            echo '<script>alert("Xin chào Admin ^^");
                window.location.href="index.php";
                </script>';
            $tendangnhap = trim(strip_tags($_POST['tendangnhap']));
            $matkhau = trim(strip_tags($_POST['matkhau']));
            session_start();
            setcookie("tendangnhap", $tendangnhap, time() + 30 * 24 * 60 * 60, '/');
            setcookie("matkhau", $matkhau, time() + 30 * 24 * 60 * 60, '/');
        } else {
            // $_SESSION['submit'] = $tendangnhap;
            echo '<script>alert("Đăng nhập thành công.");
                    window.location.href="index.php";
                    </script>';
            session_start();
            setcookie("tendangnhap", $tendangnhap, time() + 30 * 24 * 60 * 60, '/');
            setcookie("matkhau", $matkhau, time() + 30 * 24 * 60 * 60, '/');
            require_once('database/dbhelper.php');
            $userId = $user['id_user'];
            if (isset($_COOKIE['cart'])) {
                $json = $_COOKIE['cart'];
                $cart = json_decode($json, true);
                foreach ($cart as $item) {
                    $product_id = $item['id'];
                    $quantity = $item['num'];
                    $size = isset($item['size']) ? $item['size'] : 'M';
                    $checkSql = "SELECT id, quantity FROM cart WHERE user_id = $userId AND product_id = $product_id AND size = '$size'";
                    $existing = executeSingleResult($checkSql);
                    if ($existing) {
                        $new_quantity = $existing['quantity'] + $quantity;
                        $updateSql = "UPDATE cart SET quantity = $new_quantity WHERE id = " . $existing['id'];
                        execute($updateSql);
                    } else {
                        $insertSql = "INSERT INTO cart (user_id, product_id, quantity, size) VALUES ($userId, $product_id, $quantity, '$size')";
                        execute($insertSql);
                    }
                }
                setcookie('cart', '[]', time() - 1000, '/');
            }
        }
    } else {
        echo '<script>alert("Tài khoản hoặc Mật khẩu không đúng,vui lòng nhập lại.");</script>';
    }
}
?>

<?php
include("Layout/header.php");
?>

<!-- Modern Login Page -->
<div class="modern-login-page">
    <!-- Hero Section -->
    <div class="login-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Chào Mừng Trở Lại</h1>
                <p class="hero-subtitle">Đăng nhập để tiếp tục trải nghiệm mua sắm cao cấp tại LuxeAura</p>
                <div class="hero-breadcrumb">
                    <a href="index.php">Trang chủ</a>
                    <i class="fa fa-angle-right"></i>
                    <span>Đăng nhập</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Form Section -->
    <div class="login-form-section">
        <div class="container">
            <div class="login-wrapper">
                <div class="login-container">
                    <!-- Left Side - Form -->
                    <div class="login-form-side">
                        <div class="form-header">
                            <div class="form-logo">
                                <h2>LuxeAura</h2>
                                <span>LuxeAura Fashion</span>
                            </div>
                            <h3 class="form-title">Đăng Nhập Tài Khoản</h3>
                            <p class="form-description">Chào mừng bạn quay trở lại! Vui lòng đăng nhập để tiếp tục</p>
                        </div>

                        <form action="#" method="POST" class="modern-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-user"></i>
                                        Tên đăng nhập
                                    </label>
                                    <input type="text" name="tendangnhap" class="form-input" placeholder="Nhập tên đăng nhập" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-lock"></i>
                                        Mật khẩu
                                    </label>
                                    <input type="password" name="matkhau" class="form-input" placeholder="Nhập mật khẩu" required>
                                </div>
                            </div>

                            <div class="form-options">
                                <div class="form-checkbox">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="rememberme7">
                                        <span class="checkmark"></span>
                                        Ghi nhớ đăng nhập
                                    </label>
                                </div>
                                <a href="#" class="forgot-link">Quên mật khẩu?</a>
                            </div>

                            <button type="submit" name="submit" class="login-btn">
                                <span>Đăng Nhập</span>
                                <i class="fa fa-arrow-right"></i>
                            </button>

                            <div class="form-divider">
                                <span>hoặc</span>
                            </div>


                            <div class="form-footer">
                                <p>Chưa có tài khoản? <a href="signup.php" class="signup-link">Đăng ký ngay</a></p>
                            </div>
                        </form>
                    </div>

                    <!-- Right Side - Welcome Content -->
                    <div class="login-welcome-side">
                        <div class="welcome-content">
                            <h3 class="welcome-title">Chào Mừng Bạn Quay Trở Lại!</h3>
                            <p class="welcome-subtitle">Trải nghiệm mua sắm thời trang cao cấp đang chờ đón bạn</p>

                            <div class="feature-highlight">
                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <h4>Sản phẩm mới nhất</h4>
                                        <p>Cập nhật xu hướng thời trang mới nhất từ các thương hiệu hàng đầu</p>
                                    </div>
                                </div>

                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fa fa-tags"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <h4>Ưu đãi độc quyền</h4>
                                        <p>Nhận ngay mã giảm giá 15% cho lần mua tiếp theo</p>
                                    </div>
                                </div>

                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fa fa-heart"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <h4>Danh sách yêu thích</h4>
                                        <p>Lưu và theo dõi những sản phẩm bạn quan tâm</p>
                                    </div>
                                </div>

                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fa fa-history"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <h4>Lịch sử mua hàng</h4>
                                        <p>Theo dõi đơn hàng và lịch sử giao dịch một cách dễ dàng</p>
                                    </div>
                                </div>

                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fa fa-gift"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <h4>Điểm thưởng VIP</h4>
                                        <p>Tích lũy điểm thưởng và đổi quà hấp dẫn</p>
                                    </div>
                                </div>

                                <div class="highlight-item">
                                    <div class="highlight-icon">
                                        <i class="fa fa-bell"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <h4>Thông báo đặc biệt</h4>
                                        <p>Nhận thông báo về sale, sự kiện và sản phẩm mới</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Member Benefits -->
                            <div class="member-benefits">
                                <h4 class="benefits-title">Quyền lợi thành viên</h4>
                                <div class="benefits-grid">
                                    <div class="benefit-card">
                                        <i class="fa fa-shipping-fast"></i>
                                        <span>Miễn phí vận chuyển</span>
                                    </div>
                                    <div class="benefit-card">
                                        <i class="fa fa-undo"></i>
                                        <span>Đổi trả 30 ngày</span>
                                    </div>
                                    <div class="benefit-card">
                                        <i class="fa fa-headset"></i>
                                        <span>Hỗ trợ 24/7</span>
                                    </div>
                                    <div class="benefit-card">
                                        <i class="fa fa-shield-alt"></i>
                                        <span>Bảo hành chính hãng</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Section -->
    <div class="quick-access-section">
        <div class="container">
            <div class="quick-access-content">
                <div class="access-item">
                    <i class="fa fa-shopping-bag"></i>
                    <span>Mua sắm nhanh</span>
                </div>
                <div class="access-item">
                    <i class="fa fa-search"></i>
                    <span>Tìm kiếm sản phẩm</span>
                </div>
                <div class="access-item">
                    <i class="fa fa-phone"></i>
                    <span>Liên hệ hỗ trợ</span>
                </div>
                <div class="access-item">
                    <i class="fa fa-map-marker"></i>
                    <span>Tìm cửa hàng</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modern Login Styles -->
<style>
    .modern-login-page {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        min-height: 100vh;
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    /* Hero Section */
    .login-hero {
        position: relative;
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.8)), url('images/banner/2.jpg');
        background-size: cover;
        background-position: center;
        padding: 80px 0;
        text-align: center;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(212, 175, 55, 0.1) 0%, rgba(0, 0, 0, 0.8) 100%);
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 48px;
        font-weight: bold;
        color: #d4af37;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .hero-subtitle {
        font-size: 18px;
        color: #ccc;
        margin-bottom: 25px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .hero-breadcrumb {
        color: #999;
    }

    .hero-breadcrumb a {
        color: #d4af37;
        text-decoration: none;
    }

    .hero-breadcrumb i {
        margin: 0 10px;
    }

    /* Form Section */
    .login-form-section {
        padding: 80px 0;
        background: #0f0f0f;
    }

    .login-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }

    .login-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(212, 175, 55, 0.1);
    }

    /* Form Side */
    .login-form-side {
        padding-right: 30px;
    }

    .form-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .form-logo h2 {
        color: #d4af37;
        font-size: 32px;
        font-weight: bold;
        margin: 0;
        letter-spacing: 2px;
    }

    .form-logo span {
        color: #999;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .form-title {
        color: #fff;
        font-size: 28px;
        font-weight: 600;
        margin: 30px 0 15px 0;
    }

    .form-description {
        color: #ccc;
        font-size: 14px;
        line-height: 1.6;
    }

    /* Form Styling */
    .modern-form {
        margin-top: 30px;
    }

    .form-row {
        margin-bottom: 25px;
    }

    .form-group {
        position: relative;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #d4af37;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-label i {
        width: 16px;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        color: #fff;
        font-size: 16px;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-input:focus {
        outline: none;
        border-color: #d4af37;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    .form-input::placeholder {
        color: #999;
    }

    /* Form Options */
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 30px 0;
    }

    .form-checkbox {
        display: flex;
        align-items: center;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ccc;
        font-size: 14px;
        cursor: pointer;
    }

    .checkbox-label input[type="checkbox"] {
        display: none;
    }

    .checkmark {
        width: 18px;
        height: 18px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 4px;
        position: relative;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .checkbox-label input[type="checkbox"]:checked+.checkmark {
        background: #d4af37;
        border-color: #d4af37;
    }

    .checkbox-label input[type="checkbox"]:checked+.checkmark::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 1px;
        width: 5px;
        height: 10px;
        border: solid #000;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .forgot-link {
        color: #d4af37;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s ease;
    }

    .forgot-link:hover {
        color: #fff;
        text-decoration: underline;
    }

    /* Login Button */
    .login-btn {
        width: 100%;
        padding: 18px 30px;
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        color: #000;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 30px;
    }

    .login-btn:hover {
        background: linear-gradient(135deg, #b8941f 0%, #d4af37 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
    }

    /* Form Divider */
    .form-divider {
        text-align: center;
        margin: 30px 0;
        position: relative;
    }

    .form-divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
    }

    .form-divider span {
        background: #1a1a1a;
        padding: 0 20px;
        color: #999;
        font-size: 14px;
    }

    /* Social Login */
    .social-login {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-bottom: 30px;
    }

    .social-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 15px 20px;
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.02);
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .facebook-btn:hover {
        border-color: #4267B2;
        background: rgba(66, 103, 178, 0.1);
    }

    .google-btn:hover {
        border-color: #db4437;
        background: rgba(219, 68, 55, 0.1);
    }

    .social-btn i {
        font-size: 16px;
    }

    .form-footer {
        text-align: center;
        color: #ccc;
    }

    .signup-link {
        color: #d4af37;
        text-decoration: none;
        font-weight: 500;
    }

    .signup-link:hover {
        text-decoration: underline;
    }

    /* Welcome Side */
    .login-welcome-side {
        padding-left: 30px;
        border-left: 1px solid rgba(255, 255, 255, 0.1);
    }

    .welcome-title {
        color: #d4af37;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 15px;
        text-align: center;
    }

    .welcome-subtitle {
        color: #ccc;
        text-align: center;
        margin-bottom: 40px;
        font-size: 16px;
        line-height: 1.6;
    }

    .feature-highlight {
        margin-bottom: 40px;
    }

    .highlight-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 20px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
    }

    .highlight-item:hover {
        background: rgba(212, 175, 55, 0.05);
        border-color: rgba(212, 175, 55, 0.2);
        transform: translateX(5px);
    }

    .highlight-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #000;
        font-size: 16px;
        flex-shrink: 0;
    }

    .highlight-text h4 {
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 5px 0;
    }

    .highlight-text p {
        color: #ccc;
        font-size: 12px;
        line-height: 1.4;
        margin: 0;
    }

    /* Member Benefits */
    .member-benefits {
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .benefits-title {
        color: #d4af37;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        text-align: center;
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .benefit-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 20px 15px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        text-align: center;
        transition: all 0.3s ease;
    }

    .benefit-card:hover {
        background: rgba(212, 175, 55, 0.05);
        border-color: rgba(212, 175, 55, 0.2);
    }

    .benefit-card i {
        color: #d4af37;
        font-size: 20px;
    }

    .benefit-card span {
        color: #ccc;
        font-size: 12px;
        font-weight: 500;
    }

    /* Quick Access Section */
    .quick-access-section {
        background: #000;
        padding: 30px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .quick-access-content {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 50px;
        flex-wrap: wrap;
    }

    .access-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ccc;
        font-size: 14px;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .access-item:hover {
        color: #d4af37;
    }

    .access-item i {
        color: #d4af37;
        font-size: 16px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .login-container {
            grid-template-columns: 1fr;
            gap: 40px;
            padding: 30px;
        }

        .login-form-side,
        .login-welcome-side {
            padding: 0;
            border: none;
        }

        .hero-title {
            font-size: 36px;
        }

        .quick-access-content {
            gap: 30px;
        }

        .benefits-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 767px) {
        .login-form-section {
            padding: 40px 0;
        }

        .login-container {
            margin: 0 15px;
            padding: 20px;
        }

        .hero-title {
            font-size: 28px;
        }

        .form-title {
            font-size: 24px;
        }

        .form-options {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }

        .social-login {
            gap: 10px;
        }

        .benefits-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 24px;
        }

        .quick-access-content {
            flex-direction: column;
            gap: 15px;
        }

        .benefits-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<?php require_once('Layout/footer.php'); ?>