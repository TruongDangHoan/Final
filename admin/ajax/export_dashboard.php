<?php
// Cấu hình múi giờ Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once '../config/config.php';
require_once '../config/dbhelper.php';

// Kết nối database
$conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
mysqli_set_charset($conn, 'UTF8');

// Lấy tham số
$format = $_POST['format'] ?? 'csv';
$time_range = $_POST['time_range'] ?? 'all';

// Thiết lập time range
$where_clause = "";
switch ($time_range) {
    case 'today':
        $where_clause = "WHERE DATE(order_date) = CURDATE()";
        break;
    case '7d':
        $where_clause = "WHERE order_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        break;
    case '1m':
        $where_clause = "WHERE DATE_FORMAT(order_date, '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')";
        break;
    case '3m':
        $where_clause = "WHERE order_date >= DATE_SUB(NOW(), INTERVAL 3 MONTH)";
        break;
    case '6m':
        $where_clause = "WHERE order_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)";
        break;
    case '1y':
        $where_clause = "WHERE order_date >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
        break;
    default:
        $where_clause = "";
}

// Lấy dữ liệu thống kê
$total_products = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM product"))['count'];
$total_users = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM user WHERE role != 'admin'"))['count'];
$total_orders = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders $where_clause"))['count'];
$total_categories = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM category"))['count'];

// Doanh thu theo trạng thái
$where_pending = $where_clause ? $where_clause . " AND payment_status = 'pending'" : "WHERE payment_status = 'pending'";
$where_completed = $where_clause ? $where_clause . " AND payment_status = 'completed'" : "WHERE payment_status = 'completed'";

$revenue_pending = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders $where_pending"))['total'] ?? 0;
$revenue_completed = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders $where_completed"))['total'] ?? 0;
$total_revenue = $revenue_pending + $revenue_completed;

// Đơn hàng chờ xử lý
$pending_orders = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE payment_status = 'pending'"))['count'];

// Sản phẩm hết hàng
$out_of_stock = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM product WHERE number <= 0"))['count'];

// Đánh giá chờ duyệt
$pending_reviews = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'"))['count'];

// Top sản phẩm bán chạy
$top_products_query = "
    SELECT p.title, p.price, COUNT(od.id) as order_count, SUM(od.num) as total_quantity, SUM(od.num * od.price) as total_revenue
    FROM product p
    LEFT JOIN order_details od ON p.id = od.product_id
    LEFT JOIN orders o ON od.order_id = o.id";

if ($where_clause) {
    $top_products_query .= " $where_clause";
}

$top_products_query .= " GROUP BY p.id ORDER BY total_quantity DESC LIMIT 10";
$top_products = mysqli_query($conn, $top_products_query);

// Đơn hàng gần đây
$recent_orders_query = "
    SELECT o.id, o.fullname, o.phone_number, o.total_amount, o.payment_status, o.order_date, COUNT(od.id) as item_count
    FROM orders o
    LEFT JOIN order_details od ON o.id = od.order_id";

if ($where_clause) {
    $recent_orders_query .= " $where_clause";
}

$recent_orders_query .= " GROUP BY o.id ORDER BY o.order_date DESC LIMIT 20";
$recent_orders = mysqli_query($conn, $recent_orders_query);

