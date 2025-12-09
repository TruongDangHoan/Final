<?php include("Layout/header.php"); ?>

<style>
    /* Modern About Us Styles */
    .about-modern {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        min-height: 100vh;
        padding: 0;
        position: relative;
    }

    .hero-section {
        padding: 120px 0 80px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.3)"/><circle cx="80" cy="40" r="3" fill="rgba(255,255,255,0.2)"/><circle cx="40" cy="80" r="2" fill="rgba(255,255,255,0.4)"/></svg>') repeat;
        pointer-events: none;
    }

    .page-header {
        position: relative;
        z-index: 2;
    }

    .page-header h1 {
        font-size: 4rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }

    .page-header p {
        font-size: 1.25rem;
        color: #5a6c7d;
        margin-bottom: 30px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }

    .breadcrumb {
        color: #7f8c8d;
        font-size: 16px;
    }

    .breadcrumb a {
        color: #3498db;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .content-section {
        background: white;
        position: relative;
        z-index: 1;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Brand Story Section */
    .brand-story {
        padding: 80px 0;
        background: linear-gradient(45deg, #f8f9fa, #e9ecef);
    }

    .story-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }

    .story-text h2 {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 600;
        margin-bottom: 30px;
        position: relative;
    }

    .story-text h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(45deg, #a8edea, #fed6e3);
        border-radius: 2px;
    }

    .story-text p {
        color: #5a6c7d;
        font-size: 18px;
        line-height: 1.8;
        margin-bottom: 25px;
        text-align: justify;
    }

    .highlight {
        background: linear-gradient(45deg, #a8edea, #fed6e3);
        padding: 3px 8px;
        border-radius: 4px;
        font-weight: 600;
        color: #2c3e50;
    }

    .story-gallery {
        position: relative;
        height: 400px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .gallery-slider {
        width: 500%;
        height: 100%;
        display: flex;
        animation: slideShow 20s infinite;
    }

    .gallery-slide {
        width: 20%;
        height: 100%;
        position: relative;
    }

    .gallery-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    @keyframes slideShow {

        0%,
        15% {
            transform: translateX(0%);
        }

        20%,
        35% {
            transform: translateX(-20%);
        }

        40%,
        55% {
            transform: translateX(-40%);
        }

        60%,
        75% {
            transform: translateX(-60%);
        }

        80%,
        95% {
            transform: translateX(-80%);
        }

        100% {
            transform: translateX(0%);
        }
    }

    /* Values Section */
    .values-section {
        padding: 80px 0;
        background: white;
    }

    .section-title {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-title h2 {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .section-title p {
        color: #7f8c8d;
        font-size: 18px;
        max-width: 600px;
        margin: 0 auto;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
    }

    .value-card {
        background: #f8f9fa;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .value-card:hover {
        transform: translateY(-10px);
        background: white;
        border-color: #a8edea;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .value-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(45deg, #a8edea, #fed6e3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 2rem;
        color: #2c3e50;
    }

    .value-card h3 {
        color: #2c3e50;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .value-card p {
        color: #7f8c8d;
        line-height: 1.6;
    }

    /* Statistics Section */
    .stats-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-align: center;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 40px;
        margin-top: 60px;
    }

    .stat-item {
        padding: 30px 20px;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 10px;
        display: block;
    }

    .stat-label {
        font-size: 18px;
        opacity: 0.9;
    }

    /* Team Section */
    .team-section {
        padding: 80px 0;
        background: #f8f9fa;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 40px;
        margin-top: 60px;
    }

    .team-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .team-card:hover {
        transform: translateY(-5px);
    }

    .team-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: 0 auto 20px;
        background: linear-gradient(45deg, #a8edea, #fed6e3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #2c3e50;
    }

    .team-card h4 {
        color: #2c3e50;
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .team-card .role {
        color: #a8edea;
        font-weight: 500;
        margin-bottom: 15px;
    }

    .team-card p {
        color: #7f8c8d;
        font-size: 14px;
        line-height: 1.5;
    }

    /* Contact CTA Section */
    .contact-cta {
        padding: 80px 0;
        background: linear-gradient(45deg, #2c3e50, #34495e);
        color: white;
        text-align: center;
    }

    .cta-content h2 {
        font-size: 2.5rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .cta-content p {
        font-size: 18px;
        margin-bottom: 40px;
        opacity: 0.9;
    }

    .cta-buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .btn {
        padding: 15px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
    }

    .btn-primary {
        background: linear-gradient(45deg, #a8edea, #fed6e3);
        color: #2c3e50;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(168, 237, 234, 0.4);
        color: #2c3e50;
        text-decoration: none;
    }

    .btn-secondary {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .btn-secondary:hover {
        background: white;
        color: #2c3e50;
        text-decoration: none;
    }

    .btn i {
        margin-right: 8px;
    }

    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2.5rem;
        }

        .story-content {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .story-gallery {
            height: 250px;
        }

        .values-grid,
        .team-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
    }
</style>

<div class="about-modern">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="page-header">
                <h1>Về LuxeAura</h1>
                <p>Nơi hội tụ của phong cách thời trang đẳng cấp và sự sáng tạo không giới hạn</p>
                <div class="breadcrumb">
                    <a href="index.php">Trang chủ</a> / Về chúng tôi
                </div>
            </div>
        </div>
    </section>

    <!-- Brand Story Section -->
    <section class="brand-story">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <h2>Câu Chuyện Thương Hiệu</h2>
                    <p>
                        <span class="highlight">LuxeAura</span> được sinh ra từ niềm đam mê với thời trang và khát khao mang đến
                        những trải nghiệm mua sắm đẳng cấp cho khách hàng Việt Nam. Chúng tôi tin rằng thời trang không chỉ là
                        trang phục, mà còn là cách thể hiện cá tính và phong cách sống.
                    </p>
                    <p>
                        Từ năm 2020, chúng tôi đã không ngừng nỗ lực để trở thành điểm đến tin cậy cho những tín đồ thời trang,
                        với cam kết mang đến những sản phẩm <span class="highlight">chất lượng cao</span>,
                        <span class="highlight">thiết kế độc đáo</span> và <span class="highlight">dịch vụ tận tâm</span>.
                    </p>
                    <p>
                        Hành trình của chúng tôi bắt đầu từ một cửa hàng nhỏ và giờ đây đã phát triển thành một hệ thống
                        bán lẻ thời trang hiện đại, phục vụ hàng nghìn khách hàng trên toàn quốc.
                    </p>
                </div>
                <div class="story-gallery">
                    <div class="gallery-slider">
                        <div class="gallery-slide">
                            <img src="images/AboutUs/ảnh1.png" alt="LuxeAura Store">
                        </div>
                        <div class="gallery-slide">
                            <img src="images/AboutUs/ảnh2.png" alt="Fashion Collection">
                        </div>
                        <div class="gallery-slide">
                            <img src="images/AboutUs/ảnh3.png" alt="Design Process">
                        </div>
                        <div class="gallery-slide">
                            <img src="images/AboutUs/ảnh4.png" alt="Customer Experience">
                        </div>
                        <div class="gallery-slide">
                            <img src="images/AboutUs/ảnh5.png" alt="Team Working">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-title">
                <h2>Giá Trị Cốt Lõi</h2>
                <p>Những nguyên tắc định hướng mọi hoạt động của chúng tôi</p>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa fa-gem"></i>
                    </div>
                    <h3>Chất Lượng Đẳng Cấp</h3>
                    <p>Chúng tôi cam kết chỉ cung cấp những sản phẩm chất lượng cao nhất, được tuyển chọn kỹ lưỡng từ các thương hiệu uy tín trên thế giới.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa fa-lightbulb-o"></i>
                    </div>
                    <h3>Sáng Tạo & Đổi Mới</h3>
                    <p>Luôn tiên phong trong việc mang đến những xu hướng thời trang mới nhất và những trải nghiệm mua sắm độc đáo, sáng tạo.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa fa-heart"></i>
                    </div>
                    <h3>Khách Hàng Là Trung Tâm</h3>
                    <p>Mọi quyết định và hoạt động của chúng tôi đều hướng về việc mang lại sự hài lòng và trải nghiệm tuyệt vời nhất cho khách hàng.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fa fa-leaf"></i>
                    </div>
                    <h3>Bền Vững & Trách Nhiệm</h3>
                    <p>Chúng tôi cam kết phát triển bền vững, bảo vệ môi trường và đóng góp tích cực cho cộng đồng xã hội.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="section-title">
                <h2 style="color: white;">Thành Tựu Của Chúng Tôi</h2>
                <p style="color: rgba(255,255,255,0.9);">Những con số ấn tượng khẳng định vị thế của LuxeAura</p>
            </div>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">10,000+</span>
                    <span class="stat-label">Khách hàng hài lòng</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">5,000+</span>
                    <span class="stat-label">Sản phẩm đa dạng</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Thương hiệu đối tác</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">4</span>
                    <span class="stat-label">Năm kinh nghiệm</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="section-title">
                <h2>Đội Ngũ Lãnh Đạo</h2>
                <p>Những con người tài năng và nhiệt huyết đằng sau thành công của LuxeAura</p>
            </div>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="fa fa-user"></i>
                    </div>
                    <h4>Nguyễn Minh Anh</h4>
                    <div class="role">CEO & Founder</div>
                    <p>Với hơn 10 năm kinh nghiệm trong ngành thời trang, chị là người đặt nền móng và định hướng chiến lược phát triển cho LuxeAura.</p>
                </div>
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="fa fa-user"></i>
                    </div>
                    <h4>Trần Văn Hùng</h4>
                    <div class="role">Creative Director</div>
                    <p>Chuyên gia về xu hướng thời trang với khả năng tuyển chọn và phát triển những bộ sưu tập độc đáo, phù hợp với thị trường Việt Nam.</p>
                </div>
                <div class="team-card">
                    <div class="team-avatar">
                        <i class="fa fa-user"></i>
                    </div>
                    <h4>Lê Thị Mai</h4>
                    <div class="role">Customer Experience Manager</div>
                    <p>Đảm bảo mọi khách hàng đều nhận được dịch vụ tuyệt vời nhất từ lúc tìm hiểu sản phẩm đến khi nhận hàng và sau bán hàng.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA Section -->
    <section class="contact-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Hãy Cùng Chúng Tôi Tạo Nên Phong Cách Của Bạn</h2>
                <p>Khám phá thế giới thời trang đẳng cấp và trải nghiệm dịch vụ tuyệt vời tại LuxeAura</p>
                <div class="cta-buttons">
                    <a href="shop.php" class="btn btn-primary">
                        <i class="fa fa-shopping-bag"></i>
                        Khám phá bộ sưu tập
                    </a>
                    <a href="contact_us.php" class="btn btn-secondary">
                        <i class="fa fa-phone"></i>
                        Liên hệ với chúng tôi
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('Layout/footer.php'); ?>