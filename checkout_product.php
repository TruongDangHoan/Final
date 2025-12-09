<?php
require_once('database/config.php');
require_once('database/dbhelper.php');
require_once('utils/utility.php');
require_once('api/checkout-form.php');
$currentUserId = null;
$cartItems = [];
$grandTotal = 0;

if (isset($_COOKIE['tendangnhap'])) {
    $tendangnhap = $_COOKIE['tendangnhap'];
    $userSql = "SELECT id_user FROM user WHERE tendangnhap = ?";
    $userResult = executeSingleResult($userSql, [$tendangnhap]);

    if ($userResult) {
        $currentUserId = $userResult['id_user'];

        $sql = "SELECT c.*, p.title, p.price, p.thumbnail FROM cart c JOIN product p ON c.product_id = p.id WHERE c.user_id = ? ORDER BY c.added_at DESC";
        $cartItems = executeResult($sql, [$currentUserId]);

        foreach ($cartItems as $item) {
            $grandTotal += $item['quantity'] * $item['price'];
        }
    }
}
?>
<?php include("Layout/header.php"); ?>

<!-- Custom CSS for Enhanced Checkout -->
<style>
    /* Enhanced Checkout Styles */
    .checkout-modern {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 80px 0;
    }

    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .checkout-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .checkout-header h1 {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .checkout-header .breadcrumb {
        display: inline-flex;
        align-items: center;
        color: #7f8c8d;
        font-size: 14px;
    }

    .checkout-header .breadcrumb a {
        color: #3498db;
        text-decoration: none;
        margin-right: 8px;
    }

    .checkout-main {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 40px;
        align-items: start;
    }

    .checkout-form {
        background: white;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .form-section {
        margin-bottom: 40px;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ecf0f1;
        display: flex;
        align-items: center;
    }

    .section-title i {
        margin-right: 10px;
        color: #3498db;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: #34495e;
        font-size: 14px;
    }

    .form-group label .required {
        color: #e74c3c;
        margin-left: 3px;
    }

    .form-control-modern {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e1e8ed;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #fff;
    }

    .form-control-modern:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }

    .form-control-modern.error {
        border-color: #e74c3c;
        background: #fdf2f2;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .payment-methods {
        background: white;
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .payment-option {
        display: flex;
        align-items: center;
        padding: 16px;
        border: 2px solid #e1e8ed;
        border-radius: 8px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .payment-option:hover {
        border-color: #3498db;
        background: #f8fafb;
    }

    .payment-option.selected {
        border-color: #3498db;
        background: #ebf3fd;
    }

    .payment-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .payment-icon {
        width: 40px;
        height: 40px;
        margin-right: 15px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: white;
    }

    .payment-icon.vnpay {
        background: linear-gradient(45deg, #1e3c72, #2a5298);
    }

    .payment-icon.cod {
        background: linear-gradient(45deg, #27ae60, #2ecc71);
    }

    .payment-icon.bank {
        background: linear-gradient(45deg, #8e44ad, #9b59b6);
    }

    .payment-details h4 {
        margin: 0 0 4px 0;
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
    }

    .payment-details p {
        margin: 0;
        font-size: 13px;
        color: #7f8c8d;
    }

    .order-summary {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 20px;
    }

    .summary-header {
        text-align: center;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 2px solid #ecf0f1;
    }

    .summary-header h3 {
        color: #2c3e50;
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
    }

    .cart-items {
        max-height: 300px;
        overflow-y: auto;
        margin-bottom: 20px;
    }

    .cart-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #ecf0f1;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .item-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        margin-right: 15px;
    }

    .item-details {
        flex: 1;
    }

    .item-details h5 {
        margin: 0 0 4px 0;
        font-size: 14px;
        font-weight: 600;
        color: #2c3e50;
    }

    .item-details .item-meta {
        font-size: 12px;
        color: #7f8c8d;
        margin-bottom: 4px;
    }

    .item-details .item-price {
        font-size: 14px;
        font-weight: 600;
        color: #27ae60;
    }

    .summary-totals {
        padding: 20px 0;
        border-top: 2px solid #ecf0f1;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        font-size: 14px;
    }

    .summary-row.total {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
        padding-top: 12px;
        border-top: 1px solid #ecf0f1;
    }

    .checkout-btn {
        width: 100%;
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .checkout-btn:hover {
        background: linear-gradient(45deg, #2980b9, #3498db);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(52, 152, 219, 0.3);
    }

    .checkout-btn:disabled {
        background: #bdc3c7;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .security-badges {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #ecf0f1;
    }

    .security-badge {
        display: flex;
        align-items: center;
        font-size: 12px;
        color: #7f8c8d;
    }

    .security-badge i {
        margin-right: 5px;
        color: #27ae60;
    }

    .error-message {
        color: #e74c3c;
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }

    .form-group.error .error-message {
        display: block;
    }

    .additional-info {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-top: 20px;
    }

    .additional-info textarea {
        width: 100%;
        min-height: 80px;
        padding: 12px;
        border: 1px solid #e1e8ed;
        border-radius: 6px;
        resize: vertical;
        font-family: inherit;
    }

    @media (max-width: 768px) {
        .checkout-main {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .checkout-form,
        .order-summary {
            padding: 20px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="checkout-modern">
    <div class="checkout-container">
        <!-- Header -->
        <div class="checkout-header">
            <h1>Thanh Toán Đơn Hàng</h1>
            <div class="breadcrumb">
                <a href="index.php">Trang chủ</a> /
                <a href="shopping-cart.php">Giỏ hàng</a> /
                <span>Thanh toán</span>
            </div>
        </div>

        <!-- Main Content -->
        <div class="checkout-main">
            <!-- Checkout Form -->
            <div class="checkout-form">
                <form id="checkoutForm" action="" method="POST">
                    <!-- Customer Information -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fa fa-user"></i>
                            Thông Tin Liên Hệ
                        </h3>

                        <div class="form-group">
                            <label for="fullname">Họ và tên <span class="required">*</span></label>
                            <input type="text" id="fullname" name="fullname" class="form-control-modern" required>
                            <div class="error-message">Vui lòng nhập họ và tên</div>
    </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email <span class="required">*</span></label>
                                <input type="email" id="email" name="email" class="form-control-modern" required>
                                <div class="error-message">Vui lòng nhập email hợp lệ</div>
                                            </div>
                            <div class="form-group">
                                <label for="phone_number">Số điện thoại <span class="required">*</span></label>
                                <input type="tel" id="phone_number" name="phone_number" class="form-control-modern" required>
                                <div class="error-message">Vui lòng nhập số điện thoại</div>
                                                </div>
                                            </div>

                        <div class="form-group">
                            <label for="address">Địa chỉ giao hàng <span class="required">*</span></label>
                            <input type="text" id="address" name="address" class="form-control-modern" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố" required>
                            <div class="error-message">Vui lòng nhập địa chỉ giao hàng</div>
                                                </div>
                                            </div>

                    <!-- Payment Methods -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fa fa-credit-card"></i>
                            Phương Thức Thanh Toán
                        </h3>

                        <div class="payment-methods">
                            <div class="payment-option selected" onclick="selectPayment('vnpay')">
                                <input type="radio" name="payment_method" value="vnpay" checked>
                                <div class="payment-icon vnpay">
                                    <i class="fa fa-credit-card"></i>
                                </div>
                                <div class="payment-details">
                                    <h4>VNPay</h4>
                                    <p>Thanh toán qua VNPay (Thẻ ATM, Visa, MasterCard)</p>
                                </div>
                            </div>

                            <div class="payment-option" onclick="selectPayment('cod')">
                                <input type="radio" name="payment_method" value="cod">
                                <div class="payment-icon cod">
                                    <i class="fa fa-money"></i>
                                            </div>
                                <div class="payment-details">
                                    <h4>Thanh toán khi nhận hàng (COD)</h4>
                                    <p>Thanh toán bằng tiền mặt khi nhận hàng</p>
                                </div>
                            </div>

                            <div class="payment-option" onclick="selectPayment('bank')">
                                <input type="radio" name="payment_method" value="bank">
                                <div class="payment-icon bank">
                                    <i class="fa fa-bank"></i>
                                </div>
                                <div class="payment-details">
                                    <h4>Chuyển khoản ngân hàng</h4>
                                    <p>Chuyển khoản trực tiếp qua ngân hàng</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fa fa-edit"></i>
                            Ghi Chú Đơn Hàng
                        </h3>

                        <div class="additional-info">
                            <textarea name="note" id="note" placeholder="Ghi chú thêm cho đơn hàng (tùy chọn)"></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="order-summary">
                <div class="summary-header">
                    <h3>Tóm Tắt Đơn Hàng</h3>
                </div>

                <div class="cart-items">
                                <?php if (!empty($cartItems)) {
                                    foreach ($cartItems as $item) { ?>
                            <div class="cart-item">
                                <img src="admin/product/<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>" class="item-image">
                                <div class="item-details">
                                    <h5><?= $item['title'] ?></h5>
                                    <div class="item-meta">Size: <?= $item['size'] ?> | Số lượng: <?= $item['quantity'] ?></div>
                                    <div class="item-price"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> VNĐ</div>
                                </div>
                            </div>
                        <?php }
                    } else { ?>
                        <div style="text-align: center; padding: 20px; color: #7f8c8d;">
                            Giỏ hàng trống
                        </div>
                    <?php } ?>
                </div>

                <div class="summary-totals">
                    <div class="summary-row">
                        <span>Tạm tính:</span>
                        <span><?= number_format($grandTotal, 0, ',', '.') ?> VNĐ</span>
                    </div>
                    <div class="summary-row">
                        <span>Phí vận chuyển:</span>
                        <span style="color: #27ae60;">Miễn phí</span>
                    </div>
                    <div class="summary-row">
                        <span>Thuế VAT (0%):</span>
                        <span>0 VNĐ</span>
                    </div>
                    <div class="summary-row total">
                        <span>Tổng cộng:</span>
                        <span><?= number_format($grandTotal, 0, ',', '.') ?> VNĐ</span>
                    </div>
                </div>

                <button type="submit" form="checkoutForm" class="checkout-btn" <?= empty($cartItems) ? 'disabled' : '' ?>>
                    <i class="fa fa-lock"></i>
                    Đặt Hàng Ngay
                </button>

                <div class="security-badges">
                    <div class="security-badge">
                        <i class="fa fa-shield"></i>
                        Bảo mật SSL
                    </div>
                    <div class="security-badge">
                        <i class="fa fa-check-circle"></i>
                        Thanh toán an toàn
                    </div>
                    <div class="security-badge">
                        <i class="fa fa-truck"></i>
                        Giao hàng nhanh
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Payment method selection
    function selectPayment(method) {
        // Remove selected class from all options
        document.querySelectorAll('.payment-option').forEach(option => {
            option.classList.remove('selected');
        });

        // Add selected class to clicked option
        event.currentTarget.classList.add('selected');

        // Check the radio button
        document.querySelector(`input[value="${method}"]`).checked = true;
    }

    // Form validation
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        let isValid = true;

        // Reset previous errors
        document.querySelectorAll('.form-group').forEach(group => {
            group.classList.remove('error');
        });

        // Validate required fields
        const requiredFields = ['fullname', 'email', 'phone_number', 'address'];

        requiredFields.forEach(fieldName => {
            const field = document.getElementById(fieldName);
            const group = field.closest('.form-group');

            if (!field.value.trim()) {
                group.classList.add('error');
                isValid = false;
            }
        });

        // Validate email format
        const email = document.getElementById('email');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email.value && !emailRegex.test(email.value)) {
            email.closest('.form-group').classList.add('error');
            isValid = false;
        }

        // Validate phone number
        const phone = document.getElementById('phone_number');
        const phoneRegex = /^[0-9]{10,11}$/;
        if (phone.value && !phoneRegex.test(phone.value.replace(/\s/g, ''))) {
            phone.closest('.form-group').classList.add('error');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            const firstError = document.querySelector('.form-group.error');
            if (firstError) {
                firstError.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        }
    });

    // Real-time validation
    document.querySelectorAll('.form-control-modern').forEach(input => {
        input.addEventListener('blur', function() {
            const group = this.closest('.form-group');

            if (this.hasAttribute('required') && !this.value.trim()) {
                group.classList.add('error');
            } else {
                group.classList.remove('error');
            }

            // Special validation for email
            if (this.type === 'email' && this.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(this.value)) {
                    group.classList.add('error');
                } else {
                    group.classList.remove('error');
                }
            }

            // Special validation for phone
            if (this.type === 'tel' && this.value) {
                const phoneRegex = /^[0-9]{10,11}$/;
                if (!phoneRegex.test(this.value.replace(/\s/g, ''))) {
                    group.classList.add('error');
                } else {
                    group.classList.remove('error');
                }
            }
        });

        input.addEventListener('input', function() {
            if (this.closest('.form-group').classList.contains('error')) {
                this.closest('.form-group').classList.remove('error');
            }
        });
    });
</script>

<?php require_once('Layout/footer.php'); ?>