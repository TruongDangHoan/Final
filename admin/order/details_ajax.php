<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$action = isset($_GET['action']) ? $_GET['action'] : '';
$order_detail_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($action === 'view' && $order_detail_id > 0) {
    try {
        // Lấy thông tin chi tiết đơn hàng
        $sql = "SELECT 
                    order_details.*,
                    orders.fullname, orders.phone_number, orders.email, orders.address, orders.note, orders.order_date,
                    product.title as product_title, product.thumbnail, product.content as product_description,
                    user.fullname as user_fullname, user.email as user_email, user.dienthoai as user_phone
                FROM order_details
                LEFT JOIN orders ON order_details.order_id = orders.id
                LEFT JOIN product ON order_details.product_id = product.id
                LEFT JOIN user ON order_details.id_user = user.id_user
                WHERE order_details.id = $order_detail_id";

        $orderDetail = executeSingleResult($sql);

        if (!$orderDetail) {
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng!'
            ]);
            exit;
        }

        // Lấy tất cả sản phẩm trong cùng đơn hàng
        $orderProductsSql = "SELECT 
                               order_details.*,
                               product.title as product_title, product.thumbnail, product.price as original_price
                             FROM order_details
                             LEFT JOIN product ON order_details.product_id = product.id
                             WHERE order_details.order_id = " . $orderDetail['order_id'];
        $orderProducts = executeResult($orderProductsSql);

        // Format dữ liệu trả về
        $response = [
            'success' => true,
            'data' => [
                'order_id' => $orderDetail['order_id'],
                'order_date' => $orderDetail['order_date'] ? date('d/m/Y H:i', strtotime($orderDetail['order_date'])) : 'N/A',
                'status' => $orderDetail['status'],
                'note' => $orderDetail['note'] ?? '',

                // Thông tin khách hàng từ orders table
                'customer' => [
                    'fullname' => $orderDetail['fullname'] ?? 'N/A',
                    'phone' => $orderDetail['phone_number'] ?? 'N/A',
                    'email' => $orderDetail['email'] ?? 'N/A',
                    'address' => $orderDetail['address'] ?? 'N/A'
                ],

                // Thông tin user account (nếu có)
                'user' => [
                    'fullname' => $orderDetail['user_fullname'] ?? 'N/A',
                    'email' => $orderDetail['user_email'] ?? 'N/A',
                    'phone' => $orderDetail['user_phone'] ?? 'N/A'
                ],

                // Danh sách sản phẩm
                'products' => []
            ]
        ];

        $totalAmount = 0;
        foreach ($orderProducts as $product) {
            $subtotal = $product['price'] * $product['num'];
            $totalAmount += $subtotal;

            $response['data']['products'][] = [
                'id' => $product['product_id'],
                'title' => $product['product_title'] ?? 'Sản phẩm đã xóa',
                'thumbnail' => $product['thumbnail'] ?? '',
                'quantity' => $product['num'],
                'size' => $product['size'] ?? 'M',
                'price' => $product['price'],
                'original_price' => $product['original_price'] ?? $product['price'],
                'subtotal' => $subtotal
            ];
        }

        $response['data']['total_amount'] = $totalAmount;

        echo json_encode($response);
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
