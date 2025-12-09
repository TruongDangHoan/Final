<?php
require_once('config.php');
require_once('database/dbhelper.php');

// Kiểm tra đăng nhập
if (!isset($_COOKIE['tendangnhap'])) {
    header('Location: login.php');
    exit;
}

$tendangnhap = $_COOKIE['tendangnhap'];
$message = '';
$message_type = '';

// Lấy thông tin user hiện tại
$sql = "SELECT * FROM user WHERE tendangnhap = ?";
$stmt = mysqli_prepare($mysqli, $sql);
mysqli_stmt_bind_param($stmt, 's', $tendangnhap);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header('Location: login.php');
    exit;
}

// Xử lý cập nhật thông tin
if (isset($_POST['update_profile'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $diachi = trim($_POST['diachi']);
    $dienthoai = trim($_POST['dienthoai']);

    // Validation
    $errors = [];

    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống";
    }

    if (empty($email)) {
        $errors[] = "Email không được để trống";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ";
    }

    if (empty($dienthoai)) {
        $errors[] = "Số điện thoại không được để trống";
    }

    // Kiểm tra email đã tồn tại chưa (trừ user hiện tại)
    if (!empty($email) && $email != $user['email']) {
        $check_sql = "SELECT id_user FROM user WHERE email = ? AND id_user != ?";
        $check_stmt = mysqli_prepare($mysqli, $check_sql);
        mysqli_stmt_bind_param($check_stmt, 'si', $email, $user['id_user']);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {
            $errors[] = "Email đã được sử dụng bởi tài khoản khác";
        }
    }

    // Nếu không có lỗi, cập nhật thông tin
    if (empty($errors)) {
        $update_sql = "UPDATE user SET fullname = ?, email = ?, diachi = ?, dienthoai = ?, updated_at = NOW() WHERE id_user = ?";
        $update_stmt = mysqli_prepare($mysqli, $update_sql);
        mysqli_stmt_bind_param($update_stmt, 'ssssi', $fullname, $email, $diachi, $dienthoai, $user['id_user']);

        if (mysqli_stmt_execute($update_stmt)) {
            $message = "Cập nhật thông tin thành công!";
            $message_type = 'success';

            // Cập nhật lại thông tin user
            $user['fullname'] = $fullname;
            $user['email'] = $email;
            $user['diachi'] = $diachi;
            $user['dienthoai'] = $dienthoai;
        } else {
            $message = "Có lỗi xảy ra khi cập nhật thông tin!";
            $message_type = 'error';
        }
    } else {
        $message = implode('<br>', $errors);
        $message_type = 'error';
    }
}

include("Layout/header.php");
?>

<!-- Modern Profile Page -->
<div class="modern-profile-page">
    <!-- Hero Section -->
    <div class="profile-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Thông Tin Cá Nhân</h1>
                <p class="hero-subtitle">Cập nhật thông tin tài khoản của bạn</p>
                <div class="hero-breadcrumb">
                    <a href="index.php">Trang chủ</a>
                    <i class="fa fa-angle-right"></i>
                    <span>Thông tin cá nhân</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Form Section -->
    <div class="profile-form-section">
        <div class="container">
            <div class="profile-wrapper">
                <div class="profile-container">
                    <!-- Left Side - Form -->
                    <div class="profile-form-side">
                        <div class="form-header">
                            <div class="form-logo">
                                <h2>LuxeAura</h2>
                                <span>LuxeAura Fashion</span>
                            </div>
                            <h3 class="form-title">Cập Nhật Thông Tin</h3>
                            <p class="form-description">Quản lý thông tin cá nhân và tài khoản của bạn</p>
                        </div>

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?= $message_type == 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                                <?= $message ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="#" method="POST" class="modern-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-user"></i>
                                        Họ và tên
                                    </label>
                                    <input type="text" name="fullname" class="form-input"
                                        value="<?= htmlspecialchars($user['fullname']) ?>"
                                        placeholder="Nhập họ và tên của bạn" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-user-circle"></i>
                                        Tên đăng nhập
                                    </label>
                                    <input type="text" class="form-input"
                                        value="<?= htmlspecialchars($user['tendangnhap']) ?>"
                                        placeholder="Tên đăng nhập" readonly>
                                    <div class="form-text">Tên đăng nhập không thể thay đổi</div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-envelope"></i>
                                        Email
                                    </label>
                                    <input type="email" name="email" class="form-input"
                                        value="<?= htmlspecialchars($user['email']) ?>"
                                        placeholder="your@email.com" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-phone"></i>
                                        Số điện thoại
                                    </label>
                                    <input type="tel" name="dienthoai" class="form-input"
                                        value="<?= htmlspecialchars($user['dienthoai']) ?>"
                                        placeholder="0xxx xxx xxx" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-map-marker"></i>
                                        Địa chỉ
                                    </label>
                                    <input type="text" name="diachi" class="form-input"
                                        value="<?= htmlspecialchars($user['diachi'] ?? '') ?>"
                                        placeholder="Địa chỉ của bạn">
                                </div>
                            </div>

                            <button type="submit" name="update_profile" class="profile-btn">
                                <span>Cập Nhật Thông Tin</span>
                                <i class="fa fa-save"></i>
                            </button>

                            <div class="form-footer">
                                <a href="changePass.php" class="change-password-link">
                                    <i class="fa fa-key"></i>
                                    Đổi mật khẩu
                                </a>
                                <a href="history_product.php" class="order-history-link">
                                    <i class="fa fa-history"></i>
                                    Lịch sử đơn hàng
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Right Side - Account Info -->
                    <div class="profile-info-side">
                        <div class="account-info">
                            <h3 class="info-title">Thông Tin Tài Khoản</h3>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-user-circle"></i>
                                </div>
                                <div class="info-text">
                                    <h4>Tên đăng nhập</h4>
                                    <p><?= htmlspecialchars($user['tendangnhap']) ?></p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <div class="info-text">
                                    <h4>Ngày tham gia</h4>
                                    <p>Thành viên từ <?= date('d/m/Y', strtotime($user['created_at'] ?? 'now')) ?></p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-shield"></i>
                                </div>
                                <div class="info-text">
                                    <h4>Vai trò</h4>
                                    <p><?= ucfirst($user['role'] ?? 'user') ?></p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fa fa-shopping-bag"></i>
                                </div>
                                <div class="info-text">
                                    <h4>Đơn hàng</h4>
                                    <p>Xem lịch sử mua hàng</p>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="quick-actions">
                            <h3 class="actions-title">Thao Tác Nhanh</h3>

                            <div class="action-item">
                                <a href="wishlist.php" class="action-link">
                                    <i class="fa fa-heart"></i>
                                    <span>Sản phẩm yêu thích</span>
                                </a>
                            </div>

                            <div class="action-item">
                                <a href="mailbox.php" class="action-link">
                                    <i class="fa fa-envelope"></i>
                                    <span>Hộp thư</span>
                                </a>
                            </div>

                            <div class="action-item">
                                <a href="contact_us.php" class="action-link">
                                    <i class="fa fa-headphones"></i>
                                    <span>Hỗ trợ khách hàng</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modern Profile Page Styles */
    .modern-profile-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .profile-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }

    .profile-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,100 1000,0 1000,100"/></svg>');
        background-size: cover;
    }

    .hero-content {
        text-align: center;
        color: white;
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .hero-subtitle {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .hero-breadcrumb {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
    }

    .hero-breadcrumb a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: color 0.3s;
    }

    .hero-breadcrumb a:hover {
        color: white;
    }

    .profile-form-section {
        padding: 60px 0;
    }

    .profile-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .profile-form-side {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .form-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .form-logo h2 {
        color: #d4af37;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .form-logo span {
        color: #666;
        font-size: 0.9rem;
    }

    .form-title {
        font-size: 1.8rem;
        font-weight: 600;
        margin: 20px 0 10px;
        color: #333;
    }

    .form-description {
        color: #666;
        font-size: 1rem;
    }

    .modern-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .form-row {
        display: flex;
        flex-direction: column;
    }

    .form-group {
        position: relative;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-label i {
        color: #d4af37;
        width: 16px;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e1e5e9;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
        background: #f8f9fa;
    }

    .form-input:focus {
        outline: none;
        border-color: #d4af37;
        background: white;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    .form-input[readonly] {
        background: #f1f3f4;
        color: #666;
        cursor: not-allowed;
    }

    .form-text {
        font-size: 0.85rem;
        color: #666;
        margin-top: 5px;
    }

    .profile-btn {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 20px;
    }

    .profile-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
    }

    .form-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e1e5e9;
    }

    .form-footer a {
        color: #d4af37;
        text-decoration: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: color 0.3s;
    }

    .form-footer a:hover {
        color: #b8941f;
    }

    .profile-info-side {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .account-info,
    .quick-actions {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .info-title,
    .actions-title {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 25px;
        color: #333;
        text-align: center;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .info-text h4 {
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 5px;
        font-weight: 500;
    }

    .info-text p {
        font-size: 1rem;
        color: #333;
        font-weight: 600;
        margin: 0;
    }

    .action-item {
        margin-bottom: 15px;
    }

    .action-link {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 12px;
        color: #333;
        text-decoration: none;
        transition: all 0.3s;
    }

    .action-link:hover {
        background: #d4af37;
        color: white;
        transform: translateX(5px);
    }

    .action-link i {
        font-size: 1.2rem;
        width: 20px;
    }

    /* Alert Styles */
    .alert {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 25px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .profile-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .hero-title {
            font-size: 2rem;
        }

        .profile-form-side {
            padding: 30px 20px;
        }

        .form-footer {
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }
    }
</style>

<?php include("Layout/footer.php"); ?>