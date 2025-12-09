<?php
$page_title = 'Quản Lý Banner';
$current_page = 'banner';
include '../Layout/header_sub.php';
?>

<style>
    /* Responsive banner thumbnail styles */
    .banner-thumbnail {
        object-fit: cover;
        transition: transform 0.3s ease;
        cursor: pointer;
    }

    .banner-thumbnail:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    /* Mobile devices (up to 576px) */
    @media (max-width: 575.98px) {
        .banner-thumbnail {
            width: 60px;
            height: 40px;
        }
    }

    /* Tablets (576px to 768px) */
    @media (min-width: 576px) and (max-width: 767.98px) {
        .banner-thumbnail {
            width: 80px;
            height: 50px;
        }
    }

    /* Small laptops (768px to 992px) */
    @media (min-width: 768px) and (max-width: 991.98px) {
        .banner-thumbnail {
            width: 100px;
            height: 65px;
        }
    }

    /* Desktop and large screens (992px and up) */
    @media (min-width: 992px) {
        .banner-thumbnail {
            width: 120px;
            height: 80px;
        }
    }

    /* Large desktop screens (1200px and up) */
    @media (min-width: 1200px) {
        .banner-thumbnail {
            width: 140px;
            height: 90px;
        }
    }

    /* Extra large screens (1400px and up) */
    @media (min-width: 1400px) {
        .banner-thumbnail {
            width: 160px;
            height: 100px;
        }
    }

    /* Table responsive improvements */
    .table td {
        vertical-align: middle;
    }

    /* Banner preview modal */
    .banner-modal {
        cursor: pointer;
    }
