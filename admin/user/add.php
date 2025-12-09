<?php
session_start();
if (!isset($_COOKIE['tendangnhap_admin'])) {
    header('Location: ../login.php');
}
?>
<?php
header("content-type:text/html; charset=UTF-8");
?>
<?php
require_once('../database/dbhelper.php');

$id_user = $fullname = $tendangnhap = $email = $diachi = $matkhau = $dienthoai = '';
$role = 'user';
$isEdit = false;

// Process form submission
if (!empty($_POST)) {
    try {
        if (isset($_POST['fullname'])) {
            $fullname = trim($_POST['fullname']);
        }
        if (isset($_POST['id_user'])) {
            $id_user = $_POST['id_user'];
        }
        if (isset($_POST['tendangnhap'])) {
            $tendangnhap = trim($_POST['tendangnhap']);
        }
        if (isset($_POST['email'])) {
            $email = trim($_POST['email']);
        }
        if (isset($_POST['diachi'])) {
            $diachi = trim($_POST['diachi']);
        }
        if (isset($_POST['matkhau'])) {
            $matkhau = trim($_POST['matkhau']);
        }
        if (isset($_POST['dienthoai'])) {
            $dienthoai = trim($_POST['dienthoai']);
        }
        if (isset($_POST['role'])) {
            $role = trim($_POST['role']);
        }

        // Validation
        if (empty($fullname)) {
            $_SESSION['error'] = "Tên khách hàng không được để trống!";
            header('Location: add.php' . ($id_user ? '?id_user=' . $id_user : ''));
            exit;
        }

        if (empty($email)) {
            $_SESSION['error'] = "Email không được để trống!";
            header('Location: add.php' . ($id_user ? '?id_user=' . $id_user : ''));
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Email không hợp lệ!";
            header('Location: add.php' . ($id_user ? '?id_user=' . $id_user : ''));
            exit;
        }

        if (empty($tendangnhap)) {
            $_SESSION['error'] = "Tên đăng nhập không được để trống!";
            header('Location: add.php' . ($id_user ? '?id_user=' . $id_user : ''));
            exit;
        }

        // Check if email exists (excluding current user when editing)
        $checkEmailSql = "SELECT id_user FROM user WHERE email = '$email'";
        if ($id_user) {
            $checkEmailSql .= " AND id_user != $id_user";
        }
        $existingUser = executeSingleResult($checkEmailSql);
        if ($existingUser) {
            $_SESSION['error'] = "Email đã tồn tại trong hệ thống!";
            header('Location: add.php' . ($id_user ? '?id_user=' . $id_user : ''));
            exit;
        }

        // Check if username exists (excluding current user when editing)
        $checkUsernameSql = "SELECT id_user FROM user WHERE tendangnhap = '$tendangnhap'";
        if ($id_user) {
            $checkUsernameSql .= " AND id_user != $id_user";
        }
        $existingUsername = executeSingleResult($checkUsernameSql);
        if ($existingUsername) {
            $_SESSION['error'] = "Tên đăng nhập đã tồn tại trong hệ thống!";
            header('Location: add.php' . ($id_user ? '?id_user=' . $id_user : ''));
            exit;
        }

        if (empty($id_user) && empty($matkhau)) {
            $_SESSION['error'] = "Mật khẩu không được để trống khi tạo mới!";
            header('Location: add.php');
            exit;
        }

        // Save to database
        if (empty($id_user)) {
            // Add new user
            $sql = "INSERT INTO user (fullname, tendangnhap, email, diachi, matkhau, dienthoai, role, created_at, updated_at) 
                    VALUES ('$fullname', '$tendangnhap', '$email', '$diachi', '$matkhau', '$dienthoai', '$role', NOW(), NOW())";
            $_SESSION['success'] = "Thêm khách hàng thành công!";
        } else {
            // Update existing user
            if (!empty($matkhau)) {
                $sql = "UPDATE user SET 
                        fullname = '$fullname', 
                        tendangnhap = '$tendangnhap',
                        email = '$email', 
                        diachi = '$diachi', 
                        matkhau = '$matkhau',
                        dienthoai = '$dienthoai',
                        role = '$role',
                        updated_at = NOW()
                        WHERE id_user = $id_user";
            } else {
                $sql = "UPDATE user SET 
                        fullname = '$fullname', 
                        tendangnhap = '$tendangnhap',
                        email = '$email', 
                        diachi = '$diachi', 
                        dienthoai = '$dienthoai',
                        role = '$role',
                        updated_at = NOW()
                        WHERE id_user = $id_user";
            }
            $_SESSION['success'] = "Cập nhật khách hàng thành công!";
        }

        execute($sql);
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['error'] = "Có lỗi xảy ra: " . $e->getMessage();
    }
}

