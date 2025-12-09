<?php
require_once('database/config.php');
require_once('database/dbhelper.php');
require_once('utils/utility.php');

$currentUserId = null;
$cartItems = [];
$grandTotal = 0;

if (isset($_COOKIE['tendangnhap'])) {
    $tendangnhap = $_COOKIE['tendangnhap'];
    $userSql = "SELECT id_user FROM user WHERE tendangnhap = ?";
    $userResult = executeSingleResult($userSql, [$tendangnhap]);

    if ($userResult) {
        $currentUserId = $userResult['id_user'];

        // Get cart items with full product details
        $sql = "SELECT c.*, p.id as product_id, p.title, p.price, p.thumbnail, p.content, 
                p.number as stock, p.id_category, p.id_sanpham,
                COALESCE(cat.name, 'Fashion') as category_name, 
                COALESCE(col.name, 'Mặc định') as collection_name
                FROM cart c 
                INNER JOIN product p ON c.product_id = p.id 
                LEFT JOIN category cat ON p.id_category = cat.id
                LEFT JOIN collections col ON p.id_sanpham = col.id
                WHERE c.user_id = ? 
                ORDER BY c.added_at DESC";
        $cartItems = executeResult($sql, [$currentUserId]);

        foreach ($cartItems as $item) {
            $grandTotal += $item['quantity'] * $item['price'];
        }
    }
}

// Get related products for suggestions
$relatedProducts = [];
if ($currentUserId && !empty($cartItems)) {
    $categoryIds = array_unique(array_column($cartItems, 'id_category'));
    if (!empty($categoryIds)) {
        $placeholders = str_repeat('?,', count($categoryIds) - 1) . '?';
        $relatedSql = "SELECT p.*, c.name as category_name 
                       FROM product p 
                       LEFT JOIN category c ON p.id_category = c.id 
                       WHERE p.id_category IN ($placeholders) 
                       AND p.id NOT IN (SELECT product_id FROM cart WHERE user_id = ?)
                       ORDER BY RAND() 
                       LIMIT 4";
        $params = array_merge($categoryIds, [$currentUserId]);
        $relatedProducts = executeResult($relatedSql, $params);
    }
}
?>
<?php include("Layout/header.php"); ?>

<!-- Link to dedicated cart CSS -->
<link rel="stylesheet" href="css/cart.css">

<!-- SweetAlert2 for better modals -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Page-specific customizations -->
<style>
    /* Any additional cart-specific styles can be added here if needed */
</style>

