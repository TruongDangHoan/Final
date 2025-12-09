<?php
require_once '../config/config.php';
require_once '../config/dbhelper.php';

// Check if export parameter is set
if (!isset($_GET['export']) || $_GET['export'] !== 'excel') {
    die('Invalid request');
}

// Set headers for Excel download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="orders_export_' . date('Y-m-d_H-i-s') . '.xls"');
header('Cache-Control: max-age=0');

// Build SQL query with filters
$sql = "SELECT order_details.*, product.title as product_title, product.thumbnail,
               orders.fullname, orders.phone_number, orders.address, orders.email, orders.order_date
        FROM order_details 
        LEFT JOIN product ON order_details.product_id = product.id 
        LEFT JOIN orders ON order_details.order_id = orders.id";

$where_conditions = [];
$conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

// Add status filter if provided
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where_conditions[] = "order_details.status = '$status'";
}

// Add date range filter
if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
    $date_from = mysqli_real_escape_string($conn, $_GET['date_from']);
    $where_conditions[] = "orders.order_date >= '$date_from'";
}

if (isset($_GET['date_to']) && !empty($_GET['date_to'])) {
    $date_to = mysqli_real_escape_string($conn, $_GET['date_to']);
    $where_conditions[] = "orders.order_date <= '$date_to 23:59:59'";
}

// Add search filter
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where_conditions[] = "(orders.fullname LIKE '%$search%' OR orders.phone_number LIKE '%$search%' OR product.title LIKE '%$search%')";
}

// Add price range filter
if (isset($_GET['price_range']) && !empty($_GET['price_range'])) {
    $price_range = explode('-', $_GET['price_range']);
    if (count($price_range) == 2) {
        $min_price = intval($price_range[0]);
        $max_price = intval($price_range[1]);
        $where_conditions[] = "(order_details.price * order_details.num) BETWEEN $min_price AND $max_price";
    }
}

// Add selected IDs filter for bulk export
if (isset($_GET['selected_ids']) && !empty($_GET['selected_ids'])) {
    $selected_ids = json_decode($_GET['selected_ids'], true);
    if (!empty($selected_ids)) {
        $ids_string = implode(',', array_map('intval', $selected_ids));
        $where_conditions[] = "order_details.id IN ($ids_string)";
    }
}

// Combine WHERE conditions
if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(" AND ", $where_conditions);
}

// Add sorting
$sort_order = "ORDER BY order_details.id DESC";
if (isset($_GET['sort']) && !empty($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'id_asc':
            $sort_order = "ORDER BY order_details.id ASC";
            break;
        case 'price_desc':
            $sort_order = "ORDER BY (order_details.price * order_details.num) DESC";
            break;
        case 'price_asc':
            $sort_order = "ORDER BY (order_details.price * order_details.num) ASC";
            break;
        case 'date_desc':
            $sort_order = "ORDER BY orders.order_date DESC";
            break;
        case 'date_asc':
            $sort_order = "ORDER BY orders.order_date ASC";
            break;
        default:
            $sort_order = "ORDER BY order_details.id DESC";
    }
}

$sql .= " $sort_order";

$orderList = executeResult($sql);