// Load existing user data for editing
if (isset($_GET['id_user'])) {
    $id_user = $_GET['id_user'];
    $sql = 'SELECT * FROM user WHERE id_user = ' . $id_user;
    $user = executeSingleResult($sql);
    if ($user != null) {
        $fullname = $user['fullname'];
        $tendangnhap = $user['tendangnhap'];
        $email = $user['email'];
        $diachi = $user['diachi'] ?? '';
        $dienthoai = $user['dienthoai'] ?? '';
        $role = $user['role'] ?? 'user';
        $isEdit = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Sửa' : 'Thêm' ?> Khách Hàng - LuxeAura Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <!-- jQuery library -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <!-- Popper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <!-- Latest compiled JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</head>

<body class="bg-surface-secondary">
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg sticky-top">
        <div class="container-fluid px-4">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center" href="#">

                <span class="h4 mb-0 text-gradient bg-primary">LUXEAURA</span>
            </a>

            <!-- Toggle button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../product/index.php">
                            <i class="bi bi-bag-heart me-1"></i>Sản Phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active bg-primary rounded" href="index.php">
                            <i class="bi bi-person-check me-1"></i>Khách Hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../order/index.php">
                            <i class="bi bi-cash-stack me-1"></i>Đơn Hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../category/index.php">
                            <i class="bi bi-tags me-1"></i>Danh Mục
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../collection/index.php">
                            <i class="bi bi-collection me-1"></i>Thương Hiệu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../banner/index.php">
                            <i class="bi bi-image me-1"></i>Banner
                        </a>
                    </li>
                </ul>

                <!-- Right side menu -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="../../index.php">
                            <i class="bi bi-house-heart-fill me-1"></i>Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="../../logout.php" onclick="return confirm('Bạn có chắc muốn đăng xuất?')">
                            <i class="bi bi-box-arrow-left me-1"></i>Đăng xuất
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-gradient-primary">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col">
                                <h1 class="h3 text-white mb-0">
                                    <i class="bi bi-<?= $isEdit ? 'pencil' : 'plus-circle' ?> me-2"></i>
                                    <?= $isEdit ? 'Sửa' : 'Thêm' ?> Khách Hàng
                                </h1>
                                <p class="text-white-50 mb-0">
                                    <?= $isEdit ? 'Cập nhật thông tin khách hàng' : 'Thêm khách hàng mới vào hệ thống' ?>
                                </p>
                            </div>
                            <div class="col-auto">
                                <a href="index.php" class="btn btn-light btn-lg shadow">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    Quay Lại
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-white border-0 py-4">
                        <h4 class="mb-0">
                            <i class="bi bi-person-badge me-2 text-primary"></i>
                            Thông Tin Khách Hàng
                        </h4>
                    </div>

                    <div class="card-body p-4">
                        <form id="userForm" method="post">
                            <?php if ($isEdit): ?>
                                <input type="hidden" name="id_user" value="<?= $id_user ?>">
                            <?php endif; ?>

                            <div class="row g-4">
                                <!-- Fullname -->
                                <div class="col-md-6">
                                    <label for="fullname" class="form-label fw-semibold">
                                        <i class="bi bi-person me-1 text-primary"></i>
                                        Tên Khách Hàng <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg"
                                        id="fullname"
                                        name="fullname"
                                        value="<?= htmlspecialchars($fullname) ?>"
                                        placeholder="Nhập tên khách hàng"
                                        required>
                                    <div class="form-text">Tên đầy đủ của khách hàng</div>
                                </div>

                                <!-- Username -->
                                <div class="col-md-6">
                                    <label for="tendangnhap" class="form-label fw-semibold">
                                        <i class="bi bi-person-badge me-1 text-primary"></i>
                                        Tên Đăng Nhập <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg"
                                        id="tendangnhap"
                                        name="tendangnhap"
                                        value="<?= htmlspecialchars($tendangnhap) ?>"
                                        placeholder="Nhập tên đăng nhập"
                                        required>
                                    <div class="form-text">Tên đăng nhập để truy cập hệ thống</div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">
                                        <i class="bi bi-envelope me-1 text-primary"></i>
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email"
                                        class="form-control form-control-lg"
                                        id="email"
                                        name="email"
                                        value="<?= htmlspecialchars($email) ?>"
                                        placeholder="Nhập địa chỉ email"
                                        required>
                                    <div class="form-text">Email dùng để đăng nhập và liên hệ</div>
                                </div>

                                <!-- Phone Number -->
                                <div class="col-md-6">
                                    <label for="dienthoai" class="form-label fw-semibold">
                                        <i class="bi bi-telephone me-1 text-primary"></i>
                                        Số Điện Thoại
                                    </label>
                                    <input type="tel"
                                        class="form-control form-control-lg"
                                        id="dienthoai"
                                        name="dienthoai"
                                        value="<?= htmlspecialchars($dienthoai) ?>"
                                        placeholder="Nhập số điện thoại">
                                    <div class="form-text">Số điện thoại liên hệ (tùy chọn)</div>
                                </div>

                                <!-- Address -->
                                <div class="col-md-6">
                                    <label for="diachi" class="form-label fw-semibold">
                                        <i class="bi bi-geo-alt me-1 text-primary"></i>
                                        Địa Chỉ
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg"
                                        id="diachi"
                                        name="diachi"
                                        value="<?= htmlspecialchars($diachi) ?>"
                                        placeholder="Nhập địa chỉ">
                                    <div class="form-text">Địa chỉ của khách hàng (tùy chọn)</div>
                                </div>

                                <!-- Role -->
                                <div class="col-md-6">
                                    <label for="role" class="form-label fw-semibold">
                                        <i class="bi bi-person-gear me-1 text-primary"></i>
                                        Quyền tài khoản <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control form-control-lg" id="role" name="role" required>
                                        <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>Khách hàng</option>
                                        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                                    </select>
                                    <div class="form-text">Chọn quyền cho tài khoản này</div>
                                </div>

                                <!-- Password -->
                                <div class="col-md-6">
                                    <label for="matkhau" class="form-label fw-semibold">
                                        <i class="bi bi-lock me-1 text-primary"></i>
                                        Mật Khẩu <?= !$isEdit ? '<span class="text-danger">*</span>' : '' ?>
                                    </label>
                                    <div class="input-group">
                                        <input type="password"
                                            class="form-control form-control-lg"
                                            id="matkhau"
                                            name="matkhau"
                                            placeholder="<?= $isEdit ? 'Để trống nếu không đổi' : 'Nhập mật khẩu' ?>"
                                            <?= !$isEdit ? 'required' : '' ?>>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="bi bi-eye" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">
                                        <?= $isEdit ? 'Để trống nếu không muốn thay đổi mật khẩu' : 'Mật khẩu đăng nhập cho khách hàng' ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="row mt-5">
                                <div class="col-12">
                                    <div class="d-flex gap-3 justify-content-end">
                                        <a href="index.php" class="btn btn-light btn-lg px-4">
                                            <i class="bi bi-x-circle me-2"></i>Hủy Bỏ
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-lg px-4" id="submitBtn">
                                            <i class="bi bi-<?= $isEdit ? 'check-circle' : 'plus-circle' ?> me-2"></i>
                                            <span class="btn-text"><?= $isEdit ? 'Cập Nhật' : 'Thêm Mới' ?></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .form-label {
            margin-bottom: 0.75rem;
        }

        .card:hover {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .input-group .form-control:focus {
            z-index: 2;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Toggle password visibility
            $('#togglePassword').click(function() {
                const passwordField = $('#matkhau');
                const toggleIcon = $('#toggleIcon');

                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    toggleIcon.removeClass('bi-eye').addClass('bi-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    toggleIcon.removeClass('bi-eye-slash').addClass('bi-eye');
                }
            });

            // Form validation and submission
            $('#userForm').submit(function(e) {
                e.preventDefault();

                const fullname = $('#fullname').val().trim();
                const tendangnhap = $('#tendangnhap').val().trim();
                const email = $('#email').val().trim();
                const matkhau = $('#matkhau').val().trim();
                const isEdit = <?= $isEdit ? 'true' : 'false' ?>;

                // Client-side validation
                if (!fullname) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Vui lòng nhập tên khách hàng!',
                        confirmButtonColor: '#dc3545'
                    });
                    $('#fullname').focus();
                    return;
                }

                if (!tendangnhap) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Vui lòng nhập tên đăng nhập!',
                        confirmButtonColor: '#dc3545'
                    });
                    $('#tendangnhap').focus();
                    return;
                }

                if (!email) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Vui lòng nhập email!',
                        confirmButtonColor: '#dc3545'
                    });
                    $('#email').focus();
                    return;
                }

                // Email validation
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Email không hợp lệ!',
                        confirmButtonColor: '#dc3545'
                    });
                    $('#email').focus();
                    return;
                }

                if (!isEdit && !matkhau) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Vui lòng nhập mật khẩu!',
                        confirmButtonColor: '#dc3545'
                    });
                    $('#matkhau').focus();
                    return;
                }

                // Confirmation dialog
                Swal.fire({
                    title: 'Xác nhận',
                    text: isEdit ? 'Bạn có chắc muốn cập nhật thông tin khách hàng này?' : 'Bạn có chắc muốn thêm khách hàng mới?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: isEdit ? 'Cập nhật' : 'Thêm mới',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        const submitBtn = $('#submitBtn');
                        const originalText = submitBtn.find('.btn-text').text();
                        submitBtn.prop('disabled', true);
                        submitBtn.find('.btn-text').text('Đang xử lý...');
                        submitBtn.find('i').removeClass().addClass('spinner-border spinner-border-sm me-2');

                        // Submit form
                        setTimeout(() => {
                            this.submit();
                        }, 500);
                    }
                });
            });

            // Display alert messages from session
            <?php if (isset($_SESSION['success'])): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    text: '<?= $_SESSION['success'] ?>',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745',
                    timer: 3000
                });
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: '<?= $_SESSION['error'] ?>',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['warning'])): ?>
                Swal.fire({
                    icon: 'warning',
                    title: 'Cảnh báo!',
                    text: '<?= $_SESSION['warning'] ?>',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#ffc107'
                });
                <?php unset($_SESSION['warning']); ?>
            <?php endif; ?>
        });
    </script>

</body>

</html>