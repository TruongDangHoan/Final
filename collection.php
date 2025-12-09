<?php
require_once('database/config.php');
require_once('database/dbhelper.php');

// Add user and status checking after requires
require_once('database/dbhelper.php');

$currentUserId = null;
$userWishlist = [];
$userCart = [];

if (isset($_COOKIE['tendangnhap'])) {
    $tendangnhap = $_COOKIE['tendangnhap'];
    $userSql = "SELECT id_user FROM user WHERE tendangnhap = '$tendangnhap'";
    $userResult = executeSingleResult($userSql);

    if ($userResult) {
        $currentUserId = $userResult['id_user'];

        // Get wishlist
        $wishlistSql = "SELECT product_id FROM wishlist WHERE id_user = $currentUserId";
        $wishlistResult = executeResult($wishlistSql);
        $userWishlist = array_column($wishlistResult, 'product_id');

        // Get cart from cookie
        if (isset($_COOKIE['cart'])) {
            $cartData = json_decode($_COOKIE['cart'], true);
            $userCart = array_column($cartData, 'id');
        }
    }
}

// Get collection info
$id_sanpham = isset($_GET['id_sanpham']) ? (int)trim($_GET['id_sanpham']) : 0;
$collectionInfo = null;
$productList = [];

if ($id_sanpham > 0) {
    // Get collection details
    $collectionSql = "SELECT * FROM collections WHERE id = $id_sanpham";
    $collectionResult = executeResult($collectionSql);
    if (count($collectionResult) > 0) {
        $collectionInfo = $collectionResult[0];
    }

    // Get products in this collection
    $productSql = "SELECT p.*, c.name as category_name 
                   FROM product p 
                   LEFT JOIN category c ON p.id_category = c.id 
                   WHERE p.id_sanpham = $id_sanpham 
                   ORDER BY p.id DESC";
    $productList = executeResult($productSql);
}

// Handle search if exists
$searchResults = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = trim($_GET['search']);
    $searchSql = "SELECT p.*, c.name as category_name 
                  FROM product p 
                  LEFT JOIN category c ON p.id_category = c.id 
                  WHERE p.title LIKE '%$search%' 
                  ORDER BY p.id DESC";
    $searchResults = executeResult($searchSql);
}

include("Layout/header.php");
?>

