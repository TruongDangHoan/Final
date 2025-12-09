<?php
$page_title = 'Quản Lý Đơn Hàng';
$current_page = 'order';

// Handle Excel export
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
    include 'export_orders.php';
    exit;
}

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
                            <i class="bi bi-cash-stack me-2"></i>
                            Quản Lý Đơn Hàng
                        </h1>
                        <p class="text-white-50 mb-0">Tổng quan và quản lý tất cả đơn hàng trong hệ thống</p>
                    </div>
                    <div class="col-auto">
                        <div class="row g-2">
                            <div class="col-auto">
                                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                                    <i class="bi bi-clock me-1"></i>
                                    Cập nhật: <?= date('d/m/Y H:i') ?>
                                </span>
                            </div>
                        </div>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Đơn Hàng</span>
                        <span class="h2 font-bold mb-0 text-primary">
                            <?php
                            $sql = "SELECT * FROM `order_details`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-primary text-white text-xl rounded-3">
                            <i class="bi bi-cart-check"></i>
                        </div>
                    </div>
                </div>
                <!-- Status breakdown -->
                <div class="mt-3">
                    <?php
                    $statusStats = [
                        'Đang chuẩn bị' => ['count' => 0, 'class' => 'warning'],
                        'Đang vận chuyển' => ['count' => 0, 'class' => 'info'],
                        'Đã giao' => ['count' => 0, 'class' => 'success'],
                        'Đã hủy' => ['count' => 0, 'class' => 'danger']
                    ];

                    foreach ($statusStats as $status => $data) {
                        $sql = "SELECT COUNT(*) as count FROM order_details WHERE status = '$status'";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        $statusStats[$status]['count'] = $row['count'];
                    }

                    foreach ($statusStats as $status => $data) {
                        if ($data['count'] > 0) {
                            echo '<span class="badge bg-' . $data['class'] . ' me-1 mb-1">' . $status . ': ' . $data['count'] . '</span>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Doanh Thu</span>
                        <span class="h2 font-bold mb-0 text-success">
                            <?php
                            $sql = "SELECT SUM(price * num) as total FROM `order_details`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            $row = mysqli_fetch_assoc($result);
                            $total = $row['total'] ?? 0;
                            echo '<span>' . number_format($total, 0, ',', '.') . '</span>';
                            ?>
                            <small class="text-muted">VNĐ</small>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-success text-white text-xl rounded-3">
                            <i class="bi bi-currency-dollar"></i>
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
                        <span class="h2 font-bold mb-0 text-info">
                            <?php
                            $sql = "SELECT * FROM `user`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-info text-white text-xl rounded-3">
                            <i class="bi bi-people"></i>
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
                        <span class="h2 font-bold mb-0 text-warning">
                            <?php
                            $sql = "SELECT * FROM `product`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-warning text-white text-xl rounded-3">
                            <i class="bi bi-bag-heart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white border-0 py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi bi-list-ul me-2 text-primary"></i>
                            Danh Sách Đơn Hàng
                        </h4>
                    </div>
                    <div class="col-auto">
                        <div class="row g-2">
                            <div class="col-auto">
                                <button class="btn btn-outline-primary btn-sm" onclick="refreshOrders()">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Làm Mới
                                </button>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-outline-success btn-sm" onclick="exportOrders()">
                                    <i class="bi bi-download me-1"></i>Xuất Excel
                                </button>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-outline-info btn-sm" onclick="showAdvancedFilters()">
                                    <i class="bi bi-funnel me-1"></i>Bộ Lọc Nâng Cao
                                </button>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-outline-warning btn-sm" onclick="showBulkActions()">
                                    <i class="bi bi-gear me-1"></i>Thao Tác Hàng Loạt
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advanced Filters Panel -->
            <div class="card-body border-bottom bg-light" id="advancedFilters" style="display: none;">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Trạng Thái</label>
                        <select class="form-select" id="statusFilter" onchange="applyFilters()">
                            <option value="">Tất cả trạng thái</option>
                            <option value="Chờ thanh toán" <?= (isset($_GET['status']) && $_GET['status'] == 'Chờ thanh toán') ? 'selected' : '' ?>>Chờ thanh toán</option>
                            <option value="Đang chuẩn bị" <?= (isset($_GET['status']) && $_GET['status'] == 'Đang chuẩn bị') ? 'selected' : '' ?>>Đang chuẩn bị</option>
                            <option value="Đang vận chuyển" <?= (isset($_GET['status']) && $_GET['status'] == 'Đang vận chuyển') ? 'selected' : '' ?>>Đang vận chuyển</option>
                            <option value="Đã giao" <?= (isset($_GET['status']) && $_GET['status'] == 'Đã giao') ? 'selected' : '' ?>>Đã giao</option>
                            <option value="Đã hủy" <?= (isset($_GET['status']) && $_GET['status'] == 'Đã hủy') ? 'selected' : '' ?>>Đã hủy</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Từ Ngày</label>
                        <input type="date" class="form-control" id="dateFrom" onchange="applyFilters()" value="<?= isset($_GET['date_from']) ? $_GET['date_from'] : '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Đến Ngày</label>
                        <input type="date" class="form-control" id="dateTo" onchange="applyFilters()" value="<?= isset($_GET['date_to']) ? $_GET['date_to'] : '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tìm Kiếm</label>
                        <input type="text" class="form-control" id="searchInput" placeholder="Tên KH, SĐT, Sản phẩm..." onkeyup="applyFilters()" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Khoảng Giá</label>
                        <select class="form-select" id="priceRange" onchange="applyFilters()">
                            <option value="">Tất cả giá</option>
                            <option value="0-100000" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '0-100000') ? 'selected' : '' ?>>Dưới 100k</option>
                            <option value="100000-500000" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '100000-500000') ? 'selected' : '' ?>>100k - 500k</option>
                            <option value="500000-1000000" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '500000-1000000') ? 'selected' : '' ?>>500k - 1M</option>
                            <option value="1000000-999999999" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '1000000-999999999') ? 'selected' : '' ?>>Trên 1M</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Sắp Xếp</label>
                        <select class="form-select" id="sortBy" onchange="applyFilters()">
                            <option value="id_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'id_desc') ? 'selected' : '' ?>>Mới nhất</option>
                            <option value="id_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'id_asc') ? 'selected' : '' ?>>Cũ nhất</option>
                            <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Giá cao nhất</option>
                            <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Giá thấp nhất</option>
                            <option value="date_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_desc') ? 'selected' : '' ?>>Ngày đặt mới nhất</option>
                            <option value="date_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'date_asc') ? 'selected' : '' ?>>Ngày đặt cũ nhất</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Hiển Thị</label>
                        <select class="form-select" id="limitPerPage" onchange="applyFilters()">
                            <option value="15" <?= (isset($_GET['limit']) && $_GET['limit'] == '15') ? 'selected' : '' ?>>15 đơn hàng</option>
                            <option value="30" <?= (isset($_GET['limit']) && $_GET['limit'] == '30') ? 'selected' : '' ?>>30 đơn hàng</option>
                            <option value="50" <?= (isset($_GET['limit']) && $_GET['limit'] == '50') ? 'selected' : '' ?>>50 đơn hàng</option>
                            <option value="100" <?= (isset($_GET['limit']) && $_GET['limit'] == '100') ? 'selected' : '' ?>>100 đơn hàng</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm" onclick="applyFilters()">
                                <i class="bi bi-search me-1"></i>Áp Dụng Bộ Lọc
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="clearFilters()">
                                <i class="bi bi-x-circle me-1"></i>Xóa Bộ Lọc
                            </button>
                            <button class="btn btn-outline-info btn-sm" onclick="hideAdvancedFilters()">
                                <i class="bi bi-chevron-up me-1"></i>Ẩn Bộ Lọc
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Summary -->
            <div class="card-body border-bottom bg-light" id="filterSummary" style="display: none;">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="mb-0">
                            <i class="bi bi-funnel me-2"></i>
                            Bộ Lọc Đang Áp Dụng:
                        </h6>
                    </div>
                    <div class="col-auto">
                        <span class="badge bg-primary me-1" id="filterStatus"></span>
                        <span class="badge bg-info me-1" id="filterDate"></span>
                        <span class="badge bg-warning me-1" id="filterSearch"></span>
                        <span class="badge bg-success me-1" id="filterPrice"></span>
                        <span class="badge bg-secondary me-1" id="filterSort"></span>
                    </div>
                </div>
            </div>

            <!-- Bulk Actions Panel -->
            <div class="card-body border-bottom bg-warning bg-opacity-10" id="bulkActions" style="display: none;">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Chọn Tất Cả</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                            <label class="form-check-label" for="selectAll">
                                Chọn tất cả đơn hàng hiện tại
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Cập Nhật Trạng Thái Hàng Loạt</label>
                        <div class="input-group">
                            <select class="form-select" id="bulkStatus">
                                <option value="">Chọn trạng thái...</option>
                                <option value="Đang chuẩn bị">Đang chuẩn bị</option>
                                <option value="Đang vận chuyển">Đang vận chuyển</option>
                                <option value="Đã giao">Đã giao</option>
                                <option value="Đã hủy">Đã hủy</option>
                            </select>
                            <button class="btn btn-primary" onclick="bulkUpdateStatus()">
                                <i class="bi bi-check-circle me-1"></i>Cập Nhật
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Thao Tác Khác</label>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-danger btn-sm" onclick="bulkDelete()">
                                <i class="bi bi-trash me-1"></i>Xóa Đã Chọn
                            </button>
                            <button class="btn btn-outline-info btn-sm" onclick="bulkExport()">
                                <i class="bi bi-download me-1"></i>Xuất Đã Chọn
                            </button>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <span class="badge bg-info" id="selectedCount">Đã chọn: 0 đơn hàng</span>
                            <button class="btn btn-outline-secondary btn-sm" onclick="hideBulkActions()">
                                <i class="bi bi-x-circle me-1"></i>Ẩn Thao Tác
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0 px-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAllTable" onchange="toggleSelectAllTable()">
                            </div>
                        </th>
                        <th class="border-0">STT</th>
                        <th class="border-0">Khách Hàng</th>
                        <th class="border-0">Sản Phẩm</th>
                        <th class="border-0">Số Lượng & Size</th>
                        <th class="border-0">Giá Tiền</th>
                        <th class="border-0">Trạng Thái</th>
                        <th class="border-0">Liên Hệ</th>
                        <th class="border-0">Ngày Đặt</th>
                        <th class="border-0 text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;
                        }
                        $limit = 15;
                        $start = ($page - 1) * $limit;

                        // Base SQL query
                        $sql = "SELECT order_details.*, product.title as product_title, product.thumbnail,
                                                       orders.fullname, orders.phone_number, orders.address, orders.email, orders.order_date
                                                FROM order_details 
                                                LEFT JOIN product ON order_details.product_id = product.id 
                                                LEFT JOIN orders ON order_details.order_id = orders.id";

                        $where_conditions = [];
                        $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

                        // Add status filter if provided
                        if (isset($_GET['status']) && !empty($_GET['status'])) {
                            $status = mysqli_real_escape_string($conn, $_GET['status']);
                            $where_conditions[] = "order_details.status = '$status'";
                        }

                        // Add date range filter
                        if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
                            $date_from = mysqli_real_escape_string($conn, $_GET['date_from']);
                            $where_conditions[] = "orders.order_date >= '$date_from'";
                        }

                        if (isset($_GET['date_to']) && !empty($_GET['date_to'])) {
                            $date_to = mysqli_real_escape_string($conn, $_GET['date_to']);
                            $where_conditions[] = "orders.order_date <= '$date_to 23:59:59'";
                        }

                        // Add search filter
                        if (isset($_GET['search']) && !empty($_GET['search'])) {
                            $search = mysqli_real_escape_string($conn, $_GET['search']);
                            $where_conditions[] = "(orders.fullname LIKE '%$search%' OR orders.phone_number LIKE '%$search%' OR product.title LIKE '%$search%')";
                        }

                        // Add price range filter
                        if (isset($_GET['price_range']) && !empty($_GET['price_range'])) {
                            $price_range = explode('-', $_GET['price_range']);
                            if (count($price_range) == 2) {
                                $min_price = intval($price_range[0]);
                                $max_price = intval($price_range[1]);
                                $where_conditions[] = "(order_details.price * order_details.num) BETWEEN $min_price AND $max_price";
                            }
                        }

                        // Combine WHERE conditions
                        if (!empty($where_conditions)) {
                            $sql .= " WHERE " . implode(" AND ", $where_conditions);
                        }

                        // Add sorting
                        $sort_order = "ORDER BY order_details.id DESC";
                        if (isset($_GET['sort']) && !empty($_GET['sort'])) {
                            switch ($_GET['sort']) {
                                case 'id_asc':
                                    $sort_order = "ORDER BY order_details.id ASC";
                                    break;
                                case 'price_desc':
                                    $sort_order = "ORDER BY (order_details.price * order_details.num) DESC";
                                    break;
                                case 'price_asc':
                                    $sort_order = "ORDER BY (order_details.price * order_details.num) ASC";
                                    break;
                                case 'date_desc':
                                    $sort_order = "ORDER BY orders.order_date DESC";
                                    break;
                                case 'date_asc':
                                    $sort_order = "ORDER BY orders.order_date ASC";
                                    break;
                                default:
                                    $sort_order = "ORDER BY order_details.id DESC";
                            }
                        }

                        // Get limit from filter
                        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 15;
                        $start = ($page - 1) * $limit;

                        $sql .= " $sort_order LIMIT $start, $limit";

                        $orderList = executeResult($sql);
                        $index = $start + 1;

                        if (!empty($orderList)) {
                            foreach ($orderList as $item) {
                                $fullname = $item['fullname'] ?? 'N/A';
                                $phone = $item['phone_number'] ?? 'N/A';
                                $address = $item['address'] ?? 'N/A';
                                $orderDate = isset($item['order_date']) ? date('d/m/Y', strtotime($item['order_date'])) : 'N/A';
                                $totalPrice = $item['price'] * $item['num'];

                                // Status badge styling
                                $statusBadgeClass = '';
                                switch ($item['status']) {
                                    case 'Đang chuẩn bị':
                                        $statusBadgeClass = 'bg-warning text-dark';
                                        break;
                                    case 'Đang vận chuyển':
                                        $statusBadgeClass = 'bg-info';
                                        break;
                                    case 'Đã giao':
                                        $statusBadgeClass = 'bg-success';
                                        break;
                                    case 'Đã hủy':
                                        $statusBadgeClass = 'bg-danger';
                                        break;
                                    default:
                                        $statusBadgeClass = 'bg-secondary';
                                }

                                echo '<tr>
                                                        <td class="px-4">
                                                            <div class="form-check">
                                                                <input class="form-check-input order-checkbox" type="checkbox" value="' . $item['id'] . '" onchange="updateSelectedCount()">
                                                            </div>
                                                        </td>
                                                        <td class="px-4">
                                                            <span class="badge bg-primary">' . $index . '</span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-sm bg-success rounded-circle me-2">
                                                                    <span class="text-white small">' . strtoupper(substr($fullname, 0, 2)) . '</span>
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-0">' . htmlspecialchars($fullname) . '</h6>
                                                                    <small class="text-muted">ID: #' . $item['id'] . '</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <img src="../product/' . $item['thumbnail'] . '" 
                                                                     alt="Product" 
                                                                     class="avatar avatar-sm rounded me-2"
                                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                                                <div>
                                                                    <h6 class="mb-0">' . ($item['product_title'] ?? 'Sản phẩm đã xóa') . '</h6>
                                                                    <div class="d-flex align-items-center gap-2">
                                                                    <small class="text-muted">ID: ' . $item['product_id'] . '</small>
                                                                        <span class="badge bg-primary">Size: ' . strtoupper($item['size']) . '</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="text-center">
                                                                <span class="badge bg-secondary rounded-pill fs-6">' . $item['num'] . '</span>
                                                                <br>
                                                                <small class="text-muted">Size: ' . strtoupper($item['size']) . '</small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <span class="fw-semibold text-success">' . number_format($totalPrice, 0, ',', '.') . ' VNĐ</span>
                                                                <br>
                                                                <small class="text-muted">Đơn giá: ' . number_format($item['price'], 0, ',', '.') . ' VNĐ</small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <select class="form-select form-select-sm status-select" 
                                                                    onchange="updateStatus(' . $item['id'] . ', this.value)" 
                                                                    data-current-status="' . htmlspecialchars($item['status']) . '">
                                                                <option value="Chờ thanh toán" ' . ($item['status'] == 'Chờ thanh toán' ? 'selected' : '') . '>Chờ thanh toán</option>
                                                                <option value="Chờ xác nhận chuyển khoản" ' . ($item['status'] == 'Chờ xác nhận chuyển khoản' ? 'selected' : '') . '>Chờ xác nhận chuyển khoản</option>
                                                                <option value="Đã xác nhận - COD" ' . ($item['status'] == 'Đã xác nhận - COD' ? 'selected' : '') . '>Đã xác nhận - COD</option>
                                                                <option value="Chờ xử lý" ' . ($item['status'] == 'Chờ xử lý' ? 'selected' : '') . '>Chờ xử lý</option>
                                                                <option value="Đang chuẩn bị" ' . ($item['status'] == 'Đang chuẩn bị' ? 'selected' : '') . '>Đang chuẩn bị</option>
                                                                <option value="Đang vận chuyển" ' . ($item['status'] == 'Đang vận chuyển' ? 'selected' : '') . '>Đang vận chuyển</option>
                                                                <option value="Đã giao" ' . ($item['status'] == 'Đã giao' ? 'selected' : '') . '>Đã giao</option>
                                                                <option value="Đã hủy" ' . ($item['status'] == 'Đã hủy' ? 'selected' : '') . '>Đã hủy</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <a href="tel:' . $phone . '" class="text-decoration-none">
                                                                    <i class="bi bi-telephone me-1"></i>' . $phone . '
                                                                </a>
                                                                <br>
                                                                <small class="text-muted" title="' . htmlspecialchars($address) . '">
                                                                    <i class="bi bi-geo-alt me-1"></i>' . substr($address, 0, 20) . (strlen($address) > 20 ? '...' : '') . '
                                                                </small>
                                                            </div>
                                                        </td>
                                                        <td class="text-muted">' . $orderDate . '</td>
                                                        <td class="text-center">
                                                            <div class="btn-group" role="group">
                                                                <button class="btn btn-info btn-sm" 
                                                                        onclick="viewOrderDetails(' . $item['id'] . ')" 
                                                                        title="Xem chi tiết">
                                                                    <i class="bi bi-eye"></i>
                                                                </button>
                                                                <button class="btn btn-danger btn-sm" 
                                                                        onclick="deleteOrder(' . $item['id'] . ', \'' . addslashes($fullname) . '\')" 
                                                                        title="Xóa đơn hàng">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>';
                                $index++;
                            }
                        } else {
                            echo '<tr>
                                                    <td colspan="9" class="text-center py-5">
                                                        <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
                                                        <h5 class="text-muted mt-3">Chưa có đơn hàng nào</h5>
                                                        <p class="text-muted">Khách hàng chưa đặt hàng</p>
                                                    </td>
                                                  </tr>';
                        }
                    } catch (Exception $e) {
                        echo '<tr>
                                                <td colspan="9" class="text-center py-4">
                                                    <div class="alert alert-danger" role="alert">
                                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                                        Lỗi: ' . $e->getMessage() . '
                                                    </div>
                                                </td>
                                              </tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="card-footer bg-white border-0 py-4">
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mb-0">
                <?php
                // Update pagination to maintain all filters
                $count_sql = "SELECT COUNT(*) as total FROM order_details 
                                     LEFT JOIN product ON order_details.product_id = product.id 
                                     LEFT JOIN orders ON order_details.order_id = orders.id";

                if (!empty($where_conditions)) {
                    $count_sql .= " WHERE " . implode(" AND ", $where_conditions);
                }

                $result = mysqli_query($conn, $count_sql);

                // Initialize $current_page to avoid undefined variable error
                $current_page = 0;

                if (mysqli_num_rows($result)) {
                    $numrow = mysqli_num_rows($result);
                    $current_page = ceil($numrow / 15);
                }

                // Only show pagination if there are pages
                if ($current_page > 0) {
                    for ($i = 1; $i <= $current_page; $i++) {
                        $active = ($i == (isset($_GET['page']) ? $_GET['page'] : 1)) ? 'active' : '';
                        $statusParam = isset($_GET['status']) ? '&status=' . urlencode($_GET['status']) : '';
                        echo '<li class="page-item ' . $active . '">
                                                <a class="page-link" href="?page=' . $i . $statusParam . '">' . $i . '</a>
                                              </li>';
                    }
                } else {
                    // Show message when no results found
                    echo '<li class="page-item disabled">
                                            <span class="page-link">Không có kết quả</span>
                                          </li>';
                }
                ?>
            </ul>
        </nav>
    </div>
</div>
</div>
</div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-receipt me-2"></i>Chi Tiết Đơn Hàng
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailsContent">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-2px);
    }

    .icon-shape {
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar {
        width: 2rem;
        height: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.1);
    }

    .btn-group .btn {
        border-radius: 0.25rem;
        margin: 0 1px;
    }