<div class="cart-modern">
    <div class="cart-container">
        <!-- Header -->
        <div class="cart-header">
            <h1>Giỏ Hàng</h1>
            <div class="breadcrumb">
                <a href="index.php">Trang chủ</a> /
                <a href="shop.php">Cửa hàng</a> /
                <span>Giỏ hàng</span>
            </div>
        </div>

        <?php if (!$currentUserId): ?>
            <!-- Login Required State -->
            <div class="login-required">
                <i class="fa fa-lock"></i>
                <h3>Cần Đăng Nhập</h3>
                <p>Vui lòng đăng nhập để sử dụng giỏ hàng và thanh toán</p>
                <a href="login.php" class="btn">
                    <i class="fa fa-sign-in"></i>
                    Đăng Nhập Ngay
                </a>
            </div>
        <?php elseif (empty($cartItems)): ?>
            <!-- Empty Cart State -->
            <div class="empty-state">
                <i class="fa fa-shopping-cart"></i>
                <h3>Giỏ Hàng Trống</h3>
                <p>Bạn chưa có sản phẩm nào trong giỏ hàng. Hãy khám phá bộ sưu tập thời trang tuyệt vời của chúng tôi!</p>
                <a href="shop.php" class="btn">
                    <i class="fa fa-shopping-bag"></i>
                    Tiếp Tục Mua Sắm
                </a>
            </div>
        <?php else: ?>
            <!-- Cart Main Content -->
            <div class="cart-main">
                <!-- Cart Items Section -->
                <div class="cart-items-section">
                    <div class="cart-items-header">
                        <h3>Sản Phẩm Trong Giỏ</h3>
                        <div class="items-count"><?= count($cartItems) ?> sản phẩm</div>
                    </div>

                    <div class="cart-items-list">
                        <?php foreach ($cartItems as $item):
                            $itemTotal = $item['quantity'] * $item['price'];
                            $itemId = 'item_' . $item['product_id'] . '_' . $item['size'];

                            // Fetch stock for current size
                            $stockSql = "SELECT ps.quantity FROM product_sizes ps JOIN sizes s ON ps.size_id = s.id WHERE ps.product_id = {$item['product_id']} AND s.name = '{$item['size']}'";
                            $stock = executeSingleResult($stockSql)['quantity'] ?? 0;

                            // Fetch available sizes
                            $availSql = "SELECT s.name FROM product_sizes ps JOIN sizes s ON ps.size_id = s.id WHERE ps.product_id = {$item['product_id']} AND ps.quantity > 0 ORDER BY s.name";
                            $availableSizes = executeResult($availSql);

                            $stockStatus = $stock > 5 ? 'in-stock' : ($stock > 0 ? 'low' : 'out');
                            $stockText = $stock > 5 ? 'Còn hàng' : ($stock > 0 ? 'Sắp hết (' . $stock . ')' : 'Hết hàng');
                        ?>
                            <div class="cart-item" data-item-id="<?= $itemId ?>">
                                <!-- Product Image -->
                                <div class="item-image">
                                    <img src="admin/product/<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>">
                                    <div class="stock-badge <?= $stockStatus ?>"><?= $stockText ?></div>
                                </div>

                                <!-- Product Details -->
                                <div class="item-details">
                                    <h4 class="item-title"><?= $item['title'] ?></h4>

                                    <div class="item-meta">
                                        <span><i class="fa fa-tag"></i> <?= $item['category_name'] ?? 'Fashion' ?></span>
                                        <span><i class="fa fa-star"></i> <?= $item['collection_name'] ?? 'Mặc định' ?></span>
                                        <span><i class="fa fa-cube"></i> Size: <strong><?= $item['size'] ?></strong></span>
                                    </div>

                                    <div class="item-description">
                                        <?= substr($item['content'] ?? 'Sản phẩm thời trang cao cấp với chất liệu tốt nhất.', 0, 100) ?>...
                                    </div>

                                    <div class="item-actions">
                                        <button class="btn-action btn-wishlist" onclick="moveToWishlist(<?= $item['product_id'] ?>, '<?= $item['size'] ?>')">
                                            <i class="fa fa-heart"></i>
                                            Thêm vào yêu thích
                                        </button>
                                        <button class="btn-action btn-remove" onclick="removeItem(<?= $item['product_id'] ?>, '<?= $item['size'] ?>')">
                                            <i class="fa fa-trash"></i>
                                            Xóa
                                        </button>
                                    </div>
                                </div>

                                <!-- Controls -->
                                <div class="item-controls">
                                    <!-- Size Selector -->
                                    <div class="size-selector">
                                        <span style="font-size: 12px; color: #7f8c8d;">Size:</span>
                                        <?php foreach ($availableSizes as $sz): ?>
                                            <div class="size-option <?= $sz['name'] == $item['size'] ? 'active' : '' ?>"
                                                onclick="changeSize(<?= $item['product_id'] ?>, '<?= $item['size'] ?>', '<?= $sz['name'] ?>')">
                                                <?= $sz['name'] ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Quantity Control -->
                                    <div class="quantity-control">
                                        <button class="qty-btn" onclick="updateQuantity(<?= $item['product_id'] ?>, '<?= $item['size'] ?>', -1)">-</button>
                                        <input type="number" class="qty-input" id="<?= $itemId ?>_num"
                                            value="<?= $item['quantity'] ?>" min="1" max="<?= $stock ?>"
                                            onchange="updateCartItem(<?= $item['product_id'] ?>, '<?= $item['size'] ?>')">
                                        <button class="qty-btn" onclick="updateQuantity(<?= $item['product_id'] ?>, '<?= $item['size'] ?>', 1)">+</button>
                                    </div>

                                    <!-- Pricing -->
                                    <div class="item-pricing">
                                        <div class="item-price"><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</div>
                                        <div class="item-total" id="<?= $itemId ?>_total">
                                            <?= number_format($itemTotal, 0, ',', '.') ?> VNĐ
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <div class="summary-header">
                        <h3>Tóm Tắt Đơn Hàng</h3>
                    </div>

                    <div class="summary-row">
                        <span>Tạm tính:</span>
                        <span id="subtotal"><?= number_format($grandTotal, 0, ',', '.') ?> VNĐ</span>
                    </div>

                    <div class="summary-row">
                        <span>Phí vận chuyển:</span>
                        <span style="color: #27ae60;">Miễn phí</span>
                    </div>

                    <div class="summary-row">
                        <span>Thuế VAT (0%):</span>
                        <span>0 VNĐ</span>
                    </div>

                    <div class="summary-row">
                        <span>Giảm giá:</span>
                        <span id="discount">0 VNĐ</span>
                    </div>

                    <div class="promo-section">
                        <label style="font-weight: 600; color: #2c3e50; font-size: 14px;">Mã giảm giá:</label>
                        <div class="promo-input">
                            <input type="text" placeholder="Nhập mã giảm giá" id="promoCode">
                            <button onclick="applyPromo()">Áp dụng</button>
                        </div>
                    </div>

                    <div class="summary-row total">
                        <span>Tổng cộng:</span>
                        <span id="grandTotal"><?= number_format($grandTotal, 0, ',', '.') ?> VNĐ</span>
                    </div>

                    <button class="checkout-btn" onclick="window.location.href='checkout_product.php'">
                        <i class="fa fa-lock"></i>
                        Tiến Hành Thanh Toán
                    </button>

                    <button class="continue-shopping" onclick="window.location.href='shop.php'">
                        <i class="fa fa-arrow-left"></i>
                        Tiếp Tục Mua Sắm
                    </button>

                    <!-- Security Badges -->
                    <div style="display: flex; justify-content: center; gap: 15px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ecf0f1;">
                        <div style="display: flex; align-items: center; font-size: 12px; color: #7f8c8d;">
                            <i class="fa fa-shield" style="margin-right: 5px; color: #27ae60;"></i>
                            Bảo mật SSL
                        </div>
                        <div style="display: flex; align-items: center; font-size: 12px; color: #7f8c8d;">
                            <i class="fa fa-truck" style="margin-right: 5px; color: #27ae60;"></i>
                            Giao hàng nhanh
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($relatedProducts)): ?>
                <div class="related-products">
                    <h3>Có Thể Bạn Quan Tâm</h3>
                    <div class="related-grid">
                        <?php foreach ($relatedProducts as $product): ?>
                            <div class="related-item">
                                <img src="admin/product/<?= $product['thumbnail'] ?>" alt="<?= $product['title'] ?>">
                                <h5><?= $product['title'] ?></h5>
                                <div class="price"><?= number_format($product['price'], 0, ',', '.') ?> VNĐ</div>
                                <button class="add-to-cart-btn" onclick="addToCart(<?= $product['id'] ?>, 'M', 1)">
                                    <i class="fa fa-cart-plus"></i>
                                    Thêm vào giỏ
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Notification Element -->
<div id="notification" class="notification"></div>

