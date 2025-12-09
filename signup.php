<?php
require_once('database/config.php');
require_once('database/dbhelper.php');
?>
<?php
include("Layout/header.php");
?>
<?php
include('config.php');
if (isset($_POST['dangky'])) {
    $fullname = $_POST['hovaten'];
    $tendangnhap  = $_POST['tendangnhap'];
    $email = $_POST['email'];
    $diachi = $_POST['diachi'];
    $matkhau = $_POST['matkhau'];
    $dienthoai = $_POST['dienthoai'];
    $sql_dangky = mysqli_query($mysqli, "INSERT INTO user(fullname,tendangnhap,email,diachi,matkhau,dienthoai,role,created_at,updated_at) VALUE('" . $fullname . "','" . $tendangnhap . "','" . $email . "','" . $diachi . "','" . $matkhau . "','" . $dienthoai . "','user',NOW(),NOW())");
    if ($sql_dangky) {
        if ($fullname != "" && $tendangnhap != "" && $email != "" && $diachi != "" && $dienthoai != "" && $matkhau != "") {
            echo '<script>alert("Đăng ký thành công.");
                window.location.href="login.php";
                </script>';
        }
    }
}
?>

<!-- Modern Signup Page -->
<div class="modern-signup-page">
    <!-- Hero Section -->
    <div class="signup-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Tham Gia LuxeAura</h1>
                <p class="hero-subtitle">Khám phá thế giới thời trang cao cấp cùng chúng tôi</p>
                <div class="hero-breadcrumb">
                    <a href="index.php">Trang chủ</a>
                    <i class="fa fa-angle-right"></i>
                    <span>Đăng ký</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Signup Form Section -->
    <div class="signup-form-section">
        <div class="container">
            <div class="signup-wrapper">
                <div class="signup-container">
                    <!-- Left Side - Form -->
                    <div class="signup-form-side">
                        <div class="form-header">
                            <div class="form-logo">
                                <h2>LuxeAura</h2>
                                <span>LuxeAura Fashion</span>
                            </div>
                            <h3 class="form-title">Tạo Tài Khoản Mới</h3>
                            <p class="form-description">Đăng ký để trải nghiệm mua sắm cao cấp và nhận những ưu đãi độc quyền</p>
                        </div>

                        <form action="#" method="POST" class="modern-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-user"></i>
                                        Họ và tên
                                    </label>
                                    <input type="text" name="hovaten" class="form-input" placeholder="Nhập họ và tên của bạn" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-user-circle"></i>
                                        Tên đăng nhập
                                    </label>
                                    <input type="text" name="tendangnhap" class="form-input" placeholder="Tên đăng nhập duy nhất" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-envelope"></i>
                                        Email
                                    </label>
                                    <input type="email" name="email" class="form-input" placeholder="your@email.com" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-phone"></i>
                                        Số điện thoại
                                    </label>
                                    <input type="tel" name="dienthoai" class="form-input" placeholder="0xxx xxx xxx" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-lock"></i>
                                        Mật khẩu
                                    </label>
                                    <input type="password" name="matkhau" class="form-input" placeholder="Mật khẩu mạnh" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-map-marker"></i>
                                        Địa chỉ
                                    </label>
                                    <input type="text" name="diachi" class="form-input" placeholder="Địa chỉ của bạn" required>
                                </div>
                            </div>

                            <div class="form-checkbox">
                                <label class="checkbox-label">
                                    <input type="checkbox" required>
                                    <span class="checkmark"></span>
                                    Tôi đồng ý với <a href="#" class="terms-link">Điều khoản sử dụng</a> và <a href="#" class="terms-link">Chính sách bảo mật</a>
                                </label>
                            </div>

                            <button type="submit" name="dangky" class="signup-btn">
                                <span>Tạo Tài Khoản</span>
                                <i class="fa fa-arrow-right"></i>
                            </button>

                            <div class="form-footer">
                                <p>Đã có tài khoản? <a href="login.php" class="login-link">Đăng nhập ngay</a></p>
                            </div>
                        </form>
                    </div>

                    <!-- Right Side - Benefits -->
                    <div class="signup-benefits-side">
                        <div class="benefits-content">
                            <h3 class="benefits-title">Tại sao chọn LuxeAura?</h3>

                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="benefit-text">
                                    <h4>Sản phẩm cao cấp</h4>
                                    <p>Thời trang luxury từ các thương hiệu hàng đầu thế giới</p>
                                </div>
                            </div>

                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fa fa-truck"></i>
                                </div>
                                <div class="benefit-text">
                                    <h4>Giao hàng miễn phí</h4>
                                    <p>Miễn phí vận chuyển cho đơn hàng trên 2,000,000 VNĐ</p>
                                </div>
                            </div>

                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fa fa-shield"></i>
                                </div>
                                <div class="benefit-text">
                                    <h4>Bảo hành chính hãng</h4>
                                    <p>Cam kết 100% sản phẩm chính hãng với bảo hành toàn diện</p>
                                </div>
                            </div>

                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fa fa-gift"></i>
                                </div>
                                <div class="benefit-text">
                                    <h4>Ưu đãi độc quyền</h4>
                                    <p>Nhận ngay voucher 500K và ưu đãi member VIP</p>
                                </div>
                            </div>

                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fa fa-headphones"></i>
                                </div>
                                <div class="benefit-text">
                                    <h4>Hỗ trợ 24/7</h4>
                                    <p>Đội ngũ tư vấn chuyên nghiệp luôn sẵn sàng hỗ trợ</p>
                                </div>
                            </div>

                            <div class="benefit-item">
                                <div class="benefit-icon">
                                    <i class="fa fa-refresh"></i>
                                </div>
                                <div class="benefit-text">
                                    <h4>Đổi trả dễ dàng</h4>
                                    <p>Chính sách đổi trả linh hoạt trong 30 ngày</p>
                                </div>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="signup-stats">
                            <div class="stat-item">
                                <div class="stat-number">50K+</div>
                                <div class="stat-label">Khách hàng tin tưởng</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">10K+</div>
                                <div class="stat-label">Sản phẩm cao cấp</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">99%</div>
                                <div class="stat-label">Khách hàng hài lòng</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trust Indicators -->
    <div class="trust-section">
        <div class="container">
            <div class="trust-content">
                <div class="trust-item">
                    <i class="fa fa-lock"></i>
                    <span>Bảo mật SSL 256-bit</span>
                </div>
                <div class="trust-item">
                    <i class="fa fa-shield"></i>
                    <span>Thanh toán an toàn</span>
                </div>
                <div class="trust-item">
                    <i class="fa fa-check-circle"></i>
                    <span>Chứng nhận chất lượng</span>
                </div>
                <div class="trust-item">
                    <i class="fa fa-phone"></i>
                    <span>Hỗ trợ 24/7</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modern Signup Styles -->
