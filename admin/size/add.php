<?php
session_start();
if (!isset($_COOKIE['tendangnhap_admin'])) {
    header('Location: ../login.php');
}
?>
<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$id = $name = '';
if (!empty($_POST['name'])) {
    $name = '';
    if (isset($_POST['name'])) {
        $name = trim($_POST['name']);
        $name = str_replace('"', '\\"', $name);
    }
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
    }

    if (!empty($name)) {
        try {
            $created_at = $updated_at = date('Y-m-d H:i:s');

            // Kiểm tra trùng tên size
            $checkSql = "SELECT * FROM sizes WHERE name = '$name'";
            if ($id != '') {
                $checkSql .= " AND id != $id";
            }
            $existingSize = executeSingleResult($checkSql);

            if ($existingSize != null) {
                $_SESSION['error'] = "Tên size đã tồn tại!";
                header('Location: add.php' . ($id ? '?id=' . $id : ''));
                die();
            }

            // Lưu vào DB
            if ($id == '') {
                // Thêm size
                $sql = 'INSERT INTO sizes(name, created_at, updated_at) 
                        VALUES ("' . $name . '","' . $created_at . '","' . $updated_at . '")';
                $_SESSION['success'] = "Thêm size mới thành công!";
            } else {
                // Sửa size
                $sql = 'UPDATE sizes SET name="' . $name . '", updated_at="' . $updated_at . '" WHERE id=' . $id;
                $_SESSION['success'] = "Cập nhật size thành công!";
            }

            execute($sql);
            header('Location: index.php');
            die();
        } catch (Exception $e) {
            $_SESSION['error'] = "Có lỗi xảy ra: " . $e->getMessage();
            header('Location: add.php' . ($id ? '?id=' . $id : ''));
            die();
        }
    } else {
        $_SESSION['error'] = "Tên size không được để trống!";
        header('Location: add.php' . ($id ? '?id=' . $id : ''));
        die();
    }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = 'SELECT * FROM sizes WHERE id=' . $id;
    $size = executeSingleResult($sql);
    if ($size != null) {
        $name = $size['name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id != '' ? 'Sửa' : 'Thêm' ?> Size</title>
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
                        <a class="nav-link" href="../user/index.php">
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
                    <li class="nav-item">
                        <a class="nav-link active bg-primary rounded" href="index.php">
                            <i class="bi bi-arrows-fullscreen me-1"></i>Size
                        </a>
                    </li>
                </ul>

                <!-- Right side menu -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="../../index.php">
                            <i class="bi bi-house-heart-fill me-1"></i> Trang chủ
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
                                    <i class="bi bi-<?= $id != '' ? 'pencil-square' : 'plus-circle' ?> me-2"></i>
                                    <?= $id != '' ? 'Chỉnh Sửa' : 'Thêm Mới' ?> Size
                                </h1>
                                <p class="text-white-50 mb-0">
                                    <?= $id != '' ? 'Cập nhật thông tin size sản phẩm' : 'Thêm size mới vào hệ thống' ?>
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
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-white border-0 py-4">
                        <h4 class="mb-0">
                            <i class="bi bi-info-circle me-2 text-primary"></i>
                            Thông Tin Size
                        </h4>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" onsubmit="handleFormSubmit(event)">
                            <input type="hidden" name="id" value="<?= $id ?>">

                            <!-- Size Name -->
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-tag me-1"></i>Tên Size
                                        </label>
                                        <input type="text"
                                            class="form-control form-control-lg"
                                            name="name"
                                            value="<?= $name ?>"
                                            required
                                            placeholder="Nhập tên size..."
                                            maxlength="100">
                                        <div class="form-text">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Tên size không được trùng với các size đã có
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Preview Section -->
                            <?php if ($id != ''): ?>
                                <div class="row g-4 mt-3">
                                    <div class="col-12">
                                        <div class="card bg-light border-0">
                                            <div class="card-body">
                                                <h6 class="mb-3">
                                                    <i class="bi bi-eye me-2 text-primary"></i>
                                                    Thông Tin Hiện Tại
                                                </h6>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <small class="text-muted">ID Size:</small>
                                                        <div class="fw-semibold">#<?= $id ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted">Tên Size:</small>
                                                        <div class="fw-semibold"><?= htmlspecialchars($name) ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Submit Buttons -->
                            <div class="row g-4 mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-end gap-3">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-save me-2"></i>Lưu Thay Đổi
                                        </button>
                                        <a href="index.php" class="btn btn-secondary btn-lg">
                                            <i class="bi bi-x-circle me-2"></i>Hủy Bỏ
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <?php if (isset($_SESSION['success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: '<?= $_SESSION['success'] ?>',
                showConfirmButton: false,
                timer: 2500
            });
        </script>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: '<?= $_SESSION['error'] ?>',
                showConfirmButton: true
            });
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

</body>

</html>