<?php
session_start();
require_once('../database/config.php');
require_once('../database/dbhelper.php');
require_once('../utils/utility.php');

// Set JSON response header
header('Content-Type: application/json');

// Error logging function
function logError($message)
{
    error_log(date('Y-m-d H:i:s') . " - Wishlist API Error: " . $message . "\n", 3, "../logs/wishlist_errors.log");
}

// Check if user is logged in
if (!isset($_COOKIE['tendangnhap'])) {
    logError("User not logged in - missing tendangnhap cookie");
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để sử dụng chức năng này']);
    exit();
}

// Get user info
$tendangnhap = $_COOKIE['tendangnhap'];
try {
    $userSql = "SELECT id_user FROM user WHERE tendangnhap = ?";
    $user = executeSingleResult($userSql, [$tendangnhap]);

    if (!$user) {
        logError("User not found in database: " . $tendangnhap);
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng']);
        exit();
    }
} catch (Exception $e) {
    logError("Database error when getting user info: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Lỗi kết nối cơ sở dữ liệu']);
    exit();
}

$userId = $user['id_user'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = getPost('action');
    $productId = getPost('product_id');

    switch ($action) {
        case 'add':
            // Check if product exists
            $productSql = "SELECT id FROM product WHERE id = ?";
            $product = executeSingleResult($productSql, [$productId]);

            if (!$product) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
                exit();
            }

            // Check if already in wishlist
            $checkSql = "SELECT id FROM wishlist WHERE id_user = ? AND product_id = ?";
            $exists = executeSingleResult($checkSql, [$userId, $productId]);

            if ($exists) {
                echo json_encode(['success' => false, 'message' => 'Sản phẩm đã có trong danh sách yêu thích']);
                exit();
            }

            // Add to wishlist
            $insertSql = "INSERT INTO wishlist (id_user, product_id) VALUES (?, ?)";
            $result = execute($insertSql, [$userId, $productId]);

            if ($result) {
                // Get updated wishlist count
                $countSql = "SELECT COUNT(*) as count FROM wishlist WHERE id_user = ?";
                $countResult = executeSingleResult($countSql, [$userId]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Đã thêm sản phẩm vào danh sách yêu thích',
                    'wishlist_count' => $countResult['count']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra khi thêm sản phẩm']);
            }
            break;

        case 'remove':
            // Remove from wishlist
            $deleteSql = "DELETE FROM wishlist WHERE id_user = ? AND product_id = ?";
            $result = execute($deleteSql, [$userId, $productId]);

            if ($result) {
                // Get updated wishlist count
                $countSql = "SELECT COUNT(*) as count FROM wishlist WHERE id_user = ?";
                $countResult = executeSingleResult($countSql, [$userId]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Đã xóa sản phẩm khỏi danh sách yêu thích',
                    'wishlist_count' => $countResult['count']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra khi xóa sản phẩm']);
            }
            break;

        case 'toggle':
            // Check if product is in wishlist
            $checkSql = "SELECT id FROM wishlist WHERE id_user = ? AND product_id = ?";
            $exists = executeSingleResult($checkSql, [$userId, $productId]);

            if ($exists) {
                // Remove from wishlist
                $deleteSql = "DELETE FROM wishlist WHERE id_user = ? AND product_id = ?";
                $result = execute($deleteSql, [$userId, $productId]);
                $action_performed = 'removed';
                $message = 'Đã xóa sản phẩm khỏi danh sách yêu thích';
            } else {
                // Add to wishlist
                $insertSql = "INSERT INTO wishlist (id_user, product_id) VALUES (?, ?)";
                $result = execute($insertSql, [$userId, $productId]);
                $action_performed = 'added';
                $message = 'Đã thêm sản phẩm vào danh sách yêu thích';
            }

            if ($result) {
                // Get updated wishlist count
                $countSql = "SELECT COUNT(*) as count FROM wishlist WHERE id_user = ?";
                $countResult = executeSingleResult($countSql, [$userId]);

                echo json_encode([
                    'success' => true,
                    'message' => $message,
                    'action' => $action_performed,
                    'wishlist_count' => $countResult['count']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ']);
            break;
    }
} else if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    switch ($action) {
        case 'get':
            // Get user's wishlist
            $sql = "SELECT w.*, p.title, p.price, p.thumbnail, p.id_category 
                    FROM wishlist w 
                    INNER JOIN product p ON w.product_id = p.id 
                    WHERE w.id_user = ? 
                    ORDER BY w.created_at DESC";
            $wishlist = executeResult($sql, [$userId]);

            echo json_encode(['success' => true, 'data' => $wishlist]);
            break;

        case 'count':
            // Get wishlist count
            $countSql = "SELECT COUNT(*) as count FROM wishlist WHERE id_user = ?";
            $countResult = executeSingleResult($countSql, [$userId]);

            echo json_encode(['success' => true, 'count' => $countResult['count']]);
            break;

        case 'check':
            // Check if specific product is in wishlist
            $productId = isset($_GET['product_id']) ? $_GET['product_id'] : 0;
            $checkSql = "SELECT id FROM wishlist WHERE id_user = ? AND product_id = ?";
            $exists = executeSingleResult($checkSql, [$userId, $productId]);

            echo json_encode(['success' => true, 'in_wishlist' => $exists ? true : false]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ']);
            break;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Phương thức không được hỗ trợ']);
}