</style>
<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h1 class="h3 text-white mb-0">
                            <i class="bi bi-image me-2"></i>
                            Quản Lý Banner
                        </h1>
                        <p class="text-white-50 mb-0">Tổng quan và quản lý tất cả banner hiển thị trên trang chủ</p>
                    </div>
                    <div class="col-auto">
                        <a href="add.php" class="btn btn-light btn-lg shadow">
                            <i class="bi bi-plus-circle me-2"></i>
                            Thêm Banner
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Banner</span>
                        <span class="h2 font-bold mb-0 text-primary">
                            <?php
                            $sql = "SELECT * FROM `banner`";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-primary text-white text-xl rounded-3">
                            <i class="bi bi-image"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Banner Slider</span>
                        <span class="h2 font-bold mb-0 text-success">
                            <?php
                            $sql = "SELECT * FROM `banner` WHERE type = 'slider' AND is_active = 1";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-success text-white text-xl rounded-3">
                            <i class="bi bi-sliders"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Banner Collection</span>
                        <span class="h2 font-bold mb-0 text-info">
                            <?php
                            $sql = "SELECT * FROM `banner` WHERE type = 'collection' AND is_active = 1";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-info text-white text-xl rounded-3">
                            <i class="bi bi-collection"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Banner Static</span>
                        <span class="h2 font-bold mb-0 text-warning">
                            <?php
                            $sql = "SELECT * FROM `banner` WHERE type = 'static' AND is_active = 1";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            echo '<span>' . mysqli_num_rows($result) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-warning text-white text-xl rounded-3">
                            <i class="bi bi-image-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter and Search -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Tìm kiếm banner..." id="searchInput">
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <select class="form-select" id="filterType">
                    <option value="">Tất cả loại banner</option>
                    <option value="slider">Banner Slider</option>
                    <option value="collection">Banner Collection</option>
                    <option value="static">Banner Static</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Banner List -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header border-0 py-4">
                <h4 class="mb-0">
                    <i class="bi bi-list me-2 text-primary"></i>
                    Danh Sách Banner
                </h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap mb-0" id="bannerTable">
                        <thead>
                            <tr>
                                <th scope="col" class="border-0 ps-4">#</th>
                                <th scope="col" class="border-0">Hình ảnh</th>
                                <th scope="col" class="border-0">Tiêu đề</th>
                                <th scope="col" class="border-0">Nội dung</th>
                                <th scope="col" class="border-0">Loại</th>
                                <th scope="col" class="border-0">Link</th>
                                <th scope="col" class="border-0">Vị trí</th>
                                <th scope="col" class="border-0">Trạng thái</th>
                                <th scope="col" class="border-0">Ngày tạo</th>
                                <th scope="col" class="border-0 pe-4">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM banner ORDER BY type, position ASC";
                            $bannerList = executeResult($sql);
                            $index = 1;
                            foreach ($bannerList as $item) {
                                echo '<tr>';
                                echo '<td class="ps-4">' . ($index++) . '</td>';
                                echo '<td>';
                                echo '<img src="../../images/' . $item['image'] . '" alt="' . $item['title'] . '" class="rounded banner-thumbnail" onclick="showBannerModal(\'../../images/' . $item['image'] . '\', \'' . addslashes($item['title']) . '\')" data-bs-toggle="tooltip" title="Click để xem ảnh lớn">';
                                echo '</td>';
                                echo '<td>';
                                echo '<div class="fw-bold">' . $item['title'] . '</div>';
                                echo '</td>';
                                echo '<td>';
                                if ($item['banner_title']) {
                                    echo '<div class="small text-muted mb-1"><strong>Tiêu đề:</strong> ' . $item['banner_title'] . '</div>';
                                }
                                if ($item['banner_subtitle']) {
                                    echo '<div class="small text-muted mb-1"><strong>Phụ đề:</strong> ' . $item['banner_subtitle'] . '</div>';
                                }
                                if ($item['button_text']) {
                                    echo '<div class="small text-muted"><strong>Nút:</strong> ' . $item['button_text'] . '</div>';
                                }
                                echo '</td>';
                                echo '<td>';
                                $typeClass = '';
                                $typeText = '';
                                switch ($item['type']) {
                                    case 'slider':
                                        $typeClass = 'bg-primary';
                                        $typeText = 'Slider';
                                        break;
                                    case 'collection':
                                        $typeClass = 'bg-info';
                                        $typeText = 'Collection';
                                        break;
                                    case 'static':
                                        $typeClass = 'bg-warning';
                                        $typeText = 'Static';
                                        break;
                                }
                                echo '<span class="badge ' . $typeClass . '">' . $typeText . '</span>';
                                echo '</td>';
                                echo '<td>';
                                if ($item['link_url']) {
                                    echo '<a href="' . $item['link_url'] . '" class="text-decoration-none" target="_blank">';
                                    echo '<i class="bi bi-link-45deg me-1"></i>' . substr($item['link_url'], 0, 30) . '...';
                                    echo '</a>';
                                } else {
                                    echo '<span class="text-muted">Không có</span>';
                                }
                                echo '</td>';
                                echo '<td>';
                                echo '<span class="badge bg-secondary">' . $item['position'] . '</span>';
                                echo '</td>';
                                echo '<td>';
                                if ($item['is_active'] == 1) {
                                    echo '<span class="badge bg-success">Hiển thị</span>';
                                } else {
                                    echo '<span class="badge bg-danger">Ẩn</span>';
                                }
                                echo '</td>';
                                echo '<td>' . date('d/m/Y', strtotime($item['created_at'])) . '</td>';
                                echo '<td class="pe-4">';
                                echo '<div class="btn-group" role="group">';
                                echo '<a href="add.php?id=' . $item['id'] . '" class="btn btn-sm btn-outline-primary" title="Chỉnh sửa">';
                                echo '<i class="bi bi-pencil-square"></i>';
                                echo '</a>';
                                echo '<button onclick="deleteBanner(' . $item['id'] . ', \'' . $item['title'] . '\')" class="btn btn-sm btn-outline-danger" title="Xóa">';
                                echo '<i class="bi bi-trash"></i>';
                                echo '</button>';
                                echo '</div>';
                                echo '</td>';
                                echo '</tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Banner Preview Modal -->
<div class="modal fade" id="bannerModal" tabindex="-1" aria-labelledby="bannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bannerModalLabel">Xem Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="bannerModalImage" src="" alt="" class="img-fluid rounded shadow">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Show banner modal function
    function showBannerModal(imageSrc, title) {
        $('#bannerModalImage').attr('src', imageSrc);
        $('#bannerModalImage').attr('alt', title);
        $('#bannerModalLabel').text(title);
        $('#bannerModal').modal('show');
    }

    // Delete banner function
    function deleteBanner(id, title) {
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: `Bạn có chắc muốn xóa banner "${title}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('ajax.php', {
                    action: 'delete',
                    id: id
                }, function(response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        Swal.fire({
                            title: 'Thành công!',
                            text: data.message,
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Lỗi!',
                            text: data.message,
                            icon: 'error'
                        });
                    }
                });
            }
        });
    }

    // Search and filter functionality
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        $('#searchInput').on('keyup', function() {
            filterTable();
        });

        $('#filterType').on('change', function() {
            filterTable();
        });

        function filterTable() {
            const searchValue = $('#searchInput').val().toLowerCase();
            const typeFilter = $('#filterType').val();

            $('#bannerTable tbody tr').each(function() {
                const row = $(this);
                const title = row.find('td:nth-child(3)').text().toLowerCase();
                const type = row.find('td:nth-child(4) .badge').text().toLowerCase();

                let showRow = true;

                // Search filter
                if (searchValue && !title.includes(searchValue)) {
                    showRow = false;
                }

                // Type filter
                if (typeFilter && !type.includes(typeFilter)) {
                    showRow = false;
                }

                row.toggle(showRow);
            });
        }
    });
</script>

<?php
// Display messages
if (isset($_SESSION['success'])) {
    echo '<script>
            Swal.fire({
                title: "Thành công!",
                text: "' . $_SESSION['success'] . '",
                icon: "success",
                timer: 2000,
                showConfirmButton: false
            });
        </script>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<script>
            Swal.fire({
                title: "Lỗi!",
                text: "' . $_SESSION['error'] . '",
                icon: "error"
            });
        </script>';
    unset($_SESSION['error']);
}
?>