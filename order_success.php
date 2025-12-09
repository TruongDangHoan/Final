<?php
require_once('database/config.php');
require_once('database/dbhelper.php');

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$paymentMethod = isset($_GET['payment_method']) ? $_GET['payment_method'] : '';

if (!$orderId) {
    header('Location: index.php');
    exit;
}

// Get order details
$orderSql = "SELECT o.*, pi.bank_name, pi.account_number, pi.account_holder, pi.bank_branch 
             FROM orders o 
             LEFT JOIN payment_info pi ON o.payment_info_id = pi.id 
             WHERE o.id = ?";
$order = executeSingleResult($orderSql, [$orderId]);

// If no payment_info linked, get the active payment info for bank transfers
if ($order && $order['payment_method'] == 'bank' && !$order['account_number']) {
    $paymentInfoSql = "SELECT * FROM payment_info WHERE is_active = 1 ORDER BY id DESC LIMIT 1";
    $paymentInfo = executeSingleResult($paymentInfoSql);
    if ($paymentInfo) {
        $order['bank_name'] = $paymentInfo['bank_name'];
        $order['account_number'] = $paymentInfo['account_number'];
        $order['account_holder'] = $paymentInfo['account_holder'];
        $order['bank_branch'] = $paymentInfo['bank_branch'];
    }
}

if (!$order) {
    header('Location: index.php');
    exit;
}

// Get order items
$itemsSql = "SELECT od.*, p.title, p.thumbnail 
             FROM order_details od 
             LEFT JOIN product p ON od.product_id = p.id 
             WHERE od.order_id = ?";
$orderItems = executeResult($itemsSql, [$orderId]);

include("Layout/header.php");
?>

