<?php
require_once('database/dbhelper.php');
require_once('api/vnpay_config.php');

$inputData = array();
$returnData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}

$vnp_SecureHash = $inputData['vnp_SecureHash'];
unset($inputData['vnp_SecureHash']);
ksort($inputData);
$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, VNPAY_HASH_SECRET);

$orderId = $inputData['vnp_TxnRef'];

try {
    if ($secureHash == $vnp_SecureHash) {
        if ($inputData['vnp_ResponseCode'] == '00') {
            // Check current status
            $currentSql = "SELECT status FROM order_details WHERE order_id = ? LIMIT 1";
            $current = executeSingleResult($currentSql, [$orderId]);
            if ($current && $current['status'] === 'Chờ thanh toán') {
                // Update order_details status to 'Đang chuẩn bị'
                $updateSql = "UPDATE order_details SET status = 'Đang chuẩn bị' WHERE order_id = ?";
                execute($updateSql, [$orderId]);
                
                // Update orders payment_status to 'completed'
                $updateOrderSql = "UPDATE orders SET payment_status = 'completed' WHERE id = ?";
                execute($updateOrderSql, [$orderId]);

                // Update stock per size
                $detailsSql = "SELECT product_id, num, size FROM order_details WHERE order_id = ?";
                $details = executeResult($detailsSql, [$orderId]);
                foreach ($details as $detail) {
                    // Deduct from product_sizes
                    $updateSizeStock = "UPDATE product_sizes ps JOIN sizes s ON ps.size_id = s.id SET ps.quantity = ps.quantity - ? WHERE ps.product_id = ? AND s.name = ?";
                    execute($updateSizeStock, [$detail['num'], $detail['product_id'], $detail['size']]);

                    // Update total product number
                    $updateProductStock = "UPDATE product SET number = (SELECT SUM(quantity) FROM product_sizes WHERE product_id = ?) WHERE id = ?";
                    execute($updateProductStock, [$detail['product_id'], $detail['product_id']]);
                }
            }
            echo '<script>alert("Thanh toán thành công!"); window.location = "history_product.php";</script>';
        } else {
            echo '<script>alert("Thanh toán thất bại: ' . $inputData['vnp_ResponseCode'] . '"); window.location = "shopping-cart.php";</script>';
        }
    } else {
        echo '<script>alert("Chữ ký không hợp lệ!"); window.location = "shopping-cart.php";</script>';
    }
} catch (Exception $e) {
    echo '<script>alert("Lỗi: ' . $e->getMessage() . '"); window.location = "shopping-cart.php";</script>';
}
