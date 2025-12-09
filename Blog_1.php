<?php include("Layout/header.php"); ?>

<style>
    /* Modern Blog Styles */
    .blog-modern {
        background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        min-height: 100vh;
        position: relative;
    }

    .blog-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M20,20 Q30,10 40,20 T60,20" stroke="rgba(255,255,255,0.1)" stroke-width="2" fill="none"/></svg>') repeat;
        pointer-events: none;
    }

    .hero-section {
        padding: 120px 0 60px;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .page-header h1 {
        color: #2c3e50;
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }

    .page-header .breadcrumb {
        color: #7f8c8d;
        font-size: 16px;
    }

    .page-header .breadcrumb a {
        color: #e67e22;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .blog-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 60px;
        margin: 40px 0;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        position: relative;
        z-index: 2;
    }

    .article-header {
        text-align: center;
        margin-bottom: 50px;
        padding-bottom: 30px;
        border-bottom: 3px solid #f39c12;
        position: relative;
        animation: fadeInDown 0.5s ease-out;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .article-title {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        transition: color 0.3s ease;
    }

    .article-title:hover {
        color: #f39c12;
    }

    .article-title i {
        color: #f39c12;
        font-size: 1.8rem;
    }

    .article-meta {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #7f8c8d;
        font-size: 14px;
        background: #f8f9fa;
        padding: 8px 15px;
        border-radius: 20px;
        transition: transform 0.3s ease, background 0.3s ease;
    }

    .meta-item:hover {
        transform: translateY(-2px);
        background: #f39c12;
        color: white;
    }

    .meta-item:hover i {
        color: white;
    }

    .article-intro {
        font-size: 1.2rem;
        color: #5a6c7d;
        line-height: 1.8;
        text-align: center;
        margin: 40px 0;
        padding: 30px;
        background: linear-gradient(45deg, #f8f9fa, #e9ecef);
        border-radius: 15px;
        border-left: 5px solid #f39c12;
    }

    .content-section {
        margin: 40px 0;
    }

    .section-heading {
        color: #2c3e50;
        font-size: 1.8rem;
        font-weight: 600;
        margin: 40px 0 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f39c12;
        position: relative;
    }

    .section-heading::before {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: #e67e22;
    }

    .content-text {
        color: #34495e;
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 25px;
        text-align: justify;
    }

    .image-container {
        margin: 40px 0;
        text-align: center;
        position: relative;
    }

    .article-image {
        max-width: 100%;
        height: auto;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .article-image:hover {
        transform: scale(1.02);
    }

    .image-caption {
        color: #7f8c8d;
        font-size: 14px;
        font-style: italic;
        margin-top: 15px;
        text-align: center;
    }

    .highlight-box {
        background: linear-gradient(45deg, #fff5e6, #ffe0cc);
        border-left: 5px solid #f39c12;
        padding: 25px;
        margin: 30px 0;
        border-radius: 10px;
        position: relative;
    }

    .highlight-box::before {
        content: '💡';
        position: absolute;
        top: -10px;
        left: 20px;
        background: white;
        padding: 5px 10px;
        border-radius: 50px;
        font-size: 1.2rem;
    }

    .highlight-box h4 {
        color: #e67e22;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 15px;
        margin-top: 10px;
    }

    .highlight-box p {
        color: #2c3e50;
        margin: 0;
        line-height: 1.6;
    }

    /* Related Articles Section */
    .related-section {
        background: white;
        padding: 60px 0;
        position: relative;
        z-index: 2;
    }

    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .section-title h2 {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 600;
        margin-bottom: 15px;
        position: relative;
        display: inline-block;
    }

    .section-title h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(45deg, #f39c12, #e67e22);
        border-radius: 2px;
    }

    .related-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 40px;
        margin-top: 50px;
    }

    .related-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        position: relative;
    }

    .related-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .related-image {
        position: relative;
        overflow: hidden;
        height: 250px;
    }

    .related-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .related-card:hover .related-image img {
        transform: scale(1.1);
    }

    .related-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(243, 156, 18, 0.8), rgba(230, 126, 34, 0.8));
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .related-card:hover .related-overlay {
        opacity: 1;
    }

    .read-more-btn {
        background: white;
        color: #f39c12;
        padding: 12px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .read-more-btn:hover {
        background: #f39c12;
        color: white;
        text-decoration: none;
        transform: scale(1.05);
    }

    .related-content {
        padding: 30px;
    }

    .related-title {
        color: #2c3e50;
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .related-excerpt {
        color: #7f8c8d;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .related-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        color: #bdc3c7;
    }

    .tag {
        background: linear-gradient(45deg, #f39c12, #e67e22);
        color: white;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .blog-content {
            padding: 30px 20px;
        }

        .article-title {
            font-size: 2rem;
            flex-direction: column;
            gap: 10px;
        }

        .article-meta {
            flex-direction: column;
            gap: 10px;
            padding: 0 20px;
        }

        .related-grid {
            grid-template-columns: 1fr;
        }

        .page-header h1 {
            font-size: 2.5rem;
        }
    }
</style>

<div class="blog-modern">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="page-header">
                <h1>Fashion Blog</h1>
                <div class="breadcrumb">
                    <a href="index.php">Trang chủ</a> / <a href="#">Blog</a> / Tips phối đồ
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <article class="blog-content">
            <header class="article-header">
                <h1 class="article-title">
                    <i class="fa fa-star"></i>
                    7 Tips Phối Đồ Với Varsity Jacket Thu Hút Mọi Ánh Nhìn
                </h1>
                <div class="article-meta">
                    <div class="meta-item">
                        <i class="fa fa-calendar"></i>
                        <span>15 Tháng 11, 2024</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-user"></i>
                        <span>LuxeAura Team</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-folder"></i>
                        <span>Tips Thời Trang</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-clock-o"></i>
                        <span>5 phút đọc</span>
                    </div>
                </div>
            </header>

            <div class="article-intro">
                Từ một chiếc áo thể thao học đường, Varsity đã trở thành một biểu tượng đương đại của thời trang đường phố,
                với rất nhiều phong cách phối đồ đa dạng. Cùng LuxeAura 'chốt' ngay những tips phối đồ cho Varsity jacket
                vừa cá tính vừa năng động nha!
            </div>

            <div class="image-container">
                <img src="images/Blog/Blog_1/ảnh1.1.png" alt="Varsity Jacket Style" class="article-image">
            </div>

            <div class="content-section">
                <p class="content-text">
                    Những năm gần đây, xu hướng thời trang đường phố lên ngôi cũng là lúc Varsity jacket một lần nữa tạo nên
                    trào lưu mới trong nền thời trang thế giới. Những chiếc áo khoác vốn được xem là biểu tượng cho sức trẻ
                    học đường nay được biến tấu với nhiều thiết kế thời thượng và cá tính hơn.
                </p>

                <div class="highlight-box">
                    <h4>Điều Thú Vị</h4>
                    <p>
                        Varsity jacket ban đầu được thiết kế cho các vận động viên trường đại học ở Mỹ từ những năm 1930.
                        Ngày nay, nó đã trở thành một biểu tượng thời trang được yêu thích trên toàn thế giới!
                    </p>
                </div>

                <h2 class="section-heading">1. VARSITY JACKET + QUẦN ỐNG RỘNG</h2>
                <p class="content-text">
                    Công thức được coi như mẫu mực của cộng đồng những người yêu thích hiphop, sự kết hợp này khiến bạn có một
                    diện mạo rất bụi bặm nhưng không kém phần hiện đại. Tuy không phải quá kén dáng người, nhưng bạn cần phải
                    chú ý một chút khi chọn những item để layer với nhau mà không tạo cảm giác quá rối rắm hay luộm thuộm.
                </p>

                <p class="content-text">
                    Bật mí một chút là bạn hoàn toàn có thể sử dụng những chất liệu 'lạ' như quần nhung tăm (còn gọi là corduroy)
                    hay thậm chí là lông cừu (wool / fleece) để có một outfit mang chất retro nhưng cũng rất cá tính đó nha!
                </p>

                <div class="image-container">
                    <img src="images/Blog/Blog_1/ảnh2.2.png" alt="Varsity with Wide Pants" class="article-image">
                    <div class="image-caption">(Nguồn: Pinterest, Pause Magazine)</div>
                </div>

                <p class="content-text">
                    Varsity jacket cổ điển có form classic fit, tức loại áo này sẽ vừa với dáng người mặc và có ống tay rộng
                    vì là áo khoác thể thao. Sau này, khi đã bước chân ra khỏi thời trang học đường và len lỏi vào thế giới
                    streetwear, chiếc áo này mới dần được biến tấu thêm form oversize fit.
                </p>

                <h2 class="section-heading">2. VARSITY JACKET + QUẦN JEANS</h2>
                <p class="content-text">
                    Cách phối đồ 'cổ điển' đã từng cực kì phổ biến tại Mĩ thời kì thập niên 50, 60 của thế kỉ trước, khi những
                    chiếc quần jeans slim fit trở thành một biểu tượng của phong trào nổi loạn và cách tân văn hóa đương thời.
                </p>

                <div class="image-container">
                    <img src="images/Blog/Blog_1/ảnh3.3.png" alt="Varsity with Jeans" class="article-image">
                    <div class="image-caption">(Nguồn: Pinterest, Pause Magazine)</div>
                </div>

                <h2 class="section-heading">3. VARSITY JACKET + QUẦN JOGGER</h2>
                <p class="content-text">
                    Đây được xem là cách phối đồ cơ bản và dễ áp dụng nhất, set đồ này phù hợp với nhiều hoàn cảnh và mang đến
                    sự thoải mái nhưng không kém phần khỏe khoắn. Đừng ngại mix thêm một đôi hype hay chunky sneakers nữa để có
                    một outfit 'chuẩn' streetwear nha!
                </p>

                <div class="image-container">
                    <img src="images/Blog/Blog_1/ảnh4.4.png" alt="Varsity with Joggers" class="article-image">
                    <div class="image-caption">(Nguồn: Pinterest)</div>
                </div>

                <div class="highlight-box">
                    <h4>Gợi Ý Từ LuxeAura</h4>
                    <p>
                        Bạn có thể tham khảo bộ sưu tập quần jogger mới nhất của LuxeAura để hoàn thiện set đồ hoàn hảo
                        cho những dịp gặp mặt trong thời tiết cuối năm.
                    </p>
                </div>

                <h2 class="section-heading">4. VARSITY JACKET + ÁO CROPTOP</h2>
                <p class="content-text">
                    Đây sẽ là lựa chọn thích hợp cho các bạn nữ muốn khoe vòng eo nhỏ xinh một cách sexy và khéo léo, trong khi
                    đó chiếc áo varsity sẽ mang đến sự cá tính hơn cho toàn set đồ của bạn đó! Hãy chú ý tới màu sắc của croptop
                    để có thể hài hòa với tông màu của áo Varsity mặc cùng nha!
                </p>

                <div class="image-container">
                    <img src="images/Blog/Blog_1/ảnh5.5.png" alt="Varsity with Croptop" class="article-image">
                    <div class="image-caption">(Nguồn: fr24news, dailymail)</div>
                </div>
            </div>
        </article>
    </div>

    <!-- Related Articles Section -->
    <section class="related-section">
        <div class="container">
            <div class="section-title">
                <h2>Bài Viết Liên Quan</h2>
            </div>

            <div class="related-grid">
                <div class="related-card">
                    <div class="related-image">
                        <img src="images/Blog/Blog_1/new1.jpg" alt="DirtyCoins x Lil Wuyn">
                        <div class="related-overlay">
                            <a href="Blog_2.php" class="read-more-btn">
                                <i class="fa fa-arrow-right"></i>
                                Đọc thêm
                            </a>
                        </div>
                    </div>
                    <div class="related-content">
                        <h3 class="related-title">LuxeAura x Brand: Cú Bắt Tay Đậm Chất Văn Hóa Đường Phố</h3>
                        <p class="related-excerpt">
                            Khám phá sự hợp tác độc đáo mang đến những thiết kế mới mẻ, kết hợp hoàn hảo giữa
                            phong cách streetwear và thời trang cao cấp...
                        </p>
                        <div class="related-meta">
                            <span class="tag">Hợp Tác</span>
                            <span>2 ngày trước</span>
                        </div>
                    </div>
                </div>

                <div class="related-card">
                    <div class="related-image">
                        <img src="images/Blog/Blog_1/new3.jpg" alt="Membership Program">
                        <div class="related-overlay">
                            <a href="Blog_3.php" class="read-more-btn">
                                <i class="fa fa-arrow-right"></i>
                                Đọc thêm
                            </a>
                        </div>
                    </div>
                    <div class="related-content">
                        <h3 class="related-title">Thông Tin Chương Trình Thẻ Thành Viên LuxeAura</h3>
                        <p class="related-excerpt">
                            Tìm hiểu về các đặc quyền độc quyền, ưu đãi hấp dẫn và những lợi ích tuyệt vời
                            dành riêng cho thành viên VIP của LuxeAura...
                        </p>
                        <div class="related-meta">
                            <span class="tag">Membership</span>
                            <span>1 tuần trước</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include("Layout/footer.php"); ?>