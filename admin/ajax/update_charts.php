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

    $timeRange = $_POST['range'] ?? '6m';

    // Tính toán khoảng thời gian
    $months = 6; // Mặc định 6 tháng
    switch ($timeRange) {
        case '3m':
            $months = 3;
            break;
        case '1m':
            $months = 1;
            break;
        case '7d':
            $months = 0.25; // 1 tuần
            break;
        case '1d':
            $months = 0.03; // 1 ngày
            break;
    }

    $response = [
        'success' => true,
        'timeRange' => $timeRange,
        'data' => []
    ];

    if ($timeRange === '1d') {
        // Dữ liệu cho 1 ngày (24 giờ)
        $hourly_data = [];
        for ($i = 23; $i >= 0; $i--) {
            $hour = date('H:i', strtotime("-$i hours"));
            $count = mysqli_fetch_array(mysqli_query($conn, "
                SELECT COUNT(*) as count 
                FROM orders 
                WHERE DATE(order_date) = CURDATE() 
                AND HOUR(order_date) = HOUR(NOW()) - $i
            "))['count'];

            $revenue = mysqli_fetch_array(mysqli_query($conn, "
                SELECT SUM(total_amount) as total 
                FROM orders 
                WHERE DATE(order_date) = CURDATE() 
                AND HOUR(order_date) = HOUR(NOW()) - $i
            "))['total'] ?? 0;

            $hourly_data[] = [
                'label' => $hour,
                'orders' => $count,
                'revenue' => $revenue
            ];
        }

        $response['data'] = [
            'labels' => array_column($hourly_data, 'label'),
            'orders' => array_column($hourly_data, 'orders'),
            'revenue' => array_column($hourly_data, 'revenue')
        ];
    } elseif ($timeRange === '7d') {
        // Dữ liệu cho 7 ngày
        $daily_data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('d/m', strtotime("-$i days"));
            $count = mysqli_fetch_array(mysqli_query($conn, "
                SELECT COUNT(*) as count 
                FROM orders 
                WHERE DATE(order_date) = DATE_SUB(CURDATE(), INTERVAL $i DAY)
            "))['count'];

            $revenue = mysqli_fetch_array(mysqli_query($conn, "
                SELECT SUM(total_amount) as total 
                FROM orders 
                WHERE DATE(order_date) = DATE_SUB(CURDATE(), INTERVAL $i DAY)
            "))['total'] ?? 0;

            $daily_data[] = [
                'label' => $date,
                'orders' => $count,
                'revenue' => $revenue
            ];
        }

        $response['data'] = [
            'labels' => array_column($daily_data, 'label'),
            'orders' => array_column($daily_data, 'orders'),
            'revenue' => array_column($daily_data, 'revenue')
        ];
    } else {
        // Dữ liệu theo tháng
        $monthly_data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $month = date('M Y', strtotime("-$i months"));
            $month_code = date('Y-m', strtotime("-$i months"));

            $count = mysqli_fetch_array(mysqli_query($conn, "
                SELECT COUNT(*) as count 
                FROM orders 
                WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month_code'
            "))['count'];

            $revenue = mysqli_fetch_array(mysqli_query($conn, "
                SELECT SUM(total_amount) as total 
                FROM orders 
                WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month_code'
            "))['total'] ?? 0;

            $monthly_data[] = [
                'label' => $month,
                'orders' => $count,
                'revenue' => $revenue
            ];
        }

        $response['data'] = [
            'labels' => array_column($monthly_data, 'label'),
            'orders' => array_column($monthly_data, 'orders'),
            'revenue' => array_column($monthly_data, 'revenue')
        ];
    }

    // Thêm thống kê tổng quan
    $response['statistics'] = [
        'total_products' => mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM product"))['count'],
        'total_users' => mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM user WHERE role != 'admin'"))['count'],
        'total_orders' => mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'],
        'pending_orders' => mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE payment_status = 'pending'"))['count'],
        'out_of_stock' => mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM product WHERE number <= 0"))['count'],
        'pending_reviews' => mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'"))['count']
    ];

    // Thêm dữ liệu doanh thu
    $current_month = date('Y-m');
    $response['revenue'] = [
        'monthly_pending' => mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$current_month' AND payment_status = 'pending'"))['total'] ?? 0,
        'monthly_completed' => mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$current_month' AND payment_status = 'completed'"))['total'] ?? 0,
        'total_pending' => mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'pending'"))['total'] ?? 0,
        'total_completed' => mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'completed'"))['total'] ?? 0
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
