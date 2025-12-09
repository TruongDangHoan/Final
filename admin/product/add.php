<?php
session_start();
header("content-type:text/html; charset=UTF-8");
require_once('../database/dbhelper.php');
require_once('../database/config.php');

$id = $title = $price = $number = $thumbnail = $thumbnail_1 = $thumbnail_2 = $thumbnail_3 = $thumbnail_4 = $thumbnail_5 = $content = $id_category = $id_sanpham = "";
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = 'select * from product where id=' . $id;
    $product = executeSingleResult($sql);
    if ($product != null) {
        $title = $product['title'];
        $price = $product['price'];
        $number = $product['number'];
        $thumbnail = $product['thumbnail'];
        $thumbnail_1 = $product['thumbnail_1'];
        $thumbnail_2 = $product['thumbnail_2'];
        $thumbnail_3 = $product['thumbnail_3'];
        $thumbnail_4 = $product['thumbnail_4'];
        $thumbnail_5 = $product['thumbnail_5'];
        $content = $product['content'];
        $id_category = $product['id_category'];
        $id_sanpham = $product['id_sanpham'];
        $created_at = $product['created_at'];
        $updated_at = $product['updated_at'];
    }
}
if (!empty($_POST['title'])) {
    if (isset($_POST['title'])) {
        $title = $_POST['title'];
        $title = str_replace('"', '\\"', $title);
    }
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $id = str_replace('"', '\\"', $id);
    }
    if (isset($_POST['price'])) {
        $price = $_POST['price'];
        $price = str_replace('"', '\\"', $price);
    }
    if (isset($_POST['number'])) {
        $number = $_POST['number'];
        $number = str_replace('"', '\\"', $number);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        // Dữ liệu gửi lên server không bằng phương thức post
        $_SESSION['error'] = "Phương thức gửi dữ liệu không hợp lệ!";
        header('Location: add.php' . ($id ? '?id=' . $id : ''));
        die;
    }

    // Kiểm tra có dữ liệu thumbnail trong $_FILES không
    if (isset($_FILES["thumbnail"])) {
        if ($_FILES["thumbnail"]['error'] == 0 && $_FILES["thumbnail"]["size"] > 0) {

            //Thư mục bạn sẽ lưu file upload
            $target_dir    = "uploads/";
            //Vị trí file lưu tạm trong server (file sẽ lưu trong uploads, với tên giống tên ban đầu)
            $target_file   = $target_dir . basename($_FILES["thumbnail"]["name"]);

            //Lấy phần mở rộng của file (jpg, png, ...)
            $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);

            // Cỡ lớn nhất được upload (bytes)
            $maxfilesize   = 800000;

            ////Những loại file được phép upload
            $allowtypes    = array('jpg', 'png', 'jpeg', 'gif');

            if (isset($_POST["submit"])) {
                //Kiểm tra xem có phải là ảnh bằng hàm getimagesize
                $check = getimagesize($_FILES["thumbnail"]["tmp_name"]);
                if ($check !== false) {
                    // File hợp lệ, tiếp tục xử lý
                } else {
                    $_SESSION['error'] = "File tải lên không phải là hình ảnh hợp lệ!";
                    header('Location: add.php' . ($id ? '?id=' . $id : ''));
                    die;
                }
            }

            // Kiểm tra kích thước file upload cho vượt quá giới hạn cho phép
            if ($_FILES["thumbnail"]["size"] > $maxfilesize) {
                $_SESSION['error'] = "Kích thước ảnh không được vượt quá " . ($maxfilesize / 1024) . "KB!";
                header('Location: add.php' . ($id ? '?id=' . $id : ''));
                die;
            }

            // Kiểm tra kiểu file
            if (!in_array($imageFileType, $allowtypes)) {
                $_SESSION['error'] = "Chỉ được upload các định dạng JPG, PNG, JPEG, GIF!";
                header('Location: add.php' . ($id ? '?id=' . $id : ''));
                die;
            }

            // Xử lý di chuyển file tạm ra thư mục cần lưu trữ, dùng hàm move_uploaded_file
            if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
                $thumbnail = $target_file;
            } else {
                $_SESSION['error'] = "Có lỗi xảy ra khi upload ảnh chính!";
                header('Location: add.php' . ($id ? '?id=' . $id : ''));
                die;
            }
        }
    } else {
        // Nếu không có file mới, giữ nguyên giá trị cũ trong cơ sở dữ liệu
        // $thumbnail đã được khởi tạo từ database
    }
    // Kiểm tra có dữ liệu thumbnail_1 trong $_FILES không
    if (isset($_FILES["thumbnail_1"])) {
        if ($_FILES["thumbnail_1"]['error'] == 0 && $_FILES["thumbnail_1"]["size"] > 0) {

            //Thư mục bạn sẽ lưu file upload
            $target_dir_1    = "uploads/";
            //Vị trí file lưu tạm trong server (file sẽ lưu trong uploads, với tên giống tên ban đầu)
            $target_file_1   = $target_dir_1 . basename($_FILES["thumbnail_1"]["name"]);

            //Lấy phần mở rộng của file (jpg, png, ...)
            $imageFileType_1 = pathinfo($target_file_1, PATHINFO_EXTENSION);

            // Cỡ lớn nhất được upload (bytes)
            $maxfilesize   = 800000;

            ////Những loại file được phép upload
            $allowtypes    = array('jpg', 'png', 'jpeg', 'gif');

            if (isset($_POST["submit"])) {
                //Kiểm tra xem có phải là ảnh bằng hàm getimagesize
                $check_1 = getimagesize($_FILES["thumbnail_1"]["tmp_name"]);
                if ($check_1 !== false) {
                    echo "Đây là file ảnh - " . $check_1["mime"] . ".";
                } else {
                    echo "Không phải file ảnh.";
                    die;
                }
            }

            // Kiểm tra kích thước file upload cho vượt quá giới hạn cho phép
            if ($_FILES["thumbnail_1"]["size"] > $maxfilesize) {
                echo "Không được upload ảnh lớn hơn $maxfilesize (bytes).";
                die;
            }

            // Kiểm tra kiểu file
            if (!in_array($imageFileType_1, $allowtypes)) {
                echo "Chỉ được upload các định dạng JPG, PNG, JPEG, GIF";
                die;
            }

            // Xử lý di chuyển file tạm ra thư mục cần lưu trữ, dùng hàm move_uploaded_file
            if (move_uploaded_file($_FILES["thumbnail_1"]["tmp_name"], $target_file_1)) {
                $thumbnail_1 = $target_file_1;
            } else {
                echo "Có lỗi xảy ra khi upload file.";
                die;
            }
        }
    } else {
        // Nếu không có file mới, giữ nguyên giá trị cũ trong cơ sở dữ liệu
        // $thumbnail_1 đã được khởi tạo từ database
    }

    // Kiểm tra có dữ liệu thumbnail_2 trong $_FILES không
    if (isset($_FILES["thumbnail_2"])) {
        if ($_FILES["thumbnail_2"]['error'] == 0 && $_FILES["thumbnail_2"]["size"] > 0) {

            //Thư mục bạn sẽ lưu file upload
            $target_dir_2    = "uploads/";
            //Vị trí file lưu tạm trong server (file sẽ lưu trong uploads, với tên giống tên ban đầu)
            $target_file_2   = $target_dir_2 . basename($_FILES["thumbnail_2"]["name"]);

            //Lấy phần mở rộng của file (jpg, png, ...)
            $imageFileType_2 = pathinfo($target_file_2, PATHINFO_EXTENSION);

            // Cỡ lớn nhất được upload (bytes)
            $maxfilesize   = 800000;

            ////Những loại file được phép upload
            $allowtypes    = array('jpg', 'png', 'jpeg', 'gif');

            if (isset($_POST["submit"])) {
                //Kiểm tra xem có phải là ảnh bằng hàm getimagesize
                $check_2 = getimagesize($_FILES["thumbnail_2"]["tmp_name"]);
                if ($check_2 !== false) {
                    echo "Đây là file ảnh - " . $check_2["mime"] . ".";
                } else {
                    echo "Không phải file ảnh.";
                    die;
                }
            }

            // Kiểm tra kích thước file upload cho vượt quá giới hạn cho phép
            if ($_FILES["thumbnail_2"]["size"] > $maxfilesize) {
                echo "Không được upload ảnh lớn hơn $maxfilesize (bytes).";
                die;
            }

            // Kiểm tra kiểu file
            if (!in_array($imageFileType_2, $allowtypes)) {
                echo "Chỉ được upload các định dạng JPG, PNG, JPEG, GIF";
                die;
            }

            // Xử lý di chuyển file tạm ra thư mục cần lưu trữ, dùng hàm move_uploaded_file
            if (move_uploaded_file($_FILES["thumbnail_2"]["tmp_name"], $target_file_2)) {
                $thumbnail_2 = $target_file_2;
            } else {
                echo "Có lỗi xảy ra khi upload file.";
                die;
            }
        }
    } else {
        // Nếu không có file mới, giữ nguyên giá trị cũ trong cơ sở dữ liệu
        // $thumbnail_2 đã được khởi tạo từ database
    }

    // Kiểm tra có dữ liệu thumbnail_3 trong $_FILES không
    if (isset($_FILES["thumbnail_3"])) {
        if ($_FILES["thumbnail_3"]['error'] == 0 && $_FILES["thumbnail_3"]["size"] > 0) {

            //Thư mục bạn sẽ lưu file upload
            $target_dir_3    = "uploads/";
            //Vị trí file lưu tạm trong server (file sẽ lưu trong uploads, với tên giống tên ban đầu)
            $target_file_3   = $target_dir_3 . basename($_FILES["thumbnail_3"]["name"]);

            //Lấy phần mở rộng của file (jpg, png, ...)
            $imageFileType_1 = pathinfo($target_file_3, PATHINFO_EXTENSION);

            // Cỡ lớn nhất được upload (bytes)
            $maxfilesize   = 800000;

            ////Những loại file được phép upload
            $allowtypes    = array('jpg', 'png', 'jpeg', 'gif');

            if (isset($_POST["submit"])) {
                //Kiểm tra xem có phải là ảnh bằng hàm getimagesize
                $check_1 = getimagesize($_FILES["thumbnail_3"]["tmp_name"]);
                if ($check_1 !== false) {
                    echo "Đây là file ảnh - " . $check_1["mime"] . ".";
                } else {
                    echo "Không phải file ảnh.";
                    die;
                }
            }

            // Kiểm tra kích thước file upload cho vượt quá giới hạn cho phép
            if ($_FILES["thumbnail_3"]["size"] > $maxfilesize) {
                echo "Không được upload ảnh lớn hơn $maxfilesize (bytes).";
                die;
            }

            // Kiểm tra kiểu file
            if (!in_array($imageFileType_1, $allowtypes)) {
                echo "Chỉ được upload các định dạng JPG, PNG, JPEG, GIF";
                die;
            }

            // Xử lý di chuyển file tạm ra thư mục cần lưu trữ, dùng hàm move_uploaded_file
            if (move_uploaded_file($_FILES["thumbnail_3"]["tmp_name"], $target_file_3)) {
                $thumbnail_3 = $target_file_3;
            } else {
                echo "Có lỗi xảy ra khi upload file.";
                die;
            }
        }
    } else {
        // Nếu không có file mới, giữ nguyên giá trị cũ trong cơ sở dữ liệu
        // $thumbnail_3 đã được khởi tạo từ database
    }

    // Kiểm tra có dữ liệu thumbnail_4 trong $_FILES không
    if (isset($_FILES["thumbnail_4"])) {
        if ($_FILES["thumbnail_4"]['error'] == 0 && $_FILES["thumbnail_4"]["size"] > 0) {

            //Thư mục bạn sẽ lưu file upload
            $target_dir_4    = "uploads/";
            //Vị trí file lưu tạm trong server (file sẽ lưu trong uploads, với tên giống tên ban đầu)
            $target_file_4   = $target_dir_4 . basename($_FILES["thumbnail_4"]["name"]);

            //Lấy phần mở rộng của file (jpg, png, ...)
            $imageFileType_1 = pathinfo($target_file_4, PATHINFO_EXTENSION);

            // Cỡ lớn nhất được upload (bytes)
            $maxfilesize   = 800000;

            ////Những loại file được phép upload
            $allowtypes    = array('jpg', 'png', 'jpeg', 'gif');

            if (isset($_POST["submit"])) {
                //Kiểm tra xem có phải là ảnh bằng hàm getimagesize
                $check_1 = getimagesize($_FILES["thumbnail_4"]["tmp_name"]);
                if ($check_1 !== false) {
                    echo "Đây là file ảnh - " . $check_1["mime"] . ".";
                } else {
                    echo "Không phải file ảnh.";
                    die;
                }
            }

            // Kiểm tra kích thước file upload cho vượt quá giới hạn cho phép
            if ($_FILES["thumbnail_4"]["size"] > $maxfilesize) {
                echo "Không được upload ảnh lớn hơn $maxfilesize (bytes).";
                die;
            }

            // Kiểm tra kiểu file
            if (!in_array($imageFileType_1, $allowtypes)) {
                echo "Chỉ được upload các định dạng JPG, PNG, JPEG, GIF";
                die;
            }

            // Xử lý di chuyển file tạm ra thư mục cần lưu trữ, dùng hàm move_uploaded_file
            if (move_uploaded_file($_FILES["thumbnail_4"]["tmp_name"], $target_file_4)) {
                $thumbnail_4 = $target_file_4;
            } else {
                echo "Có lỗi xảy ra khi upload file.";
                die;
            }
        }
    } else {
        // Nếu không có file mới, giữ nguyên giá trị cũ trong cơ sở dữ liệu
        // $thumbnail_4 đã được khởi tạo từ database
    }

    // Kiểm tra có dữ liệu thumbnail_5 trong $_FILES không
    if (isset($_FILES["thumbnail_5"])) {
        if ($_FILES["thumbnail_5"]['error'] == 0 && $_FILES["thumbnail_5"]["size"] > 0) {

            //Thư mục bạn sẽ lưu file upload
            $target_dir_5    = "uploads/";
            //Vị trí file lưu tạm trong server (file sẽ lưu trong uploads, với tên giống tên ban đầu)
            $target_file_5   = $target_dir_5 . basename($_FILES["thumbnail_5"]["name"]);

            //Lấy phần mở rộng của file (jpg, png, ...)
            $imageFileType_1 = pathinfo($target_file_5, PATHINFO_EXTENSION);

            // Cỡ lớn nhất được upload (bytes)
            $maxfilesize   = 800000;

            ////Những loại file được phép upload
            $allowtypes    = array('jpg', 'png', 'jpeg', 'gif');

            if (isset($_POST["submit"])) {
                //Kiểm tra xem có phải là ảnh bằng hàm getimagesize
                $check_1 = getimagesize($_FILES["thumbnail_5"]["tmp_name"]);
                if ($check_1 !== false) {
                    echo "Đây là file ảnh - " . $check_1["mime"] . ".";
                } else {
                    echo "Không phải file ảnh.";
                    die;
                }
            }

            // Kiểm tra kích thước file upload cho vượt quá giới hạn cho phép
            if ($_FILES["thumbnail_5"]["size"] > $maxfilesize) {
                echo "Không được upload ảnh lớn hơn $maxfilesize (bytes).";
                die;
            }

            // Kiểm tra kiểu file
            if (!in_array($imageFileType_1, $allowtypes)) {
                echo "Chỉ được upload các định dạng JPG, PNG, JPEG, GIF";
                die;
            }

            // Xử lý di chuyển file tạm ra thư mục cần lưu trữ, dùng hàm move_uploaded_file
            if (move_uploaded_file($_FILES["thumbnail_5"]["tmp_name"], $target_file_5)) {
                $thumbnail_5 = $target_file_5;
            } else {
                echo "Có lỗi xảy ra khi upload file.";
                die;
            }
        }
    } else {
        // Nếu không có file mới, giữ nguyên giá trị cũ trong cơ sở dữ liệu
        // $thumbnail_5 đã được khởi tạo từ database
    }

    if (isset($_POST['content'])) {
        $content = $_POST['content'];
        $content = str_replace('"', '\\"', $content);
    }
    if (isset($_POST['id_category'])) {
        $id_category = $_POST['id_category'];
        $id_category = str_replace('"', '\\"', $id_category);
    }
    if (isset($_POST['id_sanpham'])) {
        $id_sanpham = $_POST['id_sanpham'];
        $id_sanpham = str_replace('"', '\\"', $id_sanpham);
    }

    // Xử lý sizes và quantities
    $selectedSizes = isset($_POST['sizes']) ? $_POST['sizes'] : [];
    $quantities = isset($_POST['quantities']) ? $_POST['quantities'] : [];

    // Validate sizes
    if (empty($selectedSizes)) {
        $_SESSION['error'] = "Vui lòng chọn ít nhất một kích thước!";
        header('Location: add.php' . ($id ? '?id=' . $id : ''));
        die();
    }

    // Filter out sizes with quantity = 0
    $validSizes = [];
    foreach ($selectedSizes as $sizeId) {
        $qty = isset($quantities[$sizeId]) ? intval($quantities[$sizeId]) : 0;
        if ($qty > 0) {
            $validSizes[] = $sizeId;
        }
    }

    if (empty($validSizes)) {
        $_SESSION['error'] = "Vui lòng nhập số lượng lớn hơn 0 cho ít nhất một kích thước!";
        header('Location: add.php' . ($id ? '?id=' . $id : ''));
        die();
    }

    // Calculate total quantity from valid sizes
    $totalQuantity = 0;
    foreach ($validSizes as $sizeId) {
        $qty = isset($quantities[$sizeId]) ? intval($quantities[$sizeId]) : 0;
        $totalQuantity += $qty;
    }

    // Cập nhật tổng số lượng sản phẩm
    $number = $totalQuantity;

    $created_at = $updated_at = date('Y-m-d H:i:s');

    // Lưu vào DB với transaction để đảm bảo tính toàn vẹn dữ liệu
    if ($id == '') {
        // Thêm sản phẩm mới
        $sql = 'insert into product(title, price, number, thumbnail, thumbnail_1, thumbnail_2, thumbnail_3, thumbnail_4, thumbnail_5, content, id_category, id_sanpham, created_at, updated_at) 
        values ("' . $title . '","' . $price . '","' . $number . '","' . $thumbnail . '","' . $thumbnail_1 . '","' . $thumbnail_2 . '","' . $thumbnail_3 . '","' . $thumbnail_4 . '","' . $thumbnail_5 . '","' . $content . '","' . $id_category . '","' . $id_sanpham . '","' . $created_at . '","' . $updated_at . '")';
    } else {
        // Sửa sản phẩm
        $sql = 'update product set title="' . $title . '",price="' . $price . '",number="' . $number . '",thumbnail="' . $thumbnail . '",thumbnail_1="' . $thumbnail_1 . '",thumbnail_2="' . $thumbnail_2 . '",thumbnail_3="' . $thumbnail_3 . '",thumbnail_4="' . $thumbnail_4 . '",thumbnail_5="' . $thumbnail_5 . '",content="' . $content . '",id_category="' . $id_category . '",id_sanpham="' . $id_sanpham . '", updated_at="' . $updated_at . '" where id=' . $id;
    }

    try {
        // Bắt đầu transaction
        $con = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);
        mysqli_set_charset($con, 'UTF8');
        mysqli_begin_transaction($con);

        try {
            // Thực hiện INSERT/UPDATE sản phẩm
            if ($id == '') {
                $result = mysqli_query($con, $sql);
                if (!$result) {
                    throw new Exception("Lỗi khi thêm sản phẩm: " . mysqli_error($con));
                }
                $productId = mysqli_insert_id($con);

                // Kiểm tra xem product có được tạo thành công không
                if (!$productId) {
                    throw new Exception("Không thể lấy ID sản phẩm vừa tạo");
                }
            } else {
                $result = mysqli_query($con, $sql);
                if (!$result) {
                    throw new Exception("Lỗi khi cập nhật sản phẩm: " . mysqli_error($con));
                }
                $productId = $id;

                // Xóa tất cả sizes cũ của sản phẩm (nếu đang edit)
                $deleteSql = "DELETE FROM product_sizes WHERE product_id = $productId";
                $deleteResult = mysqli_query($con, $deleteSql);
                if (!$deleteResult) {
                    throw new Exception("Lỗi khi xóa sizes cũ: " . mysqli_error($con));
                }
            }

            // Thêm sizes mới
            foreach ($validSizes as $sizeId) {
                $qty = isset($quantities[$sizeId]) ? intval($quantities[$sizeId]) : 0;
                $insertSizeSql = "INSERT INTO product_sizes (product_id, size_id, quantity, created_at, updated_at) 
                                 VALUES ($productId, $sizeId, $qty, '$created_at', '$updated_at')";
                $insertResult = mysqli_query($con, $insertSizeSql);
                if (!$insertResult) {
                    throw new Exception("Lỗi khi thêm size ID $sizeId: " . mysqli_error($con));
                }
            }

            // Commit transaction nếu tất cả thành công
            mysqli_commit($con);

            if ($id == '') {
                $_SESSION['success'] = "Thêm sản phẩm mới thành công!";
            } else {
                $_SESSION['success'] = "Cập nhật sản phẩm thành công!";
            }
            header('Location: index.php');
            die();
        } catch (Exception $e) {
            // Rollback nếu có lỗi
            mysqli_rollback($con);
            throw $e;
        } finally {
            mysqli_close($con);
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Có lỗi xảy ra khi lưu sản phẩm: " . $e->getMessage();
        header('Location: add.php' . ($id ? '?id=' . $id : ''));
        die();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id != '' ? 'Sửa' : 'Thêm' ?> Sản Phẩm</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <!-- jQuery library -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <!-- Popper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <!-- Latest compiled JavaScript -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <!-- summernote -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
    <script src="script.js"></script>

    <style>
        .upload-card {
            transition: all 0.3s ease;
        }

        .upload-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .upload-card.border-success {
            background: linear-gradient(45deg, #f8fff9, #ffffff);
        }

        .upload-card input[type="file"] {
            transition: all 0.2s ease;
        }

        .upload-card input[type="file"]:hover {
            border-color: #007bff;
        }

        #preview_thumbnail,
        #preview_thumbnail_1,
        #preview_thumbnail_2,
        #preview_thumbnail_3,
        #preview_thumbnail_4,
        #preview_thumbnail_5 {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        #preview_thumbnail:hover,
        #preview_thumbnail_1:hover,
        #preview_thumbnail_2:hover,
        #preview_thumbnail_3:hover,
        #preview_thumbnail_4:hover,
        #preview_thumbnail_5:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body class="bg-surface-secondary">
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg sticky-top">
        <div class="container-fluid px-4">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center" href="#">
                <span class="h4 mb-0 text-gradient bg-primary">LUXEAURA</span>
            </a>

            <!-- Toggle button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active bg-primary rounded" href="../product/index.php">
                            <i class="bi bi-bag-heart me-1"></i>Sản Phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../user/index.php">
                            <i class="bi bi-person-check me-1"></i>Khách Hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../order/index.php">
                            <i class="bi bi-cash-stack me-1"></i>Đơn Hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../category/index.php">
                            <i class="bi bi-tags me-1"></i>Danh Mục
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../collection/index.php">
                            <i class="bi bi-collection me-1"></i>Thương Hiệu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../banner/index.php">
                            <i class="bi bi-image me-1"></i>Banner
                        </a>
                    </li>
                </ul>

                <!-- Right side menu -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="../../index.php">
                            <i class="bi bi-house-heart-fill me-1"></i>Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="../../logout.php" onclick="return confirm('Bạn có chắc muốn đăng xuất?')">
                            <i class="bi bi-box-arrow-left me-1"></i>Đăng xuất
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-gradient-primary">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col">
                                <h1 class="h3 text-white mb-0">
                                    <i class="bi bi-<?= $id != '' ? 'pencil-square' : 'plus-circle' ?> me-2"></i>
                                    <?= $id != '' ? 'Chỉnh Sửa' : 'Thêm Mới' ?> Sản Phẩm
                                </h1>
                                <p class="text-white-50 mb-0">
                                    <?= $id != '' ? 'Cập nhật thông tin sản phẩm' : 'Thêm sản phẩm mới vào hệ thống' ?>
                                </p>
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

        <!-- Product Form -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-white border-0 py-4">
                        <h4 class="mb-0">
                            <i class="bi bi-info-circle me-2 text-primary"></i>
                            Thông Tin Sản Phẩm
                        </h4>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data" onsubmit="handleFormSubmit(event)">
                            <input type="hidden" name="id" value="<?= $id ?>">

                            <!-- Basic Information -->
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-tag me-1"></i>Tên Sản Phẩm
                                        </label>
                                        <input type="text" class="form-control form-control-lg" name="title" value="<?= $title ?>" required placeholder="Nhập tên sản phẩm">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-currency-dollar me-1"></i>Giá Sản Phẩm
                                        </label>
                                        <input type="number" class="form-control form-control-lg" name="price" value="<?= $price ?>" required placeholder="0">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-box me-1"></i>Tổng Số Lượng
                                        </label>
                                        <input type="number" class="form-control form-control-lg" name="number" value="<?= $number ?>" required placeholder="0" readonly>
                                        <small class="form-text text-muted">Sẽ được tính tự động từ các kích thước</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="row g-4 mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-collection me-1"></i>Danh Mục
                                        </label>
                                        <select class="form-select form-select-lg" name="id_category" required>
                                            <option value="">Chọn danh mục</option>
                                            <?php
                                            $sql = 'select * from category';
                                            $categoryList = executeResult($sql);
                                            foreach ($categoryList as $item) {
                                                $selected = ($item['id'] == $id_category) ? 'selected' : '';
                                                echo '<option value="' . $item['id'] . '" ' . $selected . '>' . $item['name'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label fw-semibold">
                                            <i class="bi bi-star me-1"></i>Thương Hiệu
                                        </label>
                                        <select class="form-select form-select-lg" name="id_sanpham" required>
                                            <option value="">Chọn thương hiệu</option>
                                            <?php
                                            $sql = 'select * from collections';
                                            $collectionList = executeResult($sql);
                                            foreach ($collectionList as $item) {
                                                $selected = ($item['id'] == $id_sanpham) ? 'selected' : '';
                                                echo '<option value="' . $item['id'] . '" ' . $selected . '>' . $item['name'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Images Section -->
                            <div class="mt-5">
                                <h5 class="mb-4">
                                    <i class="bi bi-images me-2 text-primary"></i>
                                    Hình Ảnh Sản Phẩm
                                </h5>

                                <div class="row g-4">
                                    <?php
                                    $thumbnails = ['thumbnail', 'thumbnail_1', 'thumbnail_2', 'thumbnail_3', 'thumbnail_4', 'thumbnail_5'];
                                    $labels = ['Ảnh Chính', 'Ảnh 2', 'Ảnh 3', 'Ảnh 4', 'Ảnh 5', 'Ảnh 6'];

                                    for ($i = 0; $i < count($thumbnails); $i++) {
                                        $thumb_var = $thumbnails[$i];
                                        $thumb_value = isset($$thumb_var) ? $$thumb_var : '';
                                    ?>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="card border-2 border-dashed border-primary h-100 upload-card" id="card_<?= $thumb_var ?>">
                                                <div class="card-body text-center p-4">
                                                    <div class="mb-3" id="upload_icon_<?= $thumb_var ?>">
                                                        <i class="bi bi-cloud-upload text-primary" style="font-size: 2rem;"></i>
                                                    </div>
                                                    <label class="form-label fw-semibold"><?= $labels[$i] ?></label>
                                                    <input type="file" class="form-control" name="<?= $thumb_var ?>" accept="image/*" onchange="previewImage(this, 'preview_<?= $thumb_var ?>')">

                                                    <!-- Image Preview Container -->
                                                    <div class="mt-3">
                                                        <img id="preview_<?= $thumb_var ?>"
                                                            src="<?= $thumb_value ? $thumb_value : '' ?>"
                                                            class="img-fluid rounded shadow-sm <?= $thumb_value ? '' : 'd-none' ?>"
                                                            style="max-height: 150px; object-fit: cover; width: 100%; border: 2px solid #e3f2fd;">
                                                        <?php if (!$thumb_value): ?>
                                                            <div id="placeholder_<?= $thumb_var ?>" class="text-muted">
                                                                <small><i class="bi bi-image me-1"></i>Chọn ảnh để xem trước</small>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- File Info -->
                                                    <div id="file_info_<?= $thumb_var ?>" class="mt-2 text-muted d-none">
                                                        <small>
                                                            <i class="bi bi-check-circle text-success me-1"></i>
                                                            <span id="file_name_<?= $thumb_var ?>"></span>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>

                            <!-- Sizes Section -->
                            <div class="mt-5">
                                <h5 class="mb-4">
                                    <i class="bi bi-arrows-fullscreen me-2 text-primary"></i>
                                    Kích Thước Có Sẵn
                                </h5>

                                <div class="row g-4">
                                    <?php
                                    $sql = 'SELECT * FROM sizes ORDER BY name';
                                    $sizeList = executeResult($sql);

                                    // If editing, fetch existing product sizes
                                    $existingSizes = [];
                                    if ($id != '') {
                                        $sql = "SELECT size_id, quantity FROM product_sizes WHERE product_id = $id";
                                        $existing = executeResult($sql);
                                        foreach ($existing as $es) {
                                            $existingSizes[$es['size_id']] = $es['quantity'];
                                        }
                                    }
                                    ?>
                                    <?php foreach ($sizeList as $size): ?>
                                        <div class="col-md-3">
                                            <div class="card border h-100">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="sizes[]" value="<?= $size['id'] ?>" id="size_<?= $size['id'] ?>" <?= isset($existingSizes[$size['id']]) ? 'checked' : '' ?>>
                                                        <label class="form-check-label fw-bold" for="size_<?= $size['id'] ?>">
                                                            <?= htmlspecialchars($size['name']) ?>
                                                        </label>
                                                    </div>
                                                    <div class="mt-2">
                                                        <label class="form-label small">Số lượng</label>
                                                        <input type="number" class="form-control quantity-input" name="quantities[<?= $size['id'] ?>]" value="<?= isset($existingSizes[$size['id']]) ? $existingSizes[$size['id']] : 0 ?>" min="0" placeholder="0" <?= isset($existingSizes[$size['id']]) ? '' : 'disabled' ?>>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="form-text mt-3">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Chọn ít nhất một kích thước với số lượng > 0
                                </div>
                                <div class="alert alert-info mt-3" id="total-quantity-info">
                                    <i class="bi bi-calculator me-1"></i>
                                    Tổng số lượng: <strong id="total-quantity">0</strong>
                                </div>
                                <div class="alert alert-warning mt-2 d-none" id="no-size-warning">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Vui lòng chọn ít nhất một kích thước!
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="mt-5">
                                <div class="form-group">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-file-text me-1"></i>Mô Tả Sản Phẩm
                                    </label>
                                    <textarea class="form-control" name="content" rows="6" placeholder="Nhập mô tả chi tiết về sản phẩm..."><?= $content ?></textarea>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="mt-5 text-end">
                                <div class="btn-group" role="group">
                                    <a href="index.php" class="btn btn-outline-secondary btn-lg">
                                        <i class="bi bi-x-circle me-2"></i>Hủy Bỏ
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle me-2"></i>
                                        <?= $id != '' ? 'Cập Nhật' : 'Thêm Mới' ?>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Summernote for content
        $(document).ready(function() {
            $('#content').summernote({
                height: 200,
                placeholder: 'Nhập mô tả chi tiết về sản phẩm...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            // Initialize quantity calculation
            calculateTotalQuantity();

            // Add event listeners for size checkboxes and quantity inputs
            $('input[name="sizes[]"]').on('change', function() {
                const sizeId = $(this).val();
                const quantityInput = $(`input[name="quantities[${sizeId}]"]`);

                if ($(this).is(':checked')) {
                    quantityInput.prop('disabled', false);
                    if (quantityInput.val() == '0') {
                        quantityInput.val('1');
                    }
                } else {
                    quantityInput.prop('disabled', true);
                    quantityInput.val('0');
                }

                calculateTotalQuantity();
            });
            $('input[name^="quantities["]').on('input', calculateTotalQuantity);
        });

        // Calculate total quantity function
        function calculateTotalQuantity() {
            let total = 0;
            const selectedSizes = $('input[name="sizes[]"]:checked');

            selectedSizes.each(function() {
                const sizeId = $(this).val();
                const quantity = parseInt($(`input[name="quantities[${sizeId}]"]`).val()) || 0;
                total += quantity;
            });

            $('#total-quantity').text(total);

            // Auto-update the main quantity field
            $('input[name="number"]').val(total);

            // Show/hide warning
            if (selectedSizes.length === 0) {
                $('#no-size-warning').removeClass('d-none');
                $('#total-quantity-info').addClass('d-none');
            } else {
                $('#no-size-warning').addClass('d-none');
                $('#total-quantity-info').removeClass('d-none');
            }
        }

        // Form Validation before submit
        function validateForm() {
            let isValid = true;
            let errorMessage = '';

            // Check required fields
            const title = document.querySelector('input[name="title"]').value.trim();
            const price = document.querySelector('input[name="price"]').value;
            const number = document.querySelector('input[name="number"]').value;
            const category = document.querySelector('select[name="id_category"]').value;
            const brand = document.querySelector('select[name="id_sanpham"]').value;

            if (!title) {
                errorMessage += 'Tên sản phẩm không được để trống!\n';
                isValid = false;
            }

            if (!price || price <= 0) {
                errorMessage += 'Giá sản phẩm phải lớn hơn 0!\n';
                isValid = false;
            }

            if (!number || number < 0) {
                errorMessage += 'Số lượng sản phẩm không được âm!\n';
                isValid = false;
            }

            if (!category) {
                errorMessage += 'Vui lòng chọn danh mục!\n';
                isValid = false;
            }

            if (!brand) {
                errorMessage += 'Vui lòng chọn thương hiệu!\n';
                isValid = false;
            }

            // Check sizes
            const selectedSizes = document.querySelectorAll('input[name="sizes[]"]:checked');
            if (selectedSizes.length === 0) {
                errorMessage += 'Vui lòng chọn ít nhất một kích thước!\n';
                isValid = false;
            } else {
                // Check quantities for selected sizes
                let hasValidQuantity = false;
                let totalQuantity = 0;
                selectedSizes.forEach(sizeCheckbox => {
                    const sizeId = sizeCheckbox.value;
                    const quantityInput = document.querySelector(`input[name="quantities[${sizeId}]"]`);
                    const quantity = parseInt(quantityInput.value) || 0;
                    if (quantity > 0) {
                        hasValidQuantity = true;
                        totalQuantity += quantity;
                    }
                });

                if (!hasValidQuantity) {
                    errorMessage += 'Vui lòng nhập số lượng lớn hơn 0 cho ít nhất một kích thước!\n';
                    isValid = false;
                } else if (totalQuantity === 0) {
                    errorMessage += 'Tổng số lượng phải lớn hơn 0!\n';
                    isValid = false;
                }
            }

            // Check main image for new product
            const isNewProduct = !document.querySelector('input[name="id"]').value;
            const mainImageInput = document.querySelector('input[name="thumbnail"]');
            const existingMainImage = document.querySelector('#preview_thumbnail');

            if (isNewProduct && !mainImageInput.files.length && (existingMainImage.classList.contains('d-none') || !existingMainImage.src)) {
                errorMessage += 'Vui lòng chọn ảnh chính cho sản phẩm!\n';
                isValid = false;
            }

            if (!isValid) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi nhập liệu!',
                    text: errorMessage,
                    confirmButtonText: 'OK'
                });
                return false;
            }

            return true;
        }

        // Override form submission
        function handleFormSubmit(event) {
            event.preventDefault();

            if (validateForm()) {
                const title = document.querySelector('input[name="title"]').value.trim();
                const action = document.querySelector('input[name="id"]').value ? 'cập nhật' : 'thêm mới';

                Swal.fire({
                    title: `Xác nhận ${action} sản phẩm?`,
                    text: `Bạn có chắc chắn muốn ${action} sản phẩm "${title}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Xác nhận',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading
                        Swal.fire({
                            title: 'Đang xử lý...',
                            text: 'Vui lòng chờ',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Submit form
                        event.target.submit();
                    }
                });
            }
        }

        // Image Preview Function
        function previewImage(input, previewId) {
            const file = input.files[0];
            const fieldName = previewId.replace('preview_', '');
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById('placeholder_' + fieldName);
            const uploadIcon = document.getElementById('upload_icon_' + fieldName);
            const fileInfo = document.getElementById('file_info_' + fieldName);
            const fileName = document.getElementById('file_name_' + fieldName);
            const card = document.getElementById('card_' + fieldName);

            if (file) {
                // Validate file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Vui lòng chọn file ảnh (JPG, PNG, GIF)',
                        confirmButtonText: 'OK'
                    });
                    input.value = '';
                    return;
                }

                // Validate file size (800KB max)
                if (file.size > 800000) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Kích thước ảnh không được vượt quá 800KB',
                        confirmButtonText: 'OK'
                    });
                    input.value = '';
                    return;
                }

                // Create FileReader to read the file
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');

                    // Hide placeholder and upload icon
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                    if (uploadIcon) {
                        uploadIcon.style.display = 'none';
                    }

                    // Show file info
                    if (fileInfo && fileName) {
                        const fileSize = (file.size / 1024).toFixed(1);
                        fileName.textContent = `${file.name} (${fileSize} KB)`;
                        fileInfo.classList.remove('d-none');
                    }

                    // Update card styling
                    if (card) {
                        card.classList.remove('border-dashed');
                        card.classList.add('border-success');
                        card.style.borderWidth = '2px';
                    }

                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: 'Ảnh đã được chọn và xem trước',
                        timer: 1500,
                        showConfirmButton: false
                    });
                };
                reader.readAsDataURL(file);
            } else {
                // If no file selected, reset to original state
                preview.classList.add('d-none');
                if (placeholder) {
                    placeholder.style.display = 'block';
                }
                if (uploadIcon) {
                    uploadIcon.style.display = 'block';
                }
                if (fileInfo) {
                    fileInfo.classList.add('d-none');
                }
                if (card) {
                    card.classList.add('border-dashed');
                    card.classList.remove('border-success');
                }
            }
        }
    </script>

    <!-- Alert Messages -->
    <script>
        $(document).ready(function() {
            <?php if (isset($_SESSION['success'])): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    text: '<?= $_SESSION['success'] ?>',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745'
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

</body>

</html>