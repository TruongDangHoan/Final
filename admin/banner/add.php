<?php
session_start();
if (!isset($_COOKIE['tendangnhap_admin'])) {
    header('Location: ../login.php');
}
?>
<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$id = $title = $type = $image = $link_url = $position = $is_active = '';
$banner_title = $banner_subtitle = $banner_description = $button_text = $button_secondary_text = $button_secondary_url = '';
$text_color = '#ffffff';
$subtitle_color = '#d4af37';
$is_active = 1; // Default active

if (!empty($_POST['title'])) {
    $title = trim($_POST['title']);
    $type = $_POST['type'] ?? 'static';
    $link_url = trim($_POST['link_url']);
    $position = intval($_POST['position']);
    $is_active = intval($_POST['is_active']);
    $banner_title = trim($_POST['banner_title']);
    $banner_subtitle = trim($_POST['banner_subtitle']);
    $banner_description = trim($_POST['banner_description']);
    $button_text = trim($_POST['button_text']);
    $button_secondary_text = trim($_POST['button_secondary_text']);
    $button_secondary_url = trim($_POST['button_secondary_url']);
    $text_color = trim($_POST['text_color']);
    $subtitle_color = trim($_POST['subtitle_color']);
    $id = $_POST['id'] ?? '';

    if (!empty($title)) {
        try {
            $created_at = $updated_at = date('Y-m-d H:i:s');
            $image_path = '';

            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "../../images/";
                $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

                // Check if image file is valid
                $allowed_types = array("jpg", "jpeg", "png", "gif", "webp");
                if (!in_array($imageFileType, $allowed_types)) {
                    $_SESSION['error'] = "Chỉ chấp nhận file JPG, JPEG, PNG, GIF, WEBP!";
                    header('Location: add.php' . ($id ? '?id=' . $id : ''));
                    die();
                }

                // Check file size (5MB max)
                if ($_FILES["image"]["size"] > 6000000) {
                    $_SESSION['error'] = "File ảnh quá lớn! Tối đa 5MB.";
                    header('Location: add.php' . ($id ? '?id=' . $id : ''));
                    die();
                }

                // Generate unique filename
                $new_filename = time() . '_' . uniqid() . '.' . $imageFileType;
                $target_file = $target_dir . $new_filename;

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_path = $new_filename; // Chỉ lưu tên file, không lưu đường dẫn
                } else {
                    $_SESSION['error'] = "Có lỗi khi upload ảnh!";
                    header('Location: add.php' . ($id ? '?id=' . $id : ''));
                    die();
                }
            }

            // Sanitize input
            $title = str_replace('"', '\\"', $title);
            $link_url = str_replace('"', '\\"', $link_url);
            $banner_title = str_replace('"', '\\"', $banner_title);
            $banner_subtitle = str_replace('"', '\\"', $banner_subtitle);
            $banner_description = str_replace('"', '\\"', $banner_description);
            $button_text = str_replace('"', '\\"', $button_text);
            $button_secondary_text = str_replace('"', '\\"', $button_secondary_text);
            $button_secondary_url = str_replace('"', '\\"', $button_secondary_url);

            if ($id == '') {
                // Add new banner
                if (empty($image_path)) {
                    $_SESSION['error'] = "Vui lòng chọn ảnh banner!";
                    header('Location: add.php');
                    die();
                }

                $sql = 'INSERT INTO banner(title, type, image, link_url, position, is_active, banner_title, banner_subtitle, banner_description, button_text, button_secondary_text, button_secondary_url, text_color, subtitle_color, created_at, updated_at) 
                        VALUES ("' . $title . '","' . $type . '","' . $image_path . '","' . $link_url . '",' . $position . ',' . $is_active . ',"' . $banner_title . '","' . $banner_subtitle . '","' . $banner_description . '","' . $button_text . '","' . $button_secondary_text . '","' . $button_secondary_url . '","' . $text_color . '","' . $subtitle_color . '","' . $created_at . '","' . $updated_at . '")';
                $_SESSION['success'] = "Thêm banner mới thành công!";
            } else {
                // Update banner
                if (!empty($image_path)) {
                    // Delete old image if exists
                    $old_banner = executeSingleResult("SELECT image FROM banner WHERE id = $id");
                    if ($old_banner && !empty($old_banner['image'])) {
                        $old_image_path = "../../images/" . $old_banner['image'];
                        if (file_exists($old_image_path)) {
                            unlink($old_image_path);
                        }
                    }

                    $sql = 'UPDATE banner SET title="' . $title . '", type="' . $type . '", image="' . $image_path . '", link_url="' . $link_url . '", position=' . $position . ', is_active=' . $is_active . ', banner_title="' . $banner_title . '", banner_subtitle="' . $banner_subtitle . '", banner_description="' . $banner_description . '", button_text="' . $button_text . '", button_secondary_text="' . $button_secondary_text . '", button_secondary_url="' . $button_secondary_url . '", text_color="' . $text_color . '", subtitle_color="' . $subtitle_color . '", updated_at="' . $updated_at . '" WHERE id=' . $id;
                } else {
                    $sql = 'UPDATE banner SET title="' . $title . '", type="' . $type . '", link_url="' . $link_url . '", position=' . $position . ', is_active=' . $is_active . ', banner_title="' . $banner_title . '", banner_subtitle="' . $banner_subtitle . '", banner_description="' . $banner_description . '", button_text="' . $button_text . '", button_secondary_text="' . $button_secondary_text . '", button_secondary_url="' . $button_secondary_url . '", text_color="' . $text_color . '", subtitle_color="' . $subtitle_color . '", updated_at="' . $updated_at . '" WHERE id=' . $id;
                }
                $_SESSION['success'] = "Cập nhật banner thành công!";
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
        $_SESSION['error'] = "Tiêu đề banner không được để trống!";
        header('Location: add.php' . ($id ? '?id=' . $id : ''));
        die();
    }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = 'SELECT * FROM banner WHERE id=' . $id;
    $banner = executeSingleResult($sql);
    if ($banner != null) {
        $title = $banner['title'];
        $type = $banner['type'];
        $image = $banner['image'];
        $link_url = $banner['link_url'];
        $position = $banner['position'];
        $is_active = $banner['is_active'];
        $banner_title = $banner['banner_title'];
        $banner_subtitle = $banner['banner_subtitle'];
        $banner_description = $banner['banner_description'];
        $button_text = $banner['button_text'];
        $button_secondary_text = $banner['button_secondary_text'];
        $button_secondary_url = $banner['button_secondary_url'];
        $text_color = $banner['text_color'] ?: '#ffffff';
        $subtitle_color = $banner['subtitle_color'] ?: '#d4af37';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id != '' ? 'Sửa' : 'Thêm' ?> Banner</title>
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
                        <a class="nav-link active bg-primary rounded" href="index.php">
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
                                    <?= $id != '' ? 'Chỉnh Sửa' : 'Thêm Mới' ?> Banner
                                </h1>
                                <p class="text-white-50 mb-0">
                                    <?= $id != '' ? 'Cập nhật thông tin banner' : 'Thêm banner mới vào hệ thống' ?>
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
        <form method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg mb-4">
                        <div class="card-header bg-white border-0 py-4">
                            <h4 class="mb-0">
                                <i class="bi bi-info-circle me-2 text-primary"></i>
                                Thông Tin Banner
                            </h4>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tiêu đề Banner <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg" name="title" value="<?= $title ?>" placeholder="Nhập tiêu đề banner" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Loại Banner <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg" name="type" required>
                                        <option value="slider" <?= $type == 'slider' ? 'selected' : '' ?>>Banner Slider</option>
                                        <option value="collection" <?= $type == 'collection' ? 'selected' : '' ?>>Banner Collection</option>
                                        <option value="static" <?= $type == 'static' ? 'selected' : '' ?>>Banner Static</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Liên kết (URL)</label>
                                    <input type="text" class="form-control form-control-lg" name="link_url" value="<?= $link_url ?>" placeholder="VD: shop.php?id_category=1">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Vị trí hiển thị</label>
                                    <input type="number" class="form-control form-control-lg" name="position" value="<?= $position ?>" placeholder="0" min="0">
                                    <small class="text-muted">Số thứ tự hiển thị (số nhỏ hiển thị trước)</small>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Hình ảnh Banner <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control form-control-lg" name="image" accept="image/*" <?= $id == '' ? 'required' : '' ?>>
                                    <small class="text-muted">Chỉ chấp nhận JPG, PNG, GIF, WEBP. Tối đa 5MB.</small>

                                    <?php if ($id != '' && $image): ?>
                                        <div class="mt-3">
                                            <p class="fw-bold">Ảnh hiện tại:</p>
                                            <img src="../../images/<?= $image ?>" alt="Current banner" style="max-width: 300px; height: auto;" class="img-thumbnail">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Banner Content Section -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg mb-4">
                        <div class="card-header bg-white border-0 py-4">
                            <h4 class="mb-0">
                                <i class="bi bi-text-paragraph me-2 text-primary"></i>
                                Nội Dung Banner
                            </h4>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Tiêu đề chính</label>
                                    <input type="text" class="form-control" name="banner_title" value="<?= $banner_title ?>" placeholder="VD: Spring Collection">
                                    <small class="text-muted">Tiêu đề chính hiển thị trên banner</small>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Tiêu đề phụ</label>
                                    <input type="text" class="form-control" name="banner_subtitle" value="<?= $banner_subtitle ?>" placeholder="VD: SPRING OF THE ¥">
                                    <small class="text-muted">Tiêu đề phụ hiển thị dưới tiêu đề chính</small>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Mô tả</label>
                                    <textarea class="form-control" name="banner_description" rows="3" placeholder="VD: Bộ sưu tập mùa xuân với những thiết kế tươi mới..."><?= $banner_description ?></textarea>
                                    <small class="text-muted">Mô tả ngắn gọn về banner</small>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Nút chính</label>
                                    <input type="text" class="form-control" name="button_text" value="<?= $button_text ?>" placeholder="VD: Mua Ngay">
                                    <small class="text-muted">Văn bản nút chính</small>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Nút phụ</label>
                                    <input type="text" class="form-control" name="button_secondary_text" value="<?= $button_secondary_text ?>" placeholder="VD: Xem Thêm">
                                    <small class="text-muted">Văn bản nút phụ (tùy chọn)</small>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Link nút phụ</label>
                                    <input type="text" class="form-control" name="button_secondary_url" value="<?= $button_secondary_url ?>" placeholder="VD: about.php">
                                    <small class="text-muted">URL cho nút phụ (tùy chọn)</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Màu chữ chính</label>
                                    <input type="color" class="form-control form-control-color" name="text_color" value="<?= $text_color ?>" title="Chọn màu chữ chính">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Màu tiêu đề phụ</label>
                                    <input type="color" class="form-control form-control-color" name="subtitle_color" value="<?= $subtitle_color ?>" title="Chọn màu tiêu đề phụ">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-white border-0 py-4">
                <h4 class="mb-0">
                    <i class="bi bi-gear me-2 text-primary"></i>
                    Cài Đặt
                </h4>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <label class="form-label fw-bold">Trạng thái hiển thị</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= $is_active == 1 ? 'checked' : '' ?> id="is_active">
                        <label class="form-check-label" for="is_active">
                            Hiển thị banner trên trang chủ
                        </label>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Ghi chú:</strong>
                    <ul class="mb-0 mt-2">
                        <li><strong>Slider:</strong> Banner chính trên đầu trang</li>
                        <li><strong>Collection:</strong> Banner trong phần bộ sưu tập</li>
                        <li><strong>Static:</strong> Banner tĩnh khác</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-lg">
            <div class="card-body p-4">
                <input type="hidden" name="id" value="<?= $id ?>">
                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                    <i class="bi bi-<?= $id != '' ? 'check-circle' : 'plus-circle' ?> me-2"></i>
                    <?= $id != '' ? 'Cập Nhật' : 'Thêm' ?> Banner
                </button>
                <a href="index.php" class="btn btn-outline-secondary btn-lg w-100">
                    <i class="bi bi-x-circle me-2"></i>
                    Hủy Bỏ
                </a>
            </div>
        </div>
    </div>
    </div>
    </form>
    </div>

    <script>
        // Image preview
        $('input[name="image"]').change(function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Remove existing preview if any
                    $('.image-preview').remove();

                    // Add new preview
                    const preview = `
                        <div class="mt-3 image-preview">
                            <p class="fw-bold">Xem trước:</p>
                            <img src="${e.target.result}" style="max-width: 300px; height: auto;" class="img-thumbnail">
                        </div>
                    `;
                    $('input[name="image"]').parent().append(preview);
                };
                reader.readAsDataURL(file);
            }
        });

        // Form validation
        $('form').submit(function(e) {
            const title = $('input[name="title"]').val().trim();
            const image = $('input[name="image"]')[0].files[0];
            const isEdit = $('input[name="id"]').val() !== '';

            if (!title) {
                e.preventDefault();
                Swal.fire({
                    title: 'Lỗi!',
                    text: 'Vui lòng nhập tiêu đề banner!',
                    icon: 'error'
                });
                return false;
            }

            if (!isEdit && !image) {
                e.preventDefault();
                Swal.fire({
                    title: 'Lỗi!',
                    text: 'Vui lòng chọn ảnh banner!',
                    icon: 'error'
                });
                return false;
            }

            if (image) {
                // Check file size (5MB)
                if (image.size > 6000000) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Lỗi!',
                        text: 'File ảnh quá lớn! Tối đa 5MB.',
                        icon: 'error'
                    });
                    return false;
                }

                // Check file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!allowedTypes.includes(image.type)) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Lỗi!',
                        text: 'Chỉ chấp nhận file JPG, PNG, GIF, WEBP!',
                        icon: 'error'
                    });
                    return false;
                }
            }
        });
    </script>

    <?php
    // Display messages
    if (isset($_SESSION['success'])) {
        echo '<script>
            Swal.fire({
                title: "Thành công!",
                text: "' . $_SESSION['success'] . '",
                icon: "success",
                timer: 2000,
                showConfirmButton: false
            });
        </script>';
        unset($_SESSION['success']);
    }

    if (isset($_SESSION['error'])) {
        echo '<script>
            Swal.fire({
                title: "Lỗi!",
                text: "' . $_SESSION['error'] . '",
                icon: "error"
            });
        </script>';
        unset($_SESSION['error']);
    }
    ?>
</body>

</html>