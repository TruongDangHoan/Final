<?php
require_once('database/config.php');
require_once('database/dbhelper.php');

// Check if user is logged in
if (!isset($_COOKIE['tendangnhap'])) {
    header('Location: login.php');
    exit();
}

// Get user info
$tendangnhap = $_COOKIE['tendangnhap'];
$userSql = "SELECT id_user FROM user WHERE tendangnhap = '$tendangnhap'";
$userResult = executeSingleResult($userSql);

if (!$userResult) {
    header('Location: login.php');
    exit();
}

$userId = $userResult['id_user'];

// Get wishlist items with explicit field selection
$sql = "SELECT w.id as wishlist_id, 
               w.id_user, 
               w.product_id, 
               w.created_at,
               p.title, 
               p.price, 
               p.thumbnail, 
               p.content, 
               p.id_category, 
               p.number,
               p.id_sanpham,
               COALESCE(c.name, 'Chưa phân loại') as category_name,
               COALESCE(col.name, 'Chưa phân loại') as collection_name
        FROM wishlist w 
        INNER JOIN product p ON w.product_id = p.id 
        LEFT JOIN category c ON p.id_category = c.id
        LEFT JOIN collections col ON p.id_sanpham = col.id
        WHERE w.id_user = $userId 
        ORDER BY w.created_at DESC";
$wishlistItems = executeResult($sql);

// Debug: Log query result for troubleshooting
error_log("Wishlist query executed. Found " . count($wishlistItems) . " items.");
if (count($wishlistItems) > 0) {
    error_log("First item structure: " . print_r($wishlistItems[0], true));
}

include("Layout/header.php");
?>

<!-- Breadcrumb Section -->
<section class="contact-img-area">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="con-text">
                    <h2 class="page-title">Sản phẩm yêu thích</h2>
                    <p><a href="index.php">Trang chủ</a> | Wishlist</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Wishlist Section -->