<style>
    .modern-signup-page {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
        min-height: 100vh;
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    /* Hero Section */
    .signup-hero {
        position: relative;
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.8)), url('images/banner/1.jpg');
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
    .signup-form-section {
        padding: 80px 0;
        background: #0f0f0f;
    }

    .signup-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }

    .signup-container {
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
    .signup-form-side {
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

    /* Checkbox */
    .form-checkbox {
        margin: 30px 0;
    }

    .checkbox-label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #ccc;
        font-size: 14px;
        line-height: 1.5;
        cursor: pointer;
    }

    .checkbox-label input[type="checkbox"] {
        display: none;
    }

    .checkmark {
        width: 20px;
        height: 20px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 4px;
        position: relative;
        transition: all 0.3s ease;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .checkbox-label input[type="checkbox"]:checked+.checkmark {
        background: #d4af37;
        border-color: #d4af37;
    }

    .checkbox-label input[type="checkbox"]:checked+.checkmark::after {
        content: '';
        position: absolute;
        left: 6px;
        top: 2px;
        width: 6px;
        height: 10px;
        border: solid #000;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .terms-link {
        color: #d4af37;
        text-decoration: none;
    }

    .terms-link:hover {
        text-decoration: underline;
    }

    /* Submit Button */
    .signup-btn {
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
    }

    .signup-btn:hover {
        background: linear-gradient(135deg, #b8941f 0%, #d4af37 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
    }

    .form-footer {
        text-align: center;
        margin-top: 30px;
        color: #ccc;
    }

    .login-link {
        color: #d4af37;
        text-decoration: none;
        font-weight: 500;
    }

    .login-link:hover {
        text-decoration: underline;
    }

    /* Benefits Side */
    .signup-benefits-side {
        padding-left: 30px;
        border-left: 1px solid rgba(255, 255, 255, 0.1);
    }

    .benefits-title {
        color: #d4af37;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 30px;
        text-align: center;
    }

    .benefit-item {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 25px;
        padding: 20px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
    }

    .benefit-item:hover {
        background: rgba(212, 175, 55, 0.05);
        border-color: rgba(212, 175, 55, 0.2);
        transform: translateX(5px);
    }

    .benefit-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #000;
        font-size: 20px;
        flex-shrink: 0;
    }

    .benefit-text h4 {
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 8px 0;
    }

    .benefit-text p {
        color: #ccc;
        font-size: 14px;
        line-height: 1.5;
        margin: 0;
    }

    /* Stats */
    .signup-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        color: #d4af37;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #ccc;
        font-size: 12px;
    }

    /* Trust Section */
    .trust-section {
        background: #000;
        padding: 30px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .trust-content {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 50px;
        flex-wrap: wrap;
    }

    .trust-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #ccc;
        font-size: 14px;
    }

    .trust-item i {
        color: #d4af37;
        font-size: 16px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .signup-container {
            grid-template-columns: 1fr;
            gap: 40px;
            padding: 30px;
        }

        .signup-form-side,
        .signup-benefits-side {
            padding: 0;
            border: none;
        }

        .hero-title {
            font-size: 36px;
        }

        .trust-content {
            gap: 30px;
        }
    }

    @media (max-width: 767px) {
        .signup-form-section {
            padding: 40px 0;
        }

        .signup-container {
            margin: 0 15px;
            padding: 20px;
        }

        .hero-title {
            font-size: 28px;
        }

        .form-title {
            font-size: 24px;
        }

        .signup-stats {
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .trust-content {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 24px;
        }

        .signup-stats {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .trust-content {
            flex-direction: column;
            gap: 15px;
        }
    }
</style>

<?php require_once('Layout/footer.php'); ?>