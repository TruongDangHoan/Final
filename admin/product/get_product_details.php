<?php
header("Content-Type: application/json; charset=UTF-8");
require_once('../database/dbhelper.php');

// Kiểm tra session admin
session_start();
if (!isset($_COOKIE['tendangnhap_admin'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Kiểm tra có ID sản phẩm không
if (!isset($_GET['id']) || empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing product ID']);
    exit;
}

$productId = intval($_GET['id']);

try {
    // Truy vấn thông tin sản phẩm với join bảng category và collections
    $sql = "SELECT 
                product.*, 
                category.name as category_name, 
                collections.name as collection_name 
            FROM product 
            LEFT JOIN category ON product.id_category = category.id 
            LEFT JOIN collections ON product.id_sanpham = collections.id 
            WHERE product.id = ?";

    // Sử dụng prepared statement để tránh SQL injection
    $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
    if (!$conn) {
        throw new Exception("Không thể kết nối database");
    }

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        throw new Exception("Lỗi prepare statement");
    }

    mysqli_stmt_bind_param($stmt, "i", $productId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        throw new Exception("Lỗi thực thi query");
    }

    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
        exit;
    }

    // Làm sạch dữ liệu và chuẩn bị response
    $response = [
        'id' => $product['id'],
        'title' => htmlspecialchars($product['title'], ENT_QUOTES, 'UTF-8'),
        'price' => floatval($product['price']),
        'number' => intval($product['number']),
        'content' => $product['content'], // Giữ nguyên HTML cho rich content
        'category_name' => htmlspecialchars($product['category_name'] ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8'),
        'collection_name' => htmlspecialchars($product['collection_name'] ?? 'Chưa có thương hiệu', ENT_QUOTES, 'UTF-8'),
        'created_at' => $product['created_at'],
        'updated_at' => $product['updated_at'],
        'thumbnail' => $product['thumbnail'] ?? '',
        'thumbnail_1' => $product['thumbnail_1'] ?? '',
        'thumbnail_2' => $product['thumbnail_2'] ?? '',
        'thumbnail_3' => $product['thumbnail_3'] ?? '',
        'thumbnail_4' => $product['thumbnail_4'] ?? '',
        'thumbnail_5' => $product['thumbnail_5'] ?? ''
    ];

    // Đóng kết nối
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Trả về JSON response
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Internal server error',
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