<div class="container">
    <section class="main">
        <section class="recently">
            <div class="wishlist-header-section">
                <div class="wishlist-header-content">
                    <div class="wishlist-title-area">
                        <h1 class="wishlist-main-title">Danh sách yêu thích</h1>
                        <p class="wishlist-subtitle">Những sản phẩm bạn đã lưu lại để mua sau</p>
                    </div>
                    <div class="wishlist-stats-area">
                        <div class="wishlist-count-box">
                            <span class="count-number"><?= count($wishlistItems) ?></span>
                            <span class="count-label">sản phẩm</span>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (count($wishlistItems) > 0): ?>
                <!-- Wishlist Actions Bar -->
                <div class="wishlist-actions-bar">
                    <div class="actions-left">
                        <span class="total-items">Hiển thị <?= count($wishlistItems) ?> sản phẩm</span>
                    </div>
                    <div class="actions-right">
                        <button class="clear-all-btn" onclick="clearAllWishlist()">
                            <i class="fa fa-trash-o"></i>
                            <span>Xóa tất cả</span>
                        </button>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="product-grid">
                    <?php foreach ($wishlistItems as $item): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="admin/product/<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>">
                                <div class="product-overlay">
                                    <div class="overlay-actions">
                                        <a href="single_product.php?id=<?= $item['product_id'] ?>" class="btn btn-view">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <button class="btn btn-cart" onclick="addToCartFromWishlist(<?= $item['product_id'] ?>)">
                                            <i class="fa fa-shopping-cart"></i>
                                        </button>
                                    </div>
                                </div>
                                <button class="remove-wishlist-btn" onclick="removeFromWishlistPage(<?= $item['product_id'] ?>)">
                                    <i class="fa fa-times"></i>
                                </button>
                                <div class="product-badges">
                                    <?php if (isset($item['number']) && $item['number'] < 5): ?>
                                        <span class="badge limited">Limited</span>
                                    <?php endif; ?>
                                    <span class="badge new">NEW</span>
                                </div>
                            </div>

                            <div class="product-info">
                                <div class="product-meta">
                                    <?php if (isset($item['category_name']) && $item['category_name'] !== 'Chưa phân loại'): ?>
                                        <a href="shop.php?id_category=<?= $item['id_category'] ?>" class="category-link">
                                            <?= $item['category_name'] ?>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (isset($item['collection_name']) && $item['collection_name'] !== 'Chưa phân loại'): ?>
                                        <span class="divider">•</span>
                                        <span class="collection-name"><?= $item['collection_name'] ?></span>
                                    <?php endif; ?>
                                </div>

                                <h3 class="product-title">
                                    <a href="single_product.php?id=<?= $item['product_id'] ?>"><?= $item['title'] ?></a>
                                </h3>

                                <div class="product-rating">
                                    <?php
                                    require_once('rating_functions.php');
                                    echo displayProductRating($item['product_id'], [
                                        'show_text' => true,
                                        'size' => '12px',
                                        'color' => '#ffc107',
                                        'empty_color' => '#ddd',
                                        'text_color' => '#666',
                                        'text_size' => '12px'
                                    ]);
                                    ?>
                                </div>

                                <div class="product-price">
                                    <span class="current-price"><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</span>
                                </div>

                                <!-- Quick Actions -->
                                <div class="quick-actions">
                                    <button class="quick-btn add-cart" onclick="addToCartFromWishlist(<?= $item['product_id'] ?>)">
                                        <i class="fa fa-shopping-cart"></i>
                                        <span>Thêm vào giỏ</span>
                                    </button>
                                    <a href="single_product.php?id=<?= $item['product_id'] ?>" class="quick-btn view-detail">
                                        <i class="fa fa-eye"></i>
                                        <span>Xem chi tiết</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Bottom Actions -->
                <div class="wishlist-bottom-actions">
                    <div class="bottom-left">
                        <a href="shop.php" class="continue-shopping-btn">
                            <i class="fa fa-arrow-left"></i>
                            <span>Tiếp tục mua sắm</span>
                        </a>
                    </div>
                    <div class="bottom-right">
                        <button class="clear-all-btn-bottom" onclick="clearAllWishlist()">
                            <i class="fa fa-trash"></i>
                            <span>Xóa tất cả</span>
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <!-- Empty Wishlist -->
                <div class="empty-wishlist-section">
                    <div class="empty-content">
                        <div class="empty-icon">
                            <i class="fa fa-heart-o"></i>
                        </div>
                        <h2 class="empty-title">Chưa có sản phẩm yêu thích</h2>
                        <p class="empty-description">
                            Khám phá bộ sưu tập tuyệt vời của LuxeAura và thêm những sản phẩm yêu thích vào danh sách của bạn!
                        </p>
                        <div class="empty-actions">
                            <a href="shop.php" class="btn-primary-action">
                                <i class="fa fa-shopping-bag"></i>
                                <span>Khám phá sản phẩm</span>
                            </a>
                            <a href="index.php" class="btn-secondary-action">
                                <i class="fa fa-home"></i>
                                <span>Về trang chủ</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </section>
</div>

