<?php
require_once('database/dbhelper.php');
require_once('api/vnpay_config.php');

$inputData = array();
$returnData = array();

$rawPost = file_get_contents("php://input");
if (!empty($rawPost)) {
    $inputData = json_decode($rawPost, true);
} else {
    $inputData = $_POST;
}

if (empty($inputData)) {
    $returnData['RspCode'] = '99';
    $returnData['Message'] = 'Invalid Data';
    echo json_encode($returnData);
    exit();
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

if ($secureHash == $vnp_SecureHash) {
    // Check if order exists and current status
    $orderSql = "SELECT status FROM order_details WHERE order_id = ? LIMIT 1";
    $order = executeSingleResult($orderSql, [$orderId]);

    if ($order) {
        if ($order['status'] == 'Chờ thanh toán') {
            if ($inputData['vnp_ResponseCode'] == '00' && $inputData['vnp_TransactionStatus'] == '00') {
                $newStatus = 'Đang chuẩn bị';
                $paymentStatus = 'completed';
            } else {
                $newStatus = 'Đã hủy';
                $paymentStatus = 'failed';
            }
            $updateSql = "UPDATE order_details SET status = ? WHERE order_id = ?";
            execute($updateSql, [$newStatus, $orderId]);

            // Update orders payment_status
            $updateOrderSql = "UPDATE orders SET payment_status = ? WHERE id = ?";
            execute($updateOrderSql, [$paymentStatus, $orderId]);

            // Update stock if successful payment
            if ($newStatus === 'Đang chuẩn bị') {
                $detailsSql = "SELECT product_id, num FROM order_details WHERE order_id = ?";
                $details = executeResult($detailsSql, [$orderId]);
                foreach ($details as $detail) {
                    $updateStock = "UPDATE product SET number = number - ? WHERE id = ?";
                    execute($updateStock, [$detail['num'], $detail['product_id']]);
                }
            }

            $returnData['RspCode'] = '00';
            $returnData['Message'] = 'Confirm Success';
        } else {
            $returnData['RspCode'] = '02';
            $returnData['Message'] = 'Order already confirmed';
        }
    } else {
        $returnData['RspCode'] = '01';
        $returnData['Message'] = 'Order not found';
    }
} else {
    $returnData['RspCode'] = '97';
    $returnData['Message'] = 'Invalid signature';
}

echo json_encode($returnData);
