<?php
session_start();
if (!isset($_COOKIE['tendangnhap_admin'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

require_once('../database/dbhelper.php');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'get_blog_preview':
        getBlogPreview();
        break;
    case 'delete_blog':
        deleteBlog();
        break;
    case 'update_blog_status':
        updateBlogStatus();
        break;
    case 'toggle_featured':
        toggleFeatured();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function getBlogPreview()
{
    $blog_id = $_POST['blog_id'] ?? 0;

    if (!$blog_id) {
        echo '<div class="alert alert-danger">Blog ID is required</div>';
        return;
    }

    try {
        $sql = "SELECT b.*, u.fullname as author_fullname 
                FROM blog b 
                LEFT JOIN user u ON b.author_id = u.id_user 
                WHERE b.id = ?";
        $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $blog_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $blog = mysqli_fetch_assoc($result);

        if (!$blog) {
            echo '<div class="alert alert-danger">Blog not found</div>';
            return;
        }

        // Format the content for display
        $statusText = '';
        switch ($blog['status']) {
            case 'published':
                $statusText = 'Đã xuất bản';
                break;
            case 'draft':
                $statusText = 'Bản nháp';
                break;
            case 'archived':
                $statusText = 'Đã lưu trữ';
                break;
        }

        $publishedDate = $blog['published_at'] ? date('d/m/Y H:i', strtotime($blog['published_at'])) : 'Chưa xuất bản';
        $createdDate = date('d/m/Y H:i', strtotime($blog['created_at']));
        $updatedDate = date('d/m/Y H:i', strtotime($blog['updated_at']));

        $galleryImages = '';
        if ($blog['gallery_images']) {
            $images = explode(',', $blog['gallery_images']);
            $galleryImages = '<div class="row mt-3">
                                <div class="col-12">
                                    <h6>Hình ảnh gallery:</h6>
                                    <div class="row g-2">';
            foreach ($images as $image) {
                $galleryImages .= '<div class="col-md-3">
                                    <img src="../../' . trim($image) . '" class="img-fluid rounded" alt="Gallery image">
                                  </div>';
            }
            $galleryImages .= '</div>
                            </div>
                        </div>';
        }

        $html = '
        <div class="blog-preview">
            <div class="row">
                <div class="col-md-8">
                    <img src="../../' . $blog['featured_image'] . '" class="img-fluid rounded mb-3" alt="' . htmlspecialchars($blog['title']) . '">
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Thông tin bài viết</h6>
                            <ul class="list-unstyled">
                                <li><strong>Trạng thái:</strong> <span class="badge bg-' . ($blog['status'] == 'published' ? 'success' : ($blog['status'] == 'draft' ? 'warning' : 'secondary')) . '">' . $statusText . '</span></li>
                                <li><strong>Tác giả:</strong> ' . htmlspecialchars($blog['author_name'] ?: $blog['author_fullname']) . '</li>
                                <li><strong>Ngày xuất bản:</strong> ' . $publishedDate . '</li>
                                <li><strong>Ngày tạo:</strong> ' . $createdDate . '</li>
                                <li><strong>Cập nhật:</strong> ' . $updatedDate . '</li>
                                <li><strong>Lượt xem:</strong> ' . number_format($blog['view_count']) . '</li>
                                <li><strong>Nổi bật:</strong> ' . ($blog['is_featured'] ? 'Có' : 'Không') . '</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <h2 class="mt-4">' . htmlspecialchars($blog['title']) . '</h2>
            
            <div class="excerpt mb-3">
                <strong>Tóm tắt:</strong>
                <p class="text-muted">' . htmlspecialchars($blog['excerpt']) . '</p>
            </div>
            
            <div class="content">
                <strong>Nội dung:</strong>
                <div class="mt-2">' . $blog['content'] . '</div>
            </div>
            
            ' . $galleryImages . '
            
            <div class="meta-info mt-4">
                <h6>Meta Information:</h6>
                <ul class="list-unstyled">
                    <li><strong>Meta Title:</strong> ' . htmlspecialchars($blog['meta_title']) . '</li>
                    <li><strong>Meta Description:</strong> ' . htmlspecialchars($blog['meta_description']) . '</li>
                    <li><strong>Meta Keywords:</strong> ' . htmlspecialchars($blog['meta_keywords']) . '</li>
                </ul>
            </div>
        </div>';

        echo $html;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

function deleteBlog()
{
    $blog_id = $_POST['blog_id'] ?? 0;

    if (!$blog_id) {
        echo json_encode(['success' => false, 'message' => 'Blog ID is required']);
        return;
    }

    try {
        $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

        // Get blog info for image deletion
        $sql = "SELECT featured_image, gallery_images FROM blog WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $blog_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $blog = mysqli_fetch_assoc($result);

        if ($blog) {
            // Delete featured image
            if ($blog['featured_image'] && file_exists($blog['featured_image'])) {
                unlink($blog['featured_image']);
            }

            // Delete gallery images
            if ($blog['gallery_images']) {
                $images = explode(',', $blog['gallery_images']);
                foreach ($images as $image) {
                    $image = trim($image);
                    if ($image && file_exists($image)) {
                        unlink($image);
                    }
                }
            }
        }

        // Delete from database
        $sql = "DELETE FROM blog WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $blog_id);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Blog deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete blog']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

function updateBlogStatus()
{
    $blog_id = $_POST['blog_id'] ?? 0;
    $status = $_POST['status'] ?? '';

    if (!$blog_id || !$status) {
        echo json_encode(['success' => false, 'message' => 'Blog ID and status are required']);
        return;
    }

    if (!in_array($status, ['draft', 'published', 'archived'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        return;
    }

    try {
        $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

        $published_at = null;
        if ($status == 'published') {
            $published_at = date('Y-m-d H:i:s');
        }

        $sql = "UPDATE blog SET status = ?, published_at = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssi', $status, $published_at, $blog_id);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['success' => true, 'message' => 'Blog status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update blog status']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

function toggleFeatured()
{
    $blog_id = $_POST['blog_id'] ?? 0;

    if (!$blog_id) {
        echo json_encode(['success' => false, 'message' => 'Blog ID is required']);
        return;
    }

    try {
        $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

        // Get current featured status
        $sql = "SELECT is_featured FROM blog WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $blog_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $blog = mysqli_fetch_assoc($result);

        if (!$blog) {
            echo json_encode(['success' => false, 'message' => 'Blog not found']);
            return;
        }

        $new_status = $blog['is_featured'] ? 0 : 1;

        $sql = "UPDATE blog SET is_featured = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ii', $new_status, $blog_id);

        if (mysqli_stmt_execute($stmt)) {
            $status_text = $new_status ? 'featured' : 'unfeatured';
            echo json_encode(['success' => true, 'message' => 'Blog ' . $status_text . ' successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update blog featured status']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}
