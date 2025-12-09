<?php
// Cấu hình múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

$page_title = 'Dashboard';
$current_page = 'dashboard';
include 'Layout/header.php';

// Lấy dữ liệu thống kê
$conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

// Thống kê tổng quan
$total_products = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM product"))['count'];
$total_users = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM user WHERE role != 'admin'"))['count'];
$total_orders = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
$total_categories = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM category"))['count'];

// Doanh thu tháng này chi tiết theo trạng thái
$current_month = date('Y-m');
$monthly_revenue_pending = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$current_month' AND payment_status = 'pending'"))['total'] ?? 0;
$monthly_revenue_completed = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$current_month' AND payment_status = 'completed'"))['total'] ?? 0;
$monthly_revenue = $monthly_revenue_pending + $monthly_revenue_completed;

// Doanh thu tháng trước chi tiết theo trạng thái
$last_month = date('Y-m', strtotime('-1 month'));
$last_month_revenue_pending = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$last_month' AND payment_status = 'pending'"))['total'] ?? 0;
$last_month_revenue_completed = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$last_month' AND payment_status = 'completed'"))['total'] ?? 0;
$last_month_revenue = $last_month_revenue_pending + $last_month_revenue_completed;

// Tính phần trăm tăng trưởng
$growth_percentage = $last_month_revenue > 0 ? (($monthly_revenue - $last_month_revenue) / $last_month_revenue) * 100 : 0;

// Tổng doanh thu tất cả thời gian theo trạng thái
$total_revenue_pending = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'pending'"))['total'] ?? 0;
$total_revenue_completed = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'completed'"))['total'] ?? 0;
$total_revenue = $total_revenue_pending + $total_revenue_completed;

// Đơn hàng chờ xử lý
$pending_orders = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE payment_status = 'pending'"))['count'];

// Sản phẩm hết hàng
$out_of_stock = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM product WHERE number <= 0"))['count'];

// Đánh giá chờ duyệt
$pending_reviews = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'"))['count'];

// Top sản phẩm bán chạy
$top_products = mysqli_query($conn, "
    SELECT p.title, p.thumbnail, COUNT(od.id) as order_count, SUM(od.num) as total_quantity
    FROM product p
    LEFT JOIN order_details od ON p.id = od.product_id
    GROUP BY p.id
    ORDER BY total_quantity DESC
    LIMIT 5
");

// Thống kê đơn hàng theo tháng (6 tháng gần đây)
$monthly_orders = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    $count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month'"))['count'];
    $monthly_orders[] = ['month' => $month_name, 'count' => $count];
}

// Thống kê doanh thu theo tháng (bao gồm cả pending và completed)
$monthly_revenue_data = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    $revenue = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month'"))['total'] ?? 0;
    $monthly_revenue_data[] = ['month' => $month_name, 'revenue' => $revenue];
}

