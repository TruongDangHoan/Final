<?php
$page_title = 'Quản Lý Khách Hàng';
$current_page = 'user';
include '../Layout/header_sub.php';
?>
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h1 class="h3 text-white mb-0">
                            <i class="bi bi-person-check me-2"></i>
                            Quản Lý Khách Hàng
                        </h1>
                        <p class="text-white-50 mb-0">Tổng quan và quản lý tất cả khách hàng trong hệ thống</p>
                    </div>
                    <div class="col-auto">
                        <a href="add.php" class="btn btn-light btn-lg shadow">
                            <i class="bi bi-plus-circle me-2"></i>
                            Thêm Khách Hàng
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Khách Hàng</span>
                        <span class="h2 font-bold mb-0 text-primary">
                            <?php
                            $sql = "SELECT * FROM `user`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-primary text-white text-xl rounded-3">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Đơn Hàng</span>
                        <span class="h2 font-bold mb-0 text-success">
                            <?php
                            $sql = "SELECT * FROM `order_details`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-success text-white text-xl rounded-3">
                            <i class="bi bi-cart-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Sản Phẩm</span>
                        <span class="h2 font-bold mb-0 text-info">
                            <?php
                            $sql = "SELECT * FROM `product`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-info text-white text-xl rounded-3">
                            <i class="bi bi-bag-heart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Danh Mục</span>
                        <span class="h2 font-bold mb-0 text-warning">
                            <?php
                            $sql = "SELECT * FROM `category`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-warning text-white text-xl rounded-3">
                            <i class="bi bi-tags"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white border-0 py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi bi-list-ul me-2 text-primary"></i>
                            Danh Sách Khách Hàng
                        </h4>
                    </div>
                    <div class="col-auto">
                        <div class="row g-2">
                            <div class="col-auto">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    <?php
                                    if (!isset($_GET['page'])) {
                                        $pg = 1;
                                        echo 'Trang: 1';
                                    } else {
                                        $pg = $_GET['page'];
                                        echo 'Trang: ' . $pg;
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="col-auto">
                                <a href="add.php" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Thêm Mới
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 px-4">STT</th>
                                <th class="border-0">Thông Tin</th>
                                <th class="border-0">Email</th>
                                <th class="border-0">Số Điện Thoại</th>
                                <th class="border-0">Quyền</th>
                                <th class="border-0">Ngày Đăng Ký</th>
                                <th class="border-0">Trạng Thái</th>
                                <th class="border-0 text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Lấy danh sách Khách Hàng
                            try {
                                if (isset($_GET['page'])) {
                                    $page = $_GET['page'];
                                } else {
                                    $page = 1;
                                }
                                $limit = 10;
                                $start = ($page - 1) * $limit;

                                $sql = "SELECT * FROM user ORDER BY id_user DESC LIMIT $start, $limit";
                                $userList = executeResult($sql);
                                $index = $start + 1;

                                if (!empty($userList)) {
                                    foreach ($userList as $item) {
                                        $statusBadge = 'bg-success';
                                        $statusText = 'Hoạt động';

                                        echo '<tr>
                                                        <td class="px-4">
                                                            <span class="badge bg-primary">' . $index . '</span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-sm bg-primary rounded-circle me-2">
                                                                    <span class="text-white small">' . strtoupper(substr($item['fullname'], 0, 2)) . '</span>
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-0">' . htmlspecialchars($item['fullname']) . '</h6>
                                                                    <small class="text-muted">ID: #' . $item['id_user'] . '</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <a href="mailto:' . $item['email'] . '" class="text-decoration-none">
                                                                <i class="bi bi-envelope me-1"></i>' . $item['email'] . '
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="tel:' . $item['dienthoai'] . '" class="text-decoration-none">
                                                                <i class="bi bi-telephone me-1"></i>' . ($item['dienthoai'] ?? 'Chưa có') . '
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-info">' . htmlspecialchars($item['role']) . '</span>
                                                        </td>
                                                        <td class="text-muted">N/A</td>
                                                        <td>
                                                            <span class="badge ' . $statusBadge . ' rounded-pill">' . $statusText . '</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group" role="group">
                                                                <a href="add.php?id_user=' . $item['id_user'] . '" 
                                                                   class="btn btn-warning btn-sm" 
                                                                   title="Chỉnh sửa">
                                                                    <i class="bi bi-pencil"></i>
                                                                </a>
                                                                <button class="btn btn-danger btn-sm" 
                                                                        onclick="deleteUser(' . $item['id_user'] . ', \'' . addslashes($item['fullname']) . '\')" 
                                                                        title="Xóa">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>';
                                        $index++;
                                    }
                                } else {
                                    echo '<tr>
                                                    <td colspan="7" class="text-center py-5">
                                                        <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                                                        <h5 class="text-muted mt-3">Chưa có khách hàng nào</h5>
                                                        <p class="text-muted">Hãy thêm khách hàng đầu tiên của bạn</p>
                                                        <a href="add.php" class="btn btn-primary">
                                                            <i class="bi bi-plus-circle me-2"></i>Thêm Khách Hàng
                                                        </a>
                                                    </td>
                                                  </tr>';
                                }
                            } catch (Exception $e) {
                                echo '<tr>
                                                <td colspan="7" class="text-center py-4">
                                                    <div class="alert alert-danger" role="alert">
                                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                                        Lỗi: ' . $e->getMessage() . '
                                                    </div>
                                                </td>
                                              </tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="card-footer bg-white border-0 py-4">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <?php
                        $sql = "SELECT * FROM `user`";
                        $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result)) {
                            $numrow = mysqli_num_rows($result);
                            $current_page = ceil($numrow / 10);
                        }
                        for ($i = 1; $i <= $current_page; $i++) {
                            $active = ($i == (isset($_GET['page']) ? $_GET['page'] : 1)) ? 'active' : '';
                            echo '<li class="page-item ' . $active . '">
                                            <a class="page-link" href="?page=' . $i . '">' . $i . '</a>
                                          </li>';
                        }
                        ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
