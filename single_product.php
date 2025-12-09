<?php
require_once('database/config.php');
require_once('database/dbhelper.php');
// Lấy id từ trang index.php truyền sang rồi hiển thị nó
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = 'SELECT product.*, 
                   COALESCE(collections.name, "Chưa phân loại") as collection_name, 
                   COALESCE(category.name, "Chưa phân loại") as category_name 
            FROM product 
            LEFT JOIN collections ON product.id_sanpham = collections.id 
            LEFT JOIN category ON product.id_category = category.id 
            WHERE product.id=' . $id;
    $product = executeSingleResult($sql);
    // Kiểm tra nếu ko có id sp đó thì trả về index.php
    if ($product == null) {
        header('Location: index.php');
        die();
    }

    // Lấy dữ liệu đánh giá
    $reviewsSql = "SELECT r.*, u.fullname as user_name 
                   FROM reviews r 
                   JOIN user u ON r.user_id = u.id_user 
                   WHERE r.product_id = $id AND r.status = 'approved' 
                   ORDER BY r.created_at DESC";
    $reviews = executeResult($reviewsSql);

    // Tính toán thống kê đánh giá
    $avgRatingSql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                     FROM reviews 
                     WHERE product_id = $id AND status = 'approved'";
    $ratingStats = executeSingleResult($avgRatingSql);
    $avgRating = $ratingStats['avg_rating'] ? round($ratingStats['avg_rating'], 1) : 0;
    $totalReviews = $ratingStats['total_reviews'];

    // Kiểm tra user đã mua sản phẩm chưa và lấy đánh giá của user
    $userCanReview = false;
    $userPendingReview = null;
    if (isset($_COOKIE['tendangnhap'])) {
        $usernameCookie = $_COOKIE['tendangnhap'];
        $userSql = "SELECT id_user FROM user WHERE tendangnhap = '$usernameCookie'";
        $userData = executeSingleResult($userSql);
        if ($userData) {
            $userId = $userData['id_user'];
            // Kiểm tra đã mua hàng
            $purchaseSql = "SELECT COUNT(*) as count FROM order_details od 
                            JOIN orders o ON od.order_id = o.id 
                            WHERE od.product_id = $id AND od.id_user = $userId";
            $purchaseData = executeSingleResult($purchaseSql);
            $userCanReview = $purchaseData['count'] > 0;

            // Lấy đánh giá của user ở trạng thái chờ duyệt
            $userReviewSql = "SELECT r.*, u.fullname as user_name 
                              FROM reviews r 
                              JOIN user u ON r.user_id = u.id_user 
                              WHERE r.product_id = $id AND r.user_id = $userId AND r.status = 'pending' 
                              ORDER BY r.created_at DESC LIMIT 1";
            $userPendingReview = executeSingleResult($userReviewSql);
        }
    }
}
?>
<?php include("Layout/header.php"); ?>

<!-- Breadcrumb Section -->
<section class="breadcrumb-section">
    <div class="container">
        <div class="breadcrumb-content">
            <nav class="breadcrumb-nav">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="shop.php">Sản phẩm</a></li>
                    <?php if (isset($product['category_name']) && !empty($product['category_name']) && $product['category_name'] !== 'Chưa phân loại'): ?>
                        <li class="breadcrumb-item"><a href="shop.php?id_category=<?= $product['id_category'] ?>"><?= $product['category_name'] ?></a></li>
                    <?php endif; ?>
                    <li class="breadcrumb-item active"><?= $product['title'] ?></li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Product Detail Section -->
