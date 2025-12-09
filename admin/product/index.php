<?php
$page_title = 'Quản Lý Sản Phẩm';
$current_page = 'product';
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
                            <i class="bi bi-bag-heart me-2"></i>
                            Quản Lý Sản Phẩm
                        </h1>
                        <p class="text-white-50 mb-0">Tổng quan và quản lý tất cả sản phẩm</p>
                    </div>
                    <div class="col-auto">
                        <a href="add.php" class="btn btn-light btn-lg shadow">
                            <i class="bi bi-plus-circle me-2"></i>
                            Thêm Sản Phẩm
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Sản Phẩm</span>
                        <span class="h2 font-bold mb-0 text-primary">
                            <?php
                            $sql = "SELECT * FROM `product`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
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

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Khách Hàng</span>
                        <span class="h2 font-bold mb-0 text-success">
                            <?php
                            $sql = "SELECT * FROM `user`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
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

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Đơn Hàng</span>
                        <span class="h2 font-bold mb-0 text-info">
                            <?php
                            $sql = "SELECT * FROM `order_details`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Danh Mục</span>
                        <span class="h2 font-bold mb-0 text-warning">
                            <?php
                            $sql = "SELECT * FROM `category`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-warning text-white text-xl rounded-3">
                            <i class="bi bi-tags"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Products Grid -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white border-0 py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>
                            Danh Sách Sản Phẩm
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
                                        echo 'Trang: ' . $pg;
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

            <!-- Filter Section -->
            <div class="card-body border-bottom bg-light">
                <form method="GET" action="" id="filterForm">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-search me-1"></i>Tìm kiếm
                            </label>
                            <input type="text" class="form-control" name="search"
                                placeholder="Tên sản phẩm..."
                                value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        </div>

                        <!-- Category Filter -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-tags me-1"></i>Danh mục
                            </label>
                            <select class="form-select" name="category">
                                <option value="">Tất cả danh mục</option>
                                <?php
                                $categorySql = "SELECT * FROM category ORDER BY name";
                                $categories = executeResult($categorySql);
                                foreach ($categories as $cat) {
                                    $selected = (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : '';
                                    echo '<option value="' . $cat['id'] . '" ' . $selected . '>' . $cat['name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Collection Filter -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-collection me-1"></i>Thương hiệu
                            </label>
                            <select class="form-select" name="collection">
                                <option value="">Tất cả thương hiệu</option>
                                <?php
                                $collectionSql = "SELECT * FROM collections ORDER BY name";
                                $collections = executeResult($collectionSql);
                                foreach ($collections as $col) {
                                    $selected = (isset($_GET['collection']) && $_GET['collection'] == $col['id']) ? 'selected' : '';
                                    echo '<option value="' . $col['id'] . '" ' . $selected . '>' . $col['name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-currency-dollar me-1"></i>Khoảng giá
                            </label>
                            <select class="form-select" name="price_range">
                                <option value="">Tất cả giá</option>
                                <option value="0-200000" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '0-200000') ? 'selected' : '' ?>>Dưới 200k</option>
                                <option value="200000-500000" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '200000-500000') ? 'selected' : '' ?>>200k - 500k</option>
                                <option value="500000-1000000" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '500000-1000000') ? 'selected' : '' ?>>500k - 1M</option>
                                <option value="1000000-999999999" <?= (isset($_GET['price_range']) && $_GET['price_range'] == '1000000-999999999') ? 'selected' : '' ?>>Trên 1M</option>
                            </select>
                        </div>

                        <!-- Stock Status -->
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-box-seam me-1"></i>Tồn kho
                            </label>
                            <select class="form-select" name="stock_status">
                                <option value="">Tất cả</option>
                                <option value="in_stock" <?= (isset($_GET['stock_status']) && $_GET['stock_status'] == 'in_stock') ? 'selected' : '' ?>>Còn hàng</option>
                                <option value="low_stock" <?= (isset($_GET['stock_status']) && $_GET['stock_status'] == 'low_stock') ? 'selected' : '' ?>>Ít hàng</option>
                                <option value="out_of_stock" <?= (isset($_GET['stock_status']) && $_GET['stock_status'] == 'out_of_stock') ? 'selected' : '' ?>>Hết hàng</option>
                            </select>
                        </div>

                        <!-- Sort -->
                        <div class="col-md-1">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-sort-down me-1"></i>Sắp xếp
                            </label>
                            <select class="form-select" name="sort">
                                <option value="id_desc" <?= (!isset($_GET['sort']) || $_GET['sort'] == 'id_desc') ? 'selected' : '' ?>>Mới nhất</option>
                                <option value="id_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'id_asc') ? 'selected' : '' ?>>Cũ nhất</option>
                                <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>Giá tăng</option>
                                <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>Giá giảm</option>
                                <option value="name_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'name_asc') ? 'selected' : '' ?>>Tên A-Z</option>
                                <option value="name_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'name_desc') ? 'selected' : '' ?>>Tên Z-A</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="bi bi-funnel me-1"></i>Lọc
                                    </button>
                                    <a href="index.php" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-arrow-clockwise me-1"></i>Làm mới
                                    </a>
                                </div>
                                <div class="text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Hiển thị <strong id="resultCount">0</strong> sản phẩm
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body p-4">
                <div class="row g-4">
                    <?php
                    // Lấy danh sách Sản Phẩm với bộ lọc
                    try {
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;
                        }
                        $limit = 8; // Tăng số sản phẩm hiển thị cho grid
                        $start = ($page - 1) * $limit;

                        // Xây dựng câu query với bộ lọc
                        $whereConditions = [];
                        $params = [];

                        // Base query
                        $sql = "SELECT product.*, category.name as category_name, collections.name as collection_name 
                                FROM product 
                                LEFT JOIN category ON product.id_category = category.id 
                                LEFT JOIN collections ON product.id_sanpham = collections.id";

                        // Search filter
                        if (isset($_GET['search']) && !empty($_GET['search'])) {
                            $search = trim($_GET['search']);
                            $whereConditions[] = "(product.title LIKE ? OR product.content LIKE ?)";
                            $params[] = "%$search%";
                            $params[] = "%$search%";
                        }

                        // Category filter
                        if (isset($_GET['category']) && !empty($_GET['category'])) {
                            $whereConditions[] = "product.id_category = ?";
                            $params[] = $_GET['category'];
                        }

                        // Collection filter
                        if (isset($_GET['collection']) && !empty($_GET['collection'])) {
                            $whereConditions[] = "product.id_sanpham = ?";
                            $params[] = $_GET['collection'];
                        }

                        // Price range filter
                        if (isset($_GET['price_range']) && !empty($_GET['price_range'])) {
                            $priceRange = explode('-', $_GET['price_range']);
                            if (count($priceRange) == 2) {
                                $whereConditions[] = "product.price BETWEEN ? AND ?";
                                $params[] = $priceRange[0];
                                $params[] = $priceRange[1];
                            }
                        }

                        // Stock status filter
                        if (isset($_GET['stock_status']) && !empty($_GET['stock_status'])) {
                            switch ($_GET['stock_status']) {
                                case 'in_stock':
                                    $whereConditions[] = "product.number > 10";
                                    break;
                                case 'low_stock':
                                    $whereConditions[] = "product.number BETWEEN 1 AND 10";
                                    break;
                                case 'out_of_stock':
                                    $whereConditions[] = "product.number = 0";
                                    break;
                            }
                        }

                        // Add WHERE clause if there are conditions
                        if (!empty($whereConditions)) {
                            $sql .= " WHERE " . implode(" AND ", $whereConditions);
                        }

                        // Sorting
                        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_desc';
                        switch ($sort) {
                            case 'id_asc':
                                $sql .= " ORDER BY product.id ASC";
                                break;
                            case 'price_asc':
                                $sql .= " ORDER BY product.price ASC";
                                break;
                            case 'price_desc':
                                $sql .= " ORDER BY product.price DESC";
                                break;
                            case 'name_asc':
                                $sql .= " ORDER BY product.title ASC";
                                break;
                            case 'name_desc':
                                $sql .= " ORDER BY product.title DESC";
                                break;
                            default:
                                $sql .= " ORDER BY product.id DESC";
                                break;
                        }

                        // Add limit
                        $sql .= " LIMIT $start, $limit";

                        // Execute query with parameters
                        if (!empty($params)) {
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            mysqli_set_charset($conn, 'UTF8');

                            $stmt = mysqli_prepare($conn, $sql);
                            if ($stmt) {
                                // Determine parameter types
                                $types = '';
                                foreach ($params as $param) {
                                    if (is_int($param)) {
                                        $types .= 'i';
                                    } elseif (is_float($param)) {
                                        $types .= 'd';
                                    } else {
                                        $types .= 's';
                                    }
                                }

                                mysqli_stmt_bind_param($stmt, $types, ...$params);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);

                                $productList = [];
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $productList[] = $row;
                                }

                                mysqli_stmt_close($stmt);
                            } else {
                                $productList = executeResult($sql);
                            }
                            mysqli_close($conn);
                        } else {
                            $productList = executeResult($sql);
                        }

                        foreach ($productList as $item) {
                            $stockBadge = $item['number'] > 10 ? 'bg-success' : ($item['number'] > 0 ? 'bg-warning' : 'bg-danger');
                            $stockText = $item['number'] > 10 ? 'Còn hàng' : ($item['number'] > 0 ? 'Ít hàng' : 'Hết hàng');

                            echo '<div class="col-xl-3 col-lg-4 col-md-6">
                                            <div class="card product-card h-100 border-0 shadow-sm">
                                                <div class="position-relative">
                                                    <img src="' . $item['thumbnail'] . '" 
                                                         class="card-img-top product-image" 
                                                         alt="' . htmlspecialchars($item['title']) . '"
                                                         style="height: 400px; object-fit: cover; cursor: pointer;"
                                                         onclick="showProductPreview(' . $item['id'] . ')">
                                                    
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span class="badge ' . $stockBadge . ' rounded-pill">
                                                            ' . $item['number'] . ' sản phẩm
                                                        </span>
                                                    </div>
                                                    
                                                    <div class="position-absolute top-0 start-0 m-2">
                                                        <span class="badge bg-dark rounded-pill">
                                                            #' . $item['id'] . '
                                                        </span>
                                                    </div>
                                                </div>
                                                
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <span class="badge bg-primary rounded-pill">' . $item['category_name'] . '</span>
                                                        <span class="badge bg-info rounded-pill">' . $item['collection_name'] . '</span>
                                                    </div>
                                                    
                                                    <h6 class="card-title mb-2 text-truncate" title="' . htmlspecialchars($item['title']) . '">
                                                        ' . $item['title'] . '
                                                    </h6>
                                                    
                                                    <p class="card-text text-muted small mb-3" style="height: 3rem; overflow: hidden;">
                                                        ' . substr(strip_tags($item['content']), 0, 100) . '...
                                                    </p>
                                                    ';
                            $sizeSql = "SELECT s.name, ps.quantity FROM product_sizes ps JOIN sizes s ON ps.size_id = s.id WHERE ps.product_id = " . $item['id'] . " ORDER BY s.name";
                            $sizes = executeResult($sizeSql);
                            if (!empty($sizes)) {
                                $sizeStr = [];
                                foreach ($sizes as $sz) {
                                    $sizeStr[] = $sz['name'] . '(' . $sz['quantity'] . ')';
                                }
                                echo '<div class="mb-3">
                                                            <span class="badge bg-secondary w-100 text-start">
                                                                <i class="bi bi-arrows-fullscreen me-1"></i>Sizes: ' . implode(', ', $sizeStr) . '
                                                            </span>
                                                            <style>
                                                                .bg-secondary {
                                                                    background-color:rgb(12, 34, 59) !important;
                                                                }
                                                            </style>
                                                        </div>';
                            } else {
                                echo '<div class="mb-3">
                                                            <span class="badge bg-warning w-100 text-start">
                                                                <i class="bi bi-exclamation-triangle me-1"></i>Chưa có size
                                                            </span>
                                                        </div>';
                            }
                            echo '
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span class="h6 text-success mb-0">
                                                                ' . number_format($item['price'], 0, ',', '.') . ' VNĐ
                                                            </span>
                                                        </div>
                                                        <div class="btn-group" role="group">
                                                            <button class="btn btn-outline-primary btn-sm" 
                                                                    onclick="showProductPreview(' . $item['id'] . ')" 
                                                                    title="Xem chi tiết">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                            <a href="add.php?id=' . $item['id'] . '" 
                                                               class="btn btn-warning btn-sm" 
                                                               title="Chỉnh sửa">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <button class="btn btn-danger btn-sm" 
                                                                    onclick="deleteProduct(' . $item['id'] . ')" 
                                                                    title="Xóa">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>';
                        }

                        // Nếu không có sản phẩm
                        if (empty($productList)) {
                            echo '<div class="col-12">
                                            <div class="text-center py-5">
                                                <i class="bi bi-box-seam text-muted" style="font-size: 4rem;"></i>
                                                <h5 class="text-muted mt-3">Chưa có sản phẩm nào</h5>
                                                <p class="text-muted">Hãy thêm sản phẩm đầu tiên của bạn</p>
                                                <a href="add.php" class="btn btn-primary">
                                                    <i class="bi bi-plus-circle me-2"></i>Thêm Sản Phẩm
                                                </a>
                                            </div>
                                        </div>';
                        }
                    } catch (Exception $e) {
                        echo '<div class="col-12">
                                        <div class="alert alert-danger" role="alert">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            Lỗi: ' . $e->getMessage() . '
                                        </div>
                                    </div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Pagination -->
            <div class="card-footer bg-white border-0 py-4">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <?php
                        // Count total products with current filters
                        $countSql = "SELECT COUNT(*) as total FROM product 
                                    LEFT JOIN category ON product.id_category = category.id 
                                    LEFT JOIN collections ON product.id_sanpham = collections.id";

                        // Apply same filters to count query
                        if (!empty($whereConditions)) {
                            $countSql .= " WHERE " . implode(" AND ", $whereConditions);
                        }

                        // Execute count query
                        if (!empty($params)) {
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            mysqli_set_charset($conn, 'UTF8');

                            $stmt = mysqli_prepare($conn, $countSql);
                            if ($stmt) {
                                // Determine parameter types
                                $types = '';
                                foreach ($params as $param) {
                                    if (is_int($param)) {
                                        $types .= 'i';
                                    } elseif (is_float($param)) {
                                        $types .= 'd';
                                    } else {
                                        $types .= 's';
                                    }
                                }

                                mysqli_stmt_bind_param($stmt, $types, ...$params);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);
                                $totalRow = mysqli_fetch_assoc($result);
                                $totalProducts = $totalRow['total'];
                                mysqli_stmt_close($stmt);
                            } else {
                                $totalResult = executeSingleResult($countSql);
                                $totalProducts = $totalResult['total'];
                            }
                            mysqli_close($conn);
                        } else {
                            $totalResult = executeSingleResult($countSql);
                            $totalProducts = $totalResult['total'];
                        }

                        $totalPages = ceil($totalProducts / $limit);

                        // Build pagination URL with current filters
                        $currentParams = $_GET;
                        unset($currentParams['page']); // Remove page from current params

                        // Previous page
                        if ($page > 1) {
                            $prevParams = $currentParams;
                            $prevParams['page'] = $page - 1;
                            $prevUrl = '?' . http_build_query($prevParams);
                            echo '<li class="page-item">
                                    <a class="page-link" href="' . $prevUrl . '" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                  </li>';
                        }

                        // Page numbers
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);

                        for ($i = $startPage; $i <= $endPage; $i++) {
                            $active = ($i == $page) ? 'active' : '';
                            $pageParams = $currentParams;
                            $pageParams['page'] = $i;
                            $pageUrl = '?' . http_build_query($pageParams);

                            echo '<li class="page-item ' . $active . '">
                                    <a class="page-link" href="' . $pageUrl . '">' . $i . '</a>
                                  </li>';
                        }

                        // Next page
                        if ($page < $totalPages) {
                            $nextParams = $currentParams;
                            $nextParams['page'] = $page + 1;
                            $nextUrl = '?' . http_build_query($nextParams);
                            echo '<li class="page-item">
                                    <a class="page-link" href="' . $nextUrl . '" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                  </li>';
                        }
                        ?>
                    </ul>
                </nav>

                <!-- Results info -->
                <div class="text-center mt-3">
                    <small class="text-muted">
                        Hiển thị <?= ($start + 1) ?> - <?= min($start + $limit, $totalProducts) ?>
                        trong tổng số <?= $totalProducts ?> sản phẩm
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Product Preview Modal -->
<div class="modal fade" id="productPreviewModal" tabindex="-1" aria-labelledby="productPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <i class="bi bi-eye-fill text-primary me-2"></i>
                    <h5 class="modal-title" id="productPreviewModalLabel">Chi Tiết Sản Phẩm</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Image Carousel -->
                    <div class="col-lg-6">
                        <div id="productImageCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                            <div class="carousel-inner rounded-3" id="carouselImages">
                                <!-- Dynamic images will be loaded here -->
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#productImageCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#productImageCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>

                        <!-- Thumbnail Navigation -->
                        <div class="row g-2 mt-3" id="thumbnailNav">
                            <!-- Dynamic thumbnails will be loaded here -->
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="col-lg-6">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-primary" id="modalCategory"></span>
                                <span class="badge bg-info" id="modalCollection"></span>
                            </div>

                            <h3 class="mb-3" id="modalTitle"></h3>

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="card bg-light border-0">
                                        <div class="card-body text-center py-3">
                                            <h4 class="text-success mb-1" id="modalPrice"></h4>
                                            <small class="text-muted">Giá bán</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card bg-light border-0">
                                        <div class="card-body text-center py-3">
                                            <h4 class="mb-1" id="modalStock"></h4>
                                            <small class="text-muted">Tồn kho</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h6 class="mb-2">
                                    <i class="bi bi-info-circle me-1"></i>Thông tin chi tiết
                                </h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td width="30%" class="text-muted">ID:</td>
                                        <td><span class="badge bg-dark" id="modalId"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Danh mục:</td>
                                        <td id="modalCategoryText"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Thương hiệu:</td>
                                        <td id="modalCollectionText"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Ngày tạo:</td>
                                        <td id="modalCreated"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Cập nhật:</td>
                                        <td id="modalUpdated"></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="mb-4">
                                <h6 class="mb-2">
                                    <i class="bi bi-card-text me-1"></i>Mô tả sản phẩm
                                </h6>
                                <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                                    <div id="modalContent"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <div class="d-flex justify-content-between w-100">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Đóng
                    </button>
                    <div class="btn-group">
                        <button type="button" class="btn btn-warning" id="modalEditBtn">
                            <i class="bi bi-pencil me-1"></i>Chỉnh Sửa
                        </button>
                        <button type="button" class="btn btn-danger" id="modalDeleteBtn">
                            <i class="bi bi-trash me-1"></i>Xóa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .product-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .product-image {
        transition: all 0.3s ease;
    }

    .product-image:hover {
        transform: scale(1.05);
    }

    .card-img-top {
        transition: transform 0.3s ease;
    }

    .product-card:hover .card-img-top {
        transform: scale(1.02);
    }

    .modal-xl {
        max-width: 1200px;
    }

    .carousel-item img {
        height: 350px;
        object-fit: cover;
        border-radius: 0.5rem;
        margin: 0 auto;
        display: block;
    }

    .thumbnail-nav img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        cursor: pointer;
        opacity: 0.7;
        transition: all 0.3s ease;
    }

    .thumbnail-nav img:hover,
    .thumbnail-nav img.active {
        opacity: 1;
        transform: scale(1.1);
        border: 2px solid #007bff;
    }

    .hover-lift:hover {
        transform: translateY(-2px);
    }

    .badge {
        font-size: 0.75rem;
    }

    .card-text {
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Filter styles */
    .form-label {
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    .form-select,
    .form-control {
        font-size: 0.875rem;
        border-radius: 0.5rem;
        border: 1px solid #e9ecef;
        transition: all 0.2s ease;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .btn-sm {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
        border-radius: 0.5rem;
    }

    /* Filter section styling */
    .card-body.border-bottom {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 2px solid #dee2e6 !important;
    }

    /* Active filter indicator */
    .form-select:not([value=""]):not([value="0"]),
    .form-control:not([value=""]) {
        background-color: #e3f2fd;
        border-color: #2196f3;
    }

    /* Loading animation */
    .btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* Responsive filter adjustments */
    @media (max-width: 768px) {
        .modal-xl {
            max-width: 95%;
            margin: 1rem;
        }

        .carousel-item img {
            height: 220px;
        }

        /* Stack filters vertically on mobile */
        .col-md-1,
        .col-md-2,
        .col-md-3 {
            margin-bottom: 1rem;
        }

        /* Make filter buttons full width on mobile */
        .btn-sm {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }

    @media (max-width: 576px) {

        /* Further mobile optimizations */
        .card-body.border-bottom {
            padding: 1rem;
        }

        .form-label {
            font-size: 0.8rem;
        }

        .form-select,
        .form-control {
            font-size: 0.8rem;
        }
    }
</style>

<script type="text/javascript">
    function deleteProduct(id) {
        Swal.fire({
            title: 'Bạn có chắc chắn?',
            text: "Bạn có muốn xoá sản phẩm này không?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Xoá',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                //ajax - lenh post
                $.post('ajax.php', {
                    'id': id,
                    'action': 'delete'
                }, function(data) {
                    Swal.fire('Đã xoá!', 'Sản phẩm đã được xoá.', 'success')
                        .then(() => {
                            location.reload();
                        });
                })
            }
        });
    }

    function showProductPreview(productId) {
        // Show loading state
        Swal.fire({
            title: 'Đang tải...',
            text: 'Vui lòng chờ',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Fetch product details via AJAX
        $.ajax({
            url: 'get_product_details.php',
            method: 'GET',
            data: {
                id: productId
            },
            dataType: 'json',
            success: function(product) {
                Swal.close();

                // Populate modal with product data
                $('#modalId').text('#' + product.id);
                $('#modalTitle').text(product.title);
                $('#modalPrice').text(new Intl.NumberFormat('vi-VN').format(product.price) + ' VNĐ');
                $('#modalStock').text(product.number);
                $('#modalCategory').text(product.category_name);
                $('#modalCollection').text(product.collection_name);
                $('#modalCategoryText').text(product.category_name);
                $('#modalCollectionText').text(product.collection_name);
                $('#modalContent').html(product.content || 'Chưa có mô tả');
                $('#modalCreated').text(product.created_at ? new Date(product.created_at).toLocaleDateString('vi-VN') : 'N/A');
                $('#modalUpdated').text(product.updated_at ? new Date(product.updated_at).toLocaleDateString('vi-VN') : 'N/A');

                // Update stock color based on quantity
                const stockElement = $('#modalStock');
                stockElement.removeClass('text-success text-warning text-danger');
                if (product.number > 10) {
                    stockElement.addClass('text-success');
                } else if (product.number > 0) {
                    stockElement.addClass('text-warning');
                } else {
                    stockElement.addClass('text-danger');
                }

                // Build image carousel
                const images = [
                    product.thumbnail,
                    product.thumbnail_1,
                    product.thumbnail_2,
                    product.thumbnail_3,
                    product.thumbnail_4,
                    product.thumbnail_5
                ].filter(img => img && img.trim() !== '');

                let carouselHTML = '';
                let thumbnailHTML = '';

                images.forEach((img, index) => {
                    const activeClass = index === 0 ? 'active' : '';
                    carouselHTML += `
                            <div class="carousel-item ${activeClass}">
                                <img src="${img}" class="d-block w-100" alt="Product Image ${index + 1}">
                            </div>
                        `;

                    thumbnailHTML += `
                            <div class="col-2">
                                <img src="${img}" class="img-fluid rounded thumbnail-nav ${activeClass}" 
                                     onclick="goToSlide(${index})" alt="Thumbnail ${index + 1}">
                            </div>
                        `;
                });

                $('#carouselImages').html(carouselHTML);
                $('#thumbnailNav').html(thumbnailHTML);

                // Initialize carousel with proper settings
                carousel = new bootstrap.Carousel(document.getElementById('productImageCarousel'), {
                    interval: 4000,
                    ride: 'carousel'
                });

                // Add event listeners for carousel controls
                $('.carousel-control-prev, .carousel-control-next').off('click').on('click', function() {
                    pauseCarouselOnInteraction();
                });

                // Pause on hover and resume when leave
                $('#productImageCarousel').off('mouseenter mouseleave').on({
                    'mouseenter': function() {
                        carousel.pause();
                        clearTimeout(carouselPauseTimeout);
                    },
                    'mouseleave': function() {
                        carouselPauseTimeout = setTimeout(function() {
                            carousel.cycle();
                        }, 1000);
                    }
                });

                // Set up modal buttons
                $('#modalEditBtn').off('click').on('click', function() {
                    window.location.href = 'add.php?id=' + productId;
                });

                $('#modalDeleteBtn').off('click').on('click', function() {
                    $('#productPreviewModal').modal('hide');
                    deleteProduct(productId);
                });

                // Show modal
                $('#productPreviewModal').modal('show');
            },
            error: function() {
                Swal.fire('Lỗi!', 'Không thể tải thông tin sản phẩm', 'error');
            }
        });
    }

    let carouselPauseTimeout;
    let carousel;

    function goToSlide(slideIndex) {
        // Update carousel
        carousel = carousel || new bootstrap.Carousel(document.getElementById('productImageCarousel'));

        // Pause carousel when user interacts
        carousel.pause();
        carousel.to(slideIndex);

        // Update thumbnail active state
        $('.thumbnail-nav').removeClass('active');
        $('.thumbnail-nav').eq(slideIndex).addClass('active');

        // Clear previous timeout
        clearTimeout(carouselPauseTimeout);

        // Resume carousel after 3 seconds of no interaction
        carouselPauseTimeout = setTimeout(function() {
            carousel.cycle();
        }, 3000);
    }

    function pauseCarouselOnInteraction() {
        if (carousel) {
            carousel.pause();
            clearTimeout(carouselPauseTimeout);

            // Resume after 2 seconds of no interaction
            carouselPauseTimeout = setTimeout(function() {
                carousel.cycle();
            }, 2000);
        }
    }

    // Add hover effects to cards
    $(document).ready(function() {
        $('.product-card').hover(
            function() {
                $(this).addClass('shadow-lg');
            },
            function() {
                $(this).removeClass('shadow-lg');
            }
        );
    });

    // Update result count
    function updateResultCount() {
        const productCards = document.querySelectorAll('.product-card');
        const resultCountElement = document.getElementById('resultCount');
        if (resultCountElement) {
            resultCountElement.textContent = productCards.length;
        }
    }

    // Auto-submit form on select change
    $(document).ready(function() {
        // Auto-submit when category, collection, price_range, stock_status, or sort changes
        $('select[name="category"], select[name="collection"], select[name="price_range"], select[name="stock_status"], select[name="sort"]').on('change', function() {
            $('#filterForm').submit();
        });

        // Update result count on page load
        updateResultCount();

        // Add loading state to filter form
        $('#filterForm').on('submit', function() {
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();
            submitBtn.html('<i class="bi bi-hourglass-split me-1"></i>Đang lọc...');
            submitBtn.prop('disabled', true);

            // Re-enable after a short delay (in case of error)
            setTimeout(function() {
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            }, 3000);
        });

        // Add keyboard shortcut for search
        $('input[name="search"]').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                $('#filterForm').submit();
            }
        });

        // Clear search with Escape key
        $('input[name="search"]').on('keydown', function(e) {
            if (e.which === 27) { // Escape key
                $(this).val('');
                $('#filterForm').submit();
            }
        });

        // Display alert messages from session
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
</script>