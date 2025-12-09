<?php
// Cấu hình múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

header('Content-Type: application/json');
require_once('../database/dbhelper.php');

try {
    $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

    if (!$conn) {
        throw new Exception('Database connection failed');
    }

    // Thống kê tổng quan
    $total_products = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM product"))['count'];
    $total_users = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM user WHERE role != 'admin'"))['count'];
    $total_orders = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];

    // Doanh thu tháng này chi tiết theo trạng thái
    $current_month = date('Y-m');
    $monthly_revenue_pending = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$current_month' AND payment_status = 'pending'"))['total'] ?? 0;
    $monthly_revenue_completed = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$current_month' AND payment_status = 'completed'"))['total'] ?? 0;
    $monthly_revenue = $monthly_revenue_pending + $monthly_revenue_completed;

    // Tổng doanh thu tất cả thời gian theo trạng thái
    $total_revenue_pending = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'pending'"))['total'] ?? 0;
    $total_revenue_completed = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'completed'"))['total'] ?? 0;
    $total_revenue = $total_revenue_pending + $total_revenue_completed;

    // Đơn hàng chờ xử lý
    $pending_orders = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE payment_status = 'pending'"))['count'];

    // Sản phẩm hết hàng
    $out_of_stock = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM product WHERE number <= 0"))['count'];

    // Đánh giá chờ duyệt
    $pending_reviews = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'"))['count'];

    // Thống kê đơn hàng theo tháng (6 tháng gần đây)
    $monthly_orders = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $month_name = date('M Y', strtotime("-$i months"));
        $count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month'"))['count'];
        $monthly_orders[] = ['month' => $month_name, 'count' => $count];
    }

    // Thống kê doanh thu theo tháng (bao gồm cả pending và completed)
    $monthly_revenue_data = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $month_name = date('M Y', strtotime("-$i months"));
        $revenue = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month'"))['total'] ?? 0;
        $monthly_revenue_data[] = ['month' => $month_name, 'revenue' => $revenue];
    }

    // Top sản phẩm bán chạy
    $top_products = [];
    $result = mysqli_query($conn, "
        SELECT p.title, p.thumbnail, COUNT(od.id) as order_count, SUM(od.num) as total_quantity
        FROM product p
        LEFT JOIN order_details od ON p.id = od.product_id
        GROUP BY p.id
        ORDER BY total_quantity DESC
        LIMIT 5
    ");

    while ($row = mysqli_fetch_assoc($result)) {
        $top_products[] = $row;
    }

    // Đơn hàng gần đây
    $recent_orders = [];
    $result = mysqli_query($conn, "
        SELECT o.*, COUNT(od.id) as item_count, SUM(od.num) as total_quantity
        FROM orders o
        LEFT JOIN order_details od ON o.id = od.order_id
        GROUP BY o.id
        ORDER BY o.order_date DESC
        LIMIT 10
    ");

    while ($row = mysqli_fetch_assoc($result)) {
        $recent_orders[] = $row;
    }

    // Đánh giá gần đây
    $recent_reviews = [];
    $result = mysqli_query($conn, "
        SELECT r.*, p.title as product_title, u.fullname
        FROM reviews r
        LEFT JOIN product p ON r.product_id = p.id
        LEFT JOIN user u ON r.user_id = u.id_user
        ORDER BY r.created_at DESC
        LIMIT 5
    ");

    while ($row = mysqli_fetch_assoc($result)) {
        $recent_reviews[] = $row;
    }

    $response = [
        'success' => true,
        'data' => [
            'total_products' => $total_products,
            'total_users' => $total_users,
            'total_orders' => $total_orders,
            'monthly_revenue' => $monthly_revenue,
            'monthly_revenue_pending' => $monthly_revenue_pending,
            'monthly_revenue_completed' => $monthly_revenue_completed,
            'total_revenue' => $total_revenue,
            'total_revenue_pending' => $total_revenue_pending,
            'total_revenue_completed' => $total_revenue_completed,
            'pending_orders' => $pending_orders,
            'out_of_stock' => $out_of_stock,
            'pending_reviews' => $pending_reviews,
            'monthly_orders' => $monthly_orders,
            'monthly_revenue_data' => $monthly_revenue_data,
            'top_products' => $top_products,
            'recent_orders' => $recent_orders,
            'recent_reviews' => $recent_reviews,
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ];

    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

mysqli_close($conn);
 