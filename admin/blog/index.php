<?php
$page_title = 'Quản Lý Blog';
$current_page = 'blog';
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
                            <i class="bi bi-journal-text me-2"></i>
                            Quản Lý Blog
                        </h1>
                        <p class="text-white-50 mb-0">Tổng quan và quản lý tất cả bài viết blog</p>
                    </div>
                    <div class="col-auto">
                        <a href="add.php" class="btn btn-light btn-lg shadow">
                            <i class="bi bi-plus-circle me-2"></i>
                            Thêm Bài Viết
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Bài Viết</span>
                        <span class="h2 font-bold mb-0 text-primary">
                            <?php
                            $sql = "SELECT COUNT(*) as count FROM blog";
                            $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
                            $result = mysqli_query($conn, $sql);
                            $total_posts = mysqli_fetch_assoc($result)['count'];
                            echo '<span>' . $total_posts . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-primary text-white text-xl rounded-3">
                            <i class="bi bi-journal-text"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Đã Xuất Bản</span>
                        <span class="h2 font-bold mb-0 text-success">
                            <?php
                            $sql = "SELECT COUNT(*) as count FROM blog WHERE status = 'published'";
                            $result = mysqli_query($conn, $sql);
                            $published_posts = mysqli_fetch_assoc($result)['count'];
                            echo '<span>' . $published_posts . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-success text-white text-xl rounded-3">
                            <i class="bi bi-check-circle"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Bản Nháp</span>
                        <span class="h2 font-bold mb-0 text-warning">
                            <?php
                            $sql = "SELECT COUNT(*) as count FROM blog WHERE status = 'draft'";
                            $result = mysqli_query($conn, $sql);
                            $draft_posts = mysqli_fetch_assoc($result)['count'];
                            echo '<span>' . $draft_posts . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-warning text-white text-xl rounded-3">
                            <i class="bi bi-pencil"></i>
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
                        <span class="h6 font-semibold text-muted text-sm d-block mb-2">Tổng Lượt Xem</span>
                        <span class="h2 font-bold mb-0 text-info">
                            <?php
                            $sql = "SELECT SUM(view_count) as total_views FROM blog";
                            $result = mysqli_query($conn, $sql);
                            $total_views = mysqli_fetch_assoc($result)['total_views'] ?? 0;
                            echo '<span>' . number_format($total_views) . '</span>';
                            ?>
                        </span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape bg-info text-white text-xl rounded-3">
                            <i class="bi bi-eye"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Blog Posts Grid -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white border-0 py-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="mb-0">
                            <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>
                            Danh Sách Bài Viết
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

            <div class="card-body p-4">
                <div class="row g-4">
                    <?php
                    // Lấy danh sách bài viết blog
                    try {
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;
                        }
                        $limit = 8;
                        $start = ($page - 1) * $limit;

                        $sql = "SELECT b.*, u.fullname as author_fullname 
                                FROM blog b 
                                LEFT JOIN user u ON b.author_id = u.id_user 
                                ORDER BY b.created_at DESC 
                                LIMIT $start, $limit";
                        $blogList = executeResult($sql);

                        foreach ($blogList as $item) {
                            $statusBadge = '';
                            $statusText = '';
                            switch ($item['status']) {
                                case 'published':
                                    $statusBadge = 'bg-success';
                                    $statusText = 'Đã xuất bản';
                                    break;
                                case 'draft':
                                    $statusBadge = 'bg-warning';
                                    $statusText = 'Bản nháp';
                                    break;
                                case 'archived':
                                    $statusBadge = 'bg-secondary';
                                    $statusText = 'Đã lưu trữ';
                                    break;
                            }

                            $featuredBadge = $item['is_featured'] ? '<span class="badge bg-danger ms-1">Nổi bật</span>' : '';
                            $publishedDate = $item['published_at'] ? date('d/m/Y', strtotime($item['published_at'])) : 'Chưa xuất bản';
                            $excerpt = strlen($item['excerpt']) > 100 ? substr($item['excerpt'], 0, 100) . '...' : $item['excerpt'];

                            echo '<div class="col-xl-3 col-lg-4 col-md-6">
                                    <div class="card blog-card h-100 border-0 shadow-sm">
                                        <div class="position-relative">
                                            <img src="../../' . $item['featured_image'] . '" 
                                                 class="card-img-top blog-image" 
                                                 alt="' . htmlspecialchars($item['title']) . '"
                                                 style="height: 200px; object-fit: cover; cursor: pointer;"
                                                 onclick="showBlogPreview(' . $item['id'] . ')">
                                            
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <span class="badge ' . $statusBadge . '">' . $statusText . '</span>
                                                ' . $featuredBadge . '
                                            </div>
                                            
                                            <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                                                <div class="text-white">
                                                    <small class="d-block">
                                                        <i class="bi bi-calendar3 me-1"></i>' . $publishedDate . '
                                                    </small>
                                                    <small class="d-block">
                                                        <i class="bi bi-eye me-1"></i>' . number_format($item['view_count']) . ' lượt xem
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title text-truncate mb-2" title="' . htmlspecialchars($item['title']) . '">
                                                ' . htmlspecialchars($item['title']) . '
                                            </h5>
                                            
                                            <p class="card-text text-muted small mb-3 flex-grow-1">
                                                ' . htmlspecialchars($excerpt) . '
                                            </p>
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="bi bi-person me-1"></i>
                                                    ' . htmlspecialchars($item['author_name'] ?: $item['author_fullname']) . '
                                                </small>
                                                
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-outline-primary btn-sm" 
                                                            onclick="showBlogPreview(' . $item['id'] . ')" 
                                                            title="Xem trước">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <a href="edit.php?id=' . $item['id'] . '" 
                                                       class="btn btn-outline-warning btn-sm" 
                                                       title="Chỉnh sửa">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-outline-danger btn-sm" 
                                                            onclick="deleteBlog(' . $item['id'] . ')" 
                                                            title="Xóa">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>';
                        }
                    } catch (Exception $e) {
                        echo '<div class="col-12">
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    Lỗi: ' . $e->getMessage() . '
                                </div>
                              </div>';
                    }
                    ?>
                </div>

                <!-- Pagination -->
                <?php
                $sql = "SELECT COUNT(*) as count FROM blog";
                $result = mysqli_query($conn, $sql);
                $total_records = mysqli_fetch_assoc($result)['count'];
                $total_pages = ceil($total_records / $limit);

                if ($total_pages > 1) {
                    echo '<div class="row mt-4">
                            <div class="col-12">
                                <nav aria-label="Blog pagination">
                                    <ul class="pagination justify-content-center">';

                    // Previous button
                    if ($page > 1) {
                        echo '<li class="page-item">
                                <a class="page-link" href="?page=' . ($page - 1) . '">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                              </li>';
                    }

                    // Page numbers
                    for ($i = 1; $i <= $total_pages; $i++) {
                        $active = $i == $page ? 'active' : '';
                        echo '<li class="page-item ' . $active . '">
                                <a class="page-link" href="?page=' . $i . '">' . $i . '</a>
                              </li>';
                    }

                    // Next button
                    if ($page < $total_pages) {
                        echo '<li class="page-item">
                                <a class="page-link" href="?page=' . ($page + 1) . '">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                              </li>';
                    }

                    echo '</ul>
                        </nav>
                    </div>
                </div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Blog Preview Modal -->
<div class="modal fade" id="blogPreviewModal" tabindex="-1" aria-labelledby="blogPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="blogPreviewModalLabel">Xem Trước Bài Viết</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="blogPreviewContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <a href="#" class="btn btn-primary" id="editBlogBtn">Chỉnh Sửa</a>
            </div>
        </div>
    </div>
</div>

<script>
    function showBlogPreview(blogId) {
        // Load blog content via AJAX
        $.ajax({
            url: 'ajax.php',
            type: 'POST',
            data: {
                action: 'get_blog_preview',
                blog_id: blogId
            },
            success: function(response) {
                $('#blogPreviewContent').html(response);
                $('#editBlogBtn').attr('href', 'edit.php?id=' + blogId);
                $('#blogPreviewModal').modal('show');
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: 'Không thể tải nội dung bài viết!'
                });
            }
        });
    }

    function deleteBlog(blogId) {
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: "Bạn có chắc chắn muốn xóa bài viết này? Hành động này không thể hoàn tác!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Có, xóa nó!',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajax.php',
                    type: 'POST',
                    data: {
                        action: 'delete_blog',
                        blog_id: blogId
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire(
                                'Đã xóa!',
                                'Bài viết đã được xóa thành công.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire(
                                'Lỗi!',
                                response.message || 'Có lỗi xảy ra khi xóa bài viết.',
                                'error'
                            );
                        }
                    },
                    error: function() {
                        Swal.fire(
                            'Lỗi!',
                            'Có lỗi xảy ra khi xóa bài viết.',
                            'error'
                        );
                    }
                });
            }
        });
    }

    // Auto refresh every 30 seconds
    setInterval(function() {
        // You can add auto-refresh logic here if needed
    }, 30000);
</script>