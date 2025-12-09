<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
	case 'delete':
		$id = isset($_POST['id']) ? $_POST['id'] : '';

		if (!empty($id)) {
			try {
				// Check if collection exists
				$sql = "SELECT * FROM collections WHERE id = $id";
				$collection = executeSingleResult($sql);

				if (!$collection) {
					echo json_encode([
						'success' => false,
						'message' => 'Thương hiệu không tồn tại!'
					]);
					exit;
				}

				// Check if collection has products
				$productCount = executeSingleResult("SELECT COUNT(*) as count FROM product WHERE id_sanpham = $id")['count'];

				if ($productCount > 0) {
					echo json_encode([
						'success' => false,
						'message' => 'Không thể xóa thương hiệu này vì đã có sản phẩm liên quan!'
					]);
					exit;
				}

				// Delete collection
				$sql = "DELETE FROM collections WHERE id = $id";
				execute($sql);

				echo json_encode([
					'success' => true,
					'message' => 'Xóa thương hiệu thành công!'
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
				'message' => 'ID thương hiệu không hợp lệ!'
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
