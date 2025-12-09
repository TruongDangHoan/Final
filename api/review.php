<?php
// Cấu hình múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once('../database/config.php');
require_once('../database/dbhelper.php');

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Kiểm tra đăng nhập
if (!isset($_COOKIE['tendangnhap'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để đánh giá']);
    exit;
}

// Lấy thông tin user
$usernameCookie = $_COOKIE['tendangnhap'];
$userSql = "SELECT id_user, fullname FROM user WHERE tendangnhap = '$usernameCookie'";
$userData = executeSingleResult($userSql);

if (!$userData) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Người dùng không tồn tại']);
    exit;
}

$userId = $userData['id_user'];
$fullname = $userData['fullname'];

// Lấy dữ liệu từ request
$productId = $_POST['product_id'] ?? 0;
$rating = $_POST['rating'] ?? 0;
$reviewTitle = $_POST['review_title'] ?? '';
$reviewContent = $_POST['review_content'] ?? '';

// Validate dữ liệu
if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ']);
    exit;
}

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Đánh giá phải từ 1 đến 5 sao']);
    exit;
}

if (empty($reviewTitle) || empty($reviewContent)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ tiêu đề và nội dung đánh giá']);
    exit;
}

// Kiểm tra sản phẩm tồn tại
$productSql = "SELECT title FROM product WHERE id = $productId";
$productData = executeSingleResult($productSql);

if (!$productData) {
    echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
    exit;
}

// Kiểm tra user đã mua sản phẩm chưa
$purchaseSql = "SELECT o.id as order_id FROM order_details od 
                JOIN orders o ON od.order_id = o.id 
                WHERE od.product_id = $productId AND od.id_user = $userId 
                LIMIT 1";
$purchaseData = executeSingleResult($purchaseSql);

if (!$purchaseData) {
    echo json_encode(['success' => false, 'message' => 'Bạn cần mua sản phẩm này để có thể đánh giá']);
    exit;
}

// Kiểm tra user đã đánh giá sản phẩm chưa
$existingReviewSql = "SELECT id FROM reviews WHERE product_id = $productId AND user_id = $userId";
$existingReview = executeSingleResult($existingReviewSql);

if ($existingReview) {
    echo json_encode(['success' => false, 'message' => 'Bạn đã đánh giá sản phẩm này rồi']);
    exit;
}

// Thêm đánh giá mới
$con = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
mysqli_set_charset($con, 'UTF8');

$reviewTitle = mysqli_real_escape_string($con, $reviewTitle);
$reviewContent = mysqli_real_escape_string($con, $reviewContent);
$fullname = mysqli_real_escape_string($con, $fullname);

$insertSql = "INSERT INTO reviews (product_id, user_id, order_id, rating, review_title, review_content, reviewer_name, is_verified_purchase, status) 
              VALUES ($productId, $userId, {$purchaseData['order_id']}, $rating, '$reviewTitle', '$reviewContent', '$fullname', 1, 'pending')";

$result = mysqli_query($con, $insertSql);

if ($result) {
    echo json_encode([
        'success' => true,
        'message' => 'Đánh giá của bạn đã được gửi thành công! Đánh giá sẽ được hiển thị sau khi admin phê duyệt.'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra khi gửi đánh giá. Vui lòng thử lại!']);
}

mysqli_close($con);
