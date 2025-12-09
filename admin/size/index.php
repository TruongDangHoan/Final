<?php
$page_title = 'Quản Lý Size';
$current_page = 'size';
include '../Layout/header_sub.php';
?>
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h1 class="h3 text-white mb-0">
                            <i class="bi bi-arrows-fullscreen me-2"></i>
                            Quản Lý Size
                        </h1>
                        <p class="text-white-50 mb-0">Tổng quan và quản lý tất cả size sản phẩm</p>
                    </div>
                    <div class="col-auto">
                        <a href="add.php" class="btn btn-light btn-lg shadow">
                            <i class="bi bi-plus-circle me-2"></i>
                            Thêm Size
                        </a>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Size</span>
                        <span class="h2 font-bold mb-0 text-primary">
                            <?php
                            $sql = "SELECT * FROM `sizes`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-primary text-white text-xl rounded-3">
                            <i class="bi bi-arrows-fullscreen"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Sản Phẩm</span>
                        <span class="h2 font-bold mb-0 text-success">
                            <?php
                            $sql = "SELECT * FROM `product`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-success text-white text-xl rounded-3">
                            <i class="bi bi-bag-heart"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Thương Hiệu</span>
                        <span class="h2 font-bold mb-0 text-info">
                            <?php
                            $sql = "SELECT * FROM `collections`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-info text-white text-xl rounded-3">
                            <i class="bi bi-collection"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Khách Hàng</span>
                        <span class="h2 font-bold mb-0 text-warning">
                            <?php
                            $sql = "SELECT * FROM `user`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-warning text-white text-xl rounded-3">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sizes Table -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header border-0 py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi bi-list-ul me-2 text-primary"></i>
                            Danh Sách Size
                        </h4>
                    </div>
                    <div class="col-auto">
                        <div class="row g-2">
                            <div class="col-auto">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    <?php
                                    if (!isset($_GET['page'])) {
                                        $pg = 1;
                                        echo 'Trang: 1';
                                    } else {
                                        $pg = $_GET['page'];
                                        echo ' Trang: ' . $pg;
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="col-auto">
                                <a href="add.php" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Thêm Mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" data-manage="true" data-searchable="true" data-sortable="true">
                        <thead>
                            <tr>
                                <th class="border-0 px-4" data-sort="0">STT</th>
                                <th class="border-0" data-sort="0">Tên Size</th>
                                <th class="border-0" data-sort="0">Số Sản Phẩm</th>
                                <th class="border-0" data-sort="0">Ngày Tạo</th>
                                <th class="border-0" data-sort="0">Trạng Thái</th>
                                <th class="border-0 text-center" data-sort="0">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Lấy danh sách Size
                            try {
                                if (isset($_GET['page'])) {
                                    $page = $_GET['page'];
                                } else {
                                    $page = 1;
                                }
                                $limit = 10;
                                $start = ($page - 1) * $limit;

                                $sql = "SELECT sizes.*, COUNT(DISTINCT order_details.product_id) as product_count 
                                        FROM sizes 
                                        LEFT JOIN order_details ON sizes.name = order_details.size 
                                        GROUP BY sizes.id 
                                        ORDER BY sizes.id DESC 
                                        LIMIT $start, $limit";
                                $sizeList = executeResult($sql);
                                $index = $start + 1;

                                if (!empty($sizeList)) {
                                    foreach ($sizeList as $item) {
                                        $createdDate = isset($item['created_at']) ? date('d/m/Y', strtotime($item['created_at'])) : 'N/A';
                                        $productCount = $item['product_count'] ?? 0;
                                        $statusBadge = $productCount > 0 ? 'bg-success' : 'bg-secondary';
                                        $statusText = $productCount > 0 ? 'Đang sử dụng' : 'Chưa sử dụng';

                                        echo '<tr>
                                                <td class="px-4">
                                                    <span class="badge bg-primary">' . $index . '</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm bg-primary rounded-circle me-2">
                                                            <span class="text-white small">' . strtoupper(substr($item['name'], 0, 2)) . '</span>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0">' . htmlspecialchars($item['name']) . '</h6>
                                                            <small class="text-muted">ID: #' . $item['id'] . '</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info rounded-pill">' . $productCount . ' sản phẩm</span>
                                                </td>
                                                <td class="text-muted">' . $createdDate . '</td>
                                                <td>
                                                    <span class="badge ' . $statusBadge . ' rounded-pill">' . $statusText . '</span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group">
                                                        <a href="add.php?id=' . $item['id'] . '" 
                                                           class="btn btn-warning btn-sm" 
                                                           title="Chỉnh sửa">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <button class="btn btn-danger btn-sm" 
                                                                onclick="deleteSize(' . $item['id'] . ', \\\'' . addslashes($item['name']) . '\\\')\" 
                                                                title="Xóa">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>';
                                        $index++;
                                    }
                                } else {
                                    echo '<tr><td colspan="6" class="text-center py-4">Chưa có size nào</td></tr>';
                                }
                            } catch (Exception $e) {
                                echo '<tr><td colspan="6" class="text-center py-4 text-danger">Lỗi: ' . $e->getMessage() . '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer border-0 py-4">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <?php
                        $sql = "SELECT COUNT(*) as total FROM `sizes`";
                        $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        $total_records = $row['total'];
                        $total_pages = ceil($total_records / $limit);

                        for ($i = 1; $i <= $total_pages; $i++) {
                            $active = ($i == $page) ? 'active' : '';
                            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                        }
                        ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function deleteSize(id, name) {
        var option = confirm('Bạn có chắc chắn muốn xóa size "' + name + '" không?');
        if (!option) {
            return;
        }
        $.post('ajax.php', {
            'id': id,
            'action': 'delete'
        }, function(data) {
            var response = JSON.parse(data);
            if (response.success) {
                location.reload();
            } else {
                alert(response.message);
            }
        });
    }
</script>