// Start Excel content
?>
<table border="1">
    <thead>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <th>STT</th>
            <th>Mã Đơn</th>
            <th>Khách Hàng</th>
            <th>Số Điện Thoại</th>
            <th>Email</th>
            <th>Địa Chỉ</th>
            <th>Sản Phẩm</th>
            <th>Số Lượng</th>
            <th>Size</th>
            <th>Đơn Giá (VNĐ)</th>
            <th>Thành Tiền (VNĐ)</th>
            <th>Trạng Thái</th>
            <th>Ngày Đặt</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($orderList)) {
            $index = 1;
            foreach ($orderList as $item) {
                $fullname = $item['fullname'] ?? 'N/A';
                $phone = $item['phone_number'] ?? 'N/A';
                $email = $item['email'] ?? 'N/A';
                $address = $item['address'] ?? 'N/A';
                $orderDate = isset($item['order_date']) ? date('d/m/Y H:i', strtotime($item['order_date'])) : 'N/A';
                $totalPrice = $item['price'] * $item['num'];

                echo '<tr>';
                echo '<td>' . $index . '</td>';
                echo '<td>#' . $item['id'] . '</td>';
                echo '<td>' . htmlspecialchars($fullname) . '</td>';
                echo '<td>' . htmlspecialchars($phone) . '</td>';
                echo '<td>' . htmlspecialchars($email) . '</td>';
                echo '<td>' . htmlspecialchars($address) . '</td>';
                echo '<td>' . htmlspecialchars($item['product_title'] ?? 'Sản phẩm đã xóa') . '</td>';
                echo '<td>' . $item['num'] . '</td>';
                echo '<td>' . strtoupper($item['size']) . '</td>';
                echo '<td>' . number_format($item['price'], 0, ',', '.') . '</td>';
                echo '<td>' . number_format($totalPrice, 0, ',', '.') . '</td>';
                echo '<td>' . htmlspecialchars($item['status']) . '</td>';
                echo '<td>' . $orderDate . '</td>';
                echo '</tr>';

                $index++;
            }
        } else {
            echo '<tr><td colspan="13" style="text-align: center;">Không có dữ liệu</td></tr>';
        }
        ?>
    </tbody>
    <tfoot>
        <tr style="background-color: #e9ecef; font-weight: bold;">
            <td colspan="10" style="text-align: right;">Tổng cộng:</td>
            <td>
                <?php
                $total_sum = 0;
                if (!empty($orderList)) {
                    foreach ($orderList as $item) {
                        $total_sum += $item['price'] * $item['num'];
                    }
                }
                echo number_format($total_sum, 0, ',', '.');
                ?>
            </td>
            <td colspan="2"></td>
        </tr>
    </tfoot>
</table>

<?php
// Add summary information
echo '<br><br>';
echo '<table border="1" style="width: 100%;">';
echo '<tr style="background-color: #f8f9fa; font-weight: bold;"><th colspan="2">Thống Kê Xuất Excel</th></tr>';
echo '<tr><td>Tổng số đơn hàng:</td><td>' . count($orderList) . '</td></tr>';
echo '<tr><td>Tổng doanh thu:</td><td>' . number_format($total_sum, 0, ',', '.') . ' VNĐ</td></tr>';
echo '<tr><td>Ngày xuất:</td><td>' . date('d/m/Y H:i:s') . '</td></tr>';

// Add filter information
if (!empty($where_conditions)) {
    echo '<tr><td>Bộ lọc áp dụng:</td><td>';
    $filter_texts = [];
    if (isset($_GET['status']) && !empty($_GET['status'])) {
        $filter_texts[] = 'Trạng thái: ' . $_GET['status'];
    }
    if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
        $filter_texts[] = 'Từ ngày: ' . $_GET['date_from'];
    }
    if (isset($_GET['date_to']) && !empty($_GET['date_to'])) {
        $filter_texts[] = 'Đến ngày: ' . $_GET['date_to'];
    }
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $filter_texts[] = 'Tìm kiếm: ' . $_GET['search'];
    }
    if (isset($_GET['price_range']) && !empty($_GET['price_range'])) {
        $price_text = '';
        switch ($_GET['price_range']) {
            case '0-100000':
                $price_text = 'Dưới 100k';
                break;
            case '100000-500000':
                $price_text = '100k - 500k';
                break;
            case '500000-1000000':
                $price_text = '500k - 1M';
                break;
            case '1000000-999999999':
                $price_text = 'Trên 1M';
                break;
        }
        $filter_texts[] = 'Khoảng giá: ' . $price_text;
    }
    echo implode(', ', $filter_texts);
    echo '</td></tr>';
}

echo '</table>';
?>