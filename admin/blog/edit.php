<?php
$page_title = 'Chỉnh Sửa Bài Viết Blog';
$current_page = 'blog';
include '../Layout/header_sub.php';

$blog_id = $_GET['id'] ?? 0;

if (!$blog_id) {
    header('Location: index.php');
    exit();
}

// Get blog data
try {
    $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
    $sql = "SELECT b.*, u.fullname as author_fullname 
            FROM blog b 
            LEFT JOIN user u ON b.author_id = u.id_user 
            WHERE b.id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $blog_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $blog = mysqli_fetch_assoc($result);

    if (!$blog) {
        header('Location: index.php');
        exit();
    }
} catch (Exception $e) {
    header('Location: index.php');
    exit();
}

// Get current admin info
$admin_id = null;
$admin_name = '';
if (isset($_COOKIE['tendangnhap_admin'])) {
    $sql = "SELECT id_user, fullname FROM user WHERE tendangnhap = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $_COOKIE['tendangnhap_admin']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);
    if ($admin) {
        $admin_id = $admin['id_user'];
        $admin_name = $admin['fullname'];
    }
}
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h1 class="h3 text-white mb-0">
                            <i class="bi bi-pencil-square me-2"></i>
                            Chỉnh Sửa Bài Viết
                        </h1>
                        <p class="text-white-50 mb-0">Cập nhật thông tin bài viết blog</p>
                    </div>
                    <div class="col-auto">
                        <a href="index.php" class="btn btn-light btn-lg shadow">
                            <i class="bi bi-arrow-left me-2"></i>
                            Quay Lại
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Blog Form -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white border-0 py-4">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>
                    Thông Tin Bài Viết
                </h4>
            </div>
            <div class="card-body p-4">
                <form id="blogForm" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="blog_id" value="<?= $blog['id'] ?>">

                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-lg-8">
                            <!-- Basic Information -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Thông Tin Cơ Bản
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="title" class="form-label">Tiêu đề bài viết <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="title" name="title" required
                                                value="<?= htmlspecialchars($blog['title']) ?>"
                                                placeholder="Nhập tiêu đề bài viết...">
                                        </div>

                                        <div class="col-12">
                                            <label for="slug" class="form-label">URL Slug <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">/blog/</span>
                                                <input type="text" class="form-control" id="slug" name="slug" required
                                                    value="<?= htmlspecialchars($blog['slug']) ?>"
                                                    placeholder="url-slug-bai-viet">
                                            </div>
                                            <small class="text-muted">URL thân thiện cho SEO, chỉ chứa chữ cái, số và dấu gạch ngang</small>
                                        </div>

                                        <div class="col-12">
                                            <label for="excerpt" class="form-label">Tóm tắt</label>
                                            <textarea class="form-control" id="excerpt" name="excerpt" rows="3"
                                                placeholder="Mô tả ngắn gọn về bài viết..."><?= htmlspecialchars($blog['excerpt']) ?></textarea>
                                            <small class="text-muted">Tối đa 200 ký tự</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Content Editor -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-file-text me-2"></i>
                                        Nội Dung Bài Viết
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="content" class="form-label">Nội dung <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="content" name="content" rows="15" required
                                            placeholder="Nhập nội dung bài viết..."><?= htmlspecialchars($blog['content']) ?></textarea>
                                    </div>

                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        <strong>Hướng dẫn:</strong> Bạn có thể sử dụng HTML để định dạng nội dung.
                                        Ví dụ: &lt;h2&gt;Tiêu đề&lt;/h2&gt;, &lt;p&gt;Đoạn văn&lt;/p&gt;, &lt;strong&gt;In đậm&lt;/strong&gt;
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-lg-4">
                            <!-- Featured Image -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-image me-2"></i>
                                        Hình Ảnh Chính
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="featured_image" class="form-label">Hình ảnh chính</label>
                                        <input type="file" class="form-control" id="featured_image" name="featured_image"
                                            accept="image/*">
                                        <small class="text-muted">Kích thước khuyến nghị: 800x600px. Để trống nếu không thay đổi.</small>
                                    </div>

                                    <div id="featured_preview" class="mt-3">
                                        <img src="../../<?= $blog['featured_image'] ?>" class="img-fluid rounded" alt="Current featured image">
                                    </div>
                                </div>
                            </div>

                            <!-- Gallery Images -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-images me-2"></i>
                                        Hình Ảnh Gallery
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="gallery_images" class="form-label">Hình ảnh gallery</label>
                                        <input type="file" class="form-control" id="gallery_images" name="gallery_images[]"
                                            accept="image/*" multiple>
                                        <small class="text-muted">Có thể chọn nhiều hình ảnh. Để trống nếu không thay đổi.</small>
                                    </div>

                                    <div id="gallery_preview" class="row g-2">
                                        <?php
                                        if ($blog['gallery_images']) {
                                            $images = explode(',', $blog['gallery_images']);
                                            foreach ($images as $image) {
                                                $image = trim($image);
                                                if ($image) {
                                                    echo '<div class="col-6">
                                                            <img src="../../' . $image . '" class="img-fluid rounded" alt="Gallery image">
                                                          </div>';
                                                }
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Publishing Options -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-gear me-2"></i>
                                        Tùy Chọn Xuất Bản
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Trạng thái</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="draft" <?= $blog['status'] == 'draft' ? 'selected' : '' ?>>Bản nháp</option>
                                            <option value="published" <?= $blog['status'] == 'published' ? 'selected' : '' ?>>Xuất bản</option>
                                            <option value="archived" <?= $blog['status'] == 'archived' ? 'selected' : '' ?>>Lưu trữ</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="published_at" class="form-label">Ngày xuất bản</label>
                                        <input type="datetime-local" class="form-control" id="published_at" name="published_at"
                                            value="<?= $blog['published_at'] ? date('Y-m-d\TH:i', strtotime($blog['published_at'])) : '' ?>">
                                        <small class="text-muted">Để trống để xuất bản ngay</small>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                                            <?= $blog['is_featured'] ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="is_featured">
                                            Đánh dấu nổi bật
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- SEO Settings -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-search me-2"></i>
                                        Cài Đặt SEO
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="meta_title" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" id="meta_title" name="meta_title"
                                            value="<?= htmlspecialchars($blog['meta_title']) ?>"
                                            placeholder="Tiêu đề SEO...">
                                        <small class="text-muted">Tối đa 60 ký tự</small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea class="form-control" id="meta_description" name="meta_description"
                                            rows="3" placeholder="Mô tả SEO..."><?= htmlspecialchars($blog['meta_description']) ?></textarea>
                                        <small class="text-muted">Tối đa 160 ký tự</small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                                            value="<?= htmlspecialchars($blog['meta_keywords']) ?>"
                                            placeholder="từ khóa 1, từ khóa 2, từ khóa 3...">
                                        <small class="text-muted">Phân cách bằng dấu phẩy</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Author Information -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-person me-2"></i>
                                        Thông Tin Tác Giả
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="author_id" class="form-label">Tác giả</label>
                                        <select class="form-select" id="author_id" name="author_id">
                                            <?php if ($admin_id): ?>
                                                <option value="<?= $admin_id ?>" <?= $blog['author_id'] == $admin_id ? 'selected' : '' ?>><?= htmlspecialchars($admin_name) ?></option>
                                            <?php endif; ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="author_name" class="form-label">Tên tác giả hiển thị</label>
                                        <input type="text" class="form-control" id="author_name" name="author_name"
                                            value="<?= htmlspecialchars($blog['author_name']) ?>"
                                            placeholder="Tên tác giả...">
                                    </div>
                                </div>
                            </div>

                            <!-- Blog Statistics -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-graph-up me-2"></i>
                                        Thống Kê
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li><strong>Lượt xem:</strong> <?= number_format($blog['view_count']) ?></li>
                                        <li><strong>Ngày tạo:</strong> <?= date('d/m/Y H:i', strtotime($blog['created_at'])) ?></li>
                                        <li><strong>Cập nhật:</strong> <?= date('d/m/Y H:i', strtotime($blog['updated_at'])) ?></li>
                                        <?php if ($blog['published_at']): ?>
                                            <li><strong>Xuất bản:</strong> <?= date('d/m/Y H:i', strtotime($blog['published_at'])) ?></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-secondary" onclick="history.back()">
                                            <i class="bi bi-arrow-left me-2"></i>
                                            Hủy
                                        </button>
                                        <div>
                                            <button type="submit" name="action" value="draft" class="btn btn-warning me-2">
                                                <i class="bi bi-save me-2"></i>
                                                Lưu Bản Nháp
                                            </button>
                                            <button type="submit" name="action" value="publish" class="btn btn-success">
                                                <i class="bi bi-check-circle me-2"></i>
                                                Cập Nhật
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-generate slug from title
    document.getElementById('title').addEventListener('input', function() {
        const title = this.value;
        const slug = title.toLowerCase()
            .replace(/[đĐ]/g, 'd')
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        document.getElementById('slug').value = slug;
    });

    // Featured image preview
    document.getElementById('featured_image').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('featured_preview').innerHTML =
                    '<img src="' + e.target.result + '" class="img-fluid rounded" alt="Preview">';
            };
            reader.readAsDataURL(file);
        }
    });

    // Gallery images preview
    document.getElementById('gallery_images').addEventListener('change', function() {
        const files = this.files;
        const preview = document.getElementById('gallery_preview');

        if (files.length > 0) {
            preview.innerHTML = '';

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'col-6';
                    div.innerHTML = `
                    <img src="${e.target.result}" class="img-fluid rounded" alt="Gallery preview">
                `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            }
        }
    });

    // Form submission
    document.getElementById('blogForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const action = e.submitter.value;

        // Update status based on action
        if (action === 'publish') {
            formData.set('status', 'published');
            if (!formData.get('published_at')) {
                formData.set('published_at', new Date().toISOString().slice(0, 16));
            }
        } else {
            formData.set('status', 'draft');
        }

        // Show loading
        Swal.fire({
            title: 'Đang xử lý...',
            text: 'Vui lòng chờ trong giây lát',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Submit form
        fetch('process_edit.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: data.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: data.message,
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Có lỗi xảy ra khi xử lý yêu cầu.',
                    confirmButtonText: 'OK'
                });
            });
    });

    // Character counter for excerpt
    document.getElementById('excerpt').addEventListener('input', function() {
        const maxLength = 200;
        const currentLength = this.value.length;
        const remaining = maxLength - currentLength;

        if (remaining < 0) {
            this.value = this.value.substring(0, maxLength);
        }
    });

    // Character counter for meta description
    document.getElementById('meta_description').addEventListener('input', function() {
        const maxLength = 160;
        const currentLength = this.value.length;
        const remaining = maxLength - currentLength;

        if (remaining < 0) {
            this.value = this.value.substring(0, maxLength);
        }
    });
</script>

