<?php /*
    session_start();
	if(!isset($_SESSION['submit'])){
		header('Location: login.php');
	}
 */ ?>

<?php require_once('database/config.php');
require_once('database/dbhelper.php'); ?>
<?php
include("Layout/header.php");
?>

<body>
    <!--------------------BANNER ONE PIECE--------------------------- -->
    <section class="slider-main-area">
        <div class="main-slider an-si">
            <div class="bend niceties preview-2 hm-ver-1">
                <div id="ensign-nivoslider-2" class="slides">
                    <?php
                    // Load slider banners from database
                    $slider_banners = executeResult("SELECT * FROM banner WHERE type = 'slider' AND is_active = 1 ORDER BY position ASC");
                    $slide_index = 1;
                    foreach ($slider_banners as $banner) {
                        echo '<img src="images/' . $banner['image'] . '" alt="' . $banner['title'] . '" title="#slider-direction-' . $slide_index . '" />';
                        $slide_index++;
                    }

                    // Fallback to default banners if no database banners
                    if (empty($slider_banners)) {
                        echo '<img src="images/banner_3.jpg" alt="" title="#slider-direction-3" />';
                        echo '<img src="images/banner_1.jpg" alt="" title="#slider-direction-1" />';
                    }
                    ?>
                </div>
                <?php
                // Generate slider directions dynamically
                $slider_banners = executeResult("SELECT * FROM banner WHERE type = 'slider' AND is_active = 1 ORDER BY position ASC");
                $slide_index = 1;

                foreach ($slider_banners as $banner) {
                    $slide_class = $slide_index == 2 ? 'slide-all slide2' : 'slide-all';

                    // Get banner content from database
                    $banner_title = $banner['banner_title'] ?: 'Phong cách mới';
                    $banner_subtitle = $banner['banner_subtitle'] ?: 'LuxeAura Fashion';
                    $banner_description = $banner['banner_description'] ?: 'giá cực ưu đãi!';
                    $button_text = $banner['button_text'] ?: 'Shop Now';

                    echo '<div id="slider-direction-' . $slide_index . '" class="t-cn slider-direction Builder">';
                    echo '<div class="' . $slide_class . '">';
                    echo '<div class="layer-1"><h2 class="title5">' . $banner_title . '</h2></div>';
                    echo '<div class="layer-2"><h2 class="title6">' . $banner_subtitle . '</h2></div>';
                    echo '<div class="layer-2"><p class="title0">' . $banner_description . '</p></div>';
                    echo '<div class="layer-3"><a class="min1" href="' . ($banner['link_url'] ?: '#') . '">' . $button_text . '</a></div>';
                    echo '</div></div>';
                    $slide_index++;
                }

                // Fallback if no database banners
                if (empty($slider_banners)) {
                    echo '<div id="slider-direction-3" class="t-cn slider-direction Builder">
                            <div class="slide-all">
                                <div class="layer-1"><h2 class="title5">Phong cách mới</h2></div>
                                <div class="layer-2"><h2 class="title6">LuxeAura Fashion</h2></div>
                                <div class="layer-2"><p class="title0">giá cực ưu đãi!</p></div>
                                <div class="layer-3"><a class="min1" href="shop.php?id_category=1">Shop Now</a></div>
                            </div>
                        </div>
                        <div id="slider-direction-1" class="t-cn slider-direction Builder">
                            <div class="slide-all slide2">
                                <div class="layer-1"><h2 class="title5">Chỉ hôm nay</h2></div>
                                <div class="layer-2"><h2 class="title6">LuxeAura Fashion</h2></div>
                                <div class="layer-2"><p class="title0">Thời trang hot giảm giá!</p></div>
                                <div class="layer-3"><a class="min1" href="shop.php?id_category=3">Shop Now</a></div>
                            </div>
                        </div>';
                }
                ?>
            </div>
        </div>
    </section>
    <!-- collection section start -->
    <div class="banner-area">
        <div class="container">
            <div class="section-padding1">
                <!-- Central Title and Description -->
                <div class="row">
                    <div class="col-xs-12">
                        <div class="text-center" style="margin-bottom: 50px;">
                            <h1 style="color: #333; font-size: 3em; font-weight: bold; margin-bottom: 20px; font-family: 'Poppins', sans-serif; letter-spacing: 2px;">
                                LuxeAura <span style="color: #d4af37;">Collections</span>
                            </h1>
                            <p style="color: #666; font-size: 1.2em; max-width: 600px; margin: 0 auto; line-height: 1.6;">
                                Khám phá những bộ sưu tập thời trang cao cấp, nơi sự tinh tế gặp gỡ phong cách hiện đại.
                                Mỗi sản phẩm là một tuyên ngôn về gu thẩm mỹ và đẳng cấp riêng biệt.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Top Row Banners -->
                <div class="row" style="margin-bottom: 30px;">
                    <?php
                    // Load collection banners from database
                    $collection_banners = executeResult("SELECT * FROM banner WHERE type = 'collection' AND is_active = 1 ORDER BY position ASC LIMIT 6");

                    if (!empty($collection_banners)) {
                        $banner_count = min(count($collection_banners), 6);
                        $top_banners = array_slice($collection_banners, 0, 3);
                        $bottom_banners = array_slice($collection_banners, 3, 3);

                        // Top banners
                        foreach ($top_banners as $banner) {
                            $banner_title = $banner['banner_title'] ?: $banner['title'];
                            $banner_subtitle = $banner['banner_subtitle'] ?: 'LuxeAura';

                            echo '<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="banner-box" style="margin-bottom: 20px; position: relative; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                                        <a href="' . ($banner['link_url'] ?: '#') . '" style="display: block;">
                                            <img alt="' . $banner['title'] . '" src="images/' . $banner['image'] . '" style="width: 100%; height: 250px; object-fit: cover; transition: transform 0.3s ease;">
                                            <div class="banner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; opacity: 0; transition: opacity 0.4s ease; z-index: 2; padding: 90px; width: 100%;">
                                                <h3 style="margin: 0; font-size: 1.4em; font-weight: bold; font-family: \'Poppins\', sans-serif; letter-spacing: 1px; text-shadow: 2px 2px 6px rgba(0,0,0,0.8); line-height: 1.3;">
                                                    <span style="color: ' . ($banner['subtitle_color'] ?: '#d4af37') . '; font-size: 1.1em;">' . $banner_subtitle . '</span><br>
                                                    <span style="font-size: 0.9em; font-weight: 300; opacity: 0.95; color: ' . ($banner['text_color'] ?: '#ffffff') . ';">' . $banner_title . '</span>
                                                </h3>
                                            </div>
                                        </a>
                                    </div>
                                  </div>';
                        }

                        echo '</div><div class="row">';

                        // Bottom banners
                        foreach ($bottom_banners as $banner) {
                            $banner_title = $banner['banner_title'] ?: $banner['title'];
                            $banner_subtitle = $banner['banner_subtitle'] ?: 'LuxeAura';

                            echo '<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="banner-box" style="margin-bottom: 20px; position: relative; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                                        <a href="' . ($banner['link_url'] ?: '#') . '" style="display: block;">
                                            <img alt="' . $banner['title'] . '" src="images/' . $banner['image'] . '" style="width: 100%; height: 250px; object-fit: cover; transition: transform 0.3s ease;">
                                            <div class="banner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; opacity: 0; transition: opacity 0.4s ease; z-index: 2; padding: 90px; width: 100%;">
                                                <h3 style="margin: 0; font-size: 1.4em; font-weight: bold; font-family: \'Poppins\', sans-serif; letter-spacing: 1px; text-shadow: 2px 2px 6px rgba(0,0,0,0.8); line-height: 1.3;">
                                                    <span style="color: ' . ($banner['subtitle_color'] ?: '#d4af37') . '; font-size: 1.1em;">' . $banner_subtitle . '</span><br>
                                                    <span style="font-size: 0.9em; font-weight: 300; opacity: 0.95; color: ' . ($banner['text_color'] ?: '#ffffff') . ';">' . $banner_title . '</span>
                                                </h3>
                                            </div>
                                        </a>
                                    </div>
                                  </div>';
                        }
                    } else {
                        // Fallback to default banners - Top row
                        echo '<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="banner-box" style="margin-bottom: 20px; position: relative; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                    <a href="shop.php?id_category=3" style="display: block;">
                                        <img alt="Collection Shorts Banner" src="images/banner/2.jpg" style="width: 100%; height: 250px; object-fit: cover;">
                                        <div class="banner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; opacity: 0; transition: opacity 0.4s ease; z-index: 2; padding: 90px; width: 100%;">
                                            <h3 style="margin: 0; font-size: 1.4em; font-weight: bold; font-family: \'Poppins\', sans-serif; letter-spacing: 1px; text-shadow: 2px 2px 6px rgba(0,0,0,0.8); line-height: 1.3;">
                                                <span style="color: #d4af37; font-size: 1.1em;">LuxeAura</span><br>
                                                <span style="font-size: 0.9em; font-weight: 300; opacity: 0.95;">Shorts Collection</span>
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="banner-box" style="margin-bottom: 20px; position: relative; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                    <a href="shop.php?id_category=1" style="display: block;">
                                        <img alt="Collection Hoodie Banner" src="images/banner/3.jpg" style="width: 100%; height: 250px; object-fit: cover;">
                                        <div class="banner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; opacity: 0; transition: opacity 0.4s ease; z-index: 2; padding: 90px; width: 100%;">
                                            <h3 style="margin: 0; font-size: 1.4em; font-weight: bold; font-family: \'Poppins\', sans-serif; letter-spacing: 1px; text-shadow: 2px 2px 6px rgba(0,0,0,0.8); line-height: 1.3;">
                                                <span style="color: #d4af37; font-size: 1.1em;">LuxeAura</span><br>
                                                <span style="font-size: 0.9em; font-weight: 300; opacity: 0.95;">Hoodie Collection</span>
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="banner-box" style="margin-bottom: 20px; position: relative; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                    <a href="shop.php?id_category=2" style="display: block;">
                                        <img alt="Collection T-shirt Banner" src="images/banner/1.jpg" style="width: 100%; height: 250px; object-fit: cover;">
                                        <div class="banner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; opacity: 0; transition: opacity 0.4s ease; z-index: 2; padding: 90px; width: 100%;">
                                            <h3 style="margin: 0; font-size: 1.4em; font-weight: bold; font-family: \'Poppins\', sans-serif; letter-spacing: 1px; text-shadow: 2px 2px 6px rgba(0,0,0,0.8); line-height: 1.3;">
                                                <span style="color: #d4af37; font-size: 1.1em;">LuxeAura</span><br>
                                                <span style="font-size: 0.9em; font-weight: 300; opacity: 0.95;">T-shirt Collection</span>
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="banner-box" style="margin-bottom: 20px; position: relative; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                    <a href="shop.php?id_category=2" style="display: block;">
                                        <img alt="Collection Trousers Banner 1" src="images/banner/4.jpg" style="width: 100%; height: 250px; object-fit: cover;">
                                        <div class="banner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; opacity: 0; transition: opacity 0.4s ease; z-index: 2; padding: 90px; width: 100%;">
                                            <h3 style="margin: 0; font-size: 1.4em; font-weight: bold; font-family: \'Poppins\', sans-serif; letter-spacing: 1px; text-shadow: 2px 2px 6px rgba(0,0,0,0.8); line-height: 1.3;">
                                                <span style="color: #d4af37; font-size: 1.1em;">LuxeAura</span><br>
                                                <span style="font-size: 0.9em; font-weight: 300; opacity: 0.95;">Trousers Collection</span>
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="banner-box" style="margin-bottom: 20px; position: relative; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                    <a href="shop.php?id_category=4" style="display: block;">
                                        <img alt="Collection Pants Banner" src="images/banner/5.jpg" style="width: 100%; height: 250px; object-fit: cover;">
                                        <div class="banner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; opacity: 0; transition: opacity 0.4s ease; z-index: 2; padding: 90px; width: 100%;">
                                            <h3 style="margin: 0; font-size: 1.4em; font-weight: bold; font-family: \'Poppins\', sans-serif; letter-spacing: 1px; text-shadow: 2px 2px 6px rgba(0,0,0,0.8); line-height: 1.3;">
                                                <span style="color: #d4af37; font-size: 1.1em;">LuxeAura</span><br>
                                                <span style="font-size: 0.9em; font-weight: 300; opacity: 0.95;">Pants Collection</span>
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                              </div>
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="banner-box" style="margin-bottom: 20px; position: relative; overflow: hidden; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                    <a href="shop.php?id_category=1" style="display: block;">
                                        <img alt="Premium Collection Banner" src="images/banner/2.jpg" style="width: 100%; height: 250px; object-fit: cover;">
                                        <div class="banner-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center; opacity: 0; transition: opacity 0.4s ease; z-index: 2; padding: 90px; width: 100%;">
                                            <h3 style="margin: 0; font-size: 1.4em; font-weight: bold; font-family: \'Poppins\', sans-serif; letter-spacing: 1px; text-shadow: 2px 2px 6px rgba(0,0,0,0.8); line-height: 1.3;">
                                                <span style="color: #d4af37; font-size: 1.1em;">LuxeAura</span><br>
                                                <span style="font-size: 0.9em; font-weight: 300; opacity: 0.95;">Premium Collection</span>
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                              </div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Add hover effects with CSS -->
    <style>
        .banner-box {
            position: relative;
        }

        .banner-box:hover {
            transform: translateY(-5px) !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2) !important;
        }

        .banner-box:hover img {
            transform: scale(1.08) !important;
            filter: brightness(0.85) !important;
        }

        .banner-box:hover .banner-overlay {
            opacity: 1 !important;
        }

        .banner-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.5));
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 1;
            border-radius: 10px;
        }

        .banner-box:hover::before {
            opacity: 1;
        }

        .banner-overlay h3 {
            transition: all 0.4s ease;
            transform: translateY(5px);
        }

        .banner-box:hover .banner-overlay h3 {
            transform: translateY(0) scale(1.02);
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
        }
    </style>
    <!-- collection section end -->
    <!-- new-products section start -->
    <section class="featured-products single-products section-padding-top">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="text-center" style="margin-bottom: 40px;">
                        <h1 style="color: #333; font-size: 2.8em; font-weight: bold; margin-bottom: 15px; font-family: 'Poppins', sans-serif; letter-spacing: 1px;">
                            Sản phẩm <span style="color: #d4af37;">Nổi Bật</span>
                        </h1>
                        <p style="color: #666; font-size: 1.1em; max-width: 700px; margin: 0 auto; line-height: 1.6;">
                            Tuyển chọn những thiết kế đặc sắc nhất, dẫn đầu xu hướng và thể hiện đẳng cấp qua từng chi tiết.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <div class="product-tab nav nav-tabs">
                        <ul>
                            <li class="active"><a data-toggle="tab" href="#all">Tất cả sản phẩm</a></li>
                            <?php
                            $categories = executeResult("SELECT * FROM category");
                            foreach ($categories as $category) {
                                echo '<li><a data-toggle="tab" href="#category-' . $category['id'] . '">' . $category['name'] . '</a></li>';
                            }
                            ?>
                        </ul>
                        <!-- <ul>                                        
								<li class="active"><a data-toggle="tab" href="#all">all shop</a></li>
								<li><a data-toggle="tab" href="#clothings">clothings</a></li>
								<li><a data-toggle="tab" href="#shoes">shoes</a></li>
								<li><a data-toggle="tab" href="#bags">bags</a></li>
								<li><a data-toggle="tab" href="#accessories">accessories</a></li>
							</ul> -->
                    </div>
                </div>
            </div>
            <div class="row tab-content">
                <div class="tab-pane  fade in active" id="all">
                    <div class="featured-products-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); grid-gap: 30px; padding: 20px 0;">
                        <?php

                        $sql = "SELECT * FROM product LIMIT 8"; // Giới hạn 8 sản phẩm để hiển thị 2 dòng x 4 cột
                        $feature_product = executeResult($sql);

                        $used_feproducts = array();
                        foreach ($feature_product as $item) {
                            if (!in_array($item['id'], $used_feproducts)) {  // Sử dụng ID thay vì title để tránh trùng lặp
                                array_push($used_feproducts, $item['id']); // Thêm ID vào mảng đã sử dụng
                                echo '
                                <div class="featured-product-item">
                                    <div class="single-product">
                                        <div class="product-img">
                                            <div class="pro-type">
                                                <span>sale</span>
                                            </div>
                                            <a href="single_product.php?id=' . $item['id'] . '"> 
                                                <img class="thumbnail" src="admin/product/' . $item['thumbnail'] . '" alt="' . $item['title'] . '" />
                                                <img class="secondary-image" alt="' . $item['title'] . '" src="admin/product/' . $item['thumbnail'] . '">
                                            </a>
                                        </div>
                                        <div class="product-dsc">
                                            <h3><a href="#">' . $item['title'] . '</a></h3>
                                            <div class="star-price">
                                                <span class="price-left">' . number_format($item['price'], 0, ',', '.') . ' VNĐ</span>
                                                <span class="star-right">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-half-o"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="actions-btn">
                                            
                                        </div>
                                    </div>
                                </div>';
                            }
                        }
                        ?>
                    </div>

                </div>
                <!-- Hoodie product end -->
                <?php
                $categories = executeResult("SELECT * FROM category");
                foreach ($categories as $category) {
                    echo '<div class="tab-pane fade in" id="category-' . $category['id'] . '">';
                    echo '<div class="category-products-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); grid-gap: 30px; padding: 20px 0;">';

                    $sql = "SELECT * FROM product WHERE id_category=" . $category['id'] . " LIMIT 8"; // Giới hạn 8 sản phẩm mỗi danh mục
                    $category_products = executeResult($sql);
                    foreach ($category_products as $product) {
                        echo '<div class="category-product-item">
                            <div class="single-product">
                                <div class="product-img">
                                    <div class="pro-type">
                                        <span>sale</span>
                                    </div>
                                    <a href="single_product.php?id=' . $product['id'] . '">
                                        <img class="thumbnail" src="admin/product/' . $product['thumbnail'] . '" alt="' . $product['title'] . '" />
                                        <img class="secondary-image" alt="' . $product['title'] . '" src="admin/product/' . $product['thumbnail'] . '">
                                    </a>
                                </div>
                                <div class="product-dsc">
                                    <h3><a href="#">' . $product['title'] . '</a></h3>
                                    <div class="star-price">
                                        <span class="price-left">' . number_format($product['price'], 0, ',', '.') . ' VNĐ</span>
                                        <span class="star-right">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="actions-btn">
                                    
                                </div>
                            </div>
                        </div>';
                    }

                    echo '</div></div>';
                }
                ?>




                <!-- bags product end -->

                <!-- accessories product end -->
            </div>
        </div>
    </section>
    <!-- new-products section end -->
    <!--------------------DYNAMIC STATIC BANNERS--------------------------- -->
    <?php
    // Load static banners from database
    $static_banners = executeResult("SELECT * FROM banner WHERE type = 'static' AND is_active = 1 ORDER BY position ASC");

    if (!empty($static_banners)) {
        $banner_index = 2; // Start from banner2
        foreach ($static_banners as $static_banner) {
            $banner_id = 'banner' . $banner_index;

            // Get banner content from database
            $banner_content = [
                'title' => $static_banner['banner_title'] ?: 'Khám Phá Bộ Sưu Tập',
                'subtitle' => $static_banner['banner_subtitle'] ?: 'Thời Trang Cao Cấp',
                'description' => $static_banner['banner_description'] ?: 'Những thiết kế độc đáo, chất lượng vượt trội và phong cách đẳng cấp.',
                'button_text' => $static_banner['button_text'] ?: 'Khám Phá Ngay',
                'button_secondary' => $static_banner['button_secondary_text'] ?: 'Xem Thêm'
            ];

            echo '<div id="' . $banner_id . '" class="static-banner" style="
                width: 100%;
                background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.3)), url(\'images/' . $static_banner['image'] . '\');
                background-size: cover;
                background-position: center;
                height: ' . ($banner_index == 2 ? '710px' : ($banner_index == 4 ? '300px' : '700px')) . ';
                margin-top: ' . ($banner_index == 2 ? '40px' : ($banner_index == 4 ? '40px' : '40px')) . ';
                display: flex;
                align-items: center;
                padding: 0 5%;
                position: relative;
                overflow: hidden;
            ">';

            echo '<div class="banner-content" style="
                max-width: 600px;
                color: white;
                z-index: 10;
                animation: fadeInLeft 1s ease-out;
            ">';

            echo '<h1 style="
                font-size: ' . ($banner_index == 4 ? '2.5em' : '3.5em') . ';
                font-weight: bold;
                margin-bottom: 15px;
                font-family: \'Poppins\', sans-serif;
                line-height: 1.2;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
                color: ' . ($static_banner['text_color'] ?: '#ffffff') . ';
            ">' . $banner_content['title'] . '</h1>';

            echo '<h2 style="
                font-size: ' . ($banner_index == 4 ? '1.3em' : '1.8em') . ';
                font-weight: 300;
                margin-bottom: 20px;
                color: ' . ($static_banner['subtitle_color'] ?: '#d4af37') . ';
                font-family: \'Poppins\', sans-serif;
                text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
            ">' . $banner_content['subtitle'] . '</h2>';

            echo '<p style="
                font-size: ' . ($banner_index == 4 ? '1em' : '1.2em') . ';
                line-height: 1.6;
                margin-bottom: 30px;
                opacity: 0.95;
                max-width: 500px;
                text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
            ">' . $banner_content['description'] . '</p>';

            echo '<div class="banner-buttons" style="display: flex; gap: 20px; align-items: center;">';

            // Primary button
            echo '<a href="' . ($static_banner['link_url'] ?: 'shop.php') . '" style="text-decoration: none;">';
            echo '<button class="btn-primary-banner" style="
                background: linear-gradient(45deg, #d4af37, #f4d03f);
                color: #333;
                border: none;
                padding: ' . ($banner_index == 4 ? '12px 30px' : '15px 40px') . ';
                font-size: ' . ($banner_index == 4 ? '16px' : '18px') . ';
                font-weight: bold;
                border-radius: 50px;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
                text-transform: uppercase;
                letter-spacing: 1px;
            " onmouseover="
                this.style.transform=\'translateY(-2px)\';
                this.style.boxShadow=\'0 6px 20px rgba(212, 175, 55, 0.4)\';
                this.style.background=\'linear-gradient(45deg, #f4d03f, #d4af37)\';
            " onmouseout="
                this.style.transform=\'translateY(0)\';
                this.style.boxShadow=\'0 4px 15px rgba(212, 175, 55, 0.3)\';
                this.style.background=\'linear-gradient(45deg, #d4af37, #f4d03f)\';
            ">' . $banner_content['button_text'] . '</button></a>';

            // Secondary button
            echo '<a href="' . ($static_banner['button_secondary_url'] ?: '#') . '" style="text-decoration: none;">';
            echo '<button class="btn-secondary-banner" style="
                background: transparent;
                color: white;
                border: 2px solid white;
                padding: ' . ($banner_index == 4 ? '10px 25px' : '13px 35px') . ';
                font-size: ' . ($banner_index == 4 ? '14px' : '16px') . ';
                font-weight: 500;
                border-radius: 50px;
                cursor: pointer;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 1px;
            " onmouseover="
                this.style.background=\'white\';
                this.style.color=\'#333\';
                this.style.transform=\'translateY(-2px)\';
            " onmouseout="
                this.style.background=\'transparent\';
                this.style.color=\'white\';
                this.style.transform=\'translateY(0)\';
            ">' . $banner_content['button_secondary'] . '</button></a>';

            echo '</div>'; // End banner-buttons
            echo '</div>'; // End banner-content
            echo '</div>'; // End banner

            $banner_index++;

            // Insert product sections between banners
            if ($banner_index == 3) {
                // Insert "HOT PRODUCTS" section after first static banner
                echo '
                <!--------------------HOT PRODUCTS--------------------------- -->
                <!-- new-products section start -->
                <section class="new-products single-products section-padding-top">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="text-center" style="margin-bottom: 40px;">
                                    <h1 style="color: #333; font-size: 2.8em; font-weight: bold; margin-bottom: 15px; font-family: \'Poppins\', sans-serif; letter-spacing: 1px;">
                                        Sản phẩm <span style="color: #d4af37;">Hot</span>
                                    </h1>
                                    <p style="color: #666; font-size: 1.1em; max-width: 700px; margin: 0 auto; line-height: 1.6;">
                                        Những sản phẩm được yêu thích nhất, lựa chọn hàng đầu của khách hàng và luôn trong top bán chạy.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="hot-products-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); grid-gap: 30px; padding: 20px 0;">
                                ';

                $sql = 'SELECT * from product, order_details where order_details.product_id=product.id order by order_details.num DESC limit 8'; // Tăng limit lên 8 để hiển thị 2 dòng
                $productList = executeResult($sql);
                $index = 1;
                $used_products = array();
                foreach ($productList as $item) {
                    if (!in_array($item['thumbnail'], $used_products)) {
                        array_push($used_products, $item['thumbnail']);
                        echo '
                        <div class="hot-product-item">
                            <div class="single-product">
                                <div class="product-img">
                                    <div class="pro-type">
                                        <span>hot</span>
                                    </div>
                                    <a href="single_product.php?id=' . $item['product_id'] . '">
                                        <img class="thumbnail" src="admin/product/' . $item['thumbnail'] . '" alt="' . $item['title'] . '" />
                                        <img class="secondary-image" alt="' . $item['title'] . '" src="admin/product/' . $item['thumbnail'] . '">
                                    </a>
                                </div>
                                <div class="product-dsc">
                                    <h3><a href="#">' . $item['title'] . '</a></h3>
                                    <div class="star-price">
                                        <span class="price-left">' . number_format($item['price'], 0, ',', '.') . ' VNĐ</span>
                                        <span class="star-right">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="actions-btn">
                                   
                                </div>
                            </div>
                        </div>';
                        $index++;
                        if ($index > 8) { // Tăng limit lên 8
                            break;
                        }
                    }
                }

                echo '
                            </div>
                        </div>
                    </div>
                </section>';
            }

            if ($banner_index == 4) {
                // Insert blog section before last banner
                // Get featured blog posts from database
                $featured_blog_sql = "SELECT * FROM blog WHERE status = 'published' AND is_featured = 1 ORDER BY published_at DESC LIMIT 4";
                $featured_blog_posts = executeResult($featured_blog_sql);

                // If no featured posts, get recent posts
                if (empty($featured_blog_posts)) {
                    $featured_blog_sql = "SELECT * FROM blog WHERE status = 'published' ORDER BY published_at DESC LIMIT 4";
                    $featured_blog_posts = executeResult($featured_blog_sql);
                }

                echo '
                <section class="blog section-padding-top">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="text-center" style="margin-bottom: 40px;">
                                    <h1 style="color: #333; font-size: 2.8em; font-weight: bold; margin-bottom: 15px; font-family: \'Poppins\', sans-serif; letter-spacing: 1px;">
                                        Bài viết <span style="color: #d4af37;">Nổi Bật</span>
                                    </h1>
                                    <p style="color: #666; font-size: 1.1em; max-width: 700px; margin: 0 auto; line-height: 1.6;">
                                        Khám phá những bài viết thú vị về thời trang, xu hướng và cách phối đồ từ các chuyên gia của chúng tôi.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="blog-posts-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); grid-gap: 30px; padding: 20px 0;">';

                if (!empty($featured_blog_posts)) {
                    foreach ($featured_blog_posts as $post) {
                        echo '<div class="blog-post-item">
                                    <div class="blog-container-inner" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; height: 100%;">
                                        <div class="post-thumb" style="position: relative; overflow: hidden;">
                                            <a href="blog-detail.php?slug=' . $post['slug'] . '">
                                                <img class="attachment-blog-list wp-post-image" alt="' . htmlspecialchars($post['title']) . '" src="' . $post['featured_image'] . '" style="width: 100%; height: 220px; object-fit: cover; transition: transform 0.3s ease;">
                                            </a>';
                        if ($post['is_featured']) {
                            echo '<div class="blog-category-tag" style="position: absolute; top: 15px; left: 15px; background: #d4af37; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase;">
                                                Nổi bật
                                            </div>';
                        }
                        echo '</div>
                                        <div class="visual-inner" style="padding: 20px;">
                                            <h3 class="blog-title" style="color: #333; font-size: 1.2em; font-weight: bold; margin-bottom: 10px; line-height: 1.4; font-family: \'Poppins\', sans-serif;">
                                                <a href="blog-detail.php?slug=' . $post['slug'] . '" style="color: inherit; text-decoration: none; transition: color 0.3s ease;">' . htmlspecialchars($post['title']) . '</a>
                                            </h3>
                                            <div class="blog-meta" style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; font-size: 0.85em; color: #888;">
                                                <span class="published" style="display: flex; align-items: center; gap: 5px;">
                                                    <i class="fa fa-clock-o" style="color: #d4af37;"></i>
                                                    ' . date('d/m/Y', strtotime($post['published_at'])) . '
                                                </span>
                                                <span class="published2" style="display: flex; align-items: center; gap: 5px;">
                                                    <i class="fa fa-eye" style="color: #d4af37;"></i>
                                                    ' . number_format($post['view_count']) . ' lượt xem
                                                </span>
                                            </div>
                                            <div class="blog-content" style="color: #666; font-size: 0.9em; line-height: 1.6; margin-bottom: 20px;">
                                                ' . htmlspecialchars(substr($post['excerpt'], 0, 100)) . '...
                                            </div>
                                            <div class="blog-footer" style="margin-top: auto;">
                                                <a href="blog-detail.php?slug=' . $post['slug'] . '" style="color: #d4af37; text-decoration: none; font-weight: 500; font-size: 0.9em; transition: color 0.3s ease;" onmouseover="this.style.color=\'#333\'" onmouseout="this.style.color=\'#d4af37\'">
                                                    Đọc thêm <i class="fa fa-arrow-right" style="margin-left: 5px;"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>';
                    }
                } else {
                    // Fallback to static content if no blog posts
                    echo '<div class="col-12 text-center" style="padding: 60px 20px;">
                            <i class="fa fa-newspaper-o" style="font-size: 4em; color: #ddd; margin-bottom: 20px;"></i>
                            <h3 style="color: #666; margin-bottom: 15px;">Chưa có bài viết nào</h3>
                            <p style="color: #999;">Hãy quay lại sau để xem những bài viết mới nhất!</p>
                            <a href="blog.php" style="background: #d4af37; color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; font-weight: 500; margin-top: 20px; display: inline-block;">
                                Xem tất cả bài viết
                            </a>
                          </div>';
                }

                echo '</div>
                        </div>
                        <div class="row">
                            <div class="col-12 text-center" style="margin-top: 40px;">
                                <a href="blog.php" style="background: #d4af37; color: white; padding: 15px 30px; border-radius: 30px; text-decoration: none; font-weight: 500; font-size: 1.1em; transition: all 0.3s ease; display: inline-block;">
                                    Xem tất cả bài viết <i class="fa fa-arrow-right" style="margin-left: 10px;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>';
            }
        }
    } else {
        // Fallback to hardcoded banners if no database banners
        echo '
        <div id="banner2">
            <div class="box-left">
                <h2><span>SPRING OF THE ¥</span></h2>
                <a href="thucdon_2.php?id_sanpham=2"><button>Mua ngay</button></a>
            </div>
        </div>';
    }
    ?>
    <!-- Dynamic static banners will be generated above with all content integrated -->

    </section>
    <script src="js/vendor/jquery-1.12.0.min.js"></script>
    <!-- bootstrap js -->
    <script src="js/bootstrap.min.js"></script>
    <!-- parallax js -->
    <script src="js/parallax.min.js"></script>
    <!-- owl.carousel js -->
    <script src="js/owl.carousel.min.js"></script>
    <!-- Img Zoom js -->
    <script src="js/img-zoom/jquery.simpleLens.min.js"></script>
    <!-- meanmenu js -->
    <script src="js/jquery.meanmenu.js"></script>
    <!-- jquery.countdown js -->
    <script src="js/jquery.countdown.min.js"></script>
    <!-- Nivo slider js
    ============================================ -->
    <script src="lib/js/jquery.nivo.slider.js" type="text/javascript"></script>
    <script src="lib/home.js" type="text/javascript"></script>
    <!-- jquery-ui js -->
    <script src="js/jquery-ui.min.js"></script>
    <!-- sticky js -->
    <script src="js/sticky.js"></script>
    <!-- plugins js -->
    <script src="js/plugins.js"></script>
    <!-- main js -->
    <script src="js/main.js"></script>

    <!-- Additional script for tab carousel initialization -->
    <script>
        $(document).ready(function() {
            // Function to destroy existing carousel
            function destroyCarousel(carousel) {
                if (carousel.hasClass('owl-loaded')) {
                    carousel.trigger('destroy.owl.carousel');
                    carousel.removeClass('owl-loaded');
                    carousel.find('.owl-wrapper-outer, .owl-controls').remove();
                }
            }

            // Function to initialize carousel
            function initCarousel(carousel) {
                if (!carousel.hasClass('owl-loaded')) {
                    carousel.owlCarousel({
                        autoPlay: false,
                        slideSpeed: 1000,
                        pagination: false,
                        navigation: true,
                        items: 4,
                        navigationText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
                        itemsDesktop: [1199, 4],
                        itemsDesktopSmall: [991, 3],
                        itemsTablet: [767, 2],
                        itemsMobile: [479, 1]
                    });
                }
            }

            // Initialize carousel for tab content when tab is shown (only for category tabs that still use carousel)
            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                var target = $(e.target).attr("href");
                var carousel = $(target).find('.owl-carousel');

                // Only process if this tab contains an owl-carousel (not the grid layout)
                if (carousel.length > 0) {
                    // Destroy all carousels first to prevent conflicts
                    $('.tab-pane .owl-carousel').each(function() {
                        destroyCarousel($(this));
                    });

                    // Hide all tab panes first
                    $('.tab-pane').removeClass('active in').hide();

                    // Show only the target tab
                    $(target).addClass('active in').show();

                    // Initialize only the active tab's carousel
                    setTimeout(function() {
                        initCarousel(carousel);
                    }, 150);
                } else {
                    // For grid layout tabs, just handle show/hide
                    $('.tab-pane').removeClass('active in').hide();
                    $(target).addClass('active in').show();
                }
            });

            // Initialize the default active tab on page load
            setTimeout(function() {
                // Hide all inactive tabs
                $('.tab-pane:not(.active)').hide();

                var activeCarousel = $('.tab-pane.active .owl-carousel');
                if (activeCarousel.length > 0) {
                    initCarousel(activeCarousel);
                }
            }, 500);
        });
    </script>
