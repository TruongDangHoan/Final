<?php include("Layout/header.php"); ?>

<style>
    /* Modern Blog Styles - Collaboration Theme */
    .blog-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><polygon points="20,20 40,30 30,50 15,45" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        pointer-events: none;
    }

    .hero-section {
        padding: 120px 0 60px;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .page-header h1 {
        color: white;
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .page-header .breadcrumb {
        color: rgba(255, 255, 255, 0.8);
        font-size: 16px;
    }

    .page-header .breadcrumb a {
        color: rgba(255, 255, 255, 0.9);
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
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 2;
    }

    .article-header {
        text-align: center;
        margin-bottom: 50px;
        padding-bottom: 30px;
        border-bottom: 3px solid #667eea;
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
        color: #667eea;
    }

    .article-title i {
        color: #667eea;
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
        background: #667eea;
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
        border-left: 5px solid #667eea;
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
        border-bottom: 2px solid #667eea;
        position: relative;
    }

    .section-heading::before {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: #764ba2;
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
        background: linear-gradient(45deg, #e8f4fd, #c2d5f0);
        border-left: 5px solid #667eea;
        padding: 25px;
        margin: 30px 0;
        border-radius: 10px;
        position: relative;
    }

    .highlight-box::before {
        content: '🤝';
        position: absolute;
        top: -10px;
        left: 20px;
        background: white;
        padding: 5px 10px;
        border-radius: 50px;
        font-size: 1.2rem;
    }

    .highlight-box h4 {
        color: #667eea;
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

    .collaboration-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }

    .collab-card {
        background: linear-gradient(45deg, #f8f9fa, #e9ecef);
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .collab-card:hover {
        transform: translateY(-5px);
        border-color: #667eea;
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.2);
    }

    .collab-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 1.5rem;
    }

    .collab-card h4 {
        color: #2c3e50;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .collab-card p {
        color: #7f8c8d;
        line-height: 1.6;
        font-size: 14px;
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
        background: linear-gradient(45deg, #667eea, #764ba2);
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
        background: linear-gradient(45deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8));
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
        color: #667eea;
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
        background: #667eea;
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
        background: linear-gradient(45deg, #667eea, #764ba2);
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

        .collaboration-grid,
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
                    <a href="index.php">Trang chủ</a> / <a href="#">Blog</a> / Hợp tác thương hiệu
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <article class="blog-content">
            <header class="article-header">
                <h1 class="article-title">
                    <i class="fa fa-handshake-o"></i>
                    LuxeAura x Brand: Cú Bắt Tay Đậm Chất Văn Hóa Đường Phố
                </h1>
                <div class="article-meta">
                    <div class="meta-item">
                        <i class="fa fa-calendar"></i>
                        <span>12 Tháng 11, 2024</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-user"></i>
                        <span>LuxeAura Team</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-folder"></i>
                        <span>Hợp Tác</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-clock-o"></i>
                        <span>4 phút đọc</span>
                    </div>
                </div>
            </header>

            <div class="article-intro">
                Sự kết hợp giữa LuxeAura và các thương hiệu đối tác mang đến những bộ sưu tập độc đáo,
                thể hiện tinh thần sáng tạo và văn hóa đường phố hiện đại. Cùng khám phá câu chuyện
                đằng sau những cú bắt tay ấn tượng này!
            </div>

            <div class="image-container">
                <img src="images/Blog/Blog_2/ảnh1.png" alt="Brand Collaboration" class="article-image">
            </div>

            <div class="content-section">
                <p class="content-text">
                    Trong thế giới thời trang ngày nay, việc hợp tác giữa các thương hiệu không chỉ là xu hướng mà còn là
                    chiến lược quan trọng để tạo ra những sản phẩm đột phá. LuxeAura luôn tìm kiếm những đối tác có cùng
                    tầm nhìn và giá trị để mang đến cho khách hàng những trải nghiệm thời trang độc đáo nhất.
                </p>

                <div class="highlight-box">
                    <h4>Triết Lý Hợp Tác</h4>
                    <p>
                        Chúng tôi tin rằng sự kết hợp giữa những tài năng sáng tạo khác nhau sẽ tạo ra những giá trị
                        vượt xa sự mong đợi, mang đến cho khách hàng những sản phẩm không chỉ đẹp mà còn ý nghĩa.
                    </p>
                </div>

                <h2 class="section-heading">Tiêu Chí Lựa Chọn Đối Tác</h2>

                <div class="collaboration-grid">
                    <div class="collab-card">
                        <div class="collab-icon">
                            <i class="fa fa-lightbulb-o"></i>
                        </div>
                        <h4>Tính Sáng Tạo</h4>
                        <p>Đối tác phải có khả năng sáng tạo độc đáo, mang đến những ý tưởng mới mẻ và đột phá trong thiết kế.</p>
                    </div>
                    <div class="collab-card">
                        <div class="collab-icon">
                            <i class="fa fa-gem"></i>
                        </div>
                        <h4>Chất Lượng</h4>
                        <p>Cam kết về chất lượng sản phẩm và dịch vụ phải tương đồng với tiêu chuẩn cao của LuxeAura.</p>
                    </div>
                    <div class="collab-card">
                        <div class="collab-icon">
                            <i class="fa fa-heart"></i>
                        </div>
                        <h4>Giá Trị Cốt Lõi</h4>
                        <p>Chia sẻ cùng triết lý và giá trị về thời trang bền vững, tôn trọng khách hàng và cộng đồng.</p>
                    </div>
                </div>

                <p class="content-text">
                    Mỗi sự hợp tác của LuxeAura đều được lựa chọn kỹ càng, đảm bảo rằng cả hai bên đều có thể phát huy
                    thế mạnh của mình để tạo ra những sản phẩm có giá trị thực sự cho khách hàng.
                </p>

                <div class="image-container">
                    <img src="images/Blog/Blog_2/ảnh2.png" alt="Design Process" class="article-image">
                    <div class="image-caption">Quá trình thiết kế và phát triển sản phẩm hợp tác</div>
                </div>

                <h2 class="section-heading">Những Thành Công Đáng Tự Hào</h2>
                <p class="content-text">
                    Từ những bộ sưu tập streetwear với các nghệ sĩ underground đến các dòng sản phẩm cao cấp cùng
                    những nhà thiết kế nổi tiếng, LuxeAura đã tạo ra nhiều câu chuyện thành công ấn tượng.
                </p>

                <p class="content-text">
                    Những sản phẩm từ các dự án hợp tác không chỉ nhận được sự yêu thích từ khách hàng mà còn được
                    giới chuyên môn đánh giá cao về tính sáng tạo và chất lượng thực thi.
                </p>

                <div class="image-container">
                    <img src="images/Blog/Blog_2/ảnh3.png" alt="Success Stories" class="article-image">
                    <div class="image-caption">Những bộ sưu tập hợp tác được yêu thích nhất</div>
                </div>

                <div class="highlight-box">
                    <h4>Dự Án Sắp Tới</h4>
                    <p>
                        LuxeAura đang chuẩn bị cho những dự án hợp tác mới trong năm 2025, hứa hẹn mang đến
                        những bất ngờ thú vị cho cộng đồng yêu thời trang. Hãy theo dõi để không bỏ lỡ!
                    </p>
                </div>

                <h2 class="section-heading">Tầm Nhìn Tương Lai</h2>
                <p class="content-text">
                    Chúng tôi tin rằng trong tương lai, những sự hợp tác sẽ không chỉ giới hạn trong lĩnh vực thời trang
                    mà còn mở rộng ra các ngành nghề khác như nghệ thuật, công nghệ và giải trí, tạo ra những trải nghiệm
                    đa chiều cho khách hàng.
                </p>

                <div class="image-container">
                    <img src="images/Blog/Blog_2/ảnh4.png" alt="Future Vision" class="article-image">
                    <div class="image-caption">Tầm nhìn phát triển hợp tác đa ngành</div>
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
                        <img src="images/Blog/Blog_1/ảnh1.1.png" alt="Fashion Tips">
                        <div class="related-overlay">
                            <a href="Blog_1.php" class="read-more-btn">
                                <i class="fa fa-arrow-right"></i>
                                Đọc thêm
                            </a>
                        </div>
                    </div>
                    <div class="related-content">
                        <h3 class="related-title">7 Tips Phối Đồ Với Varsity Jacket Thu Hút Mọi Ánh Nhìn</h3>
                        <p class="related-excerpt">
                            Từ một chiếc áo thể thao học đường, Varsity đã trở thành một biểu tượng đương đại
                            của thời trang đường phố với nhiều phong cách phối đồ đa dạng...
                        </p>
                        <div class="related-meta">
                            <span class="tag">Tips Thời Trang</span>
                            <span>3 ngày trước</span>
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