</div>

<style>
    .hover-lift:hover {
        transform: translateY(-2px);
    }

    .icon-shape {
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar {
        width: 2rem;
        height: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.1);
    }

    .btn-group .btn {
        border-radius: 0.25rem;
        margin: 0 1px;
    }
</style>

<script type="text/javascript">
    function deleteUser(id, name) {
        Swal.fire({
            title: 'Bạn có chắc chắn?',
            text: `Bạn có muốn xoá khách hàng "${name}" không?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Xoá',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX delete
                $.post('ajax.php', {
                    'id_user': id,
                    'action': 'delete'
                }, function(data) {
                    try {
                        const response = typeof data === 'string' ? JSON.parse(data) : data;
                        if (response.success) {
                            Swal.fire('Đã xoá!', response.message, 'success')
                                .then(() => {
                                    location.reload();
                                });
                        } else {
                            Swal.fire('Lỗi!', response.message, 'error');
                        }
                    } catch (e) {
                        Swal.fire('Lỗi!', 'Có lỗi xảy ra khi xử lý phản hồi từ server.', 'error');
                    }
                }).fail(function() {
                    Swal.fire('Lỗi!', 'Không thể kết nối đến server.', 'error');
                });
            }
        });
    }

    // Display alert messages from session
    $(document).ready(function() {
        <?php if (isset($_SESSION['success'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: '<?= $_SESSION['success'] ?>',
                confirmButtonText: 'OK',
                confirmButtonColor: '#28a745',
                timer: 3000
            });
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: '<?= $_SESSION['error'] ?>',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545'
            });
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['warning'])): ?>
            Swal.fire({
                icon: 'warning',
                title: 'Cảnh báo!',
                text: '<?= $_SESSION['warning'] ?>',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ffc107'
            });
            <?php unset($_SESSION['warning']); ?>
        <?php endif; ?>
    });
</script>