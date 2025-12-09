<?php
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch ($action) {
    case 'delete':
        $id = isset($_POST['id']) ? $_POST['id'] : '';

        if (!empty($id)) {
            try {
                // Check if banner exists
                $sql = "SELECT * FROM banner WHERE id = $id";
                $banner = executeSingleResult($sql);

                if (!$banner) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Banner không tồn tại!'
                    ]);
                    exit;
                }

                // Delete image file if exists
                if (!empty($banner['image'])) {
                    $image_path = "../../images/" . $banner['image'];
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }

                // Delete banner from database
                $sql = "DELETE FROM banner WHERE id = $id";
                execute($sql);

                echo json_encode([
                    'success' => true,
                    'message' => 'Xóa banner thành công!'
                ]);
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'ID banner không hợp lệ!'
            ]);
        }
        break;

    case 'toggle_status':
        $id = isset($_POST['id']) ? $_POST['id'] : '';

        if (!empty($id)) {
            try {
                // Check if banner exists
                $sql = "SELECT * FROM banner WHERE id = $id";
                $banner = executeSingleResult($sql);

                if (!$banner) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Banner không tồn tại!'
                    ]);
                    exit;
                }

                // Toggle status
                $new_status = $banner['is_active'] == 1 ? 0 : 1;
                $sql = "UPDATE banner SET is_active = $new_status WHERE id = $id";
                execute($sql);

                echo json_encode([
                    'success' => true,
                    'message' => $new_status == 1 ? 'Đã bật hiển thị banner!' : 'Đã tắt hiển thị banner!',
                    'new_status' => $new_status
                ]);
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'ID banner không hợp lệ!'
            ]);
        }
        break;

    case 'update_position':
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        $position = isset($_POST['position']) ? intval($_POST['position']) : 0;

        if (!empty($id)) {
            try {
                // Check if banner exists
                $sql = "SELECT * FROM banner WHERE id = $id";
                $banner = executeSingleResult($sql);

                if (!$banner) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Banner không tồn tại!'
                    ]);
                    exit;
                }

                // Update position
                $sql = "UPDATE banner SET position = $position WHERE id = $id";
                execute($sql);

                echo json_encode([
                    'success' => true,
                    'message' => 'Cập nhật vị trí banner thành công!'
                ]);
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'ID banner không hợp lệ!'
            ]);
        }
        break;

    case 'get_banner_stats':
        try {
            $stats = [];

            // Total banners
            $total = executeSingleResult("SELECT COUNT(*) as count FROM banner")['count'];
            $stats['total'] = $total;

            // Active banners
            $active = executeSingleResult("SELECT COUNT(*) as count FROM banner WHERE is_active = 1")['count'];
            $stats['active'] = $active;

            // Banners by type
            $slider = executeSingleResult("SELECT COUNT(*) as count FROM banner WHERE type = 'slider' AND is_active = 1")['count'];
            $collection = executeSingleResult("SELECT COUNT(*) as count FROM banner WHERE type = 'collection' AND is_active = 1")['count'];
            $static = executeSingleResult("SELECT COUNT(*) as count FROM banner WHERE type = 'static' AND is_active = 1")['count'];

            $stats['slider'] = $slider;
            $stats['collection'] = $collection;
            $stats['static'] = $static;

            echo json_encode([
                'success' => true,
                'data' => $stats
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
        break;

    default:
        echo json_encode([
            'success' => false,
            'message' => 'Hành động không hợp lệ!'
        ]);
        break;
}