<style>
    /* Wishlist Page - LuxeAura Design System */

    /* Header Section */
    .wishlist-header-section {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        border: 1px solid #f0f0f0;
    }

    .wishlist-header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
    }

    .wishlist-title-area h1.wishlist-main-title {
        font-size: 36px;
        font-weight: 700;
        color: #111111;
        margin: 0 0 10px 0;
        font-family: "Nunito Sans", sans-serif;
        letter-spacing: -0.5px;
    }

    .wishlist-subtitle {
        color: #666;
        font-size: 16px;
        margin: 0;
        font-family: "Nunito Sans", sans-serif;
    }

    .wishlist-count-box {
        background: linear-gradient(135deg, #d4af37, #b8941f);
        color: #fff;
        padding: 20px 30px;
        border-radius: 15px;
        text-align: center;
        min-width: 120px;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }

    .count-number {
        display: block;
        font-size: 28px;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 5px;
    }

    .count-label {
        font-size: 14px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Actions Bar */
    .wishlist-actions-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
        padding: 20px 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        border: 1px solid #f0f0f0;
    }

    .total-items {
        color: #666;
        font-size: 15px;
        font-weight: 500;
        font-family: "Nunito Sans", sans-serif;
    }

    .clear-all-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: #fff;
        border: 2px solid #dc3545;
        color: #dc3545;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: "Nunito Sans", sans-serif;
    }

    .clear-all-btn:hover {
        background: #dc3545;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }

    /* Product Grid - Matching Shop Page */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        padding: 30px 0;
    }

    .product-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        position: relative;
        border: 1px solid #f0f0f0;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        border-color: #d4af37;
    }

    /* Product Image */
    .product-image {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .product-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .product-card:hover .product-overlay {
        opacity: 1;
    }

    .overlay-actions {
        display: flex;
        gap: 10px;
    }

    .overlay-actions .btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 16px;
    }

    .btn-view {
        background: #d4af37;
        color: #fff;
    }

    .btn-view:hover {
        background: #b8941f;
        transform: scale(1.1);
        color: #fff;
    }

    .btn-cart {
        background: #28a745;
        color: #fff;
    }

    .btn-cart:hover {
        background: #20c997;
        transform: scale(1.1);
    }

    /* Remove Button */
    .remove-wishlist-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 35px;
        height: 35px;
        background: rgba(220, 53, 69, 0.9);
        color: #fff;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        opacity: 0;
    }

    .product-card:hover .remove-wishlist-btn {
        opacity: 1;
    }

    .remove-wishlist-btn:hover {
        background: #dc3545;
        transform: scale(1.1);
    }

    /* Product Badges */
    .product-badges {
        position: absolute;
        top: 15px;
        left: 15px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .badge {
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .badge.new {
        background: #28a745;
        color: #fff;
    }

    .badge.limited {
        background: #dc3545;
        color: #fff;
    }

    /* Product Info */
    .product-info {
        padding: 25px;
    }

    .product-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
    }

    .category-link {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #d4af37;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .category-link:hover {
        color: #b8941f;
    }

    .divider {
        color: #ddd;
        font-weight: 600;
    }

    .collection-name {
        font-size: 12px;
        color: #666;
        font-weight: 500;
    }

    .product-title {
        margin: 0 0 15px 0;
        font-size: 18px;
        font-weight: 600;
        line-height: 1.4;
        font-family: "Nunito Sans", sans-serif;
    }

    .product-title a {
        color: #111111;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .product-title a:hover {
        color: #d4af37;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
    }

    .stars {
        display: flex;
        gap: 2px;
    }

    .stars i {
        color: #ffc107;
        font-size: 12px;
    }

    .rating-text {
        color: #666;
        font-size: 12px;
    }

    .product-price {
        margin-bottom: 15px;
    }

    .current-price {
        font-size: 20px;
        font-weight: 700;
        color: #d4af37;
        font-family: "Nunito Sans", sans-serif;
    }

    .product-stock,
    .added-date {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #666;
        margin-bottom: 8px;
        font-family: "Nunito Sans", sans-serif;
    }

    .product-stock i,
    .added-date i {
        color: #d4af37;
    }

    /* Quick Actions */
    .quick-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 20px;
    }

    .quick-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: "Nunito Sans", sans-serif;
    }

    .quick-btn.add-cart {
        background: #28a745;
        color: #fff;
    }

    .quick-btn.add-cart:hover {
        background: #20c997;
        transform: translateY(-2px);
    }

    .quick-btn.view-detail {
        background: #d4af37;
        color: #fff;
    }

    .quick-btn.view-detail:hover {
        background: #b8941f;
        transform: translateY(-2px);
        color: #fff;
    }

    /* Bottom Actions */
    .wishlist-bottom-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin-top: 30px;
        border: 1px solid #f0f0f0;
    }

    .continue-shopping-btn,
    .clear-all-btn-bottom {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 15px;
        font-family: "Nunito Sans", sans-serif;
    }

    .continue-shopping-btn {
        background: #d4af37;
        color: #fff;
    }

    .continue-shopping-btn:hover {
        background: #b8941f;
        transform: translateY(-2px);
        color: #fff;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }

    .clear-all-btn-bottom {
        background: #dc3545;
        color: #fff;
    }

    .clear-all-btn-bottom:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }

    /* Empty State */
    .empty-wishlist-section {
        text-align: center;
        padding: 80px 0;
    }

    .empty-content {
        max-width: 500px;
        margin: 0 auto;
    }

    .empty-icon {
        margin-bottom: 30px;
    }

    .empty-icon i {
        font-size: 80px;
        color: #d4af37;
        opacity: 0.7;
    }

    .empty-title {
        font-size: 28px;
        font-weight: 700;
        color: #111111;
        margin-bottom: 15px;
        font-family: "Nunito Sans", sans-serif;
        letter-spacing: -0.5px;
    }

    .empty-description {
        font-size: 16px;
        color: #666;
        line-height: 1.6;
        margin-bottom: 40px;
        font-family: "Nunito Sans", sans-serif;
    }

    .empty-actions {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .btn-primary-action,
    .btn-secondary-action {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 32px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 16px;
        font-family: "Nunito Sans", sans-serif;
    }

    .btn-primary-action {
        background: #d4af37;
        color: #fff;
        border: 2px solid #d4af37;
    }

    .btn-primary-action:hover {
        background: #b8941f;
        border-color: #b8941f;
        transform: translateY(-2px);
        color: #fff;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-secondary-action {
        background: transparent;
        color: #666;
        border: 2px solid #ddd;
    }

    .btn-secondary-action:hover {
        background: #666;
        border-color: #666;
        color: #fff;
        transform: translateY(-2px);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .wishlist-header-content {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }

        .wishlist-title-area h1.wishlist-main-title {
            font-size: 28px;
        }

        .wishlist-actions-bar {
            flex-direction: column;
            gap: 15px;
            padding: 20px;
        }

        .product-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .wishlist-bottom-actions {
            flex-direction: column;
            gap: 15px;
            padding: 25px 20px;
        }

        .empty-actions {
            flex-direction: column;
            align-items: center;
        }

        .btn-primary-action,
        .btn-secondary-action {
            width: 100%;
            justify-content: center;
            max-width: 250px;
        }
    }

    @media (max-width: 480px) {
        .product-grid {
            grid-template-columns: 1fr;
        }

        .product-info {
            padding: 20px;
        }

        .quick-actions {
            grid-template-columns: 1fr;
        }

        .empty-icon i {
            font-size: 60px;
        }

        .wishlist-header-section {
            padding: 30px 20px;
        }
    }
</style>

<script>
    function addToCartFromWishlist(productId) {
        $.post('api/cookie.php', {
            'action': 'add',
            'id': productId,
            'num': 1
        }, function(data) {
            showWishlistNotification('Đã thêm sản phẩm vào giỏ hàng!', 'success');
            setTimeout(() => location.reload(), 1500);
        });
    }

    function removeFromWishlistPage(productId) {
        if (confirm('Bạn có chắc muốn xóa sản phẩm này khỏi danh sách yêu thích?')) {
            $.post('api/wishlist.php', {
                'action': 'remove',
                'product_id': productId
            }, function(data) {
                // Handle both JSON string and object responses
                const response = typeof data === 'string' ? JSON.parse(data) : data;
                if (response.success) {
                    showWishlistNotification(response.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showWishlistNotification(response.message, 'error');
                }
            });
        }
    }

    function clearAllWishlist() {
        if (confirm('Bạn có chắc muốn xóa tất cả sản phẩm khỏi danh sách yêu thích?')) {
            const wishlistItems = <?= json_encode(array_column($wishlistItems, 'product_id')) ?>;
            let completed = 0;

            wishlistItems.forEach(productId => {
                $.post('api/wishlist.php', {
                    'action': 'remove',
                    'product_id': productId
                }, function(data) {
                    completed++;
                    if (completed === wishlistItems.length) {
                        showWishlistNotification('Đã xóa tất cả sản phẩm khỏi danh sách yêu thích!', 'success');
                        setTimeout(() => location.reload(), 1500);
                    }
                });
            });
        }
    }

    function showWishlistNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `wishlist-notification ${type}`;
        notification.innerHTML = `
        <i class="fa fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
        <span>${message}</span>
    `;

        notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#28a745' : '#dc3545'};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideInWishlist 0.3s ease;
        font-family: "Nunito Sans", sans-serif;
        font-weight: 600;
    `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOutWishlist 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Add animation keyframes
    const wishlistStyle = document.createElement('style');
    wishlistStyle.textContent = `
    @keyframes slideInWishlist {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutWishlist {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
    document.head.appendChild(wishlistStyle);
</script>

<?php require_once('Layout/footer.php'); ?>