<?php
require_once('database/config.php');
require_once('database/dbhelper.php');
require_once('utils/utility.php');
?>
<?php include("Layout/header.php"); ?>

<!-- Modern Order History Styles -->
<style>
    .order-history-modern {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
        padding: 80px 0;
    }

    .history-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .history-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .history-header h1 {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .history-header .breadcrumb {
        display: inline-flex;
        align-items: center;
        color: #7f8c8d;
        font-size: 14px;
    }

    .history-header .breadcrumb a {
        color: #3498db;
        text-decoration: none;
        margin-right: 8px;
    }

    .filter-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .filter-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
    }

    .filter-group label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .filter-control {
        padding: 10px 15px;
        border: 2px solid #e1e8ed;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .filter-control:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }

    .orders-timeline {
        position: relative;
    }

    .orders-timeline::before {
        content: '';
        position: absolute;
        left: 30px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #3498db, #e74c3c);
        z-index: 1;
    }

    .order-card {
        position: relative;
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        margin-left: 70px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .order-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .order-card::before {
        content: '';
        position: absolute;
        left: -55px;
        top: 30px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: white;
        border: 4px solid #3498db;
        z-index: 2;
    }

    .order-header {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 20px;
        align-items: start;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 2px solid #ecf0f1;
    }

    .order-info h3 {
        color: #2c3e50;
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0 0 8px 0;
    }

    .order-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        font-size: 14px;
        color: #7f8c8d;
    }

    .order-meta span {
        display: flex;
        align-items: center;
    }

    .order-meta i {
        margin-right: 6px;
        color: #3498db;
    }

    .order-status {
        display: flex;
        flex-direction: column;
        align-items: end;
        gap: 10px;
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background: #fef3cd;
        color: #856404;
    }

    .status-processing {
        background: #cff4fc;
        color: #055160;
    }

    .status-completed {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    .status-cod {
        background: #e2e3e5;
        color: #41464b;
    }

    .payment-method {
        padding: 6px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .payment-vnpay {
        background: linear-gradient(45deg, #1e3c72, #2a5298);
        color: white;
    }

    .payment-cod {
        background: linear-gradient(45deg, #27ae60, #2ecc71);
        color: white;
    }

    .payment-bank {
        background: linear-gradient(45deg, #8e44ad, #9b59b6);
        color: white;
    }

    .order-customer {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .customer-title {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }

    .customer-title i {
        margin-right: 8px;
        color: #3498db;
    }

    .customer-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        font-size: 14px;
    }

    .customer-details strong {
        color: #2c3e50;
    }

    /* Payment Information Styles */
    .order-payment {
        background: linear-gradient(135deg, #e8f5e8 0%, #f0f8f0 100%);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 25px;
        border: 1px solid #d4edda;
    }

    .payment-title {
        font-size: 16px;
        font-weight: 600;
        color: #155724;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }

    .payment-title i {
        margin-right: 8px;
        color: #28a745;
    }

    .payment-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        font-size: 14px;
    }

    .payment-details strong {
        color: #155724;
    }

    .payment-details .font-monospace {
        font-family: 'Courier New', monospace;
        background: #fff;
        padding: 2px 6px;
        border-radius: 4px;
        border: 1px solid #ddd;
    }

    .payment-details .text-success {
        color: #28a745 !important;
    }

    .payment-details .font-weight-bold {
        font-weight: 700;
    }

    .products-list {
        border-top: 2px solid #ecf0f1;
        padding-top: 25px;
    }

    .products-title {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .products-title i {
        margin-right: 8px;
        color: #3498db;
    }

    .product-item {
        display: grid;
        grid-template-columns: 80px 1fr auto auto;
        gap: 15px;
        align-items: center;
        padding: 15px;
        border: 1px solid #ecf0f1;
        border-radius: 10px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }

    .product-item:hover {
        border-color: #3498db;
        background: #f8fafb;
    }

    .product-image {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid #ecf0f1;
    }

    .product-details h5 {
        margin: 0 0 8px 0;
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
    }

    .product-details .product-meta {
        font-size: 13px;
        color: #7f8c8d;
        margin-bottom: 6px;
    }

    .product-details .product-price {
        font-size: 14px;
        font-weight: 600;
        color: #27ae60;
    }

    .product-quantity {
        text-align: center;
        font-size: 14px;
        font-weight: 600;
        color: #2c3e50;
    }

    .product-total {
        text-align: right;
        font-size: 16px;
        font-weight: 700;
        color: #e74c3c;
    }

    .order-total {
        margin-top: 20px;
        padding: 20px;
        background: linear-gradient(135deg, #3498db, #2980b9);
        border-radius: 12px;
        color: white;
        text-align: right;
    }

    .order-total h4 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .empty-state i {
        font-size: 4rem;
        color: #bdc3c7;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        color: #2c3e50;
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #7f8c8d;
        margin-bottom: 30px;
    }

    .empty-state .btn {
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: white;
        padding: 12px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .empty-state .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(52, 152, 219, 0.3);
    }

    .login-required {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .login-required i {
        font-size: 4rem;
        color: #e74c3c;
        margin-bottom: 20px;
    }

    .login-required h3 {
        color: #2c3e50;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }

    .login-required p {
        color: #7f8c8d;
        margin-bottom: 30px;
    }

    .login-required .btn {
        background: linear-gradient(45deg, #e74c3c, #c0392b);
        color: white;
        padding: 12px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .login-required .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
    }

    @media (max-width: 768px) {
        .order-card {
            margin-left: 50px;
            padding: 20px;
        }

        .order-card::before {
            left: -35px;
        }

        .orders-timeline::before {
            left: 20px;
        }

        .order-header {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .order-status {
            align-items: center;
        }

        .product-item {
            grid-template-columns: 60px 1fr;
            gap: 10px;
        }

        .product-image {
            width: 60px;
            height: 60px;
        }

        .product-quantity,
        .product-total {
            grid-column: 2;
            text-align: left;
            margin-top: 8px;
        }

        .customer-details {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="order-history-modern">
    <div class="history-container">
        <!-- Header -->
        <div class="history-header">
            <h1>Lịch Sử Đơn Hàng</h1>
            <div class="breadcrumb">
                <a href="index.php">Trang chủ</a> /
                <span>Lịch sử đơn hàng</span>
            </div>
        </div>

        <?php if (!isset($_COOKIE['tendangnhap'])): ?>
            <!-- Login Required State -->
            <div class="login-required">
                <i class="fa fa-lock"></i>
                <h3>Cần Đăng Nhập</h3>
                <p>Vui lòng đăng nhập để xem lịch sử đơn hàng của bạn</p>
                <a href="login.php" class="btn">
                    <i class="fa fa-sign-in"></i>
                    Đăng Nhập
                </a>
            </div>
            <?php else:
            // Get user information
            $tendangnhap = $_COOKIE['tendangnhap'];
            $userSql = "SELECT id_user FROM user WHERE tendangnhap = ?";
            $userResult = executeSingleResult($userSql, [$tendangnhap]);

            if (!$userResult) {
                echo '<div class="login-required"><h3>Lỗi xác thực</h3><p>Vui lòng đăng nhập lại</p></div>';
            } else {
                $userId = $userResult['id_user'];

                // Get filter parameters
                $statusFilter = isset($_GET['status']) ? $_GET['status'] : '';
                $dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
                $dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';

                // Build query with filters
                $whereClause = "WHERE o.id IN (SELECT DISTINCT order_id FROM order_details WHERE id_user = ?)";
                $params = [$userId];

                if ($statusFilter) {
                    $whereClause .= " AND od.status = ?";
                    $params[] = $statusFilter;
                }

                if ($dateFrom) {
                    $whereClause .= " AND DATE(o.order_date) >= ?";
                    $params[] = $dateFrom;
                }

                if ($dateTo) {
                    $whereClause .= " AND DATE(o.order_date) <= ?";
                    $params[] = $dateTo;
                }

                // Get all orders with details
                $sql = "SELECT 
                    o.id as order_id,
                    o.fullname,
                    o.phone_number,
                    o.email,
                    o.address,
                    o.note,
                    o.order_date,
                    o.payment_method,
                    o.total_amount,
                    o.payment_status,
                    o.payment_info_id,
                    od.id as detail_id,
                    od.product_id,
                    od.num,
                    od.size,
                    od.price,
                    od.status,
                    p.title,
                    p.thumbnail,
                    pi.bank_name,
                    pi.account_number,
                    pi.account_holder,
                    pi.bank_branch
                FROM orders o
                LEFT JOIN order_details od ON o.id = od.order_id
                LEFT JOIN product p ON od.product_id = p.id
                LEFT JOIN payment_info pi ON o.payment_info_id = pi.id
                $whereClause
                ORDER BY o.order_date DESC, o.id DESC";

                $orderResults = executeResult($sql, $params);

                // Group results by order_id
                $orders = [];
                foreach ($orderResults as $row) {
                    $orderId = $row['order_id'];
                    if (!isset($orders[$orderId])) {
                        $orders[$orderId] = [
                            'order_info' => [
                                'id' => $row['order_id'],
                                'fullname' => $row['fullname'],
                                'phone_number' => $row['phone_number'],
                                'email' => $row['email'],
                                'address' => $row['address'],
                                'note' => $row['note'],
                                'order_date' => $row['order_date'],
                                'payment_method' => $row['payment_method'],
                                'total_amount' => $row['total_amount'],
                                'payment_status' => $row['payment_status'],
                                'payment_info_id' => $row['payment_info_id'],
                                'bank_name' => $row['bank_name'],
                                'account_number' => $row['account_number'],
                                'account_holder' => $row['account_holder'],
                                'bank_branch' => $row['bank_branch']
                            ],
                            'products' => []
                        ];
                    }

                    if ($row['product_id']) {
                        $orders[$orderId]['products'][] = [
                            'detail_id' => $row['detail_id'],
                            'product_id' => $row['product_id'],
                            'title' => $row['title'],
                            'thumbnail' => $row['thumbnail'],
                            'num' => $row['num'],
                            'size' => $row['size'],
                            'price' => $row['price'],
                            'status' => $row['status']
                        ];
                    }
                }

                // Get all available statuses for filter
                $statusSql = "SELECT DISTINCT status FROM order_details WHERE id_user = ? ORDER BY status";
                $statuses = executeResult($statusSql, [$userId]);
            ?>

                <!-- Filter Section -->
                <div class="filter-section">
                    <form method="GET" id="filterForm">
                        <div class="filter-row">
                            <div class="filter-group">
                                <label for="status">Trạng thái đơn hàng</label>
                                <select name="status" id="status" class="filter-control">
                                    <option value="">Tất cả trạng thái</option>
                                    <?php foreach ($statuses as $status): ?>
                                        <option value="<?= $status['status'] ?>" <?= $statusFilter == $status['status'] ? 'selected' : '' ?>>
                                            <?= $status['status'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label for="date_from">Từ ngày</label>
                                <input type="date" name="date_from" id="date_from" class="filter-control" value="<?= $dateFrom ?>">
                            </div>

                            <div class="filter-group">
                                <label for="date_to">Đến ngày</label>
                                <input type="date" name="date_to" id="date_to" class="filter-control" value="<?= $dateTo ?>">
                            </div>

                            <div class="filter-group">
                                <button type="submit" style="background: linear-gradient(45deg, #3498db, #2980b9); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                                    <i class="fa fa-search"></i> Lọc
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <?php if (empty($orders)): ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <i class="fa fa-shopping-bag"></i>
                        <h3>Chưa có đơn hàng nào</h3>
                        <p>Bạn chưa có đơn hàng nào. Hãy khám phá các sản phẩm thời trang tuyệt vời của chúng tôi!</p>
                        <a href="shop.php" class="btn">
                            <i class="fa fa-shopping-cart"></i>
                            Mua Sắm Ngay
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Orders Timeline -->
                    <div class="orders-timeline">
                        <?php foreach ($orders as $order):
                            $orderInfo = $order['order_info'];
                            $products = $order['products'];

                            // Calculate total if not available
                            $calculatedTotal = 0;
                            foreach ($products as $product) {
                                $calculatedTotal += $product['price'] * $product['num'];
                            }

                            $displayTotal = $orderInfo['total_amount'] > 0 ? $orderInfo['total_amount'] : $calculatedTotal;

                            // Determine status class
                            $statusClass = 'status-pending';
                            if (!empty($products)) {
                                $firstProductStatus = strtolower($products[0]['status']);
                                if (strpos($firstProductStatus, 'hoàn thành') !== false || strpos($firstProductStatus, 'đã giao') !== false || strpos($firstProductStatus, 'chuẩn bị') !== false) {
                                    $statusClass = 'status-processing';
                                } elseif (strpos($firstProductStatus, 'hủy') !== false) {
                                    $statusClass = 'status-cancelled';
                                } elseif (strpos($firstProductStatus, 'cod') !== false) {
                                    $statusClass = 'status-cod';
                                }
                            }

                            // Payment method class
                            $paymentClass = 'payment-vnpay';
                            if ($orderInfo['payment_method'] == 'cod') {
                                $paymentClass = 'payment-cod';
                            } elseif ($orderInfo['payment_method'] == 'bank') {
                                $paymentClass = 'payment-bank';
                            }
                        ?>
                            <div class="order-card">
                                <!-- Order Header -->
                                <div class="order-header">
                                    <div class="order-info">
                                        <h3>Đơn hàng #<?= $orderInfo['id'] ?></h3>
                                        <div class="order-meta">
                                            <span><i class="fa fa-calendar"></i> <?= date('d/m/Y H:i', strtotime($orderInfo['order_date'])) ?></span>
                                            <span><i class="fa fa-tag"></i> <?= count($products) ?> sản phẩm</span>
                                            <span><i class="fa fa-money"></i> <?= number_format($displayTotal, 0, ',', '.') ?> VNĐ</span>
                                        </div>
                                    </div>

                                    <div class="order-status">
                                        <?php if (!empty($products)): ?>
                                            <div class="status-badge <?= $statusClass ?>">
                                                <?= $products[0]['status'] ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="payment-method <?= $paymentClass ?>">
                                            <?php
                                            switch ($orderInfo['payment_method']) {
                                                case 'vnpay':
                                                    echo 'VNPay';
                                                    break;
                                                case 'cod':
                                                    echo 'COD';
                                                    break;
                                                case 'bank':
                                                    echo 'Chuyển khoản';
                                                    break;
                                                default:
                                                    echo 'VNPay';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Customer Information -->
                                <div class="order-customer">
                                    <div class="customer-title">
                                        <i class="fa fa-user"></i>
                                        Thông tin giao hàng
                                    </div>
                                    <div class="customer-details">
                                        <div><strong>Người nhận:</strong> <?= $orderInfo['fullname'] ?></div>
                                        <div><strong>Số điện thoại:</strong> <?= $orderInfo['phone_number'] ?></div>
                                        <div><strong>Email:</strong> <?= $orderInfo['email'] ?></div>
                                        <div style="grid-column: 1/-1;"><strong>Địa chỉ:</strong> <?= $orderInfo['address'] ?></div>
                                        <?php if ($orderInfo['note']): ?>
                                            <div style="grid-column: 1/-1;"><strong>Ghi chú:</strong> <?= $orderInfo['note'] ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Payment Information for Bank Transfer Orders -->
                                <?php if ($orderInfo['payment_method'] == 'bank' && $orderInfo['account_number']): ?>
                                    <div class="order-payment">
                                        <div class="payment-title">
                                            <i class="fa fa-credit-card"></i>
                                            Thông tin chuyển khoản
                                        </div>
                                        <div class="payment-details">
                                            <div><strong>Ngân hàng:</strong> <?= htmlspecialchars($orderInfo['bank_name']) ?></div>
                                            <div><strong>Số tài khoản:</strong> <span class="font-monospace"><?= htmlspecialchars($orderInfo['account_number']) ?></span></div>
                                            <div><strong>Chủ tài khoản:</strong> <?= htmlspecialchars($orderInfo['account_holder']) ?></div>
                                            <?php if ($orderInfo['bank_branch']): ?>
                                                <div><strong>Chi nhánh:</strong> <?= htmlspecialchars($orderInfo['bank_branch']) ?></div>
                                            <?php endif; ?>
                                            <div><strong>Số tiền:</strong> <span class="text-success font-weight-bold"><?= number_format($displayTotal, 0, ',', '.') ?> VNĐ</span></div>
                                            <div><strong>Nội dung:</strong> <span class="font-monospace">Thanh toan don hang #<?= $orderInfo['id'] ?></span></div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Products List -->
                                <div class="products-list">
                                    <div class="products-title">
                                        <i class="fa fa-list"></i>
                                        Sản phẩm đã đặt
                                    </div>

                                    <?php foreach ($products as $product): ?>
                                        <div class="product-item">
                                            <img src="admin/product/<?= $product['thumbnail'] ?>" alt="<?= $product['title'] ?>" class="product-image">

                                            <div class="product-details">
                                                <h5><?= $product['title'] ?></h5>
                                                <div class="product-meta">Size: <?= $product['size'] ?> | Số lượng: <?= $product['num'] ?></div>
                                                <div class="product-price"><?= number_format($product['price'], 0, ',', '.') ?> VNĐ / sản phẩm</div>
                                            </div>

                                            <div class="product-quantity">
                                                x<?= $product['num'] ?>
                                            </div>

                                            <div class="product-total">
                                                <?= number_format($product['price'] * $product['num'], 0, ',', '.') ?> VNĐ
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <!-- Order Total -->
                                    <div class="order-total">
                                        <h4>Tổng cộng: <?= number_format($displayTotal, 0, ',', '.') ?> VNĐ</h4>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php } ?>
        <?php endif; ?>
    </div>
</div>

<script>
    // Auto-submit form when filter changes
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const filterControls = filterForm.querySelectorAll('.filter-control');

        filterControls.forEach(control => {
            if (control.type !== 'submit') {
                control.addEventListener('change', function() {
                    // Add a small delay to allow for multiple quick changes
                    setTimeout(() => {
                        filterForm.submit();
                    }, 100);
                });
            }
        });
    });

    // Smooth scroll animation for timeline
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Apply animation to order cards
    document.querySelectorAll('.order-card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
        observer.observe(card);
    });
</script>

<?php require_once('Layout/footer.php'); ?>