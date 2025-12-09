<?php
session_start();
if (!isset($_COOKIE['tendangnhap'])) {
    header('Location: login.php');
}
include('config.php');
require_once('database/dbhelper.php');

if (isset($_POST['submit'])) {
    $hovaten = $_POST['hovaten'];
    $email = $_POST['email'];
    $message_contact = $_POST['message_contact'];
    $created_at = $updated_at = date('Y-m-d H:s:i');
    if (isset($_COOKIE['tendangnhap'])) {
        $tendangnhap = $_COOKIE['tendangnhap'];
        $sql = "SELECT * FROM user WHERE tendangnhap = '$tendangnhap'";
        $user = executeResult($sql);
        foreach ($user as $item) {
            $userId = $item['id_user'];
        }
    } else {
        $userId = "";
    }

    if (empty($hovaten) || empty($email) || empty($message_contact)) {
        echo 'Vui lòng nhập đầy đủ thông tin!';
        exit;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo 'Vui lòng nhập đúng định dạng email!';
        exit;
    } else {
        if (isset($_COOKIE['tendangnhap'])) {
            if ($hovaten != "" && $email != "" &&  $message_contact != "") {
                $sql = mysqli_query($mysqli, "INSERT INTO contact(hoten,email,message_contact,id_user,created_at,updated_at) VALUE('" . $hovaten . "','" . $email . "','" . $message_contact . "','" . $userId . "','" . $created_at . "','" . $updated_at . "')");
                echo '<script>alert("Gửi liên hệ thành công.");
                        window.location.href="index.php";
                        </script>';
            }
        } else {
            if ($hovaten != "" && $email != "" &&  $message_contact != "") {
                $sql = mysqli_query($mysqli, "INSERT INTO contact(hoten,email,message_contact,created_at,updated_at) VALUE('" . $hovaten . "','" . $email . "','" . $message_contact . "','" . $created_at . "','" . $updated_at . "')");
                echo '<script>alert("Gửi liên hệ thành công.");
                        window.location.href="index.php";
                        </script>';
            }
        }
    }
}
?>

<?php include("Layout/header.php"); ?>

