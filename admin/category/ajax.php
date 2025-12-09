<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
	case 'delete':
		$id = isset($_POST['id']) ? $_POST['id'] : '';

		if (!empty($id)) {
			try {
				// Check if category exists
				$sql = "SELECT * FROM category WHERE id = $id";
				$category = executeSingleResult($sql);

				if (!$category) {
					echo json_encode([
						'success' => false,
						'message' => 'Danh mục không tồn tại!'
					]);
					exit;
				}

				// Check if category has products
				$productCount = executeSingleResult("SELECT COUNT(*) as count FROM product WHERE id_category = $id")['count'];

				if ($productCount > 0) {
					echo json_encode([
						'success' => false,
						'message' => 'Không thể xóa danh mục này vì đã có sản phẩm liên quan!'
					]);
					exit;
				}

				// Delete category
				$sql = "DELETE FROM category WHERE id = $id";
				execute($sql);

				echo json_encode([
					'success' => true,
					'message' => 'Xóa danh mục thành công!'
				]);
			} catch (Exception $e) {
				echo json_encode([
					'success' => false,
					'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
				]);
			}
		} else {
			echo json_encode([
				'success' => false,
				'message' => 'ID danh mục không hợp lệ!'
			]);
		}
		break;

	default:
		echo json_encode([
			'success' => false,
			'message' => 'Hành động không hợp lệ!'
		]);
		break;
}
