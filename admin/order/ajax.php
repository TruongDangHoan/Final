<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'delete':
        $order_detail_id = isset($_POST['id']) ? $_POST['id'] : '';

        if (!empty($order_detail_id)) {
            try {
                // Get order_id from order_detail_id
                $sql = "SELECT order_id FROM order_details WHERE id = $order_detail_id";
                $orderDetail = executeSingleResult($sql);

                if (!$orderDetail) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Đơn hàng không tồn tại!'
                    ]);
                    exit;
                }

                $order_id = $orderDetail['order_id'];

                // Get customer name for confirmation message
                $sql = "SELECT fullname FROM orders WHERE id = $order_id";
                $orderInfo = executeSingleResult($sql);
                $customer_name = $orderInfo['fullname'] ?? 'N/A';

                // Delete all order_details for this order
                $sql = "DELETE FROM order_details WHERE order_id = $order_id";
                execute($sql);

                // Delete the order
                $sql = "DELETE FROM orders WHERE id = $order_id";
                execute($sql);

                echo json_encode([
                    'success' => true,
                    'message' => "Đã xóa toàn bộ đơn hàng của khách hàng \"$customer_name\" thành công!"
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
                'message' => 'ID đơn hàng không hợp lệ!'
            ]);
        }
        break;

    case 'update_status':
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        $status = isset($_POST['status']) ? $_POST['status'] : '';
        $confirm_payment = isset($_POST['confirm_payment']) ? $_POST['confirm_payment'] : false;

        if (!empty($id) && !empty($status)) {
            try {
                // Check if order detail exists
                $sql = "SELECT * FROM order_details WHERE id = $id";
                $orderDetail = executeSingleResult($sql);

                if (!$orderDetail) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Đơn hàng không tồn tại!'
                    ]);
                    exit;
                }

                // Valid status options
                $validStatuses = ['Chờ thanh toán', 'Chờ xác nhận chuyển khoản', 'Đã xác nhận - COD', 'Chờ xử lý', 'Đang chuẩn bị', 'Đang vận chuyển', 'Đã giao', 'Đã hủy'];

                if (!in_array($status, $validStatuses)) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Trạng thái không hợp lệ!'
                    ]);
                    exit;
                }

                // Check if payment confirmation is required
                $paymentStatuses = ['Chờ xác nhận chuyển khoản', 'Chờ xử lý'];
                $requiresPaymentConfirmation = in_array($status, $paymentStatuses) && !$confirm_payment;

                if ($requiresPaymentConfirmation) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'payment_confirmation_required',
                        'current_status' => $orderDetail['status'],
                        'new_status' => $status
                    ]);
                    exit;
                }

                // Update status
                $sql = "UPDATE order_details SET status = '$status' WHERE id = $id";
                execute($sql);

                // Update stock if moving to 'Đang chuẩn bị' from payment-related statuses
                $paymentRelatedStatuses = ['Chờ thanh toán', 'Chờ xác nhận chuyển khoản', 'Đã xác nhận - COD', 'Chờ xử lý'];
                $shouldUpdateStock = ($status === 'Đang chuẩn bị' && in_array($orderDetail['status'], $paymentRelatedStatuses));

                if ($shouldUpdateStock) {
                    $detailSql = "SELECT product_id, num, size FROM order_details WHERE id = $id";
                    $detail = executeSingleResult($detailSql);
                    if ($detail) {
                        // Update product_sizes table
                        $updateSizeStock = "UPDATE product_sizes ps 
                                           JOIN sizes s ON ps.size_id = s.id 
                                           SET ps.quantity = ps.quantity - {$detail['num']} 
                                           WHERE ps.product_id = {$detail['product_id']} AND s.name = '{$detail['size']}'";
                        execute($updateSizeStock);

                        // Update total product number
                        $updateProductStock = "UPDATE product SET number = (SELECT SUM(quantity) FROM product_sizes WHERE product_id = {$detail['product_id']}) WHERE id = {$detail['product_id']}";
                        execute($updateProductStock);
                    }
                }

                $message = 'Cập nhật trạng thái thành công!';

                // Add confirmation message for stock update
                if ($shouldUpdateStock) {
                    $message .= ' Đã xác nhận thanh toán và cập nhật số lượng sản phẩm.';
                }

                echo json_encode([
                    'success' => true,
                    'message' => $message,
                    'new_status' => $status,
                    'stock_updated' => $shouldUpdateStock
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
                'message' => 'Tham số không hợp lệ!'
            ]);
        }
        break;

    case 'bulk_update_status':
        $ids = isset($_POST['ids']) ? json_decode($_POST['ids'], true) : [];
        $status = isset($_POST['status']) ? $_POST['status'] : '';
        $confirm_payment = isset($_POST['confirm_payment']) ? $_POST['confirm_payment'] : false;

        if (empty($ids) || empty($status)) {
            echo json_encode([
                'success' => false,
                'message' => 'Tham số không hợp lệ!'
            ]);
            exit;
        }

        // Valid status options
        $validStatuses = ['Chờ thanh toán', 'Chờ xác nhận chuyển khoản', 'Đã xác nhận - COD', 'Chờ xử lý', 'Đang chuẩn bị', 'Đang vận chuyển', 'Đã giao', 'Đã hủy'];

        if (!in_array($status, $validStatuses)) {
            echo json_encode([
                'success' => false,
                'message' => 'Trạng thái không hợp lệ!'
            ]);
            exit;
        }

        // Check if payment confirmation is required
        $paymentStatuses = ['Chờ xác nhận chuyển khoản', 'Chờ xử lý'];
        $requiresPaymentConfirmation = in_array($status, $paymentStatuses) && !$confirm_payment;

        if ($requiresPaymentConfirmation) {
            echo json_encode([
                'success' => false,
                'message' => 'payment_confirmation_required',
                'new_status' => $status
            ]);
            exit;
        }

        try {
            $successCount = 0;
            $errorCount = 0;
            $stockUpdatedCount = 0;

            foreach ($ids as $id) {
                $id = intval($id);

                // Check if order detail exists
                $sql = "SELECT * FROM order_details WHERE id = $id";
                $orderDetail = executeSingleResult($sql);

                if ($orderDetail) {
                    // Update status
                    $updateSql = "UPDATE order_details SET status = '$status' WHERE id = $id";
                    execute($updateSql);
                    $successCount++;

                    // Update stock if moving to 'Đang chuẩn bị' from payment-related statuses
                    $paymentRelatedStatuses = ['Chờ thanh toán', 'Chờ xác nhận chuyển khoản', 'Đã xác nhận - COD', 'Chờ xử lý'];
                    $shouldUpdateStock = ($status === 'Đang chuẩn bị' && in_array($orderDetail['status'], $paymentRelatedStatuses));

                    if ($shouldUpdateStock) {
                        $detailSql = "SELECT product_id, num, size FROM order_details WHERE id = $id";
                        $detail = executeSingleResult($detailSql);
                        if ($detail) {
                            // Update product_sizes table
                            $updateSizeStock = "UPDATE product_sizes ps 
                                               JOIN sizes s ON ps.size_id = s.id 
                                               SET ps.quantity = ps.quantity - {$detail['num']} 
                                               WHERE ps.product_id = {$detail['product_id']} AND s.name = '{$detail['size']}'";
                            execute($updateSizeStock);

                            // Update total product number
                            $updateProductStock = "UPDATE product SET number = (SELECT SUM(quantity) FROM product_sizes WHERE product_id = {$detail['product_id']}) WHERE id = {$detail['product_id']}";
                            execute($updateProductStock);

                            $stockUpdatedCount++;
                        }
                    }
                } else {
                    $errorCount++;
                }
            }

            $message = "Đã cập nhật thành công $successCount đơn hàng";
            if ($errorCount > 0) {
                $message .= ", $errorCount đơn hàng không tồn tại";
            }
            if ($stockUpdatedCount > 0) {
                $message .= ". Đã xác nhận thanh toán và cập nhật số lượng cho $stockUpdatedCount đơn hàng.";
            }

            echo json_encode([
                'success' => true,
                'message' => $message,
                'success_count' => $successCount,
                'error_count' => $errorCount,
                'stock_updated_count' => $stockUpdatedCount
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
        break;

    case 'bulk_delete':
        $ids = isset($_POST['ids']) ? json_decode($_POST['ids'], true) : [];

        if (empty($ids)) {
            echo json_encode([
                'success' => false,
                'message' => 'Tham số không hợp lệ!'
            ]);
            exit;
        }

        try {
            $successCount = 0;
            $errorCount = 0;

            foreach ($ids as $id) {
                $id = intval($id);

                // Get order_id from order_detail_id
                $sql = "SELECT order_id FROM order_details WHERE id = $id";
                $orderDetail = executeSingleResult($sql);

                if ($orderDetail) {
                    $order_id = $orderDetail['order_id'];

                    // Get customer name for confirmation message
                    $sql = "SELECT fullname FROM orders WHERE id = $order_id";
                    $orderInfo = executeSingleResult($sql);
                    $customer_name = $orderInfo['fullname'] ?? 'N/A';

                    // Delete all order_details for this order
                    $sql = "DELETE FROM order_details WHERE order_id = $order_id";
                    execute($sql);

                    // Delete the order
                    $sql = "DELETE FROM orders WHERE id = $order_id";
                    execute($sql);

                    $successCount++;
                } else {
                    $errorCount++;
                }
            }

            echo json_encode([
                'success' => true,
                'message' => "Đã xóa thành công $successCount đơn hàng" . ($errorCount > 0 ? ", $errorCount đơn hàng không tồn tại" : ""),
                'success_count' => $successCount,
                'error_count' => $errorCount
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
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