<style>
    /* Modern Mailbox Styles */
    .mailbox-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 80px 0;
        position: relative;
    }

    .mailbox-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect x="10" y="10" width="80" height="80" fill="rgba(255,255,255,0.03)" rx="10"/></svg>') repeat;
        pointer-events: none;
    }

    .page-header {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
        z-index: 2;
    }

    .page-header h1 {
        color: white;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 15px;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .page-header p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 18px;
        margin: 0;
    }

    .page-header .breadcrumb {
        color: rgba(255, 255, 255, 0.8);
        font-size: 16px;
        margin-top: 10px;
    }

    .page-header .breadcrumb a {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .mailbox-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        position: relative;
        z-index: 2;
    }

    .mailbox-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .mailbox-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #ecf0f1;
    }

    .mailbox-header h2 {
        color: #2c3e50;
        font-size: 2rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .mailbox-header h2 i {
        margin-right: 10px;
        color: #667eea;
    }

    .page-info {
        color: #7f8c8d;
        font-size: 14px;
        background: #f8f9fa;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 500;
    }

    .stats-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-item {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 20px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        opacity: 0.9;
    }

    .messages-grid {
        display: grid;
        gap: 20px;
    }

    .message-card {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 25px;
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .message-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        background: white;
    }

    .message-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 15px;
    }

    .sender-info h4 {
        color: #2c3e50;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .sender-info p {
        color: #7f8c8d;
        font-size: 14px;
        margin: 0;
    }

    .message-date {
        background: #667eea;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .message-content {
        color: #2c3e50;
        font-size: 16px;
        line-height: 1.6;
        background: white;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #e1e8ed;
        margin-top: 15px;
        position: relative;
    }

    .message-content::before {
        content: '"';
        position: absolute;
        top: -10px;
        left: 20px;
        font-size: 3rem;
        color: #667eea;
        font-family: serif;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        color: #bdc3c7;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: #2c3e50;
    }

    .empty-state p {
        font-size: 16px;
        margin-bottom: 30px;
    }

    .btn-primary {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-primary i {
        margin-right: 8px;
    }

    /* Pagination */
    .pagination-wrapper {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }

    .pagination {
        display: flex;
        gap: 10px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .page-item {
        margin: 0;
    }

    .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: white;
        color: #667eea;
        border: 2px solid #e1e8ed;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .page-link:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
        transform: translateY(-2px);
    }

    .page-item.active .page-link {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    @media (max-width: 768px) {
        .mailbox-modern {
            padding: 40px 20px;
        }

        .mailbox-card {
            padding: 25px 20px;
        }

        .mailbox-header {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }

        .message-header {
            flex-direction: column;
            gap: 10px;
        }

        .message-date {
            align-self: flex-start;
        }

        .page-header h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="mailbox-modern">
    <!-- Page Header -->
    <div class="page-header">
        <h1>Hộp Thư Đã Gửi</h1>
        <p>Quản lý các tin nhắn liên hệ của bạn</p>
        <div class="breadcrumb">
            <a href="index.php">Trang chủ</a> / Hộp thư
        </div>
    </div>

    <!-- Mailbox Content -->
    <div class="mailbox-container">
        <div class="mailbox-card">
            <div class="mailbox-header">
                <h2>
                    <i class="fa fa-inbox"></i>
                    Tin Nhắn Đã Gửi
                </h2>
                <div class="page-info">
                    <?php
                    if (!isset($_GET['page'])) {
                        $pg = 1;
                        echo 'Trang: 1';
                    } else {
                        $pg = $_GET['page'];
                        echo 'Trang: ' . $pg;
                    }
                    ?>
                </div>
            </div>

            <?php
            // Calculate statistics
            $totalSql = "SELECT COUNT(*) as total FROM contact";
            $totalResult = executeSingleResult($totalSql);
            $totalMessages = $totalResult['total'] ?? 0;

            $todaySql = "SELECT COUNT(*) as today FROM contact WHERE DATE(created_at) = CURDATE()";
            $todayResult = executeSingleResult($todaySql);
            $todayMessages = $todayResult['today'] ?? 0;

            $weekSql = "SELECT COUNT(*) as week FROM contact WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            $weekResult = executeSingleResult($weekSql);
            $weekMessages = $weekResult['week'] ?? 0;
            ?>

            <!-- Statistics -->
            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-number"><?= $totalMessages ?></div>
                    <div class="stat-label">Tổng tin nhắn</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= $todayMessages ?></div>
                    <div class="stat-label">Hôm nay</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= $weekMessages ?></div>
                    <div class="stat-label">Tuần này</div>
                </div>
            </div>

            <!-- Messages -->
            <div class="messages-grid">
                <?php
                try {
                    if (isset($_GET['page'])) {
                        $page = $_GET['page'];
                    } else {
                        $page = 1;
                    }
                    $limit = 5;
                    $start = ($page - 1) * $limit;

                    $sql = "SELECT contact.*, user.tendangnhap 
                            FROM contact 
                            LEFT JOIN user ON contact.id_user = user.id_user 
                            ORDER BY contact.created_at DESC 
                            LIMIT $start, $limit";
                    $contactList = executeResult($sql);

                    if (!empty($contactList)) {
                        foreach ($contactList as $item) {
                            $displayName = !empty($item['tendangnhap']) ? $item['tendangnhap'] : 'Khách';
                            $createdDate = date('d/m/Y H:i', strtotime($item['created_at']));
                ?>
                            <div class="message-card">
                                <div class="message-header">
                                    <div class="sender-info">
                                        <h4><?= htmlspecialchars($item['hoten']) ?></h4>
                                        <p>
                                            <i class="fa fa-envelope"></i> <?= htmlspecialchars($item['email']) ?>
                                            <?php if (!empty($item['tendangnhap'])): ?>
                                                | <i class="fa fa-user"></i> <?= htmlspecialchars($displayName) ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="message-date">
                                        <i class="fa fa-clock-o"></i> <?= $createdDate ?>
                                    </div>
                                </div>
                                <div class="message-content">
                                    <?= nl2br(htmlspecialchars($item['message_contact'])) ?>
                                </div>
                            </div>
                        <?php
                        }
                    } else {
                        ?>
                        <div class="empty-state">
                            <i class="fa fa-inbox"></i>
                            <h3>Chưa có tin nhắn nào</h3>
                            <p>Bạn chưa gửi tin nhắn liên hệ nào. Hãy bắt đầu trò chuyện với chúng tôi!</p>
                            <a href="contact_us.php" class="btn-primary">
                                <i class="fa fa-plus"></i>
                                Gửi tin nhắn mới
                            </a>
                        </div>
                <?php
                    }
                } catch (Exception $e) {
                    echo '<div class="empty-state">
                            <i class="fa fa-exclamation-triangle"></i>
                            <h3>Có lỗi xảy ra</h3>
                            <p>Không thể tải tin nhắn. Vui lòng thử lại sau.</p>
                          </div>';
                }
                ?>
            </div>

            <!-- Pagination -->
            <?php if (!empty($contactList)): ?>
                <div class="pagination-wrapper">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            <?php
                            $totalSql = "SELECT COUNT(*) as total FROM contact";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $totalSql);
                            if (mysqli_num_rows($result)) {
                                $row = mysqli_fetch_assoc($result);
                                $numrow = $row['total'];
                                $current_page = ceil($numrow / 5);
                            }

                            for ($i = 1; $i <= $current_page; $i++) {
                                $activeClass = ($i == $pg) ? 'active' : '';
                                echo '<li class="page-item ' . $activeClass . '">
                                    <a class="page-link" href="?page=' . $i . '">' . $i . '</a>
                                  </li>';
                            }
                            ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>

            <!-- Actions -->
            <div style="margin-top: 40px; text-align: center; padding-top: 30px; border-top: 2px solid #ecf0f1;">
                <a href="contact_us.php" class="btn-primary" style="margin-right: 15px;">
                    <i class="fa fa-plus"></i>
                    Gửi tin nhắn mới
                </a>
                <a href="index.php" class="btn-primary">
                    <i class="fa fa-home"></i>
                    Về trang chủ
                </a>
            </div>
        </div>
    </div>
</div>

<?php include("Layout/footer.php"); ?>