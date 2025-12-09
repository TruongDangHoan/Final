<?php
// Xử lý thao tác trước khi include header
if (isset($_GET['action'])) {
    require_once('../database/dbhelper.php');

    $action = $_GET['action'];
    $id = $_GET['id'] ?? 0;

    switch ($action) {
        case 'approve':
            execute("UPDATE reviews SET status = 'approved' WHERE id = $id");
            break;
        case 'reject':
            execute("UPDATE reviews SET status = 'rejected' WHERE id = $id");
            break;
        case 'delete':
            execute("DELETE FROM reviews WHERE id = $id");
            break;
    }

    header('Location: index.php');
    exit();
}

$current_page = 'review';
$page_title = 'Quản lý đánh giá';
include '../Layout/header_sub.php';

// Lấy dữ liệu đánh giá
$filter_status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

$sql = "SELECT r.*, p.title as product_name, p.thumbnail as product_thumbnail, u.fullname as user_name 
        FROM reviews r 
        JOIN product p ON r.product_id = p.id 
        JOIN user u ON r.user_id = u.id_user 
        WHERE 1=1";

if ($filter_status !== 'all') {
    $sql .= " AND r.status = '$filter_status'";
}

if ($search) {
    $sql .= " AND (p.title LIKE '%$search%' OR r.review_title LIKE '%$search%' OR r.reviewer_name LIKE '%$search%')";
}

$sql .= " ORDER BY r.created_at DESC";
$reviews = executeResult($sql);