// Đánh giá gần đây
$recent_reviews = mysqli_query($conn, "
    SELECT r.rating, r.review_title, r.review_content, r.status, r.created_at, p.title as product_title, u.fullname
    FROM reviews r
    LEFT JOIN product p ON r.product_id = p.id
    LEFT JOIN user u ON r.user_id = u.id_user
    ORDER BY r.created_at DESC
    LIMIT 20
");

// Thống kê theo tháng
$monthly_stats = [];
for ($i = 11; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $month_name = date('M Y', strtotime("-$i months"));
    $order_count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month'"))['count'];
    $revenue = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE DATE_FORMAT(order_date, '%Y-%m') = '$month'"))['total'] ?? 0;
    $monthly_stats[] = [
        'month' => $month_name,
        'orders' => $order_count,
        'revenue' => $revenue
    ];
}

if ($format === 'csv') {
    exportCSV($total_products, $total_users, $total_orders, $total_categories, $revenue_pending, $revenue_completed, $total_revenue, $pending_orders, $out_of_stock, $pending_reviews, $top_products, $recent_orders, $recent_reviews, $monthly_stats, $time_range);
} else {
    exportPDF($total_products, $total_users, $total_orders, $total_categories, $revenue_pending, $revenue_completed, $total_revenue, $pending_orders, $out_of_stock, $pending_reviews, $top_products, $recent_orders, $recent_reviews, $monthly_stats, $time_range);
}

function exportCSV($total_products, $total_users, $total_orders, $total_categories, $revenue_pending, $revenue_completed, $total_revenue, $pending_orders, $out_of_stock, $pending_reviews, $top_products, $recent_orders, $recent_reviews, $monthly_stats, $time_range)
{
    $filename = "dashboard_report_" . date('Y-m-d_H-i-s') . ".csv";

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');

    // BOM cho UTF-8
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // Header
    fputcsv($output, ['BÁO CÁO DASHBOARD - ' . strtoupper($time_range)]);
    fputcsv($output, ['Ngày xuất báo cáo: ' . date('d/m/Y H:i:s')]);
    fputcsv($output, []);

    // Thống kê tổng quan
    fputcsv($output, ['THỐNG KÊ TỔNG QUAN']);
    fputcsv($output, ['Chỉ số', 'Giá trị']);
    fputcsv($output, ['Tổng sản phẩm', number_format($total_products)]);
    fputcsv($output, ['Sản phẩm hết hàng', number_format($out_of_stock)]);
    fputcsv($output, ['Tổng khách hàng', number_format($total_users)]);
    fputcsv($output, ['Tổng đơn hàng', number_format($total_orders)]);
    fputcsv($output, ['Đơn hàng chờ xử lý', number_format($pending_orders)]);
    fputcsv($output, ['Tổng danh mục', number_format($total_categories)]);
    fputcsv($output, ['Đánh giá chờ duyệt', number_format($pending_reviews)]);
    fputcsv($output, []);

    // Doanh thu
    fputcsv($output, ['DOANH THU']);
    fputcsv($output, ['Loại', 'Số tiền (VNĐ)']);
    fputcsv($output, ['Doanh thu chờ xử lý', number_format($revenue_pending)]);
    fputcsv($output, ['Doanh thu đã hoàn thành', number_format($revenue_completed)]);
    fputcsv($output, ['Tổng doanh thu', number_format($total_revenue)]);
    fputcsv($output, []);

    // Top sản phẩm bán chạy
    fputcsv($output, ['TOP SẢN PHẨM BÁN CHẠY']);
    fputcsv($output, ['Tên sản phẩm', 'Giá (VNĐ)', 'Số đơn hàng', 'Tổng số lượng', 'Doanh thu (VNĐ)']);
    while ($row = mysqli_fetch_assoc($top_products)) {
        fputcsv($output, [
            $row['title'],
            number_format($row['price']),
            $row['order_count'],
            $row['total_quantity'],
            number_format($row['total_revenue'])
        ]);
    }
    fputcsv($output, []);

    // Đơn hàng gần đây
    fputcsv($output, ['ĐƠN HÀNG GẦN ĐÂY']);
    fputcsv($output, ['ID', 'Khách hàng', 'SĐT', 'Số lượng SP', 'Tổng tiền (VNĐ)', 'Trạng thái', 'Ngày đặt']);
    while ($row = mysqli_fetch_assoc($recent_orders)) {
        fputcsv($output, [
            $row['id'],
            $row['fullname'],
            $row['phone_number'],
            $row['item_count'],
            number_format($row['total_amount']),
            $row['payment_status'],
            date('d/m/Y H:i', strtotime($row['order_date']))
        ]);
    }
    fputcsv($output, []);

    // Đánh giá gần đây
    fputcsv($output, ['ĐÁNH GIÁ GẦN ĐÂY']);
    fputcsv($output, ['Sản phẩm', 'Khách hàng', 'Điểm', 'Tiêu đề', 'Nội dung', 'Trạng thái', 'Ngày đánh giá']);
    while ($row = mysqli_fetch_assoc($recent_reviews)) {
        fputcsv($output, [
            $row['product_title'],
            $row['fullname'],
            $row['rating'] . '/5',
            $row['review_title'],
            $row['review_content'],
            $row['status'],
            date('d/m/Y H:i', strtotime($row['created_at']))
        ]);
    }
    fputcsv($output, []);

    // Thống kê theo tháng
    fputcsv($output, ['THỐNG KÊ THEO THÁNG (12 THÁNG GẦN ĐÂY)']);
    fputcsv($output, ['Tháng', 'Số đơn hàng', 'Doanh thu (VNĐ)']);
    foreach ($monthly_stats as $stat) {
        fputcsv($output, [
            $stat['month'],
            $stat['orders'],
            number_format($stat['revenue'])
        ]);
    }

    fclose($output);
    exit;
}

function exportPDF($total_products, $total_users, $total_orders, $total_categories, $revenue_pending, $revenue_completed, $total_revenue, $pending_orders, $out_of_stock, $pending_reviews, $top_products, $recent_orders, $recent_reviews, $monthly_stats, $time_range)
{
    // Tạo HTML content cho PDF
    $html = generatePDFHTML($total_products, $total_users, $total_orders, $total_categories, $revenue_pending, $revenue_completed, $total_revenue, $pending_orders, $out_of_stock, $pending_reviews, $top_products, $recent_orders, $recent_reviews, $monthly_stats, $time_range);

    // Thiết lập headers cho PDF download
    $filename = "dashboard_report_" . date('Y-m-d_H-i-s') . ".html";

    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    echo $html;
    exit;
}

function generatePDFHTML($total_products, $total_users, $total_orders, $total_categories, $revenue_pending, $revenue_completed, $total_revenue, $pending_orders, $out_of_stock, $pending_reviews, $top_products, $recent_orders, $recent_reviews, $monthly_stats, $time_range)
{
    $html = '<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo Cáo Dashboard - ' . strtoupper($time_range) . '</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            line-height: 1.6;
            color: #333;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 2px solid #667eea;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 20px; 
            margin-bottom: 30px; 
        }
        .stat-card { 
            border: 1px solid #ddd; 
            padding: 20px; 
            border-radius: 8px; 
            text-align: center;
            background: #f8f9fa;
        }
        .stat-number { 
            font-size: 28px; 
            font-weight: bold; 
            color: #667eea; 
            margin-bottom: 5px;
        }
        .stat-label { 
            color: #666; 
            font-weight: 500;
        }
        .stat-details {
            margin-top: 10px;
            font-size: 12px;
            color: #888;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 30px; 
            font-size: 14px;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 12px 8px; 
            text-align: left; 
        }
        th { 
            background-color: #667eea; 
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .section-title { 
            margin-top: 40px; 
            margin-bottom: 20px; 
            color: #667eea;
            font-size: 20px;
            border-left: 4px solid #667eea;
            padding-left: 15px;
        }
        .revenue-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .revenue-item {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
        }
        .revenue-item.pending {
            background: #fff3cd;
        }
        .revenue-item.completed {
            background: #d1ecf1;
        }
        .revenue-item.total {
            background: #d4edda;
        }
        @media print {
            body { margin: 10px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .revenue-breakdown { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Báo Cáo Dashboard - ' . strtoupper($time_range) . '</h1>
        <p>Ngày xuất báo cáo: ' . date('d/m/Y H:i:s') . '</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">' . number_format($total_products) . '</div>
            <div class="stat-label">Tổng Sản Phẩm</div>
            <div class="stat-details">' . $out_of_stock . ' sản phẩm hết hàng</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">' . number_format($total_users) . '</div>
            <div class="stat-label">Tổng Khách Hàng</div>
            <div class="stat-details">Tăng trưởng ổn định</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">' . number_format($total_orders) . '</div>
            <div class="stat-label">Tổng Đơn Hàng</div>
            <div class="stat-details">' . $pending_orders . ' đơn chờ xử lý</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">' . number_format($total_categories) . '</div>
            <div class="stat-label">Tổng Danh Mục</div>
            <div class="stat-details">Đa dạng sản phẩm</div>
        </div>
    </div>
    
    <h2 class="section-title">Doanh Thu Chi Tiết</h2>
    <div class="revenue-breakdown">
        <div class="revenue-item pending">
            <div class="stat-number">' . number_format($revenue_pending) . '</div>
            <div class="stat-label">Chờ Xử Lý</div>
        </div>
        <div class="revenue-item completed">
            <div class="stat-number">' . number_format($revenue_completed) . '</div>
            <div class="stat-label">Đã Hoàn Thành</div>
        </div>
        <div class="revenue-item total">
            <div class="stat-number">' . number_format($total_revenue) . '</div>
            <div class="stat-label">Tổng Doanh Thu</div>
        </div>
    </div>
    
    <h2 class="section-title">Top Sản Phẩm Bán Chạy</h2>
    <table>
        <thead>
            <tr>
                <th>Tên Sản Phẩm</th>
                <th>Giá (VNĐ)</th>
                <th>Số Đơn Hàng</th>
                <th>Tổng Số Lượng</th>
                <th>Doanh Thu (VNĐ)</th>
            </tr>
        </thead>
        <tbody>';

    while ($row = mysqli_fetch_assoc($top_products)) {
        $html .= '
            <tr>
                <td>' . htmlspecialchars($row['title']) . '</td>
                <td>' . number_format($row['price']) . '</td>
                <td>' . $row['order_count'] . '</td>
                <td>' . $row['total_quantity'] . '</td>
                <td>' . number_format($row['total_revenue']) . '</td>
            </tr>';
    }

    $html .= '
        </tbody>
    </table>
    
    <h2 class="section-title">Đơn Hàng Gần Đây</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Khách Hàng</th>
                <th>SĐT</th>
                <th>Số SP</th>
                <th>Tổng Tiền (VNĐ)</th>
                <th>Trạng Thái</th>
                <th>Ngày Đặt</th>
            </tr>
        </thead>
        <tbody>';

    while ($row = mysqli_fetch_assoc($recent_orders)) {
        $html .= '
            <tr>
                <td>' . $row['id'] . '</td>
                <td>' . htmlspecialchars($row['fullname']) . '</td>
                <td>' . $row['phone_number'] . '</td>
                <td>' . $row['item_count'] . '</td>
                <td>' . number_format($row['total_amount']) . '</td>
                <td>' . ucfirst($row['payment_status']) . '</td>
                <td>' . date('d/m/Y H:i', strtotime($row['order_date'])) . '</td>
            </tr>';
    }

    $html .= '
        </tbody>
    </table>
    
    <h2 class="section-title">Thống Kê Theo Tháng (12 Tháng Gần Đây)</h2>
    <table>
        <thead>
            <tr>
                <th>Tháng</th>
                <th>Số Đơn Hàng</th>
                <th>Doanh Thu (VNĐ)</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($monthly_stats as $stat) {
        $html .= '
            <tr>
                <td>' . $stat['month'] . '</td>
                <td>' . $stat['orders'] . '</td>
                <td>' . number_format($stat['revenue']) . '</td>
            </tr>';
    }

    $html .= '
        </tbody>
    </table>
    
    <h2 class="section-title">Đánh Giá Gần Đây</h2>
    <table>
        <thead>
            <tr>
                <th>Sản Phẩm</th>
                <th>Khách Hàng</th>
                <th>Điểm</th>
                <th>Tiêu Đề</th>
                <th>Trạng Thái</th>
                <th>Ngày Đánh Giá</th>
            </tr>
        </thead>
        <tbody>';

    while ($row = mysqli_fetch_assoc($recent_reviews)) {
        $html .= '
            <tr>
                <td>' . htmlspecialchars($row['product_title']) . '</td>
                <td>' . htmlspecialchars($row['fullname']) . '</td>
                <td>' . $row['rating'] . '/5</td>
                <td>' . htmlspecialchars($row['review_title']) . '</td>
                <td>' . ucfirst($row['status']) . '</td>
                <td>' . date('d/m/Y H:i', strtotime($row['created_at'])) . '</td>
            </tr>';
    }

    $html .= '
        </tbody>
    </table>
    
    <div style="margin-top: 40px; text-align: center; color: #666; font-size: 12px;">
        <p>Báo cáo được tạo tự động bởi hệ thống quản trị</p>
        <p>Thời gian: ' . date('d/m/Y H:i:s') . '</p>
    </div>
</body>
</html>';

    return $html;
}
