<?php

require_once('config.php');
require_once('database/dbhelper.php');
if (isset($_POST['submit']) && $_POST["password"] != '' && $_POST["newpassword"] != '' && $_POST["renewpassword"] != '') {
    $password = $_POST['password'];
    $newpassword = $_POST['newpassword'];
    $renewpassword = $_POST['renewpassword'];
    $sql = "SELECT * FROM user WHERE matkhau= '$password'";
    execute($sql);
    if (isset($_COOKIE['matkhau'])) {
        if ($password == $_COOKIE['matkhau']) {
            if ($newpassword != $renewpassword) {
                echo '<script language="javascript">
                    alert("Mật khẩu không khớp, vui lòng nhập lại!!! ");
                    window.location = "changePass.php";
                    </script>';
                die();
            } else {
                if (isset($_COOKIE['tendangnhap'])) {
                    $tendangnhap = $_COOKIE['tendangnhap'];
                    $sql = "UPDATE user set matkhau = '$newpassword' WHERE tendangnhap = '$tendangnhap'";
                    execute($sql);

                    echo '<script language ="javascript">
                        alert("Đổi mật khẩu thành công !");
                        window.location = "index.php";
                        </script>';

                    session_start();
                    if (isset($_COOKIE['tendangnhap']) && ($_COOKIE['tendangnhap'])) {
                        setcookie("tendangnhap", "", time() - 30 * 24 * 60 * 60, '/');
                        setcookie("matkhau", "", time() - 30 * 24 * 60 * 60, '/');

                        setcookie("tendangnhap", $tendangnhap, time() + 30 * 24 * 60 * 60, '/');
                        setcookie("matkhau", $newpassword, time() + 30 * 24 * 60 * 60, '/');
                    }
                }
            }
        } else {
            echo '<script language="javascript">
                        alert("Mật khẩu bạn nhập không chính xác !!!");
                        window.location = "login.php";
                     </script>';
        }
    }
}
?>

<?php include("Layout/header.php"); ?>

<style>
    /* Modern Change Password Styles */
    .change-password-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }

    .change-password-modern::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        animation: float 20s infinite linear;
        pointer-events: none;
    }

    @keyframes float {
        0% {
            transform: translateY(0px) translateX(0px);
        }

        50% {
            transform: translateY(-100px) translateX(100px);
        }

        100% {
            transform: translateY(0px) translateX(0px);
        }
    }

    .page-header {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
        z-index: 2;
    }

    .page-header h1 {
        color: white;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .page-header .breadcrumb {
        color: rgba(255, 255, 255, 0.8);
        font-size: 16px;
    }

    .page-header .breadcrumb a {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .page-header .breadcrumb a:hover {
        color: white;
    }

    .password-container {
        max-width: 600px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .password-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .card-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .card-header h2 {
        color: #2c3e50;
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .card-header p {
        color: #7f8c8d;
        font-size: 16px;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    .form-group label {
        display: block;
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group label em {
        color: #e74c3c;
        font-style: normal;
    }

    .form-control {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e1e8ed;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8f9fa;
        position: relative;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .password-requirements {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
        border-left: 4px solid #667eea;
    }

    .password-requirements h4 {
        color: #2c3e50;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .password-requirements ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .password-requirements li {
        color: #7f8c8d;
        font-size: 13px;
        margin-bottom: 5px;
        padding-left: 20px;
        position: relative;
    }

    .password-requirements li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #27ae60;
        font-weight: bold;
    }

    .submit-btn {
        width: 100%;
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        border: none;
        padding: 18px 30px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 20px;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }

    .additional-actions {
        text-align: center;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e1e8ed;
    }

    .additional-actions a {
        color: #667eea;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .additional-actions a:hover {
        color: #764ba2;
    }

    .security-info {
        background: #e8f5e8;
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
        border-left: 4px solid #27ae60;
    }

    .security-info h4 {
        color: #27ae60;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }

    .security-info h4 i {
        margin-right: 8px;
    }

    .security-info p {
        color: #2c3e50;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 768px) {
        .change-password-modern {
            padding: 40px 20px;
        }

        .password-card {
            padding: 30px 20px;
        }

        .page-header h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="change-password-modern">
    <!-- Page Header -->
    <div class="page-header">
        <h1>Đổi Mật Khẩu</h1>
        <div class="breadcrumb">
            <a href="index.php">Trang chủ</a> / Đổi mật khẩu
        </div>
    </div>

    <!-- Password Change Form -->
    <div class="password-container">
        <div class="password-card">
            <div class="card-header">
                <h2>Cập Nhật Mật Khẩu</h2>
                <p>Thay đổi mật khẩu của bạn để bảo mật tài khoản tốt hơn</p>
            </div>

            <form action="#" method="POST" id="passwordForm">
                <div class="form-group">
                    <label for="password">
                        Mật khẩu hiện tại <em>*</em>
                    </label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="newpassword">
                        Mật khẩu mới <em>*</em>
                    </label>
                    <input type="password" id="newpassword" name="newpassword" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="renewpassword">
                        Xác nhận mật khẩu mới <em>*</em>
                    </label>
                    <input type="password" id="renewpassword" name="renewpassword" class="form-control" required>
                </div>

                <div class="password-requirements">
                    <h4>Yêu cầu mật khẩu:</h4>
                    <ul>
                        <li>Ít nhất 8 ký tự</li>
                        <li>Bao gồm chữ hoa và chữ thường</li>
                        <li>Có ít nhất một số</li>
                        <li>Có ít nhất một ký tự đặc biệt</li>
                    </ul>
                </div>

                <button type="submit" name="submit" class="submit-btn">
                    <i class="fa fa-lock"></i> Đổi Mật Khẩu
                </button>
            </form>

            <div class="security-info">
                <h4>
                    <i class="fa fa-shield"></i>
                    Bảo Mật Tài Khoản
                </h4>
                <p>
                    Mật khẩu mạnh giúp bảo vệ tài khoản của bạn khỏi những truy cập trái phép.
                    Chúng tôi khuyến nghị thay đổi mật khẩu định kỳ và không chia sẻ với người khác.
                </p>
            </div>

            <div class="additional-actions">
                <a href="login.php">Quay lại đăng nhập</a> |
                <a href="index.php">Về trang chủ</a>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        const newPassword = document.getElementById('newpassword').value;
        const confirmPassword = document.getElementById('renewpassword').value;

        if (newPassword !== confirmPassword) {
            e.preventDefault();
            alert('Mật khẩu xác nhận không khớp!');
            return false;
        }

        if (newPassword.length < 8) {
            e.preventDefault();
            alert('Mật khẩu phải có ít nhất 8 ký tự!');
            return false;
        }
    });
</script>

<?php require_once('Layout/footer.php'); ?>