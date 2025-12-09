<?php
session_start();
if (!isset($_COOKIE['tendangnhap_admin'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

require_once('../database/dbhelper.php');
header('Content-Type: application/json');

// Function to create slug from title
function createSlug($title)
{
    $slug = strtolower($title);
    $slug = str_replace(['đ', 'Đ'], 'd', $slug);
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/\s+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Function to upload image
function uploadImage($file, $directory)
{
    $upload_dir = $directory;
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($file_extension, $allowed_extensions)) {
        return false;
    }

    $file_name = uniqid() . '_' . time() . '.' . $file_extension;
    $file_path = $upload_dir . '/' . $file_name;

    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        return $file_path;
    }

    return false;
}

// Function to validate and sanitize input
function sanitizeInput($input)
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

try {
    $conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

    // Get form data
    $title = sanitizeInput($_POST['title'] ?? '');
    $slug = sanitizeInput($_POST['slug'] ?? '');
    $excerpt = sanitizeInput($_POST['excerpt'] ?? '');
    $content = $_POST['content'] ?? ''; // Don't sanitize HTML content
    $status = $_POST['status'] ?? 'draft';
    $published_at = $_POST['published_at'] ?? null;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $meta_title = sanitizeInput($_POST['meta_title'] ?? '');
    $meta_description = sanitizeInput($_POST['meta_description'] ?? '');
    $meta_keywords = sanitizeInput($_POST['meta_keywords'] ?? '');
    $author_id = $_POST['author_id'] ?? null;
    $author_name = sanitizeInput($_POST['author_name'] ?? '');

    // Validation
    if (empty($title)) {
        throw new Exception('Tiêu đề bài viết không được để trống');
    }

    if (empty($slug)) {
        $slug = createSlug($title);
    }

    // Check if slug already exists
    $check_sql = "SELECT id FROM blog WHERE slug = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, 's', $slug);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($check_result) > 0) {
        $slug = $slug . '-' . time();
    }

    // Handle featured image upload
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] == 0) {
        $upload_result = uploadImage($_FILES['featured_image'], '../images/Blog');
        if ($upload_result === false) {
            throw new Exception('Lỗi khi tải lên hình ảnh chính');
        }
        $featured_image = $upload_result;
    } else {
        throw new Exception('Hình ảnh chính là bắt buộc');
    }

    // Handle gallery images upload
    $gallery_images = [];
    if (isset($_FILES['gallery_images']) && is_array($_FILES['gallery_images']['name'])) {
        $file_count = count($_FILES['gallery_images']['name']);

        for ($i = 0; $i < $file_count; $i++) {
            if ($_FILES['gallery_images']['error'][$i] == 0) {
                $file = [
                    'name' => $_FILES['gallery_images']['name'][$i],
                    'type' => $_FILES['gallery_images']['type'][$i],
                    'tmp_name' => $_FILES['gallery_images']['tmp_name'][$i],
                    'error' => $_FILES['gallery_images']['error'][$i],
                    'size' => $_FILES['gallery_images']['size'][$i]
                ];

                $upload_result = uploadImage($file, '../images/Blog');
                if ($upload_result !== false) {
                    $gallery_images[] = $upload_result;
                }
            }
        }
    }

    $gallery_images_str = implode(',', $gallery_images);

    // Set published_at if status is published
    if ($status == 'published' && empty($published_at)) {
        $published_at = date('Y-m-d H:i:s');
    }

    // Insert into database
    $sql = "INSERT INTO blog (title, slug, excerpt, content, featured_image, gallery_images, 
                              author_id, author_name, status, published_at, meta_title, 
                              meta_description, meta_keywords, is_featured, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        'sssssssssssssi',
        $title,
        $slug,
        $excerpt,
        $content,
        $featured_image,
        $gallery_images_str,
        $author_id,
        $author_name,
        $status,
        $published_at,
        $meta_title,
        $meta_description,
        $meta_keywords,
        $is_featured
    );

    if (mysqli_stmt_execute($stmt)) {
        $blog_id = mysqli_insert_id($conn);

        $message = $status == 'published' ? 'Bài viết đã được xuất bản thành công!' : 'Bài viết đã được lưu thành công!';

        echo json_encode([
            'success' => true,
            'message' => $message,
            'blog_id' => $blog_id
        ]);
    } else {
        throw new Exception('Lỗi khi lưu bài viết vào cơ sở dữ liệu');
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