<style>
    .order-success-page {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 100vh;
        padding: 80px 0;
    }

    .success-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .success-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #28a745, #20c997);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        color: white;
        font-size: 40px;
    }

    .success-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
    }

    .success-subtitle {
        font-size: 1.2rem;
        color: #7f8c8d;
        margin-bottom: 30px;
    }

    .order-card {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #ecf0f1;
    }

    .info-item {
        text-align: center;
    }

    .info-label {
        font-size: 14px;
        color: #7f8c8d;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
    }

    .order-items {
        margin-bottom: 30px;
    }

    .items-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .items-title i {
        margin-right: 10px;
        color: #3498db;
    }

    .item {
        display: grid;
        grid-template-columns: 80px 1fr auto;
        gap: 20px;
        align-items: center;
        padding: 15px;
        border: 1px solid #ecf0f1;
        border-radius: 10px;
        margin-bottom: 15px;
    }

    .item-image {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        object-fit: cover;
    }

    .item-details h5 {
        margin: 0 0 8px 0;
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
    }

    .item-meta {
        font-size: 14px;
        color: #7f8c8d;
    }

    .item-total {
        text-align: right;
        font-size: 16px;
        font-weight: 600;
        color: #e74c3c;
    }

    .order-total {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        padding: 25px;
        border-radius: 15px;
        text-align: right;
    }

    .order-total h3 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .payment-info {
        background: linear-gradient(135deg, #e8f5e8 0%, #f0f8f0 100%);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid #d4edda;
    }

    .payment-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #155724;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .payment-title i {
        margin-right: 10px;
        color: #28a745;
    }

    .payment-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .payment-detail {
        display: flex;
        flex-direction: column;
    }

    .payment-label {
        font-size: 14px;
        color: #155724;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .payment-value {
        font-size: 16px;
        color: #2c3e50;
        font-weight: 500;
    }

    .payment-value.bank-account {
        font-family: 'Courier New', monospace;
        background: white;
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #ddd;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-action {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px 30px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 16px;
    }

    .btn-primary-action {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        border: none;
    }

    .btn-primary-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(52, 152, 219, 0.3);
        color: white;
    }

    .btn-secondary-action {
        background: transparent;
        color: #7f8c8d;
        border: 2px solid #ddd;
    }

    .btn-secondary-action:hover {
        background: #7f8c8d;
        color: white;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .success-title {
            font-size: 2rem;
        }

        .order-card {
            padding: 25px;
        }

        .order-info {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .item {
            grid-template-columns: 60px 1fr;
            gap: 15px;
        }

        .item-image {
            width: 60px;
            height: 60px;
        }

        .item-total {
            grid-column: 2;
            text-align: left;
            margin-top: 10px;
        }

        .action-buttons {
            flex-direction: column;
            align-items: center;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
            max-width: 300px;
        }
    }
</style>

<div class="order-success-page">
    <div class="success-container">
        <!-- Success Header -->
        <div class="success-header">
            <div class="success-icon">
                <i class="fa fa-check"></i>
            </div>
            <h1 class="success-title">Đặt Hàng Thành Công!</h1>
            <p class="success-subtitle">Cảm ơn bạn đã mua sắm tại LuxeAura</p>
        </div>

        <!-- Order Details Card -->
        <div class="order-card">
            <!-- Order Information -->
            <div class="order-info">
                <div class="info-item">
                    <div class="info-label">Mã đơn hàng</div>
                    <div class="info-value">#<?= $order['id'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Ngày đặt</div>
                    <div class="info-value"><?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Phương thức</div>
                    <div class="info-value">
                        <?php
                        switch ($order['payment_method']) {
                            case 'vnpay':
                                echo 'VNPay';
                                break;
                            case 'cod':
                                echo 'Thanh toán khi nhận hàng';
                                break;
                            case 'bank':
                                echo 'Chuyển khoản ngân hàng';
                                break;
                            default:
                                echo 'VNPay';
                        }
                        ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tổng tiền</div>
                    <div class="info-value"><?= number_format($order['total_amount'], 0, ',', '.') ?> VNĐ</div>
                </div>
            </div>

            <!-- Payment Information for Bank Transfer -->
            <?php if ($order['payment_method'] == 'bank' && $order['account_number']): ?>
                <div class="payment-info">
                    <div class="payment-title">
                        <i class="fa fa-credit-card"></i>
                        Thông tin chuyển khoản
                    </div>
                    <div class="payment-details">
                        <div class="payment-detail">
                            <div class="payment-label">Ngân hàng</div>
                            <div class="payment-value"><?= htmlspecialchars($order['bank_name']) ?></div>
                        </div>
                        <div class="payment-detail">
                            <div class="payment-label">Số tài khoản</div>
                            <div class="payment-value bank-account"><?= htmlspecialchars($order['account_number']) ?></div>
                        </div>
                        <div class="payment-detail">
                            <div class="payment-label">Chủ tài khoản</div>
                            <div class="payment-value"><?= htmlspecialchars($order['account_holder']) ?></div>
                        </div>
                        <?php if ($order['bank_branch']): ?>
                            <div class="payment-detail">
                                <div class="payment-label">Chi nhánh</div>
                                <div class="payment-value"><?= htmlspecialchars($order['bank_branch']) ?></div>
                            </div>
                        <?php endif; ?>
                        <div class="payment-detail">
                            <div class="payment-label">Số tiền</div>
                            <div class="payment-value bank-account"><?= number_format($order['total_amount'], 0, ',', '.') ?> VNĐ</div>
                        </div>
                        <div class="payment-detail">
                            <div class="payment-label">Nội dung</div>
                            <div class="payment-value bank-account">Thanh toan don hang #<?= $order['id'] ?></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Order Items -->
            <div class="order-items">
                <h3 class="items-title">
                    <i class="fa fa-list"></i>
                    Sản phẩm đã đặt
                </h3>
                <?php foreach ($orderItems as $item): ?>
                    <div class="item">
                        <img src="admin/product/<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>" class="item-image">
                        <div class="item-details">
                            <h5><?= $item['title'] ?></h5>
                            <div class="item-meta">
                                Size: <?= $item['size'] ?> | Số lượng: <?= $item['num'] ?>
                            </div>
                        </div>
                        <div class="item-total">
                            <?= number_format($item['price'] * $item['num'], 0, ',', '.') ?> VNĐ
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Total -->
            <div class="order-total">
                <h3>Tổng cộng: <?= number_format($order['total_amount'], 0, ',', '.') ?> VNĐ</h3>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="history_product.php" class="btn-action btn-primary-action">
                <i class="fa fa-list"></i>
                Xem lịch sử đơn hàng
            </a>
            <a href="shop.php" class="btn-action btn-secondary-action">
                <i class="fa fa-shopping-bag"></i>
                Tiếp tục mua sắm
            </a>
        </div>
    </div>
</div>

<?php include("Layout/footer.php"); ?>