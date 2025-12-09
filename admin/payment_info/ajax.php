<?php
require_once('../../database/dbhelper.php');

header('Content-Type: application/json');

if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'get_payment':
            if (isset($_GET['id'])) {
                $id = (int)$_GET['id'];
                $sql = "SELECT * FROM payment_info WHERE id = ?";
                $result = executeSingleResult($sql, [$id]);

                if ($result) {
                    echo json_encode(['success' => true, 'payment_info' => $result]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Không tìm thấy thông tin thanh toán']);
                }
            }
            break;

        case 'get_active_payments':
            $sql = "SELECT * FROM payment_info WHERE is_active = 1 ORDER BY bank_name";
            $result = executeResult($sql);
            echo json_encode(['success' => true, 'payments' => $result]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Action không hợp lệ']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Thiếu tham số action']);
}
