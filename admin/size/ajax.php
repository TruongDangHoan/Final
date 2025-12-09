<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'delete':
        $id = isset($_POST['id']) ? $_POST['id'] : '';

        if (!empty($id)) {
            try {
                // Check if size exists
                $sql = "SELECT * FROM sizes WHERE id = $id";
                $size = executeSingleResult($sql);

                if (!$size) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Size không tồn tại!'
                    ]);
                    exit;
                }

                // Check if size has been used in orders
                $orderCount = executeSingleResult("SELECT COUNT(*) as count FROM order_details WHERE size = '{$size['name']}'")['count'];

                // Check if size is in cart
                $cartCount = executeSingleResult("SELECT COUNT(*) as count FROM cart WHERE size = '{$size['name']}'")['count'];

                if ($orderCount > 0 || $cartCount > 0) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Không thể xóa size này vì đã có đơn hàng hoặc giỏ hàng liên quan!'
                    ]);
                    exit;
                }

                // Delete size
                $sql = "DELETE FROM sizes WHERE id = $id";
                execute($sql);

                echo json_encode([
                    'success' => true,
                    'message' => 'Xóa size thành công!'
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
                'message' => 'ID size không hợp lệ!'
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