<script>
    // Cart Management Functions
    function updateQuantity(productId, size, change) {
        const itemId = 'item_' + productId + '_' + size;
        const input = document.getElementById(itemId + '_num');

        if (!input) {
            console.error('Quantity input not found for item:', itemId);
            return;
        }

        let currentValue = parseInt(input.value) || 1;
        let newQuantity = currentValue + change;
        let maxQuantity = parseInt(input.max) || 999;

        // Validate bounds
        if (newQuantity < 1) {
            newQuantity = 1;
            showNotification('Số lượng tối thiểu là 1', 'error');
        }
        if (newQuantity > maxQuantity) {
            newQuantity = maxQuantity;
            showNotification(`Số lượng tối đa là ${maxQuantity}`, 'error');
        }

        // Only update if value actually changed
        if (newQuantity !== currentValue) {
            input.value = newQuantity;
            updateCartItem(productId, size);
        }
    }

    function updateCartItem(productId, size) {
        const itemId = 'item_' + productId + '_' + size;
        const quantity = document.getElementById(itemId + '_num').value;
        const cartItem = document.querySelector(`[data-item-id="${itemId}"]`);

        if (quantity < 1) {
            showNotification('Số lượng phải lớn hơn 0', 'error');
            return;
        }

        // Validate quantity is a number
        if (isNaN(quantity) || !Number.isInteger(Number(quantity))) {
            showNotification('Số lượng phải là số nguyên', 'error');
            return;
        }

        cartItem.classList.add('loading');

        $.post('api/cookie.php', {
            'action': 'update',
            'id': productId,
            'num': parseInt(quantity),
            'size': size
        }, function(response) {
            cartItem.classList.remove('loading');

            if (response.success) {
                // Update item total - Fix price parsing for Vietnamese format
                const priceText = cartItem.querySelector('.item-price').textContent;
                const price = parseFloat(priceText.replace(/\./g, '').replace(/[^\d]/g, ''));
                const itemTotal = price * parseInt(quantity);

                // Format total with Vietnamese number format
                const formattedTotal = itemTotal.toLocaleString('vi-VN') + ' VNĐ';
                document.getElementById(itemId + '_total').textContent = formattedTotal;

                // Update grand total
                updateGrandTotal();
                showNotification(response.message || 'Đã cập nhật giỏ hàng');
            } else {
                showNotification(response.message || 'Có lỗi xảy ra', 'error');
                // Revert quantity on error
                location.reload();
            }
        }, 'json').fail(function(xhr, status, error) {
            cartItem.classList.remove('loading');
            console.error('AJAX Error:', xhr.responseText);
            showNotification('Kết nối thất bại, vui lòng thử lại', 'error');
            // Revert quantity on error
            location.reload();
        });
    }

    function removeItem(productId, size) {
        if (!confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng?')) {
            return;
        }

        const itemId = 'item_' + productId + '_' + size;
        const cartItem = document.querySelector(`[data-item-id="${itemId}"]`);

        cartItem.classList.add('loading');

        $.post('api/cookie.php', {
            'action': 'delete',
            'id': productId,
            'size': size
        }, function(response) {
            if (response.success) {
                cartItem.style.transform = 'translateX(-100%)';
                cartItem.style.opacity = '0';
                setTimeout(() => {
                    location.reload();
                }, 300);
            } else {
                cartItem.classList.remove('loading');
                showNotification(response.message, 'error');
            }
        }, 'json').fail(function() {
            cartItem.classList.remove('loading');
            showNotification('Có lỗi xảy ra, vui lòng thử lại', 'error');
        });
    }

    function changeSize(productId, currentSize, newSize) {
        if (currentSize === newSize) return;

        const currentItemId = 'item_' + productId + '_' + currentSize;
        const quantityInput = document.getElementById(currentItemId + '_num');

        if (!quantityInput) {
            console.error('Quantity input not found:', currentItemId + '_num');
            showNotification('Lỗi: Không tìm thấy thông tin sản phẩm', 'error');
            return;
        }

        const quantity = parseInt(quantityInput.value) || 1;

        if (!confirm(`Thay đổi size từ ${currentSize} sang ${newSize}?`)) {
            return;
        }

        showNotification('Đang thay đổi size...', 'info');

        // First remove current item
        $.post('api/cookie.php', {
            'action': 'delete',
            'id': productId,
            'size': currentSize
        }, function(response) {
            if (response.success) {
                // Then add with new size
                $.post('api/cookie.php', {
                    'action': 'add',
                    'id': productId,
                    'num': quantity,
                    'size': newSize
                }, function(response2) {
                    if (response2.success) {
                        showNotification('Đã thay đổi size thành công');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showNotification(response2.message || 'Lỗi thay đổi size', 'error');
                        location.reload(); // Reload to restore original state
                    }
                }, 'json').fail(function() {
                    showNotification('Lỗi kết nối khi thay đổi size', 'error');
                    location.reload();
                });
            } else {
                showNotification(response.message || 'Lỗi xóa sản phẩm cũ', 'error');
            }
        }, 'json').fail(function() {
            showNotification('Lỗi kết nối khi xóa sản phẩm', 'error');
        });
    }

    function addToCart(productId, size, quantity) {
        $.post('api/cookie.php', {
            'action': 'add',
            'id': productId,
            'num': quantity,
            'size': size
        }, function(response) {
            if (response.success) {
                showNotification(response.message);
                // Update cart count in header if available
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification(response.message, 'error');
            }
        }, 'json').fail(function() {
            showNotification('Có lỗi xảy ra, vui lòng thử lại', 'error');
        });
    }

    function moveToWishlist(productId, size) {
        // Add to wishlist first
        $.post('api/wishlist.php', {
            'action': 'add',
            'product_id': productId
        }, function(response) {
            if (response.success) {
                // Then remove from cart
                $.post('api/cookie.php', {
                    'action': 'delete',
                    'id': productId,
                    'size': size
                }, function(response2) {
                    if (response2.success) {
                        showNotification('Đã chuyển vào danh sách yêu thích');
                        setTimeout(() => location.reload(), 1000);
                    }
                }, 'json');
            } else {
                showNotification(response.message, 'error');
            }
        }, 'json').fail(function() {
            showNotification('Có lỗi xảy ra, vui lòng thử lại', 'error');
        });
    }

    function updateGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.item-total').forEach(element => {
            // Fix parsing for Vietnamese number format (420.000 VNĐ)
            const text = element.textContent;
            const value = parseFloat(text.replace(/\./g, '').replace(/[^\d]/g, ''));
            if (!isNaN(value)) {
                grandTotal += value;
            }
        });

        // Format with Vietnamese locale
        const formattedTotal = grandTotal.toLocaleString('vi-VN') + ' VNĐ';
        document.getElementById('subtotal').textContent = formattedTotal;
        document.getElementById('grandTotal').textContent = formattedTotal;
    }

    function applyPromo() {
        const promoCode = document.getElementById('promoCode').value;
        if (!promoCode) {
            showNotification('Vui lòng nhập mã giảm giá', 'error');
            return;
        }

        // Mock promo code validation
        const validCodes = {
            'WELCOME10': 10,
            'SUMMER20': 20,
            'FASHION15': 15
        };

        if (validCodes[promoCode]) {
            const discount = validCodes[promoCode];
            const currentTotal = parseFloat(document.getElementById('grandTotal').textContent.replace(/[^\d]/g, ''));
            const discountAmount = Math.floor(currentTotal * discount / 100);
            const newTotal = currentTotal - discountAmount;

            document.getElementById('discount').textContent = '-' + discountAmount.toLocaleString() + ' VNĐ';
            document.getElementById('grandTotal').textContent = newTotal.toLocaleString() + ' VNĐ';

            showNotification(`Áp dụng mã giảm giá thành công! Giảm ${discount}%`);
        } else {
            showNotification('Mã giảm giá không hợp lệ', 'error');
        }
    }

    function showNotification(message, type = 'success') {
        const notification = document.getElementById('notification');
        notification.textContent = message;

        // Handle different notification types
        let className = 'notification show';
        if (type === 'error') {
            className += ' error';
        } else if (type === 'info') {
            className += ' info';
        } else {
            className += ' success';
        }

        notification.className = className;

        // Auto-hide after timeout (longer for errors)
        const timeout = type === 'error' ? 5000 : 3000;
        setTimeout(() => {
            notification.classList.remove('show');
        }, timeout);
    }

    // Auto-save quantity changes and debugging
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Cart page loaded, jQuery version:', $.fn.jquery);

        // Test cart functionality on page load
        const cartItems = document.querySelectorAll('.cart-item');
        console.log('Found cart items:', cartItems.length);

        // Add input change listeners for better UX
        document.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('blur', function() {
                const productId = this.id.split('_')[1];
                const size = this.id.split('_')[2];

                console.log('Quantity input changed:', productId, size, this.value);

                // Validate input
                let value = parseInt(this.value);
                let min = parseInt(this.min) || 1;
                let max = parseInt(this.max) || 999;

                if (isNaN(value) || value < min) {
                    this.value = min;
                    value = min;
                }
                if (value > max) {
                    this.value = max;
                    value = max;
                }

                // Only update if value is valid
                if (value >= min && value <= max) {
                    updateCartItem(productId, size);
                }
            });
        });

        // Add smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Initialize tooltips or any other UI enhancements
        cartItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.1}s`;
            item.classList.add('fade-in');
        });

        // Test initial grand total calculation
        setTimeout(() => {
            updateGrandTotal();
        }, 500);
    });
</script>

<?php require_once('Layout/footer.php'); ?>