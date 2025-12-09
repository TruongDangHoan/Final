<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'delete':
        $id_user = isset($_POST['id_user']) ? $_POST['id_user'] : '';

        if (!empty($id_user)) {
            try {
                // Check if user exists and get user info
                $sql = "SELECT * FROM user WHERE id_user = $id_user";
                $user = executeSingleResult($sql);

                if (!$user) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Khách hàng không tồn tại!'
                    ]);
                    exit;
                }

                // Check if user has orders
                $orderCount = executeSingleResult("SELECT COUNT(*) as count FROM order_details WHERE id_user = $id_user")['count'];

                if ($orderCount > 0) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Không thể xóa khách hàng này vì đã có đơn hàng liên quan!'
                    ]);
                    exit;
                }

                // Delete user
                $sql = "DELETE FROM user WHERE id_user = $id_user";
                execute($sql);

                echo json_encode([
                    'success' => true,
                    'message' => 'Xóa khách hàng thành công!'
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
                'message' => 'ID khách hàng không hợp lệ!'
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