</body>
<style>
    /* Responsive Grid Layout for Featured Products */
    .featured-products-grid,
    .category-products-grid,
    .hot-products-grid,
    .blog-posts-grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        grid-gap: 30px !important;
        padding: 20px 0 !important;
    }

    /* Responsive breakpoints */
    @media screen and (max-width: 1199px) {

        .featured-products-grid,
        .category-products-grid,
        .hot-products-grid,
        .blog-posts-grid {
            grid-template-columns: repeat(3, 1fr) !important;
            grid-gap: 25px !important;
        }
    }

    @media screen and (max-width: 991px) {

        .featured-products-grid,
        .category-products-grid,
        .hot-products-grid,
        .blog-posts-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            grid-gap: 20px !important;
        }
    }

    @media screen and (max-width: 767px) {

        .featured-products-grid,
        .category-products-grid,
        .hot-products-grid,
        .blog-posts-grid {
            grid-template-columns: repeat(1, 1fr) !important;
            grid-gap: 15px !important;
            padding: 15px 0 !important;
        }
    }

    /* Product item styling */
    .featured-product-item,
    .category-product-item,
    .hot-product-item,
    .blog-post-item {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .featured-product-item:hover,
    .category-product-item:hover,
    .hot-product-item:hover,
    .blog-post-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    /* Blog specific styling */
    .blog-post-item:hover .blog-container-inner {
        transform: translateY(-3px) !important;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15) !important;
    }

    .blog-post-item:hover .post-thumb img {
        transform: scale(1.05) !important;
    }

    .blog-category-tag {
        text-shadow: none !important;
        font-family: 'Poppins', sans-serif !important;
    }

    .blog-post-item .visual-inner {
        display: flex !important;
        flex-direction: column !important;
        height: calc(100% - 220px) !important;
    }

    .blog-post-item .blog-footer {
        margin-top: auto !important;
        padding-top: 10px !important;
        border-top: 1px solid #f0f0f0 !important;
    }

    /* Hot product label styling */
    .hot-product-item .pro-type span {
        background: #ff6b35 !important;
        color: white !important;
    }

    /* Blog hover effects */
    .blog-post-item:hover .blog-title {
        color: #d4af37 !important;
        transition: color 0.3s ease !important;
    }

    .blog-post-item .blog-content {
        overflow: hidden !important;
        display: -webkit-box !important;
        -webkit-line-clamp: 3 !important;
        -webkit-box-orient: vertical !important;
    }

    /* Animation for blog cards */
    @keyframes blogFadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .blog-post-item {
        animation: blogFadeIn 0.6s ease-out !important;
    }

    .blog-post-item:nth-child(1) {
        animation-delay: 0.1s !important;
    }

    .blog-post-item:nth-child(2) {
        animation-delay: 0.2s !important;
    }

    .blog-post-item:nth-child(3) {
        animation-delay: 0.3s !important;
    }

    .blog-post-item:nth-child(4) {
        animation-delay: 0.4s !important;
    }

    /* ------------------------Banner one piece------------------------------*/
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;

    }

    #banner1 {
        width: 100%;

        background-image: url("images/banner onepiece.png");

        height: 880px;
        /*chỉnh size banner*/
        margin-top: 70px;
        display: flex;
        padding: 0px 133px;
        position: relative;
    }

    #banner1 .box-left,
    #banner .box-right {
        width: 50%;
    }


    #banner1 .box-left button {
        /*nút buttom mua ngay*/
        font-size: 20px;
        /*chỉnh size chữ*/
        width: 170px;
        /*chỉnh size dài bóng đen*/
        height: 45px;
        /*chỉnh size rộng bóng đen*/
        margin-top: 420px;
        /*chỉnh vị trí buttom lên xuống*/
        margin-left: -18px;
        /*chỉnh vị trí buttom trái phải*/
        background: #1d1a1a;
        border: none;
        outline: none;
        color: #fff;
        font-weight: bold;
        border-radius: 200px;
        transition: 0.4s;
        /*chỉnh tốc độ chuyển màu*/
    }

    #banner1 .box-left button:hover {
        /*màu sắc khi nhấp vô nút buttom mua ngay*/
        background: orange;
    }



    /* ------------------------NEW ARRIVALS------------------------------*/
    section.main {
        padding: 0 0;
        width: 100%;
        margin: 0px auto;
    }

    section.main a {
        text-decoration: none;
    }

    section.main section.recently {
        padding-bottom: 3rem;
        padding-left: 3rem;
        padding-right: 3rem;
    }

    section.main section.recently .link a {
        text-decoration: none;
        color: black;
        font-size: 20px;
    }

    section.main section.recently .title h1 {
        font-size: 35px;
        margin: 0px;
        padding: 30px;
        color: black;
        text-align: center;
    }

    section.main section.recently .product-recently {
        padding-top: 2rem;
    }

    section.main section.recently .product-recently .row {
        display: grid;
        grid-template-columns: auto auto auto auto;
        grid-column-gap: 30px;
        grid-row-gap: 30px;
    }

    section.main section.recently .product-recently .row .col img {
        width: 100%;
        border-radius: 10px;
    }

    section.main section.recently .product-recently .row .col img.thumbnail {
        border: 1px solid rgb(76, 78, 85);
        transition: 0.1s;
    }

    section.main section.recently .product-recently .row .col img.thumbnail:hover {
        box-shadow: 0px 0px 5px 0px grey;
    }

    section.main section.recently .product-recently .row .col .title p {
        font-size: 20px;
        font-weight: 600;
        padding: 0px;
        margin: 5px 0;
        color: black;
        font-family: "Encode Sans SC", sans-serif;
    }

    section.main section.recently .product-recently .row .col .price span {
        padding: 10px 0;
        color: #676767;
        font-size: 20px;
        font-weight: 600;
        color: rgba(207, 16, 16, 0.815);
        font-family: "Bebas Neue", cursive;
    }

    section.main section.recently .product-recently .row .col .dish span {
        padding: 10px 0;
        color: #676767;
    }

    section.main section.recently .product-recently .row .col .more {
        display: flex;
        color: #676767;
        padding: 5px 0;
        font-size: 18px;
    }

    section.main section.recently .product-recently .row .col .more .star {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    section.main section.recently .product-recently .row .col .more .star img {
        width: 25px;
        height: 25px;

    }

    section.main section.recently .product-recently .row .col .more .time {
        display: flex;
        padding: 0 10px;

    }

    section.main section.recently .product-recently .row .col .more .time img {
        width: 24px;
        height: 24px;

    }

    #wp-products {
        /*căn nguyên lish new arrival và sản phẩm */
        padding-top: 130px;
        /*cách banner trên*/
        padding-bottom: 78px;
        padding-left: 0px;
        padding-right: 0px;
        /*căn phải với web*/
    }

    #wp-products h2 {
        text-align: center;
        margin-bottom: 76px;
        /*căn trên so với chữ new arrival*/
        font-size: 5x;
        /*size chữ New Arrival*/
        color: black;
        margin-left: 40px;
    }


    #list-products {
        font-size: 17px;
        /*size chữ sản phẩm*/
        display: flex;
        list-style: none;
        justify-content: space-around;
        align-items: center;
        flex-wrap: wrap;
    }

    #list-products .item {
        width: 100%px;
        /*căn trái phải của hình ảnh so với lề*/
        height: 0px;
        /*chỉnh khung border sau ảnh*/
        background: #fafafa;
        border-radius: 0px;
        margin-bottom: 460px;
        /*chỉnh khoảng cách sản phẩm trên so với sản phẩm dưới*/
    }


    #list-products .item .name {
        text-align: center;
        color: rgb(10, 10, 10);
        font-weight: bold;
        margin-top: 0px;
        /*chỉnh khoảng cách từ tên so với sản phẩm*/
    }

    #list-products .item .price {
        text-align: center;
        color: #090909;
        font-weight: bold;
        margin-top: 0px;
        /*chỉnh khoảng cách từ giá tiền so với tên sản phẩm*/
    }


    .list-page {
        width: 50%;
        margin: 0px auto;
    }

    .list-page {
        display: flex;
        list-style: none;
        justify-content: center;
        align-items: center;
    }


    /* ------------------------Dynamic Banner Styles------------------------------*/
    /* Styles for dynamic static banners are now inline */

    /* Spring of the Y banner title styling */
    #banner2 h2 {
        font-size: 50px;
        margin-top: 55px;
        margin-left: 409px;
        width: 100%;
        padding: 0px 30px;
        font-family: Tahoma;
        color: #AE611D;
    }

    /* Blog section styling */
    .blog-container-inner .box-left {
        text-align: center;
        margin-top: 15px;
    }

    .blog-container-inner .box-left button:hover {
        background: orange;
    }

    .blog-container-inner .box-left button {
        font-size: 13px;
        width: 90px;
        height: 35px;
        background: #1d1a1a;
        border: none;
        outline: none;
        color: #fff;
        font-weight: bold;
        border-radius: 200px;
        transition: 0.4s;
    }

    @media screen and (max-width: 870px) and (min-width:300px) {
        body {
            width: 1600px;
        }

    }

    .blog-post-item:nth-child(1) {
        animation-delay: 0.1s !important;
    }

    .blog-post-item:nth-child(2) {
        animation-delay: 0.2s !important;
    }

    .blog-post-item:nth-child(3) {
        animation-delay: 0.3s !important;
    }

    .blog-post-item:nth-child(4) {
        animation-delay: 0.4s !important;
    }

    /* Force proper tab hiding */
    .tab-pane {
        display: none !important;
    }

    .tab-pane.active {
        display: block !important;
    }

    /* Ensure carousel containers are properly hidden */
    .tab-pane:not(.active) .owl-carousel {
        visibility: hidden !important;
        height: 0 !important;
        overflow: hidden !important;
    }

    .tab-pane.active .owl-carousel {
        visibility: visible !important;
        height: auto !important;
        overflow: visible !important;
    }

    /* Fix any residual owl carousel styling conflicts */
    .owl-wrapper-outer {
        overflow: hidden !important;
    }

    /* Static Banner Enhancements */
    .static-banner {
        background-attachment: fixed !important;
    }

    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .banner-content h1 {
        animation: fadeInUp 1s ease-out 0.2s both !important;
    }

    .banner-content h2 {
        animation: fadeInUp 1s ease-out 0.4s both !important;
    }

    .banner-content p {
        animation: fadeInUp 1s ease-out 0.6s both !important;
    }

    .banner-buttons {
        animation: fadeInUp 1s ease-out 0.8s both !important;
    }

    /* Responsive Design for Static Banners */
    @media screen and (max-width: 1199px) {
        .static-banner {
            padding: 0 3% !important;
        }

        .banner-content h1 {
            font-size: 2.8em !important;
        }

        .banner-content h2 {
            font-size: 1.5em !important;
        }

        .banner-content p {
            font-size: 1.1em !important;
        }
    }

    @media screen and (max-width: 991px) {
        .static-banner {
            height: 500px !important;
            padding: 0 4% !important;
        }

        .banner-content {
            max-width: 100% !important;
        }

        .banner-content h1 {
            font-size: 2.2em !important;
        }

        .banner-content h2 {
            font-size: 1.3em !important;
        }

        .banner-content p {
            font-size: 1em !important;
            margin-bottom: 25px !important;
        }

        .banner-buttons {
            flex-direction: column !important;
            gap: 15px !important;
            align-items: flex-start !important;
        }

        .btn-primary-banner,
        .btn-secondary-banner {
            width: auto !important;
            min-width: 150px !important;
        }
    }

    @media screen and (max-width: 767px) {
        .static-banner {
            height: 400px !important;
            padding: 0 5% !important;
        }

        .banner-content h1 {
            font-size: 1.8em !important;
            margin-bottom: 10px !important;
        }

        .banner-content h2 {
            font-size: 1.1em !important;
            margin-bottom: 15px !important;
        }

        .banner-content p {
            font-size: 0.9em !important;
            margin-bottom: 20px !important;
        }

        .btn-primary-banner {
            padding: 12px 25px !important;
            font-size: 14px !important;
        }

        .btn-secondary-banner {
            padding: 10px 20px !important;
            font-size: 12px !important;
        }
    }

    @media screen and (max-width: 480px) {
        .static-banner {
            height: 350px !important;
        }

        .banner-content h1 {
            font-size: 1.5em !important;
        }

        .banner-content h2 {
            font-size: 1em !important;
        }

        .banner-content p {
            font-size: 0.85em !important;
        }

        .banner-buttons {
            gap: 10px !important;
        }
    }

    /* Hover Effects for Banner */
    .static-banner:hover .banner-content h1 {
        color: #d4af37 !important;
        transition: color 0.3s ease !important;
    }

    .static-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(212, 175, 55, 0.1), rgba(0, 0, 0, 0.2));
        opacity: 0;
        transition: opacity 0.5s ease;
        z-index: 1;
    }

    .static-banner:hover::before {
        opacity: 1;
    }

    .banner-content {
        position: relative;
        z-index: 10 !important;
    }

    /* ------------------------Banner one piece------------------------------*/
</style>


<?php require_once('Layout/footer.php'); ?>