<?php
require_once(__DIR__ . '/../database/dbhelper.php');
require_once(__DIR__ . '/../utils/utility.php');
require_once(__DIR__ . '/vnpay_config.php');
date_default_timezone_set('Asia/Ho_Chi_Minh');

if (!empty($_POST)) {
    if (!isset($_COOKIE['tendangnhap'])) {
        header('Location: login.php');
        die();
    }

    $tendangnhap = $_COOKIE['tendangnhap'];
    $userSql = "SELECT id_user FROM user WHERE tendangnhap = ?";
    $user = executeSingleResult($userSql, [$tendangnhap]);
    if (!$user) {
        header('Location: index.php');
        die();
    }
    $userId = $user['id_user'];

    $cartSql = "SELECT c.product_id, c.quantity, c.size, p.price, p.title FROM cart c JOIN product p ON c.product_id = p.id WHERE c.user_id = ?";
    $cartItems = executeResult($cartSql, [$userId]);

    if (empty($cartItems)) {
        header('Location: index.php');
        die();
    }

    // Check stock before processing
    foreach ($cartItems as $item) {
        $stockSql = "SELECT ps.quantity FROM product_sizes ps JOIN sizes s ON ps.size_id = s.id WHERE ps.product_id = ? AND s.name = ?";
        $stock = executeSingleResult($stockSql, [$item['product_id'], $item['size']])['quantity'] ?? 0;

        if ($item['quantity'] > $stock) {
            echo '<script>alert("Sản phẩm " + "' . $item['title'] . '" size ' . $item['size'] . ' chỉ còn " + ' . $stock . ' + " sản phẩm"); window.location = "shopping-cart.php";</script>';
            exit;
        }
    }

    $fullname = getPost('fullname');
    $email = getPost('email');
    $phone_number = getPost('phone_number');
    $address = getPost('address');
    $note = getPost('note');
    $payment_method = getPost('payment_method');
    $orderDate = date('Y-m-d H:i:s');

    // Calculate total amount
    $total_amount = 0;
    foreach ($cartItems as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // Set payment status based on payment method
    $payment_status = 'pending'; // Default for VNPay
    if ($payment_method === 'cod') {
        $payment_status = 'completed'; // COD is immediately completed
    } elseif ($payment_method === 'bank') {
        $payment_status = 'pending'; // Bank transfer needs confirmation
    }

    // Insert order
    $orderSql = "INSERT INTO orders (fullname, email, phone_number, address, note, order_date, payment_method, total_amount, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $con = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
    mysqli_set_charset($con, 'UTF8');
    $stmt = mysqli_prepare($con, $orderSql);
    mysqli_stmt_bind_param($stmt, 'sssssssss', $fullname, $email, $phone_number, $address, $note, $orderDate, $payment_method, $total_amount, $payment_status);
    mysqli_stmt_execute($stmt);
    $orderId = mysqli_insert_id($con);
    mysqli_stmt_close($stmt);

    if ($orderId) {
        // Set status based on payment method
        switch ($payment_method) {
            case 'vnpay':
                $status = 'Chờ thanh toán';
                break;
            case 'cod':
                $status = 'Đã xác nhận - COD';
                break;
            case 'bank':
                $status = 'Chờ xác nhận chuyển khoản';
                break;
            default:
                $status = 'Chờ xử lý';
        }

        // Insert order details
        foreach ($cartItems as $item) {
            $detailsSql = "INSERT INTO order_details (order_id, product_id, id_user, num, price, status, size) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $detailsSql);
            mysqli_stmt_bind_param($stmt, 'iiiidss', $orderId, $item['product_id'], $userId, $item['quantity'], $item['price'], $status, $item['size']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        // Update stock for COD immediately
        if ($payment_method === 'cod') {
            foreach ($cartItems as $item) {
                // Deduct from product_sizes
                $updateSizeStock = "UPDATE product_sizes ps JOIN sizes s ON ps.size_id = s.id SET ps.quantity = ps.quantity - ? WHERE ps.product_id = ? AND s.name = ?";
                execute($updateSizeStock, [$item['quantity'], $item['product_id'], $item['size']]);

                // Update total product number
                $updateProductStock = "UPDATE product SET number = (SELECT SUM(quantity) FROM product_sizes WHERE product_id = ?) WHERE id = ?";
                execute($updateProductStock, [$item['product_id'], $item['product_id']]);
            }
        }

        // Clear cart after successful order
        $clearSql = "DELETE FROM cart WHERE user_id = ?";
        execute($clearSql, [$userId]);

        // Handle different payment methods
        switch ($payment_method) {
            case 'vnpay':
                // Redirect to VNPay payment gateway
                $vnp_TxnRef = $orderId;
                $vnp_OrderInfo = 'Thanh toan don hang #' . $orderId;
                $vnp_OrderType = 'billpayment';
                $vnp_Amount = $total_amount * 100; // VNPay requires amount in VND cents
                $vnp_Locale = 'vn';
                $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
                $vnp_ReturnUrl = VNPAY_RETURN_URL;

                $inputData = array(
                    "vnp_Version" => VNPAY_VERSION,
                    "vnp_TmnCode" => VNPAY_TMN_CODE,
                    "vnp_Amount" => $vnp_Amount,
                    "vnp_Command" => "pay",
                    "vnp_CreateDate" => date('YmdHis'),
                    "vnp_CurrCode" => "VND",
                    "vnp_IpAddr" => $vnp_IpAddr,
                    "vnp_Locale" => $vnp_Locale,
                    "vnp_OrderInfo" => $vnp_OrderInfo,
                    "vnp_OrderType" => $vnp_OrderType,
                    "vnp_ReturnUrl" => $vnp_ReturnUrl,
                    "vnp_TxnRef" => $vnp_TxnRef,
                );

                ksort($inputData);
                $query = "";
                $i = 0;
                $hashdata = "";
                foreach ($inputData as $key => $value) {
                    if ($i == 1) {
                        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                    } else {
                        $hashdata .= urlencode($key) . "=" . urlencode($value);
                        $i = 1;
                    }
                    $query .= urlencode($key) . "=" . urlencode($value) . '&';
                }

                $vnp_Url = VNPAY_URL . "?" . $query;
                $vnpSecureHash = hash_hmac('sha512', $hashdata, VNPAY_HASH_SECRET);
                $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;

                // Redirect to VNPay
                header('Location: ' . $vnp_Url);
                die();
                break;

            case 'cod':
                // COD - Order confirmed, redirect to success page
                header('Location: order_success.php?order_id=' . $orderId . '&payment_method=cod');
                exit;
                break;

            case 'bank':
                // Get active payment info
                $paymentSql = "SELECT * FROM payment_info WHERE is_active = 1 ORDER BY id LIMIT 1";
                $paymentInfo = executeSingleResult($paymentSql);

                if ($paymentInfo) {
                    // Update order with payment info
                    $updateOrderSql = "UPDATE orders SET payment_info_id = ? WHERE id = ?";
                    execute($updateOrderSql, [$paymentInfo['id'], $orderId]);

                    $bankDetails = "Số TK: " . $paymentInfo['account_number'] . "\n" .
                        "Ngân hàng: " . $paymentInfo['bank_name'] . "\n" .
                        "Chủ TK: " . $paymentInfo['account_holder'];
                    if ($paymentInfo['bank_branch']) {
                        $bankDetails .= "\nChi nhánh: " . $paymentInfo['bank_branch'];
                    }
                } else {
                    $bankDetails = "Số TK: 1234567890\nNgân hàng: Vietcombank\nChủ TK: SHOP QUẦN ÁO";
                }

                // Bank transfer - Show bank details and redirect to success page
                header('Location: order_success.php?order_id=' . $orderId . '&payment_method=bank');
                exit;
                break;

            default:
                header('Location: order_success.php?order_id=' . $orderId . '&payment_method=' . $payment_method);
                exit;
        }
    } else {
        echo '<script language="javascript">
                alert("Lỗi khi tạo đơn hàng. Vui lòng thử lại.");
                window.location = "shopping-cart.php";
              </script>';
    }
}
