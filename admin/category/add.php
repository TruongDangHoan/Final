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

            // Kiểm tra trùng tên danh mục
            $checkSql = "SELECT * FROM category WHERE name = '$name'";
            if ($id != '') {
                $checkSql .= " AND id != $id";
            }
            $existingCategory = executeSingleResult($checkSql);

            if ($existingCategory != null) {
                $_SESSION['error'] = "Tên danh mục đã tồn tại!";
                header('Location: add.php' . ($id ? '?id=' . $id : ''));
                die();
            }

            // Lưu vào DB
            if ($id == '') {
                // Thêm danh mục
                $sql = 'INSERT INTO category(name, created_at, updated_at) 
                        VALUES ("' . $name . '","' . $created_at . '","' . $updated_at . '")';
                $_SESSION['success'] = "Thêm danh mục mới thành công!";
            } else {
                // Sửa danh mục
                $sql = 'UPDATE category SET name="' . $name . '", updated_at="' . $updated_at . '" WHERE id=' . $id;
                $_SESSION['success'] = "Cập nhật danh mục thành công!";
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
        $_SESSION['error'] = "Tên danh mục không được để trống!";
        header('Location: add.php' . ($id ? '?id=' . $id : ''));
        die();
    }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = 'SELECT * FROM category WHERE id=' . $id;
    $category = executeSingleResult($sql);
    if ($category != null) {
        $name = $category['name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id != '' ? 'Sửa' : 'Thêm' ?> Danh Mục</title>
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
                        <a class="nav-link active bg-primary rounded" href="index.php">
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
                                    <i class="bi bi-<?= $id != '' ? 'pencil-square' : 'plus-circle' ?> me-2"></i>
                                    <?= $id != '' ? 'Chỉnh Sửa' : 'Thêm Mới' ?> Danh Mục
                                </h1>
                                <p class="text-white-50 mb-0">
                                    <?= $id != '' ? 'Cập nhật thông tin danh mục sản phẩm' : 'Thêm danh mục mới vào hệ thống' ?>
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
                            Thông Tin Danh Mục
                        </h4>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" onsubmit="handleFormSubmit(event)">
                            <input type="hidden" name="id" value="<?= $id ?>">

                            <!-- Category Name -->
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-tag me-1"></i>Tên Danh Mục
                                        </label>
                                        <input type="text"
                                            class="form-control form-control-lg"
                                            name="name"
                                            value="<?= $name ?>"
                                            required
                                            placeholder="Nhập tên danh mục..."
                                            maxlength="100">
                                        <div class="form-text">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Tên danh mục không được trùng với các danh mục đã có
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
                                                        <small class="text-muted">ID Danh Mục:</small>
                                                        <div class="fw-semibold">#<?= $id ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted">Số Sản Phẩm:</small>
                                                        <div class="fw-semibold">
                                                            <?php
                                                            $productCountSql = "SELECT COUNT(*) as count FROM product WHERE id_category = $id";
                                                            $productCount = executeSingleResult($productCountSql);
                                                            echo $productCount['count'] . ' sản phẩm';
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Submit Buttons -->
                            <div class="mt-5 text-end">
                                <div class="btn-group" role="group">
                                    <a href="index.php" class="btn btn-outline-secondary btn-lg">
                                        <i class="bi bi-x-circle me-2"></i>Hủy Bỏ
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle me-2"></i>
                                        <?= $id != '' ? 'Cập Nhật' : 'Thêm Mới' ?>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-white border-0 py-4">
                        <h4 class="mb-0">
                            <i class="bi bi-bar-chart me-2 text-primary"></i>
                            Thống Kê Nhanh
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="text-center">
                                    <div class="icon icon-shape bg-primary text-white text-xl rounded-3 mx-auto mb-3">
                                        <i class="bi bi-tags"></i>
                                    </div>
                                    <h5 class="mb-1">
                                        <?php
                                        $sql = "SELECT COUNT(*) as count FROM category";
                                        $result = executeSingleResult($sql);
                                        echo $result['count'];
                                        ?>
                                    </h5>
                                    <p class="text-muted mb-0">Tổng Danh Mục</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <div class="icon icon-shape bg-success text-white text-xl rounded-3 mx-auto mb-3">
                                        <i class="bi bi-bag-heart"></i>
                                    </div>
                                    <h5 class="mb-1">
                                        <?php
                                        $sql = "SELECT COUNT(*) as count FROM product";
                                        $result = executeSingleResult($sql);
                                        echo $result['count'];
                                        ?>
                                    </h5>
                                    <p class="text-muted mb-0">Tổng Sản Phẩm</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <div class="icon icon-shape bg-info text-white text-xl rounded-3 mx-auto mb-3">
                                        <i class="bi bi-collection"></i>
                                    </div>
                                    <h5 class="mb-1">
                                        <?php
                                        $sql = "SELECT COUNT(*) as count FROM collections";
                                        $result = executeSingleResult($sql);
                                        echo $result['count'];
                                        ?>
                                    </h5>
                                    <p class="text-muted mb-0">Thương Hiệu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .icon-shape {
            width: 3rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .btn-group .btn {
            min-width: 120px;
        }
    </style>

    <script>
        // Form validation and submission
        function handleFormSubmit(event) {
            event.preventDefault();

            const name = document.querySelector('input[name="name"]').value.trim();

            if (!name) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Tên danh mục không được để trống!',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            if (name.length < 2) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Tên danh mục phải có ít nhất 2 ký tự!',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            const action = document.querySelector('input[name="id"]').value ? 'cập nhật' : 'thêm mới';

            Swal.fire({
                title: `Xác nhận ${action} danh mục?`,
                text: `Bạn có chắc chắn muốn ${action} danh mục "${name}"?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Xác nhận',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Đang xử lý...',
                        text: 'Vui lòng chờ',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form
                    event.target.submit();
                }
            });
        }

        // Display alert messages from session
        $(document).ready(function() {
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