<section class="product-detail-section">
    <div class="container">
        <div class="product-detail-wrapper">
            <div class="row">
                <!-- Product Images -->
                <div class="col-lg-6 col-md-6">
                    <div class="product-images">
                        <div class="main-image-container">
                            <div class="main-image">
                                <img id="mainImage" src="admin/product/<?= $product['thumbnail'] ?>" alt="<?= $product['title'] ?>">
                                <div class="image-zoom-overlay" onclick="openZoomModal('admin/product/<?= $product['thumbnail'] ?>')">
                                    <i class="fa fa-search-plus"></i>
                                </div>
                            </div>
                            <div class="product-badges">
                                <span class="badge new-badge">NEW</span>
                                <?php if ($product['number'] < 5): ?>
                                    <span class="badge limited-badge">Limited</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Zoom Modal -->
                        <div id="zoomModal" class="zoom-modal">
                            <span class="zoom-close" onclick="closeZoomModal()">&times;</span>
                            <button class="zoom-nav zoom-prev" onclick="changeZoomImage(-1)">
                                <i class="fa fa-chevron-left"></i>
                            </button>
                            <button class="zoom-nav zoom-next" onclick="changeZoomImage(1)">
                                <i class="fa fa-chevron-right"></i>
                            </button>
                            <div class="zoom-modal-content">
                                <img id="zoomImage" src="" alt="<?= $product['title'] ?>">
                            </div>
                        </div>

                        <div class="thumbnail-gallery">
                            <div class="thumbnail-list">
                                <div class="thumbnail-item active" onclick="changeMainImage('admin/product/<?= $product['thumbnail'] ?>')">
                                    <img src="admin/product/<?= $product['thumbnail'] ?>" alt="">
                                </div>
                                <div class="thumbnail-item" onclick="changeMainImage('admin/product/<?= $product['thumbnail_1'] ?>')">
                                    <img src="admin/product/<?= $product['thumbnail_1'] ?>" alt="">
                                </div>
                                <div class="thumbnail-item" onclick="changeMainImage('admin/product/<?= $product['thumbnail_2'] ?>')">
                                    <img src="admin/product/<?= $product['thumbnail_2'] ?>" alt="">
                                </div>
                                <div class="thumbnail-item" onclick="changeMainImage('admin/product/<?= $product['thumbnail_3'] ?>')">
                                    <img src="admin/product/<?= $product['thumbnail_3'] ?>" alt="">
                                </div>
                                <div class="thumbnail-item" onclick="changeMainImage('admin/product/<?= $product['thumbnail_4'] ?>')">
                                    <img src="admin/product/<?= $product['thumbnail_4'] ?>" alt="">
                                </div>
                                <div class="thumbnail-item" onclick="changeMainImage('admin/product/<?= $product['thumbnail_5'] ?>')">
                                    <img src="admin/product/<?= $product['thumbnail_5'] ?>" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="col-lg-6 col-md-6">
                    <div class="product-info">
                        <div class="product-meta">
                            <?php if (isset($product['category_name']) && !empty($product['category_name']) && $product['category_name'] !== 'Chưa phân loại'): ?>
                                <span class="product-category">
                                    <a href="shop.php?id_category=<?= $product['id_category'] ?>"><?= $product['category_name'] ?></a>
                                </span>
                            <?php endif; ?>

                            <?php if (isset($product['collection_name']) && !empty($product['collection_name']) && $product['collection_name'] !== 'Chưa phân loại'): ?>
                                <span class="product-collection">
                                    <a href="collection.php?id_sanpham=<?= $product['id_sanpham'] ?>"><?= $product['collection_name'] ?></a>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h1 class="product-title"><?= $product['title'] ?></h1>

                        <div class="product-rating">
                            <div class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa fa-star <?= $i <= $avgRating ? 'text-warning' : 'text-muted' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="rating-text">(<?= $avgRating ?>)<?= $totalReviews > 0 ? " - $totalReviews đánh giá" : " - Chưa có đánh giá" ?></span>
                        </div>

                        <div class="product-price">
                            <span class="current-price" id="displayPrice"><?= number_format($product['price'], 0, ',', '.') ?> VNĐ</span>
                            <span class="original-price d-none"><?= $product['price'] ?></span>
                        </div>

                        <div class="product-description">
                            <p><?= $product['content'] ?></p>
                        </div>

                        <div class="product-features">
                            <div class="feature-item">
                                <i class="fa fa-shield"></i>
                                <span>Chất lượng cao cấp</span>
                            </div>
                            <div class="feature-item">
                                <i class="fa fa-truck"></i>
                                <span>Miễn phí vận chuyển</span>
                            </div>
                            <div class="feature-item">
                                <i class="fa fa-refresh"></i>
                                <span>Đổi trả trong 30 ngày</span>
                            </div>
                        </div>

                        <!-- Size Selection -->
                        <div class="size-selection">
                            <label class="selection-label">Kích thước:</label>
                            <div class="size-options">
                                <?php
                                // Fetch available sizes
                                $sizeSql = "SELECT s.name, ps.quantity FROM product_sizes ps JOIN sizes s ON ps.size_id = s.id WHERE ps.product_id = $id AND ps.quantity > 0 ORDER BY s.name";
                                $availableSizes = executeResult($sizeSql);
                                $defaultSize = !empty($availableSizes) ? $availableSizes[0]['name'] : '';
                                $defaultQty = !empty($availableSizes) ? $availableSizes[0]['quantity'] : 0;
                                ?>
                                <?php if (!empty($availableSizes)): ?>
                                    <?php foreach ($availableSizes as $index => $sz): ?>
                                        <input type="radio" id="size-<?= strtolower($sz['name']) ?>" name="size" value="<?= $sz['name'] ?>" <?= $index === 0 ? 'checked' : '' ?> data-qty="<?= $sz['quantity'] ?>">
                                        <label for="size-<?= strtolower($sz['name']) ?>" class="size-option"> <?= $sz['name'] ?> (<?= $sz['quantity'] ?>)</label>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-danger">Không có kích thước khả dụng</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Quantity Selection -->
                        <div class="quantity-selection">
                            <label class="selection-label">Số lượng:</label>
                            <div class="quantity-controls">
                                <button type="button" class="qty-btn minus" onclick="decreaseQty()">
                                    <i class="fa fa-minus"></i>
                                </button>
                                <input type="number" id="quantity" value="1" min="1" max="<?= $defaultQty ?>" onchange="updatePrice()">
                                <button type="button" class="qty-btn plus" onclick="increaseQty()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                            <span class="stock-info">Còn lại: <strong id="available-stock"> <?= $defaultQty ?> </strong> sản phẩm</span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="product-actions">
                            <?php if (isset($_COOKIE['tendangnhap'])): ?>
                                <button class="btn btn-add-cart" onclick="addToCart(<?= $id ?>)">
                                    <i class="fa fa-shopping-cart"></i>
                                    <span>Thêm vào giỏ hàng</span>
                                </button>

                                <button class="btn btn-buy-now" onclick="buyNow(<?= $id ?>)">
                                    <i class="fa fa-bolt"></i>
                                    <span>Mua ngay</span>
                                </button>

                                <button class="btn btn-wishlist" onclick="addToWishlist(<?= $id ?>)">
                                    <i class="fa fa-heart-o"></i>
                                </button>
                            <?php else: ?>
                                <div class="login-required">
                                    <p class="login-message">
                                        <i class="fa fa-info-circle"></i>
                                        Vui lòng đăng nhập để mua hàng
                                    </p>
                                    <a href="login.php" class="btn btn-login">
                                        <i class="fa fa-sign-in"></i>
                                        <span>Đăng nhập ngay</span>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Product Information Tabs -->
                        <div class="product-tabs">
                            <ul class="tab-nav">
                                <li class="tab-item active" data-tab="description">
                                    <i class="fa fa-info-circle"></i>
                                    Mô tả
                                </li>
                                <li class="tab-item" data-tab="specifications">
                                    <i class="fa fa-list"></i>
                                    Thông số
                                </li>
                                <li class="tab-item" data-tab="shipping">
                                    <i class="fa fa-truck"></i>
                                    Vận chuyển
                                </li>
                                <li class="tab-item" data-tab="reviews">
                                    <i class="fa fa-star"></i>
                                    Đánh giá (<?= $totalReviews ?>)
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane active" id="description">
                                    <h4>Mô tả chi tiết</h4>
                                    <p><?= $product['content'] ?></p>
                                    <ul>
                                        <li>Chất liệu cao cấp, bền đẹp theo thời gian</li>
                                        <li>Thiết kế hiện đại, phù hợp mọi dịp. </li>
                                        <li>Đường may tỉ mỉ, hoàn thiện tốt</li>
                                        <li>Dễ dàng bảo quản và vệ sinh</li>
                                    </ul>
                                </div>

                                <div class="tab-pane" id="specifications">
                                    <h4>Thông số kỹ thuật</h4>
                                    <table class="spec-table">
                                        <tr>
                                            <td>Thương hiệu:</td>
                                            <td><?= isset($product['collection_name']) && !empty($product['collection_name']) ? $product['collection_name'] : 'Chưa phân loại' ?></td>
                                        </tr>
                                        <tr>
                                            <td>Danh mục:</td>
                                            <td><?= isset($product['category_name']) && !empty($product['category_name']) ? $product['category_name'] : 'Chưa phân loại' ?></td>
                                        </tr>
                                        <tr>
                                            <td>Chất liệu:</td>
                                            <td>Cotton cao cấp</td>
                                        </tr>
                                        <tr>
                                            <td>Xuất xứ:</td>
                                            <td>Việt Nam</td>
                                        </tr>
                                        <tr>
                                            <td>Bảo hành:</td>
                                            <td>6 tháng</td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="tab-pane" id="shipping">
                                    <h4>Thông tin vận chuyển</h4>
                                    <div class="shipping-info">
                                        <div class="shipping-item">
                                            <i class="fa fa-truck"></i>
                                            <div>
                                                <h5>Giao hàng tiêu chuẩn</h5>
                                                <p>2-3 ngày làm việc - Miễn phí cho đơn từ 500,000đ</p>
                                            </div>
                                        </div>
                                        <div class="shipping-item">
                                            <i class="fa fa-flash"></i>
                                            <div>
                                                <h5>Giao hàng nhanh</h5>
                                                <p>1-2 ngày làm việc - Phí 30,000đ</p>
                                            </div>
                                        </div>
                                        <div class="shipping-item">
                                            <i class="fa fa-clock-o"></i>
                                            <div>
                                                <h5>Giao hàng hẹn giờ</h5>
                                                <p>Chọn khung giờ phù hợp - Phí 50,000đ</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="reviews">
                                    <h4>Đánh giá sản phẩm</h4>

                                    <!-- Tổng quan đánh giá -->
                                    <div class="review-summary">
                                        <div class="summary-overall">
                                            <div class="overall-rating">
                                                <span class="rating-number"><?= $avgRating ?></span>
                                                <div class="rating-stars">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fa fa-star <?= $i <= $avgRating ? 'text-warning' : 'text-muted' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                                <p class="total-reviews"><?= $totalReviews ?> đánh giá</p>
                                            </div>
                                        </div>

                                        <?php if ($totalReviews > 0): ?>
                                            <div class="rating-breakdown">
                                                <?php for ($star = 5; $star >= 1; $star--): ?>
                                                    <?php
                                                    $starCountSql = "SELECT COUNT(*) as count FROM reviews WHERE product_id = $id AND rating = $star AND status = 'approved'";
                                                    $starCount = executeSingleResult($starCountSql)['count'];
                                                    $percentage = $totalReviews > 0 ? round(($starCount / $totalReviews) * 100) : 0;
                                                    ?>
                                                    <div class="rating-bar">
                                                        <span class="star-label"><?= $star ?> sao</span>
                                                        <div class="progress-bar">
                                                            <div class="progress-fill" style="width: <?= $percentage ?>%"></div>
                                                        </div>
                                                        <span class="star-count"><?= $starCount ?></span>
                                                    </div>
                                                <?php endfor; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Form đánh giá -->
                                    <?php if (isset($_COOKIE['tendangnhap'])): ?>
                                        <?php if ($userCanReview && !$userPendingReview): ?>
                                            <div class="review-form-section">
                                                <h5>Viết đánh giá của bạn</h5>
                                                <form id="reviewForm" class="review-form">
                                                    <div class="form-group">
                                                        <label>Đánh giá của bạn:</label>
                                                        <div class="star-rating">
                                                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                                                <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" required>
                                                                <label for="star<?= $i ?>" class="star-label">
                                                                    <i class="fa fa-star"></i>
                                                                </label>
                                                            <?php endfor; ?>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="reviewTitle">Tiêu đề đánh giá:</label>
                                                        <input type="text" id="reviewTitle" name="review_title" class="form-control" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="reviewContent">Nội dung đánh giá:</label>
                                                        <textarea id="reviewContent" name="review_content" class="form-control" rows="4" required></textarea>
                                                    </div>

                                                    <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                                                </form>
                                            </div>
                                        <?php elseif ($userPendingReview): ?>
                                            <div class="review-notice">
                                                <p><i class="fa fa-info-circle"></i> Bạn đã gửi đánh giá cho sản phẩm này và đang chờ admin phê duyệt.</p>
                                            </div>
                                        <?php else: ?>
                                            <div class="review-notice">
                                                <p><i class="fa fa-info-circle"></i> Bạn cần mua sản phẩm này để có thể đánh giá.</p>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="review-notice">
                                            <p><i class="fa fa-info-circle"></i> Vui lòng <a href="login.php">đăng nhập</a> để viết đánh giá.</p>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Đánh giá của user đang chờ duyệt -->
                                    <?php if ($userPendingReview): ?>
                                        <div class="user-pending-review">
                                            <h5>Đánh giá của bạn (Đang chờ duyệt)</h5>
                                            <div class="review-item pending-review">
                                                <div class="review-header">
                                                    <div class="reviewer-info">
                                                        <strong class="reviewer-name"><?= htmlspecialchars($userPendingReview['reviewer_name']) ?></strong>
                                                        <span class="pending-badge">
                                                            <i class="fa fa-clock-o"></i> Chờ duyệt
                                                        </span>
                                                    </div>
                                                    <div class="review-date">
                                                        <?= date('d/m/Y', strtotime($userPendingReview['created_at'])) ?>
                                                    </div>
                                                </div>

                                                <div class="review-rating">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fa fa-star <?= $i <= $userPendingReview['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>

                                                <div class="review-content">
                                                    <h6><?= htmlspecialchars($userPendingReview['review_title']) ?></h6>
                                                    <p><?= nl2br(htmlspecialchars($userPendingReview['review_content'])) ?></p>
                                                </div>

                                                <div class="pending-notice">
                                                    <p><i class="fa fa-info-circle"></i> Đánh giá của bạn sẽ được hiển thị sau khi admin phê duyệt.</p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Danh sách đánh giá -->
                                    <div class="reviews-list">
                                        <h5>Đánh giá từ khách hàng</h5>

                                        <?php if (empty($reviews)): ?>
                                            <div class="no-reviews">
                                                <p>Chưa có đánh giá nào cho sản phẩm này.</p>
                                            </div>
                                        <?php else: ?>
                                            <?php foreach ($reviews as $review): ?>
                                                <div class="review-item">
                                                    <div class="review-header">
                                                        <div class="reviewer-info">
                                                            <strong class="reviewer-name"><?= htmlspecialchars($review['reviewer_name']) ?></strong>
                                                            <?php if ($review['is_verified_purchase']): ?>
                                                                <span class="verified-badge">
                                                                    <i class="fa fa-check-circle"></i> Đã mua hàng
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="review-date">
                                                            <?= date('d/m/Y', strtotime($review['created_at'])) ?>
                                                        </div>
                                                    </div>

                                                    <div class="review-rating">
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                            <i class="fa fa-star <?= $i <= $review['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                                        <?php endfor; ?>
                                                    </div>

                                                    <div class="review-content">
                                                        <h6><?= htmlspecialchars($review['review_title']) ?></h6>
                                                        <p><?= nl2br(htmlspecialchars($review['review_content'])) ?></p>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products Section -->
<section class="related-products-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Sản phẩm liên quan</h2>
            <p class="section-subtitle">Khám phá thêm những sản phẩm tuyệt vời khác</p>
        </div>

        <div class="products-grid">
            <div class="row">
                <?php
                $sql = 'SELECT * FROM product WHERE id_category = ' . $product['id_category'] . ' AND id != ' . $id . ' LIMIT 4';
                $relatedProducts = executeResult($sql);
                foreach ($relatedProducts as $item) {
                    echo '
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="product-card">
                            <div class="product-image">
                                <a href="single_product.php?id=' . $item['id'] . '">
                                    <img src="admin/product/' . $item['thumbnail'] . '" alt="' . $item['title'] . '">
                                </a>
                                <div class="product-overlay">
                                    <div class="overlay-actions">
                                        <a href="single_product.php?id=' . $item['id'] . '" class="action-btn">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <button class="action-btn" onclick="addToCart(' . $item['id'] . ')">
                                            <i class="fa fa-shopping-cart"></i>
                                        </button>
                                        <button class="action-btn" onclick="addToWishlist(' . $item['id'] . ')">
                                            <i class="fa fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title">
                                    <a href="single_product.php?id=' . $item['id'] . '">' . $item['title'] . '</a>
                                </h3>
                                <div class="product-price">
                                    <span class="price">' . number_format($item['price'], 0, ',', '.') . ' VNĐ</span>
                                </div>
                                <div class="product-rating">
                                    <div class="stars">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <span class="rating-count">(' . getProductRating($item["id"])["avg_rating"] . ')</span>
                                </div>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>
</section>

<!-- Product Detail Styles -->
<style>
    /* Breadcrumb Section */
    .breadcrumb-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .breadcrumb {
        background: none;
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
    }

    .breadcrumb-item a {
        color: #666;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: #d4af37;
    }

    .breadcrumb-item.active {
        color: #d4af37;
        font-weight: 600;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        content: '/';
        color: #999;
        margin: 0 8px;
    }

    /* Product Detail Section */
    .product-detail-section {
        padding: 60px 0;
        background: #fff;
    }

    .product-detail-wrapper {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    /* Product Images */
    .product-images {
        padding: 30px;
        background: #f8f9fa;
    }

    .main-image-container {
        position: relative;
        margin-bottom: 20px;
    }

    .main-image {
        position: relative;
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .main-image img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .main-image:hover img {
        transform: scale(1.05);
    }

    .image-zoom-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(212, 175, 55, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        cursor: pointer;
    }

    .main-image:hover .image-zoom-overlay {
        opacity: 1;
    }

    .image-zoom-overlay i {
        color: #fff;
        font-size: 24px;
    }

    /* Zoom Modal */
    .zoom-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(5px);
    }

    .zoom-modal-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 90%;
        max-height: 90%;
        text-align: center;
    }

    .zoom-modal img {
        max-width: 100%;
        max-height: 90vh;
        object-fit: contain;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        animation: zoomIn 0.3s ease;
    }

    @keyframes zoomIn {
        from {
            opacity: 0;
            transform: scale(0.8);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .zoom-close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .zoom-close:hover {
        color: #d4af37;
    }

    .zoom-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        border: none;
        padding: 15px 10px;
        cursor: pointer;
        font-size: 20px;
        border-radius: 5px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .zoom-nav:hover {
        background: rgba(212, 175, 55, 0.8);
        transform: translateY(-50%) scale(1.1);
    }

    .zoom-prev {
        left: 20px;
    }

    .zoom-next {
        right: 20px;
    }

    /* Responsive zoom modal */
    @media (max-width: 768px) {
        .zoom-modal-content {
            max-width: 95%;
            max-height: 80%;
        }

        .zoom-nav {
            padding: 10px 8px;
            font-size: 16px;
        }

        .zoom-prev {
            left: 10px;
        }

        .zoom-next {
            right: 10px;
        }

        .zoom-close {
            top: 15px;
            right: 20px;
            font-size: 30px;
        }
    }

    @media (max-width: 480px) {
        .zoom-nav {
            display: none;
        }

        .zoom-modal img {
            max-height: 70vh;
        }
    }

    .product-badges {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 10;
    }

    .badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-right: 8px;
    }

    .new-badge {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
    }

    .limited-badge {
        background: linear-gradient(135deg, #dc3545, #fd7e14);
        color: #fff;
    }

    /* Thumbnail Gallery */
    .thumbnail-gallery {
        margin-top: 20px;
    }

    .thumbnail-list {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .thumbnail-item {
        cursor: pointer;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        background: #fff;
    }

    .thumbnail-item.active,
    .thumbnail-item:hover {
        border-color: #d4af37;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }

    .thumbnail-item img {
        width: 100%;
        height: 80px;
        object-fit: cover;
        display: block;
    }

    /* Product Info */
    .product-info {
        padding: 40px;
    }

    .product-meta {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        min-height: 35px;
    }

    .product-meta:empty {
        display: none;
    }

    .product-category,
    .product-collection {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .product-category {
        background: rgba(212, 175, 55, 0.1);
        color: #d4af37;
    }

    .product-collection {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
    }

    .product-category a,
    .product-collection a {
        color: inherit;
        text-decoration: none;
    }

    .product-title {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        line-height: 1.3;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .stars {
        display: flex;
        gap: 3px;
    }

    .stars i {
        color: #ffc107;
        font-size: 16px;
    }

    .rating-text {
        color: #666;
        font-size: 14px;
    }

    .product-price {
        margin-bottom: 25px;
    }

    .current-price {
        font-size: 32px;
        font-weight: 700;
        color: #d4af37;
    }

    .product-description {
        margin-bottom: 30px;
        line-height: 1.6;
        color: #666;
    }

    .product-features {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 30px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #555;
        font-size: 14px;
    }

    .feature-item i {
        color: #d4af37;
        font-size: 16px;
    }

    /* Size Selection */
    .size-selection,
    .quantity-selection {
        margin-bottom: 30px;
    }

    .selection-label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
        font-size: 16px;
    }

    .size-options {
        display: flex;
        gap: 10px;
    }

    .size-options input[type="radio"] {
        display: none;
    }

    .size-option {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        background: #fff;
    }

    .size-options input[type="radio"]:checked+.size-option {
        border-color: #d4af37;
        background: #d4af37;
        color: #fff;
    }

    .size-option:hover {
        border-color: #d4af37;
        transform: translateY(-2px);
    }

    /* Quantity Selection */
    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    .qty-btn {
        width: 40px;
        height: 40px;
        border: 2px solid #e9ecef;
        background: #fff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .qty-btn:hover {
        border-color: #d4af37;
        background: #d4af37;
        color: #fff;
    }

    #quantity {
        width: 80px;
        height: 40px;
        text-align: center;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        outline: none;
    }

    #quantity:focus {
        border-color: #d4af37;
    }

    .stock-info {
        color: #666;
        font-size: 14px;
    }

    /* Action Buttons */
    .product-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 40px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 25px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        width: 200px;
    }

    .btn-add-cart {
        background: linear-gradient(135deg, #d4af37, #b8941f);
        color: #fff;
        flex: 1;
        justify-content: center;
    }

    .btn-add-cart:hover {
        background: linear-gradient(135deg, #b8941f, #d4af37);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
    }

    .btn-buy-now {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
        flex: 1;
        justify-content: center;
    }

    .btn-buy-now:hover {
        background: linear-gradient(135deg, #20c997, #28a745);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
    }

    .btn-wishlist {
        width: 50px;
        height: 50px;
        background: #fff;
        border: 2px solid #e9ecef;
        color: #666;
        justify-content: center;
        padding: 0;
    }

    .btn-wishlist:hover {
        border-color: #dc3545;
        background: #dc3545;
        color: #fff;
    }

    .btn-wishlist.active {
        background: #dc3545;
        color: #fff;
        border-color: #dc3545;
    }

    .btn-wishlist.active:hover {
        background: #c82333;
        border-color: #c82333;
    }

    .login-required {
        text-align: center;
        padding: 30px;
        background: #f8f9fa;
        border-radius: 10px;
        width: 100%;
    }

    .login-message {
        color: #666;
        margin-bottom: 20px;
        font-size: 16px;
    }

    .btn-login {
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: #fff;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #0056b3, #007bff);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
    }

    /* Product Tabs */
    .product-tabs {
        border-top: 1px solid #e9ecef;
        padding-top: 30px;
    }

    .tab-nav {
        display: flex;
        list-style: none;
        margin: 0 0 30px 0;
        padding: 0;
        border-bottom: 1px solid #e9ecef;
    }

    .tab-item {
        cursor: pointer;
        padding: 15px 20px;
        color: #666;
        font-weight: 600;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tab-item.active,
    .tab-item:hover {
        color: #d4af37;
        border-bottom-color: #d4af37;
    }

    .tab-pane {
        display: none;
    }

    .tab-pane.active {
        display: block;
    }

    .tab-pane h4 {
        color: #333;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .spec-table {
        width: 100%;
        border-collapse: collapse;
    }

    .spec-table tr {
        border-bottom: 1px solid #e9ecef;
    }

    .spec-table td {
        padding: 12px 0;
        vertical-align: top;
    }

    .spec-table td:first-child {
        font-weight: 600;
        color: #333;
        width: 30%;
    }

    .shipping-info {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .shipping-item {
        display: flex;
        gap: 15px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
        align-items: flex-start;
    }

    .shipping-item i {
        color: #d4af37;
        font-size: 20px;
        width: 24px;
        text-align: center;
        margin-top: 2px;
    }

    .shipping-item h5 {
        margin: 0 0 5px 0;
        color: #333;
        font-weight: 600;
    }

    .shipping-item p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }

    /* Related Products */
    .related-products-section {
        padding: 60px 0;
        background: #f8f9fa;
    }

    .section-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title {
        font-size: 32px;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
    }

    .section-subtitle {
        color: #666;
        font-size: 16px;
    }

    .product-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        margin-bottom: 30px;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .product-card .product-image {
        position: relative;
        overflow: hidden;
    }

    .product-card .product-image img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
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

    .action-btn {
        width: 40px;
        height: 40px;
        background: #fff;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .action-btn:hover {
        background: #d4af37;
        color: #fff;
        transform: scale(1.1);
    }

    .product-card .product-info {
        padding: 20px;
    }

    .product-card .product-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
        line-height: 1.3;
    }

    .product-card .product-title a {
        color: #333;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .product-card .product-title a:hover {
        color: #d4af37;
    }

    .product-card .product-price {
        margin-bottom: 10px;
    }

    .product-card .price {
        font-size: 18px;
        font-weight: 700;
        color: #d4af37;
    }

    .product-card .product-rating {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .product-card .stars {
        display: flex;
        gap: 2px;
    }

    .product-card .stars i {
        color: #ffc107;
        font-size: 12px;
    }

    .rating-count {
        color: #666;
        font-size: 12px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .product-detail-section {
            padding: 30px 0;
        }

        .product-images,
        .product-info {
            padding: 20px;
        }

        .product-title {
            font-size: 24px;
        }

        .current-price {
            font-size: 28px;
        }

        .btn {
            padding: 12px 20px;
            font-size: 13px;
        }
    }

    @media (max-width: 767px) {
        .product-actions {
            flex-direction: column;
        }

        .btn-add-cart,
        .btn-buy-now {
            flex: none;
        }

        .thumbnail-list {
            grid-template-columns: repeat(2, 1fr);
        }

        .size-options {
            flex-wrap: wrap;
        }

        .tab-nav {
            flex-direction: column;
        }

        .tab-item {
            border-bottom: none;
            border-left: 3px solid transparent;
        }

        .tab-item.active,
        .tab-item:hover {
            border-left-color: #d4af37;
            border-bottom-color: transparent;
        }
    }

    @media (max-width: 480px) {
        .product-features {
            flex-direction: column;
            gap: 10px;
        }

        .quantity-controls {
            justify-content: center;
        }

        .section-title {
            font-size: 24px;
        }
    }

    /* Review System Styles */
    .review-summary {
        display: flex;
        gap: 30px;
        margin-bottom: 30px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .summary-overall {
        flex: 1;
    }

    .overall-rating {
        text-align: center;
    }

    .rating-number {
        font-size: 48px;
        font-weight: 700;
        color: #d4af37;
        display: block;
        line-height: 1;
        margin-bottom: 10px;
    }

    .rating-stars {
        margin-bottom: 10px;
    }

    .rating-stars i {
        font-size: 20px;
        margin: 0 2px;
    }

    .total-reviews {
        color: #666;
        font-size: 14px;
        margin: 0;
    }

    .rating-breakdown {
        flex: 2;
    }

    .rating-bar {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    .star-label {
        width: 50px;
        font-size: 14px;
        color: #666;
    }

    .progress-bar {
        flex: 1;
        height: 8px;
        background: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: #d4af37;
        transition: width 0.3s ease;
    }

    .star-count {
        width: 30px;
        text-align: right;
        font-size: 14px;
        color: #666;
    }

    /* Review Form */
    .review-form-section {
        margin-bottom: 30px;
        padding: 20px;
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
    }

    .review-form-section h5 {
        color: #333;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .review-form .form-group {
        margin-bottom: 20px;
    }

    .review-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        gap: 5px;
        margin-bottom: 5px;
    }

    .star-rating input[type="radio"] {
        display: none;
    }

    .star-rating .star-label {
        cursor: pointer;
        color: #ddd;
        font-size: 24px;
        transition: color 0.3s ease;
    }

    .star-rating .star-label:hover,
    .star-rating .star-label:hover~.star-label {
        color: #d4af37;
    }

    .star-rating input[type="radio"]:checked~.star-label {
        color: #d4af37;
    }

    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #d4af37, #b8941f);
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #b8941f, #d4af37);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
    }

    .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* Review Notice */
    .review-notice {
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 30px;
    }

    .review-notice p {
        margin: 0;
        color: #666;
    }

    .review-notice a {
        color: #d4af37;
        text-decoration: none;
        font-weight: 600;
    }

    .review-notice a:hover {
        text-decoration: underline;
    }

    /* Reviews List */
    .reviews-list h5 {
        color: #333;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .no-reviews {
        text-align: center;
        padding: 40px;
        color: #666;
    }

    .review-item {
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        background: #fff;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .reviewer-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .reviewer-name {
        color: #333;
        font-weight: 600;
    }

    .verified-badge {
        background: #28a745;
        color: #fff;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .review-date {
        color: #666;
        font-size: 14px;
    }

    .review-rating {
        margin-bottom: 15px;
    }

    .review-rating i {
        font-size: 16px;
        margin-right: 2px;
    }

    .review-content h6 {
        color: #333;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .review-content p {
        color: #666;
        line-height: 1.6;
        margin: 0;
    }

    /* User Pending Review */
    .user-pending-review {
        margin-bottom: 30px;
    }

    .user-pending-review h5 {
        color: #d4af37;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .pending-review {
        border: 2px solid #d4af37;
        background: linear-gradient(135deg, #fff9e6, #fff);
    }

    .pending-badge {
        background: #d4af37;
        color: #fff;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .pending-notice {
        margin-top: 15px;
        padding: 10px;
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 5px;
        text-align: center;
    }

    .pending-notice p {
        margin: 0;
        color: #856404;
        font-size: 14px;
    }

    /* Responsive Design for Reviews */
    @media (max-width: 768px) {
        .review-summary {
            flex-direction: column;
            gap: 20px;
        }

        .rating-bar {
            gap: 10px;
        }

        .star-label {
            width: 40px;
        }

        .review-header {
            flex-direction: column;
            gap: 10px;
        }

        .reviewer-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
    }
</style>

<!-- JavaScript -->
<script>
    // Global variables for zoom functionality
    let currentZoomIndex = 0;
    const productImages = [
        'admin/product/<?= $product['thumbnail'] ?>',
        'admin/product/<?= $product['thumbnail_1'] ?>',
        'admin/product/<?= $product['thumbnail_2'] ?>',
        'admin/product/<?= $product['thumbnail_3'] ?>',
        'admin/product/<?= $product['thumbnail_4'] ?>',
        'admin/product/<?= $product['thumbnail_5'] ?>'
    ];

    // Change main image
    function changeMainImage(imageSrc) {
        document.getElementById('mainImage').src = imageSrc;

        // Update active thumbnail
        document.querySelectorAll('.thumbnail-item').forEach(item => {
            item.classList.remove('active');
        });
        event.target.closest('.thumbnail-item').classList.add('active');

        // Update zoom overlay click handler
        const zoomOverlay = document.querySelector('.image-zoom-overlay');
        zoomOverlay.onclick = function() {
            openZoomModal(imageSrc);
        };
    }

    // Zoom functionality
    function openZoomModal(imageSrc) {
        const modal = document.getElementById('zoomModal');
        const zoomImage = document.getElementById('zoomImage');

        // Find current image index
        currentZoomIndex = productImages.indexOf(imageSrc);
        if (currentZoomIndex === -1) currentZoomIndex = 0;

        // Show modal first
        modal.style.display = 'block';

        // Prevent body scroll
        document.body.style.overflow = 'hidden';

        // Add keyboard event listeners
        document.addEventListener('keydown', handleZoomKeyboard);

        // Load image with error handling
        zoomImage.onload = function() {
            // Image loaded successfully
        };

        zoomImage.onerror = function() {
            // Handle image load error
            zoomImage.src = 'images/placeholder.jpg'; // Fallback image
            showNotification('Không thể tải ảnh. Vui lòng thử lại!', 'error');
        };

        zoomImage.src = imageSrc;
    }

    function closeZoomModal() {
        const modal = document.getElementById('zoomModal');
        modal.style.display = 'none';

        // Restore body scroll
        document.body.style.overflow = 'auto';

        // Remove keyboard event listeners
        document.removeEventListener('keydown', handleZoomKeyboard);
    }

    function changeZoomImage(direction) {
        currentZoomIndex += direction;

        // Loop through images
        if (currentZoomIndex >= productImages.length) {
            currentZoomIndex = 0;
        } else if (currentZoomIndex < 0) {
            currentZoomIndex = productImages.length - 1;
        }

        const zoomImage = document.getElementById('zoomImage');
        zoomImage.src = productImages[currentZoomIndex];
    }

    function handleZoomKeyboard(e) {
        switch (e.key) {
            case 'Escape':
                closeZoomModal();
                break;
            case 'ArrowLeft':
                changeZoomImage(-1);
                break;
            case 'ArrowRight':
                changeZoomImage(1);
                break;
        }
    }

    // Close modal when clicking outside
    document.getElementById('zoomModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeZoomModal();
        }
    });

    // Quantity controls
    function increaseQty() {
        const qtyInput = document.getElementById('quantity');
        const max = parseInt(qtyInput.getAttribute('max'));
        let current = parseInt(qtyInput.value);

        if (current < max) {
            qtyInput.value = current + 1;
            updatePrice();
        }
    }

    function decreaseQty() {
        const qtyInput = document.getElementById('quantity');
        let current = parseInt(qtyInput.value);

        if (current > 1) {
            qtyInput.value = current - 1;
            updatePrice();
        }
    }

    // Update price based on quantity
    function updatePrice() {
        const basePrice = parseFloat(document.querySelector('.original-price').textContent);
        const quantity = parseInt(document.getElementById('quantity').value);
        const totalPrice = basePrice * quantity;

        document.getElementById('displayPrice').textContent = totalPrice.toLocaleString('vi-VN') + ' VNĐ';
    }

    // Update max quantity when size changes
    document.querySelectorAll('input[name="size"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const maxQty = this.dataset.qty;
            document.getElementById('quantity').max = maxQty;
            document.getElementById('available-stock').textContent = maxQty;
            if (parseInt(document.getElementById('quantity').value) > maxQty) {
                document.getElementById('quantity').value = maxQty;
            }
        });
    });

    // Tab functionality
    document.querySelectorAll('.tab-item').forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');

            // Remove active class from all tabs and panes
            document.querySelectorAll('.tab-item').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));

            // Add active class to clicked tab and corresponding pane
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });

    // Cart functions
    function addToCart(id) {
        const quantity = document.getElementById('quantity').value;
        const size = document.querySelector('input[name="size"]:checked')?.value || 'M';
        const selectedRadio = document.querySelector('input[name="size"]:checked');
        const maxQty = selectedRadio ? selectedRadio.dataset.qty : 0;
        if (quantity > maxQty) {
            alert('Số lượng vượt quá tồn kho cho size này');
            return;
        }

        $.post('api/cookie.php', {
            'action': 'add',
            'id': id,
            'num': quantity,
            'size': size
        }, function(data) {
            // Show success message
            showNotification('Đã thêm sản phẩm vào giỏ hàng!', 'success');
            setTimeout(() => location.reload(), 1000);
        });
    }

    function buyNow(id) {
        const quantity = document.getElementById('quantity').value;
        const size = document.querySelector('input[name="size"]:checked')?.value || 'M';
        const selectedRadio = document.querySelector('input[name="size"]:checked');
        const maxQty = selectedRadio ? selectedRadio.dataset.qty : 0;
        if (quantity > maxQty) {
            alert('Số lượng vượt quá tồn kho cho size này');
            return;
        }

        $.post('api/cookie.php', {
            'action': 'add',
            'id': id,
            'num': quantity,
            'size': size
        }, function(data) {
            location.assign("checkout_product.php");
        });
    }

    function addToWishlist(id) {
        $.post('api/wishlist.php', {
            'action': 'toggle',
            'product_id': id
        }, function(data) {
            // Handle both JSON string and object responses
            const response = typeof data === 'string' ? JSON.parse(data) : data;
            if (response.success) {
                showNotification(response.message, 'success');

                // Update wishlist button appearance
                const wishlistBtn = document.querySelector('.btn-wishlist');
                if (response.action === 'added') {
                    wishlistBtn.classList.add('active');
                    wishlistBtn.innerHTML = '<i class="fa fa-heart"></i>';
                } else {
                    wishlistBtn.classList.remove('active');
                    wishlistBtn.innerHTML = '<i class="fa fa-heart-o"></i>';
                }

                // Update header wishlist count if header functions exist
                if (typeof updateWishlistCount === 'function') {
                    updateWishlistCount(response.wishlist_count);
                }

                setTimeout(() => location.reload(), 1500);
            } else {
                showNotification(response.message, 'error');
            }
        }).fail(function() {
            showNotification('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
        });
    }

    // Notification function
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="fa fa-check-circle"></i>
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
            animation: slideIn 0.3s ease;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Add animation keyframes
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);

    // Check if product is in wishlist on page load
    $(document).ready(function() {
        <?php if (isset($_COOKIE['tendangnhap'])): ?>
            $.get('api/wishlist.php', {
                'action': 'check',
                'product_id': <?= $id ?>
            }, function(data) {
                // Handle both JSON string and object responses
                const response = typeof data === 'string' ? JSON.parse(data) : data;
                if (response.success && response.in_wishlist) {
                    const wishlistBtn = document.querySelector('.btn-wishlist');
                    if (wishlistBtn) {
                        wishlistBtn.classList.add('active');
                        wishlistBtn.innerHTML = '<i class="fa fa-heart"></i>';
                    }
                }
            });
        <?php endif; ?>
    });

    // Handle review form submission
    document.getElementById('reviewForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        formData.append('product_id', <?= $id ?>);

        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Đang gửi...';
        submitBtn.disabled = true;

        fetch('api/review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    // Reset form
                    this.reset();
                    // Reset star rating
                    document.querySelectorAll('input[name="rating"]').forEach(radio => {
                        radio.checked = false;
                    });
                    // Reload page after delay to show new review
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
            })
            .finally(() => {
                // Reset button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
    });
</script>

<?php require_once('Layout/footer.php'); ?>