// Thống kê theo danh mục
$category_stats = mysqli_query($conn, "
    SELECT c.name, COUNT(p.id) as product_count
    FROM category c
    LEFT JOIN product p ON c.id = p.id_category
    GROUP BY c.id
    ORDER BY product_count DESC
");

// Đơn hàng gần đây
$recent_orders = mysqli_query($conn, "
    SELECT o.*, COUNT(od.id) as item_count, SUM(od.num) as total_quantity
    FROM orders o
    LEFT JOIN order_details od ON o.id = od.order_id
    GROUP BY o.id
    ORDER BY o.order_date DESC
    LIMIT 10
");

// Đánh giá gần đây
$recent_reviews = mysqli_query($conn, "
    SELECT r.*, p.title as product_title, u.fullname
    FROM reviews r
    LEFT JOIN product p ON r.product_id = p.id
    LEFT JOIN user u ON r.user_id = u.id_user
    ORDER BY r.created_at DESC
    LIMIT 5
");
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h1 class="h3 text-white mb-0">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard Quản Trị
                        </h1>
                        <p class="text-white-50 mb-0">Tổng quan hệ thống và thống kê chi tiết</p>
                    </div>
                    <div class="col-auto">
                        <div class="text-white text-end">
                            <small>Cập nhật lúc</small>
                            <div class="h6 mb-0"><?= date('d/m/Y H:i:s') ?></div>
                            <div class="mt-2">
                                <button id="refresh-dashboard" class="btn btn-outline-light btn-sm me-2">
                                    <i class="bi bi-arrow-clockwise"></i> Làm mới
                                </button>
                                <button id="export-csv" class="btn btn-outline-light btn-sm me-2">
                                    <i class="bi bi-download"></i> Xuất CSV
                                </button>
                                <button id="export-pdf" class="btn btn-outline-light btn-sm">
                                    <i class="bi bi-file-pdf"></i> Xuất PDF
                                </button>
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
    <div class="col-xl-2 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Sản Phẩm</span>
                        <span class="h2 font-bold mb-0 text-primary"><?= number_format($total_products) ?></span>
                        <div class="mt-2">
                            <span class="badge bg-danger"><?= $out_of_stock ?> hết hàng</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-primary text-white text-xl rounded-3">
                            <i class="bi bi-bag-heart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Khách Hàng</span>
                        <span class="h2 font-bold mb-0 text-success"><?= number_format($total_users) ?></span>
                        <div class="mt-2">
                            <span class="badge bg-success">Tăng trưởng</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-success text-white text-xl rounded-3">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Đơn Hàng</span>
                        <span class="h2 font-bold mb-0 text-info"><?= number_format($total_orders) ?></span>
                        <div class="mt-2">
                            <span class="badge bg-warning"><?= $pending_orders ?> chờ xử lý</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-info text-white text-xl rounded-3">
                            <i class="bi bi-cart-check"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Doanh Thu Tháng</span>
                        <span class="h2 font-bold mb-0 text-warning"><?= number_format($monthly_revenue) ?> VNĐ</span>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-1">
                                <small class="text-success">
                                    <i class="bi bi-check-circle"></i> Đã hoàn thành: <?= number_format($monthly_revenue_completed) ?> VNĐ
                                </small>
                                <small class="text-warning">
                                    <i class="bi bi-clock"></i> Chờ xử lý: <?= number_format($monthly_revenue_pending) ?> VNĐ
                                </small>
                                <?php if ($growth_percentage >= 0): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-arrow-up"></i> <?= number_format($growth_percentage, 1) ?>%
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="bi bi-arrow-down"></i> <?= number_format(abs($growth_percentage), 1) ?>%
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-warning text-white text-xl rounded-3">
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Doanh Thu</span>
                        <span class="h2 font-bold mb-0 text-danger"><?= number_format($total_revenue) ?> VNĐ</span>
                        <div class="mt-2">
                            <div class="d-flex flex-column gap-1">
                                <small class="text-success">
                                    <i class="bi bi-check-circle"></i> Đã hoàn thành: <?= number_format($total_revenue_completed) ?> VNĐ
                                </small>
                                <small class="text-warning">
                                    <i class="bi bi-clock"></i> Chờ xử lý: <?= number_format($total_revenue_pending) ?> VNĐ
                                </small>
                                <small class="text-info">
                                    <i class="bi bi-graph-up"></i> Tổng tất cả thời gian
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-danger text-white text-xl rounded-3">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-5">
    <!-- Time Range Selector -->
    <div class="col-12">
        <div class="time-range-selector">
            <button class="time-range-btn active" data-range="6m">6 Tháng</button>
            <button class="time-range-btn" data-range="3m">3 Tháng</button>
            <button class="time-range-btn" data-range="1m">1 Tháng</button>
            <button class="time-range-btn" data-range="7d">7 Ngày</button>
            <button class="time-range-btn" data-range="1d">Hôm Nay</button>
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="col-xl-8">
        <div class="chart-container">
            <div class="chart-title">
                <i class="bi bi-graph-up"></i>
                Thống Kê Doanh Thu Theo Tháng
            </div>
            <div style="position: relative; height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Category Distribution -->
    <div class="col-xl-4">
        <div class="chart-container">
            <div class="chart-title">
                <i class="bi bi-pie-chart"></i>
                Phân Bố Sản Phẩm Theo Danh Mục
            </div>
            <div style="position: relative; height: 300px;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Additional Charts Row -->
<div class="row g-4 mb-5">
    <!-- Orders Chart -->
    <div class="col-xl-6">
        <div class="chart-container">
            <div class="chart-title">
                <i class="bi bi-bar-chart"></i>
                Thống Kê Đơn Hàng Theo Tháng
            </div>
            <div style="position: relative; height: 250px;">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Order Status Chart -->
    <div class="col-xl-6">
        <div class="chart-container">
            <div class="chart-title">
                <i class="bi bi-pie-chart-fill"></i>
                Trạng Thái Đơn Hàng
            </div>
            <div style="position: relative; height: 250px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Timeline Chart -->
<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="chart-container">
            <div class="chart-title">
                <i class="bi bi-calendar-timeline"></i>
                Timeline 7 Ngày Gần Đây
            </div>
            <div style="position: relative; height: 200px;">
                <canvas id="timelineChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Mini Stats -->
<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="mini-stats">
            <div class="mini-stat-card">
                <div class="mini-stat-number" id="total-products"><?= number_format($total_products) ?></div>
                <div class="mini-stat-label">Tổng Sản Phẩm</div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-number" id="total-users"><?= number_format($total_users) ?></div>
                <div class="mini-stat-label">Khách Hàng</div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-number" id="total-orders"><?= number_format($total_orders) ?></div>
                <div class="mini-stat-label">Đơn Hàng</div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-number" id="monthly-revenue"><?= number_format($monthly_revenue) ?></div>
                <div class="mini-stat-label">Doanh Thu Tháng</div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-number" id="pending-orders"><?= number_format($pending_orders) ?></div>
                <div class="mini-stat-label">Chờ Xử Lý</div>
            </div>
            <div class="mini-stat-card">
                <div class="mini-stat-number" id="out-of-stock"><?= number_format($out_of_stock) ?></div>
                <div class="mini-stat-label">Hết Hàng</div>
            </div>
        </div>
    </div>
</div>

<!-- Data Tables Section -->
<div class="row g-4">
    <!-- Top Products -->
    <div class="col-xl-6">
        <div class="chart-container">
            <div class="chart-title">
                <i class="bi bi-trophy"></i>
                Top Sản Phẩm Bán Chạy
                <a href="product/index.php" class="btn btn-outline-primary btn-sm ms-auto">
                    <i class="bi bi-eye"></i> Xem Tất Cả
                </a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sản Phẩm</th>
                            <th class="text-center">Đơn Hàng</th>
                            <th class="text-center">Số Lượng</th>
                            <th class="text-center">Thứ Hạng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rank = 1;
                        while ($product = mysqli_fetch_assoc($top_products)):
                            $order_count = $product['order_count'] ?? 0;
                            $total_quantity = $product['total_quantity'] ?? 0;
                        ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="product/<?= $product['thumbnail'] ?>"
                                            class="rounded me-2" width="40" height="40"
                                            style="object-fit: cover;">
                                        <div>
                                            <div class="fw-semibold"><?= htmlspecialchars($product['title']) ?></div>
                                            <small class="text-muted"><?= $order_count ?> đơn hàng</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary"><?= $order_count ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success"><?= $total_quantity ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($rank <= 3): ?>
                                        <span class="badge bg-warning">
                                            <i class="bi bi-star-fill"></i> #<?= $rank ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">#<?= $rank ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php
                            $rank++;
                        endwhile;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-xl-6">
        <div class="chart-container">
            <div class="chart-title">
                <i class="bi bi-clock-history"></i>
                Đơn Hàng Gần Đây
                <a href="order/index.php" class="btn btn-outline-primary btn-sm ms-auto">
                    <i class="bi bi-eye"></i> Xem Tất Cả
                </a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Khách Hàng</th>
                            <th class="text-center">Số Lượng</th>
                            <th class="text-center">Tổng Tiền</th>
                            <th class="text-center">Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-info rounded-circle me-2">
                                            <span class="text-white small">
                                                <?= strtoupper(substr($order['fullname'], 0, 2)) ?>
                                            </span>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?= htmlspecialchars($order['fullname']) ?></div>
                                            <small class="text-muted"><?= date('d/m/Y', strtotime($order['order_date'])) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary"><?= $order['total_quantity'] ?? 0 ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="fw-semibold text-success">
                                        <?= number_format($order['total_amount'], 0, ',', '.') ?> VNĐ
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status_class = 'bg-secondary';
                                    $status_text = 'Chờ xử lý';

                                    if ($order['payment_status'] == 'completed') {
                                        $status_class = 'bg-success';
                                        $status_text = 'Hoàn thành';
                                    } elseif ($order['payment_status'] == 'pending') {
                                        $status_class = 'bg-warning';
                                        $status_text = 'Chờ thanh toán';
                                    }
                                    ?>
                                    <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Reviews -->
<div class="row g-4">
    <div class="col-12">
        <div class="chart-container">
            <div class="chart-title">
                <i class="bi bi-star-fill"></i>
                Đánh Giá Gần Đây
                <div class="ms-auto d-flex align-items-center gap-2">
                    <?php if ($pending_reviews > 0): ?>
                        <span class="badge bg-warning"><?= $pending_reviews ?> chờ duyệt</span>
                    <?php endif; ?>
                    <a href="review/index.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye"></i> Xem Tất Cả
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="border-0 px-3">Sản Phẩm</th>
                            <th class="border-0">Khách Hàng</th>
                            <th class="border-0 text-center">Đánh Giá</th>
                            <th class="border-0">Nội Dung</th>
                            <th class="border-0 text-center">Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($review = mysqli_fetch_assoc($recent_reviews)): ?>
                            <tr>
                                <td class="px-3">
                                    <div class="fw-semibold"><?= htmlspecialchars($review['product_title']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($review['review_title']) ?></small>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($review['reviewer_name']) ?></div>
                                    <small class="text-muted"><?= date('d/m/Y', strtotime($review['created_at'])) ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi bi-star<?= $i <= $review['rating'] ? '-fill' : '' ?> text-warning"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <small class="text-muted"><?= $review['rating'] ?>/5</small>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;">
                                        <?= htmlspecialchars(substr($review['review_content'], 0, 100)) ?>...
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $status_class = 'bg-secondary';
                                    $status_text = 'Chờ duyệt';

                                    if ($review['status'] == 'approved') {
                                        $status_class = 'bg-success';
                                        $status_text = 'Đã duyệt';
                                    } elseif ($review['status'] == 'rejected') {
                                        $status_class = 'bg-danger';
                                        $status_text = 'Từ chối';
                                    }
                                    ?>
                                    <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Quick Actions -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="bi bi-lightning me-2 text-primary"></i>
                    Thao Tác Nhanh
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="product/add.php" class="card border-2 border-dashed border-primary text-decoration-none h-100">
                            <div class="card-body text-center p-4">
                                <i class="bi bi-plus-circle text-primary mb-2" style="font-size: 2rem;"></i>
                                <h6 class="text-primary mb-0">Thêm Sản Phẩm</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="order/index.php" class="card border-2 border-dashed border-success text-decoration-none h-100">
                            <div class="card-body text-center p-4">
                                <i class="bi bi-list-check text-success mb-2" style="font-size: 2rem;"></i>
                                <h6 class="text-success mb-0">Quản Lý Đơn Hàng</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="review/index.php" class="card border-2 border-dashed border-warning text-decoration-none h-100">
                            <div class="card-body text-center p-4">
                                <i class="bi bi-star-fill text-warning mb-2" style="font-size: 2rem;"></i>
                                <h6 class="text-warning mb-0">Quản Lý Đánh Giá</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="user/index.php" class="card border-2 border-dashed border-info text-decoration-none h-100">
                            <div class="card-body text-center p-4">
                                <i class="bi bi-people text-info mb-2" style="font-size: 2rem;"></i>
                                <h6 class="text-info mb-0">Quản Lý Khách Hàng</h6>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-2px);
        transition: all 0.3s ease;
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

    .card:hover {
        transition: all 0.3s ease;
    }

    .border-dashed:hover {
        border-style: solid !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .text-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<!-- Chart Data for JavaScript -->
<script>
    // Pass PHP data to JavaScript
    window.chartData = {
        monthlyRevenue: <?= json_encode(array_column($monthly_revenue_data, 'revenue')) ?>,
        monthlyOrders: <?= json_encode(array_column($monthly_orders, 'count')) ?>,
        monthlyLabels: <?= json_encode(array_column($monthly_revenue_data, 'month')) ?>,
        categoryLabels: <?php
                        $category_chart_data = mysqli_query($conn, "
                SELECT c.name, COUNT(p.id) as product_count
                FROM category c
                LEFT JOIN product p ON c.id = p.id_category
                GROUP BY c.id
                ORDER BY product_count DESC
            ");
                        $category_labels = [];
                        $category_counts = [];
                        while ($row = mysqli_fetch_assoc($category_chart_data)) {
                            $category_labels[] = $row['name'];
                            $category_counts[] = $row['product_count'];
                        }
                        echo json_encode($category_labels);
                        ?>,
        categoryCounts: <?= json_encode($category_counts) ?>,
        orderStatus: {
            pending: <?= $pending_orders ?>,
            completed: <?= mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE payment_status = 'completed'"))['count'] ?>,
            shipping: <?= mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM order_details WHERE status LIKE '%vận chuyển%'"))['count'] ?>
        }
    };

    // Alert Messages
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
</script>