</style>

<script type="text/javascript">
    function deleteOrder(id, customerName) {
        Swal.fire({
            title: 'Xóa đơn hàng?',
            html: `Bạn có chắc muốn xóa <strong>TOÀN BỘ</strong> đơn hàng của "<strong>${customerName}</strong>" không?<br><br><small class="text-muted">⚠️ Tất cả sản phẩm trong đơn hàng sẽ bị xóa vĩnh viễn!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash me-1"></i>Xóa đơn hàng',
            cancelButtonText: 'Hủy',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Đang xử lý...',
                    text: 'Đang xóa đơn hàng...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // AJAX delete
                $.post('ajax.php', {
                    'id': id,
                    'action': 'delete'
                }, function(data) {
                    try {
                        const response = typeof data === 'string' ? JSON.parse(data) : data;
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Đã xóa!',
                                text: response.message,
                                confirmButtonColor: '#28a745'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Lỗi!', response.message, 'error');
                        }
                    } catch (e) {
                        Swal.fire('Lỗi!', 'Có lỗi xảy ra khi xử lý phản hồi từ server.', 'error');
                    }
                }).fail(function() {
                    Swal.fire('Lỗi!', 'Không thể kết nối đến server.', 'error');
                });
            }
        });
    }

    function viewOrderDetails(orderId) {
        // Show loading in modal
        $('#orderDetailsContent').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Đang tải thông tin...</p>
                </div>
            `);

        $('#orderDetailsModal').modal('show');

        // Load actual order details via AJAX
        $.ajax({
            url: 'details_ajax.php',
            type: 'GET',
            data: {
                action: 'view',
                id: orderId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    let productsHtml = '';

                    data.products.forEach(product => {
                        const productImage = product.thumbnail ? `../product/${product.thumbnail}` : '../../images/avt.png';
                        productsHtml += `
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="${productImage}" alt="Product" 
                                                 class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            <div>
                                                <span class="fw-semibold">${product.title}</span>
                                                <br><small class="text-muted">ID: #${product.id}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div>
                                            <span class="badge bg-secondary fs-6">${product.quantity}</span>
                                            <br>
                                            <span class="badge bg-primary mt-1">Size: ${product.size ? product.size.toUpperCase() : 'M'}</span>
                                        </div>
                                    </td>
                                    <td class="text-end">${new Intl.NumberFormat('vi-VN').format(product.price)} VNĐ</td>
                                    <td class="text-end fw-semibold text-success">${new Intl.NumberFormat('vi-VN').format(product.subtotal)} VNĐ</td>
                                </tr>
                            `;
                    });

                    const statusBadgeClass = data.status === 'Đã giao' ? 'bg-success' :
                        (data.status === 'Đang chuẩn bị' ? 'bg-warning text-dark' : 'bg-danger');

                    $('#orderDetailsContent').html(`
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light h-100">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <i class="bi bi-person-circle me-2 text-primary"></i>Thông Tin Khách Hàng
                                            </h6>
                                            <p class="mb-2"><strong>Họ tên:</strong> ${data.customer.fullname}</p>
                                            <p class="mb-2"><strong>Điện thoại:</strong> 
                                                <a href="tel:${data.customer.phone}" class="text-decoration-none">${data.customer.phone}</a>
                                            </p>
                                            <p class="mb-2"><strong>Email:</strong> 
                                                <a href="mailto:${data.customer.email}" class="text-decoration-none">${data.customer.email}</a>
                                            </p>
                                            <p class="mb-0"><strong>Địa chỉ:</strong> ${data.customer.address}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-0 bg-light h-100">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <i class="bi bi-receipt me-2 text-primary"></i>Thông Tin Đơn Hàng
                                            </h6>
                                            <p class="mb-2"><strong>Mã đơn:</strong> #${data.order_id}</p>
                                            <p class="mb-2"><strong>Ngày đặt:</strong> ${data.order_date}</p>
                                                                                         <p class="mb-2"><strong>Trạng thái:</strong> 
                                                 <span class="badge ${statusBadgeClass}" id="currentStatus">${data.status}</span>
                                             </p>
                                             <div class="mt-3">
                                                 <label class="form-label small"><strong>Cập nhật trạng thái:</strong></label>
                                                 <div class="input-group">
                                                     <select class="form-select" id="statusSelect">
                                                         <option value="Chờ thanh toán" ${data.status === 'Chờ thanh toán' ? 'selected' : ''}>Chờ thanh toán</option>
                                                         <option value="Đang chuẩn bị" ${data.status === 'Đang chuẩn bị' ? 'selected' : ''}>Đang chuẩn bị</option>
                                                         <option value="Đang vận chuyển" ${data.status === 'Đang vận chuyển' ? 'selected' : ''}>Đang vận chuyển</option>
                                                         <option value="Đã giao" ${data.status === 'Đã giao' ? 'selected' : ''}>Đã giao</option>
                                                         <option value="Đã hủy" ${data.status === 'Đã hủy' ? 'selected' : ''}>Đã hủy</option>
                                                     </select>
                                                     <button class="btn btn-primary" onclick="updateOrderStatus(${orderId})">
                                                         <i class="bi bi-check-circle me-1"></i>Cập nhật
                                                     </button>
                                                 </div>
                                             </div>
                                            <p class="mb-0"><strong>Tổng tiền:</strong> 
                                                <span class="text-success fs-5 fw-bold">${new Intl.NumberFormat('vi-VN').format(data.total_amount)} VNĐ</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            ${data.note ? `
                                <div class="alert alert-info">
                                    <h6><i class="bi bi-chat-left-text me-2"></i>Ghi Chú</h6>
                                    <p class="mb-0">${data.note}</p>
                                </div>
                            ` : ''}
                            
                            <h6 class="mb-3">
                                <i class="bi bi-bag-check me-2 text-primary"></i>Chi Tiết Sản Phẩm
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Sản phẩm</th>
                                            <th class="text-center">Số lượng & Size</th>
                                            <th class="text-end">Đơn giá</th>
                                            <th class="text-end">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${productsHtml}
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="3" class="text-end">Tổng cộng:</th>
                                            <th class="text-end text-success fs-5">${new Intl.NumberFormat('vi-VN').format(data.total_amount)} VNĐ</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        `);
                } else {
                    $('#orderDetailsContent').html(`
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                ${response.message}
                            </div>
                        `);
                }
            },
            error: function() {
                $('#orderDetailsContent').html(`
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Có lỗi xảy ra khi tải thông tin đơn hàng. Vui lòng thử lại!
                        </div>
                    `);
            }
        });
    }

    function refreshOrders() {
        location.reload();
    }

    function filterByStatus() {
        const status = $('#statusFilter').val();
        const currentUrl = new URL(window.location.href);

        // Remove page parameter when filtering
        currentUrl.searchParams.delete('page');

        if (status) {
            currentUrl.searchParams.set('status', status);
        } else {
            currentUrl.searchParams.delete('status');
        }
        window.location.href = currentUrl.toString();
    }

    function updateOrderStatus(orderId) {
        const newStatus = $('#statusSelect').val();
        const currentStatus = $('#currentStatus').text();

        if (newStatus === currentStatus) {
            Swal.fire('Thông báo', 'Trạng thái không thay đổi!', 'info');
            return;
        }

        Swal.fire({
            title: 'Xác nhận cập nhật',
            text: `Bạn có chắc muốn thay đổi trạng thái từ "${currentStatus}" thành "${newStatus}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Cập nhật',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Đang cập nhật...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // AJAX update status
                $.post('ajax.php', {
                    'id': orderId,
                    'status': newStatus,
                    'action': 'update_status'
                }, function(data) {
                    try {
                        const response = typeof data === 'string' ? JSON.parse(data) : data;
                        if (response.success) {
                            // Update UI
                            const newStatusBadgeClass = newStatus === 'Đã giao' ? 'bg-success' :
                                (newStatus === 'Đang chuẩn bị' ? 'bg-warning text-dark' :
                                    (newStatus === 'Đang vận chuyển' ? 'bg-info' : 'bg-danger'));

                            $('#currentStatus')
                                .removeClass('bg-success bg-warning bg-info bg-danger text-dark')
                                .addClass(newStatusBadgeClass)
                                .text(newStatus);

                            Swal.fire('Thành công!', response.message, 'success');
                        } else {
                            Swal.fire('Lỗi!', response.message, 'error');
                        }
                    } catch (e) {
                        Swal.fire('Lỗi!', 'Có lỗi xảy ra khi xử lý phản hồi từ server.', 'error');
                    }
                }).fail(function() {
                    Swal.fire('Lỗi!', 'Không thể kết nối đến server.', 'error');
                });
            }
        });
    }

    function filterByStatus() {
        const status = $('#statusFilter').val();
        const currentUrl = new URL(window.location.href);
        if (status) {
            currentUrl.searchParams.set('status', status);
        } else {
            currentUrl.searchParams.delete('status');
        }
        window.location.href = currentUrl.toString();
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

    // Show/Hide Advanced Filters
    function showAdvancedFilters() {
        document.getElementById('advancedFilters').style.display = 'block';
        document.getElementById('filterSummary').style.display = 'block';
        updateFilterSummary();
    }

    function hideAdvancedFilters() {
        document.getElementById('advancedFilters').style.display = 'none';
        document.getElementById('filterSummary').style.display = 'none';
    }

    // Apply all filters
    function applyFilters() {
        const currentUrl = new URL(window.location);

        // Get filter values
        const status = document.getElementById('statusFilter').value;
        const dateFrom = document.getElementById('dateFrom').value;
        const dateTo = document.getElementById('dateTo').value;
        const search = document.getElementById('searchInput').value;
        const priceRange = document.getElementById('priceRange').value;
        const sortBy = document.getElementById('sortBy').value;
        const limit = document.getElementById('limitPerPage').value;

        // Set URL parameters
        if (status) currentUrl.searchParams.set('status', status);
        else currentUrl.searchParams.delete('status');

        if (dateFrom) currentUrl.searchParams.set('date_from', dateFrom);
        else currentUrl.searchParams.delete('date_from');

        if (dateTo) currentUrl.searchParams.set('date_to', dateTo);
        else currentUrl.searchParams.delete('date_to');

        if (search) currentUrl.searchParams.set('search', search);
        else currentUrl.searchParams.delete('search');

        if (priceRange) currentUrl.searchParams.set('price_range', priceRange);
        else currentUrl.searchParams.delete('price_range');

        if (sortBy) currentUrl.searchParams.set('sort', sortBy);
        else currentUrl.searchParams.delete('sort');

        if (limit) currentUrl.searchParams.set('limit', limit);
        else currentUrl.searchParams.delete('limit');

        // Reset to page 1
        currentUrl.searchParams.delete('page');

        window.location.href = currentUrl.toString();
    }

    // Clear all filters
    function clearFilters() {
        document.getElementById('statusFilter').value = '';
        document.getElementById('dateFrom').value = '';
        document.getElementById('dateTo').value = '';
        document.getElementById('searchInput').value = '';
        document.getElementById('priceRange').value = '';
        document.getElementById('sortBy').value = 'id_desc';
        document.getElementById('limitPerPage').value = '15';

        // Redirect to base URL
        window.location.href = window.location.pathname;
    }

    // Update filter summary
    function updateFilterSummary() {
        const status = document.getElementById('statusFilter').value;
        const dateFrom = document.getElementById('dateFrom').value;
        const dateTo = document.getElementById('dateTo').value;
        const search = document.getElementById('searchInput').value;
        const priceRange = document.getElementById('priceRange').value;
        const sortBy = document.getElementById('sortBy').value;

        // Update status badge
        if (status) {
            document.getElementById('filterStatus').textContent = 'Trạng thái: ' + status;
            document.getElementById('filterStatus').style.display = 'inline-block';
        } else {
            document.getElementById('filterStatus').style.display = 'none';
        }

        // Update date badge
        if (dateFrom || dateTo) {
            let dateText = 'Ngày: ';
            if (dateFrom && dateTo) {
                dateText += dateFrom + ' - ' + dateTo;
            } else if (dateFrom) {
                dateText += 'Từ ' + dateFrom;
            } else if (dateTo) {
                dateText += 'Đến ' + dateTo;
            }
            document.getElementById('filterDate').textContent = dateText;
            document.getElementById('filterDate').style.display = 'inline-block';
        } else {
            document.getElementById('filterDate').style.display = 'none';
        }

        // Update search badge
        if (search) {
            document.getElementById('filterSearch').textContent = 'Tìm kiếm: ' + search;
            document.getElementById('filterSearch').style.display = 'inline-block';
        } else {
            document.getElementById('filterSearch').style.display = 'none';
        }

        // Update price badge
        if (priceRange) {
            let priceText = 'Giá: ';
            switch (priceRange) {
                case '0-100000':
                    priceText += 'Dưới 100k';
                    break;
                case '100000-500000':
                    priceText += '100k - 500k';
                    break;
                case '500000-1000000':
                    priceText += '500k - 1M';
                    break;
                case '1000000-999999999':
                    priceText += 'Trên 1M';
                    break;
            }
            document.getElementById('filterPrice').textContent = priceText;
            document.getElementById('filterPrice').style.display = 'inline-block';
        } else {
            document.getElementById('filterPrice').style.display = 'none';
        }

        // Update sort badge
        if (sortBy && sortBy !== 'id_desc') {
            let sortText = 'Sắp xếp: ';
            switch (sortBy) {
                case 'id_asc':
                    sortText += 'Cũ nhất';
                    break;
                case 'price_desc':
                    sortText += 'Giá cao nhất';
                    break;
                case 'price_asc':
                    sortText += 'Giá thấp nhất';
                    break;
                case 'date_desc':
                    sortText += 'Ngày mới nhất';
                    break;
                case 'date_asc':
                    sortText += 'Ngày cũ nhất';
                    break;
            }
            document.getElementById('filterSort').textContent = sortText;
            document.getElementById('filterSort').style.display = 'inline-block';
        } else {
            document.getElementById('filterSort').style.display = 'none';
        }
    }

    // Export orders to Excel
    function exportOrders() {
        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('export', 'excel');
        window.open(currentUrl.toString(), '_blank');
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Show filter summary if any filters are active
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('status') || urlParams.has('date_from') || urlParams.has('date_to') ||
            urlParams.has('search') || urlParams.has('price_range') || urlParams.has('sort')) {
            document.getElementById('filterSummary').style.display = 'block';
            updateFilterSummary();
        }
    });

    // Bulk Actions Functions
    function showBulkActions() {
        document.getElementById('bulkActions').style.display = 'block';
    }

    function hideBulkActions() {
        document.getElementById('bulkActions').style.display = 'none';
        // Uncheck all checkboxes
        document.querySelectorAll('.order-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('selectAll').checked = false;
        document.getElementById('selectAllTable').checked = false;
        updateSelectedCount();
    }

    function toggleSelectAll() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.order-checkbox');
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateSelectedCount();
    }

    function toggleSelectAllTable() {
        const selectAllTable = document.getElementById('selectAllTable');
        const checkboxes = document.querySelectorAll('.order-checkbox');
        checkboxes.forEach(cb => cb.checked = selectAllTable.checked);
        document.getElementById('selectAll').checked = selectAllTable.checked;
        updateSelectedCount();
    }

    function updateSelectedCount() {
        const checkboxes = document.querySelectorAll('.order-checkbox:checked');
        const count = checkboxes.length;
        document.getElementById('selectedCount').textContent = `Đã chọn: ${count} đơn hàng`;

        // Update select all checkboxes
        const totalCheckboxes = document.querySelectorAll('.order-checkbox');
        const selectAll = document.getElementById('selectAll');
        const selectAllTable = document.getElementById('selectAllTable');

        if (count === 0) {
            selectAll.checked = false;
            selectAllTable.checked = false;
        } else if (count === totalCheckboxes.length) {
            selectAll.checked = true;
            selectAllTable.checked = true;
        } else {
            selectAll.checked = false;
            selectAllTable.checked = false;
        }
    }

    function getSelectedOrderIds() {
        const checkboxes = document.querySelectorAll('.order-checkbox:checked');
        return Array.from(checkboxes).map(cb => cb.value);
    }

    // Function to update individual order status
    function updateStatus(orderId, newStatus) {
        const selectElement = event.target;
        const currentStatus = selectElement.getAttribute('data-current-status');

        // Check if payment confirmation is required
        const paymentStatuses = ['Chờ xác nhận chuyển khoản', 'Chờ xử lý'];
        const requiresPaymentConfirmation = paymentStatuses.includes(newStatus);

        if (requiresPaymentConfirmation) {
            Swal.fire({
                title: 'Xác nhận thanh toán',
                html: `Đơn hàng này đã được thanh toán chưa?<br><br>
                       <strong>Trạng thái hiện tại:</strong> ${currentStatus}<br>
                       <strong>Trạng thái mới:</strong> ${newStatus}`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Đã thanh toán',
                cancelButtonText: 'Chưa thanh toán'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User confirmed payment
                    performStatusUpdate(orderId, newStatus, true);
                } else {
                    // User said not paid, revert selection
                    selectElement.value = currentStatus;
                }
            });
        } else {
            // No payment confirmation needed
            performStatusUpdate(orderId, newStatus, false);
        }
    }

    function performStatusUpdate(orderId, newStatus, confirmPayment) {
        // Show loading
        Swal.fire({
            title: 'Đang cập nhật...',
            text: 'Đang cập nhật trạng thái đơn hàng',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Prepare form data
        const formData = new FormData();
        formData.append('action', 'update_status');
        formData.append('id', orderId);
        formData.append('status', newStatus);
        formData.append('confirm_payment', confirmPayment ? '1' : '0');

        // AJAX update
        fetch('ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Thành công!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Update the data-current-status attribute
                        const selectElement = document.querySelector(`select[onchange*="${orderId}"]`);
                        if (selectElement) {
                            selectElement.setAttribute('data-current-status', newStatus);
                        }

                        // Reload page if stock was updated
                        if (data.stock_updated) {
                            location.reload();
                        }
                    });
                } else {
                    if (data.message === 'payment_confirmation_required') {
                        // Handle payment confirmation requirement
                        Swal.fire({
                            title: 'Xác nhận thanh toán',
                            html: `Đơn hàng này đã được thanh toán chưa?<br><br>
                               <strong>Trạng thái hiện tại:</strong> ${data.current_status}<br>
                               <strong>Trạng thái mới:</strong> ${data.new_status}`,
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#28a745',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Đã thanh toán',
                            cancelButtonText: 'Chưa thanh toán'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                performStatusUpdate(orderId, newStatus, true);
                            } else {
                                // Revert selection
                                const selectElement = document.querySelector(`select[onchange*="${orderId}"]`);
                                if (selectElement) {
                                    selectElement.value = data.current_status;
                                }
                            }
                        });
                    } else {
                        Swal.fire('Lỗi!', data.message, 'error');
                        // Revert selection on error
                        const selectElement = document.querySelector(`select[onchange*="${orderId}"]`);
                        if (selectElement) {
                            selectElement.value = selectElement.getAttribute('data-current-status');
                        }
                    }
                }
            })
            .catch(error => {
                Swal.fire('Lỗi!', 'Không thể cập nhật: ' + error.message, 'error');
                // Revert selection on error
                const selectElement = document.querySelector(`select[onchange*="${orderId}"]`);
                if (selectElement) {
                    selectElement.value = selectElement.getAttribute('data-current-status');
                }
            });
    }

    function bulkUpdateStatus() {
        const selectedIds = getSelectedOrderIds();
        const newStatus = document.getElementById('bulkStatus').value;

        if (selectedIds.length === 0) {
            Swal.fire('Cảnh báo', 'Vui lòng chọn ít nhất một đơn hàng!', 'warning');
            return;
        }

        if (!newStatus) {
            Swal.fire('Cảnh báo', 'Vui lòng chọn trạng thái mới!', 'warning');
            return;
        }

        // Check if payment confirmation is required
        const paymentStatuses = ['Chờ xác nhận chuyển khoản', 'Chờ xử lý'];
        const requiresPaymentConfirmation = paymentStatuses.includes(newStatus);

        if (requiresPaymentConfirmation) {
            Swal.fire({
                title: 'Xác nhận thanh toán',
                html: `Các đơn hàng này đã được thanh toán chưa?<br><br>
                       <strong>Trạng thái mới:</strong> ${newStatus}`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Đã thanh toán',
                cancelButtonText: 'Chưa thanh toán'
            }).then((result) => {
                if (result.isConfirmed) {
                    performBulkStatusUpdate(selectedIds, newStatus, true);
                }
            });
        } else {
            performBulkStatusUpdate(selectedIds, newStatus, false);
        }
    }

    function performBulkStatusUpdate(selectedIds, newStatus, confirmPayment) {
        Swal.fire({
            title: 'Xác nhận cập nhật',
            text: `Bạn có chắc muốn cập nhật trạng thái thành "${newStatus}" cho ${selectedIds.length} đơn hàng đã chọn?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Cập nhật',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Đang cập nhật...',
                    text: `Đang cập nhật ${selectedIds.length} đơn hàng`,
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Prepare form data
                const formData = new FormData();
                formData.append('action', 'bulk_update_status');
                formData.append('ids', JSON.stringify(selectedIds));
                formData.append('status', newStatus);
                formData.append('confirm_payment', confirmPayment ? '1' : '0');

                // AJAX bulk update
                fetch('ajax.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Thành công!',
                                text: data.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            if (data.message === 'payment_confirmation_required') {
                                Swal.fire({
                                    title: 'Xác nhận thanh toán',
                                    html: `Các đơn hàng này đã được thanh toán chưa?<br><br>
                                       <strong>Trạng thái mới:</strong> ${data.new_status}`,
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonColor: '#28a745',
                                    cancelButtonColor: '#6c757d',
                                    confirmButtonText: 'Đã thanh toán',
                                    cancelButtonText: 'Chưa thanh toán'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        performBulkStatusUpdate(selectedIds, newStatus, true);
                                    }
                                });
                            } else {
                                Swal.fire('Lỗi!', data.message, 'error');
                            }
                        }
                    })
                    .catch(error => {
                        Swal.fire('Lỗi!', 'Không thể cập nhật: ' + error.message, 'error');
                    });
            }
        });
    }

    function bulkDelete() {
        const selectedIds = getSelectedOrderIds();

        if (selectedIds.length === 0) {
            Swal.fire('Cảnh báo', 'Vui lòng chọn ít nhất một đơn hàng!', 'warning');
            return;
        }

        Swal.fire({
            title: 'Xác nhận xóa',
            text: `Bạn có chắc muốn xóa ${selectedIds.length} đơn hàng đã chọn? Hành động này không thể hoàn tác!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Đang xóa...',
                    text: `Đang xóa ${selectedIds.length} đơn hàng`,
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // AJAX bulk delete
                fetch('ajax.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'action=bulk_delete&ids=' + JSON.stringify(selectedIds)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Thành công!',
                                text: data.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Lỗi!', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        Swal.fire('Lỗi!', 'Không thể xóa: ' + error.message, 'error');
                    });
            }
        });
    }

    function bulkExport() {
        const selectedIds = getSelectedOrderIds();

        if (selectedIds.length === 0) {
            Swal.fire('Cảnh báo', 'Vui lòng chọn ít nhất một đơn hàng!', 'warning');
            return;
        }

        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('export', 'excel');
        currentUrl.searchParams.set('selected_ids', JSON.stringify(selectedIds));
        window.open(currentUrl.toString(), '_blank');
    }
</script>