<?php
// Set content type for JSON response
header('Content-Type: application/json');

require_once('../database/config.php');
require_once('../database/dbhelper.php');
require_once('../utils/utility.php');

if (!empty($_POST)) {
	$action = getPost('action');
	$product_id = getPost('id');
	$quantity = getPost('num') ? (int)getPost('num') : 1;
	$size = getPost('size') ? getPost('size') : 'M';

	if (!isset($_COOKIE['tendangnhap'])) {
		echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để sử dụng giỏ hàng']);
		exit;
	}

	$tendangnhap = $_COOKIE['tendangnhap'];
	$userSql = "SELECT id_user FROM user WHERE tendangnhap = ?";
	$user = executeSingleResult($userSql, [$tendangnhap]);

	if (!$user) {
		echo json_encode(['success' => false, 'message' => 'Lỗi xác thực người dùng']);
		exit;
	}

	$user_id = $user['id_user'];

	switch ($action) {
		case 'add':
			// Check if product exists
			$productSql = "SELECT title FROM product WHERE id = ?";
			$product = executeSingleResult($productSql, [$product_id]);

			if (!$product) {
				echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
				exit;
			}

			// Get stock for this size
			$stockSql = "SELECT ps.quantity FROM product_sizes ps JOIN sizes s ON ps.size_id = s.id WHERE ps.product_id = ? AND s.name = ?";
			$stock = executeSingleResult($stockSql, [$product_id, $size])['quantity'] ?? 0;

			// Check if already in cart
			$checkSql = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND size = ?";
			$existing = executeSingleResult($checkSql, [$user_id, $product_id, $size]);

			if ($existing) {
				$new_quantity = $existing['quantity'] + $quantity;

				// Check stock
				if ($new_quantity > $stock) {
					echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho cho size này: ' . $stock]);
					exit;
				}

				$updateSql = "UPDATE cart SET quantity = ? WHERE id = ?";
				execute($updateSql, [$new_quantity, $existing['id']]);
				echo json_encode(['success' => true, 'message' => 'Đã cập nhật số lượng trong giỏ hàng']);
			} else {
				// Check stock
				if ($quantity > $stock) {
					echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho cho size này: ' . $stock]);
					exit;
				}

				$insertSql = "INSERT INTO cart (user_id, product_id, quantity, size) VALUES (?, ?, ?, ?)";
				execute($insertSql, [$user_id, $product_id, $quantity, $size]);
				echo json_encode(['success' => true, 'message' => 'Đã thêm vào giỏ hàng']);
			}
			break;

		case 'update':
			// Check if product exists
			$productSql = "SELECT title FROM product WHERE id = ?";
			$product = executeSingleResult($productSql, [$product_id]);

			if (!$product) {
				echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
				exit;
			}

			// Get stock for this size
			$stockSql = "SELECT ps.quantity FROM product_sizes ps JOIN sizes s ON ps.size_id = s.id WHERE ps.product_id = ? AND s.name = ?";
			$stock = executeSingleResult($stockSql, [$product_id, $size])['quantity'] ?? 0;

			if ($quantity > $stock) {
				echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho cho size này: ' . $stock]);
				exit;
			}

			if ($quantity <= 0) {
				echo json_encode(['success' => false, 'message' => 'Số lượng phải lớn hơn 0']);
				exit;
			}

			$updateSql = "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ? AND size = ?";
			execute($updateSql, [$quantity, $user_id, $product_id, $size]);
			echo json_encode(['success' => true, 'message' => 'Đã cập nhật giỏ hàng']);
			break;

		case 'delete':
			$deleteSql = "DELETE FROM cart WHERE user_id = ? AND product_id = ? AND size = ?";
			execute($deleteSql, [$user_id, $product_id, $size]);
			echo json_encode(['success' => true, 'message' => 'Đã xóa khỏi giỏ hàng']);
			break;

		case 'clear':
			$clearSql = "DELETE FROM cart WHERE user_id = ?";
			execute($clearSql, [$user_id]);
			echo json_encode(['success' => true, 'message' => 'Đã xóa toàn bộ giỏ hàng']);
			break;

		default:
			echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ']);
			break;
	}
} else {
	echo json_encode(['success' => false, 'message' => 'Yêu cầu không hợp lệ']);
}