<!-- Breadcrumb Section -->
<section class="contact-img-area">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="con-text">
                    <h2 class="page-title">
                        <?php
                        if (isset($_GET['search'])) {
                            echo 'Kết quả tìm kiếm';
                        } else {
                            echo $collectionInfo ? $collectionInfo['name'] : 'Bộ Sưu Tập';
                        }
                        ?>
                    </h2>
                    <p>
                        <a href="index.php">Trang chủ</a> |
                        <?php
                        if (isset($_GET['search'])) {
                            echo 'Tìm kiếm: "' . htmlspecialchars($_GET['search']) . '"';
                        } else {
                            echo $collectionInfo ? $collectionInfo['name'] : 'Bộ Sưu Tập';
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Collection Section -->
<div class="container">
    <section class="main">
        <section class="recently">
            <?php if ($collectionInfo && !isset($_GET['search'])): ?>
                <!-- Collection Header -->
                <div class="collection-header">
                    <div class="collection-header-content">
                        <div class="collection-info">
                            <h1 class="collection-title"><?= $collectionInfo['name'] ?></h1>
                            <p class="collection-description">
                                Khám phá bộ sưu tập đặc biệt với những thiết kế tinh tế và chất lượng cao cấp
                            </p>
                        </div>
                        <div class="collection-stats">
                            <div class="stat-box">
                                <span class="stat-number"><?= count($productList) ?></span>
                                <span class="stat-label">sản phẩm</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['search'])): ?>
                <!-- Search Results Header -->
                <div class="search-header">
                    <h1 class="search-title">Kết quả tìm kiếm cho: "<?= htmlspecialchars($_GET['search']) ?>"</h1>
                    <p class="search-results-count">Tìm thấy <?= count($searchResults) ?> sản phẩm</p>
                </div>
            <?php endif; ?>

            <!-- Products Grid -->
            <?php
            $displayProducts = isset($_GET['search']) ? $searchResults : $productList;
            if (count($displayProducts) > 0):
            ?>
                <div class="products-section">
                    <div class="products-toolbar">
                        <div class="toolbar-left">
                            <span class="total-products">Hiển thị <?= count($displayProducts) ?> sản phẩm</span>
                        </div>
                        <div class="toolbar-right">
                            <div class="view-options">
                                <button class="view-btn active" data-view="grid">
                                    <i class="fa fa-th"></i>
                                </button>
                                <button class="view-btn" data-view="list">
                                    <i class="fa fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="product-grid">
                        <?php foreach ($displayProducts as $item): ?>
                            <?php
                            $isInWishlist = $currentUserId && in_array($item['id'], $userWishlist);
                            $isInCart = in_array($item['id'], $userCart);
                            $cardClass = '';
                            if ($isInWishlist && $isInCart) {
                                $cardClass = 'in-wishlist in-cart';
                            } elseif ($isInWishlist) {
                                $cardClass = 'in-wishlist';
                            } elseif ($isInCart) {
                                $cardClass = 'in-cart';
                            }
                            ?>
                            <div class="product-card <?= $cardClass ?>" data-product-id="<?= $item['id'] ?>">
                                <?php if ($isInWishlist || $isInCart): ?>
                                    <div class="product-status-indicators">
                                        <?php if ($isInWishlist): ?>
                                            <span class="status-indicator wishlist-added">
                                                <i class="fa fa-heart"></i>
                                                Đã yêu thích
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($isInCart): ?>
                                            <span class="status-indicator cart-added">
                                                <i class="fa fa-shopping-cart"></i>
                                                Trong giỏ hàng
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="product-image">
                                    <img src="admin/product/<?= $item['thumbnail'] ?>" alt="<?= $item['title'] ?>">
                                    <div class="product-overlay">
                                        <div class="overlay-actions">
                                            <a href="single_product.php?id=<?= $item['id'] ?>" class="btn btn-view">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <?php if (isset($_COOKIE['tendangnhap'])): ?>
                                                <button class="btn btn-wishlist <?= $isInWishlist ? 'active' : '' ?>" onclick="toggleWishlistCollection(<?= $item['id'] ?>)">
                                                    <i class="fa fa-<?= $isInWishlist ? 'heart' : 'heart-o' ?>"></i>
                                                </button>
                                                <button class="btn btn-cart <?= $isInCart ? 'active' : '' ?>" onclick="addToCartCollection(<?= $item['id'] ?>)">
                                                    <i class="fa fa-shopping-cart"></i>
                                                </button>
                                            <?php else: ?>
                                                <a href="login.php" class="btn btn-login">
                                                    <i class="fa fa-sign-in"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="product-badges">
                                        <?php if ($item['number'] < 5): ?>
                                            <span class="badge limited">Limited</span>
                                        <?php endif; ?>
                                        <span class="badge new">NEW</span>
                                    </div>
                                </div>

                                <div class="product-info">
                                    <?php if (isset($item['category_name']) && $item['category_name']): ?>
                                        <div class="product-category">
                                            <a href="shop.php?id_category=<?= $item['id_category'] ?>" class="category-link">
                                                <?= $item['category_name'] ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <h3 class="product-title">
                                        <a href="single_product.php?id=<?= $item['id'] ?>"><?= $item['title'] ?></a>
                                    </h3>

                                    <div class="product-rating">
                                        <?php
                                        require_once('rating_functions.php');
                                        echo displayProductRating($item['id'], [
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

                                    <div class="product-stock">
                                        <i class="fa fa-cube"></i>
                                        <span>Còn lại: <?= $item['number'] ?></span>
                                    </div>

                                    <!-- Quick Actions -->
                                    <div class="quick-actions">
                                        <?php if (isset($_COOKIE['tendangnhap'])): ?>
                                            <button class="quick-btn add-wishlist <?= $isInWishlist ? 'active' : '' ?>" onclick="toggleWishlistCollection(<?= $item['id'] ?>)">
                                                <i class="fa fa-<?= $isInWishlist ? 'heart' : 'heart-o' ?>"></i>
                                                <span><?= $isInWishlist ? 'Đã yêu thích' : 'Yêu thích' ?></span>
                                            </button>
                                            <button class="quick-btn add-cart <?= $isInCart ? 'active' : '' ?>" onclick="addToCartCollection(<?= $item['id'] ?>)">
                                                <i class="fa fa-shopping-cart"></i>
                                                <span><?= $isInCart ? 'Trong giỏ hàng' : 'Thêm vào giỏ' ?></span>
                                            </button>
                                        <?php else: ?>
                                            <a href="login.php" class="quick-btn login-required">
                                                <i class="fa fa-sign-in"></i>
                                                <span>Đăng nhập</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-content">
                        <div class="empty-icon">
                            <?php if (isset($_GET['search'])): ?>
                                <i class="fa fa-search"></i>
                            <?php else: ?>
                                <i class="fa fa-shopping-bag"></i>
                            <?php endif; ?>
                        </div>
                        <h2 class="empty-title">
                            <?php if (isset($_GET['search'])): ?>
                                Không tìm thấy sản phẩm
                            <?php else: ?>
                                Chưa có sản phẩm trong bộ sưu tập
                            <?php endif; ?>
                        </h2>
                        <p class="empty-description">
                            <?php if (isset($_GET['search'])): ?>
                                Không có sản phẩm nào phù hợp với từ khóa "<?= htmlspecialchars($_GET['search']) ?>". Hãy thử lại với từ khóa khác.
                            <?php else: ?>
                                Bộ sưu tập này sẽ sớm được cập nhật với những sản phẩm mới nhất. Hãy quay lại sau!
                            <?php endif; ?>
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
    /* Collection Page - LuxeAura Design System */

    /* Collection Header */
    .collection-header {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        border: 1px solid #f0f0f0;
    }

    .collection-header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
    }

    .collection-title {
        font-size: 36px;
        font-weight: 700;
        color: #111111;
        margin: 0 0 10px 0;
        font-family: "Nunito Sans", sans-serif;
        letter-spacing: -0.5px;
    }

    .collection-description {
        color: #666;
        font-size: 16px;
        margin: 0;
        font-family: "Nunito Sans", sans-serif;
        line-height: 1.6;
    }

    .stat-box {
        background: linear-gradient(135deg, #d4af37, #b8941f);
        color: #fff;
        padding: 20px 30px;
        border-radius: 15px;
        text-align: center;
        min-width: 120px;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }

    .stat-number {
        display: block;
        font-size: 28px;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Search Header */
    .search-header {
        text-align: center;
        padding: 40px 0;
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 30px;
    }

    .search-title {
        font-size: 28px;
        font-weight: 700;
        color: #111111;
        margin: 0 0 10px 0;
        font-family: "Nunito Sans", sans-serif;
    }

    .search-results-count {
        color: #666;
        font-size: 16px;
        margin: 0;
    }

    /* Products Toolbar */
    .products-toolbar {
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

    .total-products {
        color: #666;
        font-size: 15px;
        font-weight: 500;
        font-family: "Nunito Sans", sans-serif;
    }

    .view-options {
        display: flex;
        gap: 5px;
    }

    .view-btn {
        width: 40px;
        height: 40px;
        border: 1px solid #ddd;
        background: #fff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #666;
        transition: all 0.3s ease;
    }

    .view-btn:hover,
    .view-btn.active {
        background: #d4af37;
        border-color: #d4af37;
        color: #fff;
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

    .btn-wishlist {
        background: #dc3545;
        color: #fff;
    }

    .btn-wishlist:hover {
        background: #c82333;
        transform: scale(1.1);
    }

    .btn-cart {
        background: #28a745;
        color: #fff;
    }

    .btn-cart:hover {
        background: #20c997;
        transform: scale(1.1);
    }

    .btn-login {
        background: #007bff;
        color: #fff;
    }

    .btn-login:hover {
        background: #0056b3;
        transform: scale(1.1);
        color: #fff;
    }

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

    .product-category {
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

    .product-stock {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #666;
        margin-bottom: 20px;
        font-family: "Nunito Sans", sans-serif;
    }

    .product-stock i {
        color: #d4af37;
    }

    /* Quick Actions */
    .quick-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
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

    .quick-btn.add-wishlist {
        background: #dc3545;
        color: #fff;
    }

    .quick-btn.add-wishlist:hover {
        background: #c82333;
        transform: translateY(-2px);
    }

    .quick-btn.add-cart {
        background: #28a745;
        color: #fff;
    }

    .quick-btn.add-cart:hover {
        background: #20c997;
        transform: translateY(-2px);
    }

    .quick-btn.login-required {
        background: #007bff;
        color: #fff;
        grid-column: 1 / -1;
    }

    .quick-btn.login-required:hover {
        background: #0056b3;
        transform: translateY(-2px);
        color: #fff;
    }

    /* Empty State */
    .empty-state {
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
        .collection-header-content {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }

        .collection-title {
            font-size: 28px;
        }

        .products-toolbar {
            flex-direction: column;
            gap: 15px;
            padding: 20px;
        }

        .product-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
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

        .collection-header {
            padding: 30px 20px;
        }

        .products-toolbar {
            padding: 15px;
        }
    }

    /* New styles for status indicators */
    .product-card.in-wishlist {
        border-color: #dc3545 !important;
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.2) !important;
    }

    .product-card.in-cart {
        border-color: #28a745 !important;
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2) !important;
    }

    .product-card.in-wishlist.in-cart {
        border-color: #d4af37 !important;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.2) !important;
    }

    .product-status-indicators {
        position: absolute;
        top: 15px;
        right: 15px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        z-index: 2;
    }

    .status-indicator {
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .wishlist-added {
        background: #dc3545;
        color: #fff;
    }

    .cart-added {
        background: #28a745;
        color: #fff;
    }

    .quick-btn.active {
        opacity: 0.8;
    }
</style>

<script>
    // Collection Page JavaScript Functions
    function toggleWishlistCollection(productId) {
        $.post('api/wishlist.php', {
            'action': 'toggle',
            'product_id': productId
        }, function(data) {
            const response = typeof data === 'string' ? JSON.parse(data) : data;
            if (response.success) {
                showCollectionNotification(response.message, 'success');
                // Update wishlist button state
                updateWishlistButton(productId, response.action);
                // Refresh page after 1.5 seconds
                setTimeout(() => location.reload(), 1500);
            } else {
                showCollectionNotification(response.message, 'error');
            }
        });
    }

    function addToCartCollection(productId) {
        $.post('api/cookie.php', {
            'action': 'add',
            'id': productId,
            'num': 1
        }, function(data) {
            showCollectionNotification('Đã thêm sản phẩm vào giỏ hàng!', 'success');
            // Refresh page after 1.5 seconds to update cart count
            setTimeout(() => location.reload(), 1500);
        });
    }

    function updateWishlistButton(productId, action) {
        const card = document.querySelector(`.product-card[data-product-id="${productId}"]`);
        const buttons = card.querySelectorAll('.add-wishlist, .btn-wishlist');
        const iconSelector = '.fa-heart, .fa-heart-o';

        buttons.forEach(button => {
            const icon = button.querySelector(iconSelector);
            const span = button.querySelector('span');
            if (action === 'added') {
                button.classList.add('active');
                if (icon) icon.className = 'fa fa-heart';
                if (span) span.textContent = 'Đã yêu thích';
            } else {
                button.classList.remove('active');
                if (icon) icon.className = 'fa fa-heart-o';
                if (span) span.textContent = 'Yêu thích';
            }
        });

        // Update card class and badge
        let indicators = card.querySelector('.product-status-indicators');
        if (action === 'added') {
            card.classList.add('in-wishlist');
            if (!indicators) {
                indicators = document.createElement('div');
                indicators.className = 'product-status-indicators';
                card.insertBefore(indicators, card.firstChild);
            }
            if (!indicators.querySelector('.wishlist-added')) {
                const badge = document.createElement('span');
                badge.className = 'status-indicator wishlist-added';
                badge.innerHTML = '<i class="fa fa-heart"></i> Đã yêu thích';
                indicators.appendChild(badge);
            }
        } else {
            card.classList.remove('in-wishlist');
            if (indicators) {
                const badge = indicators.querySelector('.wishlist-added');
                if (badge) badge.remove();
                if (indicators.children.length === 0) indicators.remove();
            }
        }
    }

    function showCollectionNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `collection-notification ${type}`;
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
            animation: slideInCollection 0.3s ease;
            font-family: "Nunito Sans", sans-serif;
            font-weight: 600;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOutCollection 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // View toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const viewButtons = document.querySelectorAll('.view-btn');
        const productGrid = document.querySelector('.product-grid');

        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                viewButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const view = this.dataset.view;
                if (view === 'list') {
                    productGrid.style.gridTemplateColumns = '1fr';
                } else {
                    productGrid.style.gridTemplateColumns = 'repeat(auto-fill, minmax(280px, 1fr))';
                }
            });
        });
    });

    // Add animation keyframes
    const collectionStyle = document.createElement('style');
    collectionStyle.textContent = `
        @keyframes slideInCollection {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutCollection {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(collectionStyle);
</script>

<?php require_once('Layout/footer.php'); ?>