// Thống kê
$stats = [
    'total' => executeSingleResult("SELECT COUNT(*) as count FROM reviews")['count'],
    'pending' => executeSingleResult("SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'")['count'],
    'approved' => executeSingleResult("SELECT COUNT(*) as count FROM reviews WHERE status = 'approved'")['count'],
    'rejected' => executeSingleResult("SELECT COUNT(*) as count FROM reviews WHERE status = 'rejected'")['count'],
];
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h1 class="h3 text-white mb-0">
                            <i class="bi bi-star me-2"></i>
                            Quản Lý Đánh Giá
                        </h1>
                        <p class="text-white-50 mb-0">Tổng quan và quản lý tất cả đánh giá sản phẩm</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Đánh Giá</span>
                        <span class="h2 font-bold mb-0 text-primary">
                            <?= $stats['total'] ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-primary text-white text-xl rounded-3">
                            <i class="bi bi-star"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Chờ Duyệt</span>
                        <span class="h2 font-bold mb-0 text-warning">
                            <?= $stats['pending'] ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-warning text-white text-xl rounded-3">
                            <i class="bi bi-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Đã Duyệt</span>
                        <span class="h2 font-bold mb-0 text-success">
                            <?= $stats['approved'] ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-success text-white text-xl rounded-3">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Từ Chối</span>
                        <span class="h2 font-bold mb-0 text-danger">
                            <?= $stats['rejected'] ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-danger text-white text-xl rounded-3">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reviews Table -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white border-0 py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi bi-list-ul me-2 text-primary"></i>
                            Danh Sách Đánh Giá
                        </h4>
                    </div>
                    <div class="col-auto">
                        <div class="row g-2">
                            <div class="col-auto">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    <?= count($reviews) ?> đánh giá
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <!-- Bộ lọc -->
                <div class="p-4 border-bottom">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="all" <?= $filter_status === 'all' ? 'selected' : '' ?>>Tất cả trạng thái</option>
                                <option value="pending" <?= $filter_status === 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
                                <option value="approved" <?= $filter_status === 'approved' ? 'selected' : '' ?>>Đã duyệt</option>
                                <option value="rejected" <?= $filter_status === 'rejected' ? 'selected' : '' ?>>Từ chối</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="search" class="form-control" placeholder="Tìm theo tên sản phẩm, tiêu đề đánh giá..." value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search me-1"></i> Lọc
                                </button>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="table-layout: fixed;">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 px-4" style="width: 60px;">ID</th>
                                <th class="border-0" style="width: 150px;">Sản phẩm</th>
                                <th class="border-0" style="width: 150px;">Người đánh giá</th>
                                <th class="border-0" style="width: 120px;">Đánh giá</th>
                                <th class="border-0" style="width: 150px;">Tiêu đề</th>
                                <th class="border-0" style="width: 150px;">Nội dung</th>
                                <th class="border-0" style="width: 100px;">Trạng thái</th>
                                <th class="border-0" style="width: 120px;">Ngày tạo</th>
                                <th class="border-0 text-center" style="width: 120px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reviews)): ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox display-4"></i>
                                            <p class="mt-2">Không có đánh giá nào</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($reviews as $review): ?>
                                    <tr>
                                        <td class="px-4">
                                            <span class="badge bg-light text-dark">#<?= $review['id'] ?></span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <img src="<?= $review['product_thumbnail'] ? '../product/' . $review['product_thumbnail'] : '../product/uploads/1.png' ?>"
                                                        alt="<?= htmlspecialchars($review['product_name']) ?>"
                                                        class="rounded"
                                                        style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                                        onclick="showProductImage('<?= $review['product_thumbnail'] ? '../product/' . $review['product_thumbnail'] : '../product/uploads/1.png' ?>', '<?= htmlspecialchars($review['product_name']) ?>')"
                                                        title="Click để xem ảnh lớn">
                                                </div>
                                                <div style="max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    <h6 class="mb-0"><?= htmlspecialchars($review['product_name']) ?></h6>
                                                    <small class="text-muted">ID: <?= $review['product_id'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h6 class="mb-0"><?= htmlspecialchars($review['reviewer_name']) ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($review['user_name']) ?></small>
                                                <?php if ($review['is_verified_purchase']): ?>
                                                    <br><span class="badge bg-success">Đã mua</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-2">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="bi bi-star<?= $i <= $review['rating'] ? '-fill text-warning' : ' text-muted' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                                <span class="badge bg-light text-dark"><?= $review['rating'] ?>/5</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                <strong><?= htmlspecialchars($review['review_title']) ?></strong>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="review-content" style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                <?= htmlspecialchars(substr($review['review_content'], 0, 80)) ?>
                                                <?php if (strlen($review['review_content']) > 80): ?>
                                                    <span class="text-muted">...</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $status_class = [
                                                'pending' => 'bg-warning',
                                                'approved' => 'bg-success',
                                                'rejected' => 'bg-danger'
                                            ];
                                            $status_text = [
                                                'pending' => 'Chờ duyệt',
                                                'approved' => 'Đã duyệt',
                                                'rejected' => 'Từ chối'
                                            ];
                                            ?>
                                            <span class="badge <?= $status_class[$review['status']] ?>">
                                                <?= $status_text[$review['status']] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= date('d/m/Y H:i', strtotime($review['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <?php if ($review['status'] === 'pending'): ?>
                                                    <a href="?action=approve&id=<?= $review['id'] ?>"
                                                        class="btn btn-sm btn-success"
                                                        onclick="return confirm('Duyệt đánh giá này?')"
                                                        title="Duyệt">
                                                        <i class="bi bi-check"></i>
                                                    </a>
                                                    <a href="?action=reject&id=<?= $review['id'] ?>"
                                                        class="btn btn-sm btn-warning"
                                                        onclick="return confirm('Từ chối đánh giá này?')"
                                                        title="Từ chối">
                                                        <i class="bi bi-x"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <button type="button"
                                                    class="btn btn-sm btn-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#reviewModal<?= $review['id'] ?>"
                                                    title="Xem chi tiết">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                <a href="?action=delete&id=<?= $review['id'] ?>"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Xóa đánh giá này?')"
                                                    title="Xóa">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal xem chi tiết -->
                                    <div class="modal fade" id="reviewModal<?= $review['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="bi bi-star me-2 text-warning"></i>
                                                        Chi tiết đánh giá #<?= $review['id'] ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="card border-0 bg-light">
                                                                <div class="card-body">
                                                                    <h6 class="card-title text-primary">
                                                                        <i class="bi bi-bag me-2"></i>Sản phẩm
                                                                    </h6>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-3">
                                                                            <img src="<?= $review['product_thumbnail'] ? '../product/' . $review['product_thumbnail'] : '../product/uploads/1.png' ?>"
                                                                                alt="<?= htmlspecialchars($review['product_name']) ?>"
                                                                                class="rounded"
                                                                                style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                                                                                onclick="showProductImage('<?= $review['product_thumbnail'] ? '../product/' . $review['product_thumbnail'] : '../product/uploads/1.png' ?>', '<?= htmlspecialchars($review['product_name']) ?>')"
                                                                                title="Click để xem ảnh lớn">
                                                                        </div>
                                                                        <div>
                                                                            <p class="mb-0 fw-bold"><?= htmlspecialchars($review['product_name']) ?></p>
                                                                            <small class="text-muted">ID: <?= $review['product_id'] ?></small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="card border-0 bg-light">
                                                                <div class="card-body">
                                                                    <h6 class="card-title text-primary">
                                                                        <i class="bi bi-person me-2"></i>Người đánh giá
                                                                    </h6>
                                                                    <p class="mb-0"><?= htmlspecialchars($review['reviewer_name']) ?></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row g-3 mt-2">
                                                        <div class="col-md-6">
                                                            <div class="card border-0 bg-light">
                                                                <div class="card-body">
                                                                    <h6 class="card-title text-primary">
                                                                        <i class="bi bi-star me-2"></i>Đánh giá
                                                                    </h6>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                                <i class="bi bi-star<?= $i <= $review['rating'] ? '-fill text-warning' : ' text-muted' ?>"></i>
                                                                            <?php endfor; ?>
                                                                        </div>
                                                                        <span class="badge bg-primary"><?= $review['rating'] ?>/5</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="card border-0 bg-light">
                                                                <div class="card-body">
                                                                    <h6 class="card-title text-primary">
                                                                        <i class="bi bi-info-circle me-2"></i>Trạng thái
                                                                    </h6>
                                                                    <span class="badge <?= $status_class[$review['status']] ?>">
                                                                        <?= $status_text[$review['status']] ?>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="mt-3">
                                                        <div class="card border-0 bg-light">
                                                            <div class="card-body">
                                                                <h6 class="card-title text-primary">
                                                                    <i class="bi bi-chat-quote me-2"></i>Tiêu đề
                                                                </h6>
                                                                <p class="mb-0"><?= htmlspecialchars($review['review_title']) ?></p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="mt-3">
                                                        <div class="card border-0 bg-light">
                                                            <div class="card-body">
                                                                <h6 class="card-title text-primary">
                                                                    <i class="bi bi-file-text me-2"></i>Nội dung
                                                                </h6>
                                                                <p class="mb-0"><?= nl2br(htmlspecialchars($review['review_content'])) ?></p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="mt-3">
                                                        <div class="card border-0 bg-light">
                                                            <div class="card-body">
                                                                <h6 class="card-title text-primary">
                                                                    <i class="bi bi-clock me-2"></i>Thông tin thêm
                                                                </h6>
                                                                <div class="row g-2">
                                                                    <div class="col-md-6">
                                                                        <small class="text-muted">Ngày tạo:</small>
                                                                        <p class="mb-0"><?= date('d/m/Y H:i:s', strtotime($review['created_at'])) ?></p>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <small class="text-muted">Đã mua hàng:</small>
                                                                        <p class="mb-0">
                                                                            <?php if ($review['is_verified_purchase']): ?>
                                                                                <span class="badge bg-success">Có</span>
                                                                            <?php else: ?>
                                                                                <span class="badge bg-secondary">Không</span>
                                                                            <?php endif; ?>
                                                                        </p>
                                                                    </div>
                                                                    <?php if ($review['order_id']): ?>
                                                                        <div class="col-12">
                                                                            <small class="text-muted">Mã đơn hàng:</small>
                                                                            <p class="mb-0">#<?= $review['order_id'] ?></p>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <?php if ($review['status'] === 'pending'): ?>
                                                        <a href="?action=approve&id=<?= $review['id'] ?>"
                                                            class="btn btn-success"
                                                            onclick="return confirm('Duyệt đánh giá này?')">
                                                            <i class="bi bi-check me-1"></i> Duyệt
                                                        </a>
                                                        <a href="?action=reject&id=<?= $review['id'] ?>"
                                                            class="btn btn-warning"
                                                            onclick="return confirm('Từ chối đánh giá này?')">
                                                            <i class="bi bi-x me-1"></i> Từ chối
                                                        </a>
                                                    <?php endif; ?>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="bi bi-x-circle me-1"></i> Đóng
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal hiển thị hình ảnh sản phẩm -->
<div class="modal fade" id="productImageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-image me-2 text-primary"></i>
                    <span id="productImageTitle">Hình ảnh sản phẩm</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="productImageSrc" src="" alt="Hình ảnh sản phẩm"
                    class="img-fluid rounded shadow"
                    style="max-height: 500px; object-fit: contain;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Đóng
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function showProductImage(imageSrc, productName) {
        document.getElementById('productImageSrc').src = imageSrc;
        document.getElementById('productImageTitle').textContent = productName;
        new bootstrap.Modal(document.getElementById('productImageModal')).show();
    }
</script>