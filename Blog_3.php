<?php include("Layout/header.php"); ?>

<style>
    /* Modern Blog Styles - Membership Theme */
    .blog-modern {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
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
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="25" cy="25" r="15" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="2"/><circle cx="75" cy="75" r="10" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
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
        color: #3498db;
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
        border-bottom: 3px solid #e74c3c;
    }

    .article-title {
        color: #2c3e50;
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .article-title i {
        color: #e74c3c;
        font-size: 1.8rem;
    }

    .article-meta {
        display: flex;
        justify-content: center;
        gap: 30px;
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
    }

    .meta-item i {
        color: #e74c3c;
    }

    .article-intro {
        font-size: 1.2rem;
        color: #5a6c7d;
        line-height: 1.8;
        text-align: center;
        margin: 40px 0;
        padding: 30px;
        background: linear-gradient(45deg, #fff5f5, #ffebee);
        border-radius: 15px;
        border-left: 5px solid #e74c3c;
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
        border-bottom: 2px solid #e74c3c;
        position: relative;
    }

    .section-heading::before {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: #c0392b;
    }

    .content-text {
        color: #34495e;
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 25px;
        text-align: justify;
    }

    .membership-tiers {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }

    .tier-card {
        background: white;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .tier-card.premium {
        background: linear-gradient(45deg, #e74c3c, #c0392b);
        color: white;
        transform: scale(1.05);
    }

    .tier-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    .tier-card.premium:hover {
        transform: translateY(-10px) scale(1.05);
    }

    .tier-badge {
        position: absolute;
        top: -10px;
        right: 20px;
        background: #e74c3c;
        color: white;
        padding: 5px 15px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
    }

    .tier-card.premium .tier-badge {
        background: rgba(255, 255, 255, 0.2);
    }

    .tier-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(45deg, #e74c3c, #c0392b);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 2rem;
        color: white;
    }

    .tier-card.premium .tier-icon {
        background: rgba(255, 255, 255, 0.2);
    }

    .tier-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #2c3e50;
    }

    .tier-card.premium .tier-title {
        color: white;
    }

    .tier-price {
        font-size: 2rem;
        font-weight: 700;
        color: #e74c3c;
        margin-bottom: 20px;
    }

    .tier-card.premium .tier-price {
        color: white;
    }

    .tier-features {
        list-style: none;
        padding: 0;
        margin: 25px 0;
    }

    .tier-features li {
        padding: 8px 0;
        color: #7f8c8d;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .tier-card.premium .tier-features li {
        color: rgba(255, 255, 255, 0.9);
    }

    .tier-features i {
        color: #27ae60;
        font-size: 12px;
    }

    .tier-card.premium .tier-features i {
        color: rgba(255, 255, 255, 0.8);
    }

    .tier-btn {
        background: #e74c3c;
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
        margin-top: 20px;
    }

    .tier-btn:hover {
        background: #c0392b;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(231, 76, 60, 0.3);
        color: white;
        text-decoration: none;
    }

    .tier-card.premium .tier-btn {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .tier-card.premium .tier-btn:hover {
        background: white;
        color: #e74c3c;
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }

    .benefit-card {
        background: linear-gradient(45deg, #f8f9fa, #e9ecef);
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .benefit-card:hover {
        transform: translateY(-5px);
        border-color: #e74c3c;
        box-shadow: 0 15px 35px rgba(231, 76, 60, 0.1);
    }

    .benefit-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(45deg, #e74c3c, #c0392b);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 1.5rem;
    }

    .benefit-card h4 {
        color: #2c3e50;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .benefit-card p {
        color: #7f8c8d;
        line-height: 1.6;
        font-size: 14px;
    }

    .highlight-box {
        background: linear-gradient(45deg, #fff5f5, #ffebee);
        border-left: 5px solid #e74c3c;
        padding: 25px;
        margin: 30px 0;
        border-radius: 10px;
        position: relative;
    }

    .highlight-box::before {
        content: '🎯';
        position: absolute;
        top: -10px;
        left: 20px;
        background: white;
        padding: 5px 10px;
        border-radius: 50px;
        font-size: 1.2rem;
    }

    .highlight-box h4 {
        color: #e74c3c;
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
        background: linear-gradient(45deg, #e74c3c, #c0392b);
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
        background: linear-gradient(45deg, rgba(231, 76, 60, 0.8), rgba(192, 57, 43, 0.8));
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
        color: #e74c3c;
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
        background: #e74c3c;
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
        background: linear-gradient(45deg, #e74c3c, #c0392b);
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
            gap: 15px;
        }

        .membership-tiers,
        .benefits-grid,
        .related-grid {
            grid-template-columns: 1fr;
        }

        .page-header h1 {
            font-size: 2.5rem;
        }

        .tier-card.premium {
            transform: none;
        }

        .tier-card.premium:hover {
            transform: translateY(-10px);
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
                    <a href="index.php">Trang chủ</a> / <a href="#">Blog</a> / Chương trình thành viên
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
                    Thông Tin Chương Trình Thẻ Thành Viên LuxeAura
                </h1>
                <div class="article-meta">
                    <div class="meta-item">
                        <i class="fa fa-calendar"></i>
                        <span>10 Tháng 11, 2024</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-user"></i>
                        <span>LuxeAura Team</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-folder"></i>
                        <span>Membership</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-clock-o"></i>
                        <span>6 phút đọc</span>
                    </div>
                </div>
            </header>

            <div class="article-intro">
                Trở thành thành viên VIP của LuxeAura để tận hưởng những đặc quyền độc quyền, ưu đãi hấp dẫn
                và trải nghiệm mua sắm đẳng cấp. Khám phá ngay các gói thành viên phù hợp với phong cách của bạn!
            </div>

            <div class="content-section">
                <p class="content-text">
                    Chương trình thành viên LuxeAura được thiết kế đặc biệt để tri ân những khách hàng trung thành
                    và mang đến những giá trị gia tăng thực sự. Với 3 cấp độ thành viên khác nhau, bạn sẽ được
                    tận hưởng những đặc quyền tương ứng với mức độ tương tác và mua sắm của mình.
                </p>

                <div class="highlight-box">
                    <h4>Tại Sao Nên Trở Thành Thành Viên?</h4>
                    <p>
                        Thành viên LuxeAura không chỉ được hưởng ưu đãi về giá cả mà còn được trải nghiệm
                        dịch vụ cá nhân hóa, ưu tiên trong các sự kiện đặc biệt và nhận được những sản phẩm
                        limited edition trước khi ra mắt công chúng.
                    </p>
                </div>

                <h2 class="section-heading">Các Cấp Độ Thành Viên</h2>

                <div class="membership-tiers">
                    <div class="tier-card">
                        <div class="tier-badge">Phổ Biến</div>
                        <div class="tier-icon">
                            <i class="fa fa-user"></i>
                        </div>
                        <h3 class="tier-title">Silver Member</h3>
                        <div class="tier-price">Miễn Phí</div>
                        <ul class="tier-features">
                            <li><i class="fa fa-check"></i> Giảm giá 5% cho tất cả sản phẩm</li>
                            <li><i class="fa fa-check"></i> Miễn phí vận chuyển đơn từ 500k</li>
                            <li><i class="fa fa-check"></i> Ưu tiên hỗ trợ khách hàng</li>
                            <li><i class="fa fa-check"></i> Newsletter độc quyền</li>
                            <li><i class="fa fa-check"></i> Điểm tích lũy cho mỗi đơn hàng</li>
                        </ul>
                        <a href="#" class="tier-btn">Đăng Ký Ngay</a>
                    </div>

                    <div class="tier-card premium">
                        <div class="tier-badge">Tốt Nhất</div>
                        <div class="tier-icon">
                            <i class="fa fa-gem"></i>
                        </div>
                        <h3 class="tier-title">Gold Member</h3>
                        <div class="tier-price">299k/năm</div>
                        <ul class="tier-features">
                            <li><i class="fa fa-check"></i> Giảm giá 15% cho tất cả sản phẩm</li>
                            <li><i class="fa fa-check"></i> Miễn phí vận chuyển không điều kiện</li>
                            <li><i class="fa fa-check"></i> Hỗ trợ 24/7 qua hotline riêng</li>
                            <li><i class="fa fa-check"></i> Early access sản phẩm mới</li>
                            <li><i class="fa fa-check"></i> Tư vấn phong cách cá nhân</li>
                            <li><i class="fa fa-check"></i> Quà tặng sinh nhật đặc biệt</li>
                        </ul>
                        <a href="#" class="tier-btn">Nâng Cấp Ngay</a>
                    </div>

                    <div class="tier-card">
                        <div class="tier-badge">Đặc Biệt</div>
                        <div class="tier-icon">
                            <i class="fa fa-crown"></i>
                        </div>
                        <h3 class="tier-title">Platinum Member</h3>
                        <div class="tier-price">599k/năm</div>
                        <ul class="tier-features">
                            <li><i class="fa fa-check"></i> Giảm giá 25% cho tất cả sản phẩm</li>
                            <li><i class="fa fa-check"></i> Vận chuyển express miễn phí</li>
                            <li><i class="fa fa-check"></i> Dedicated Account Manager</li>
                            <li><i class="fa fa-check"></i> VIP access sự kiện độc quyền</li>
                            <li><i class="fa fa-check"></i> Custom styling service</li>
                            <li><i class="fa fa-check"></i> Limited edition exclusives</li>
                            <li><i class="fa fa-check"></i> Personal shopping assistant</li>
                        </ul>
                        <a href="#" class="tier-btn">Liên Hệ Ngay</a>
                    </div>
                </div>

                <h2 class="section-heading">Lợi Ích Đặc Biệt</h2>

                <div class="benefits-grid">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-percent"></i>
                        </div>
                        <h4>Ưu Đãi Độc Quyền</h4>
                        <p>Thành viên được hưởng mức giảm giá đặc biệt và các chương trình khuyến mãi riêng biệt không áp dụng cho khách hàng thường.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-truck"></i>
                        </div>
                        <h4>Vận Chuyển Ưu Tiên</h4>
                        <p>Đơn hàng của thành viên được ưu tiên xử lý và giao hàng, đảm bảo nhận sản phẩm trong thời gian nhanh nhất.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-calendar-check-o"></i>
                        </div>
                        <h4>Sự Kiện VIP</h4>
                        <p>Được mời tham gia các sự kiện thời trang, workshop và show diễn độc quyền dành riêng cho thành viên.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fa fa-user-circle-o"></i>
                        </div>
                        <h4>Tư Vấn Cá Nhân</h4>
                        <p>Đội ngũ stylist chuyên nghiệp sẽ tư vấn phong cách phù hợp với từng cá nhân dựa trên sở thích và lifestyle.</p>
                    </div>
                </div>

                <p class="content-text">
                    Hệ thống điểm tích lũy của LuxeAura hoạt động rất đơn giản: với mỗi 1000 VNĐ chi tiêu,
                    bạn sẽ nhận được 1 điểm. Những điểm này có thể được sử dụng để đổi lấy voucher giảm giá,
                    sản phẩm miễn phí hoặc nâng cấp cấp độ thành viên.
                </p>

                <div class="highlight-box">
                    <h4>Cách Đăng Ký</h4>
                    <p>
                        Việc đăng ký trở thành thành viên LuxeAura vô cùng đơn giản. Bạn chỉ cần tạo tài khoản
                        trên website, xác thực email và bắt đầu mua sắm. Sau đơn hàng đầu tiên, bạn sẽ tự động
                        trở thành Silver Member và có thể nâng cấp lên các cấp độ cao hơn.
                    </p>
                </div>

                <h2 class="section-heading">Điều Khoản & Ưu Đãi Hiện Tại</h2>
                <p class="content-text">
                    Trong tháng 11 này, LuxeAura đang có chương trình ưu đãi đặc biệt cho những khách hàng
                    đăng ký thành viên mới. Cụ thể, bạn sẽ nhận được voucher 100k cho đơn hàng đầu tiên
                    và tặng kèm 1 món phụ kiện thời trang xinh xắn.
                </p>

                <p class="content-text">
                    Tất cả các quyền lợi thành viên có hiệu lực trong vòng 12 tháng kể từ ngày đăng ký.
                    Sau thời gian này, bạn có thể gia hạn để tiếp tục tận hưởng những đặc quyền tuyệt vời
                    mà chương trình mang lại.
                </p>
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
                            <span>5 ngày trước</span>
                        </div>
                    </div>
                </div>

                <div class="related-card">
                    <div class="related-image">
                        <img src="images/Blog/Blog_2/ảnh1.png" alt="Brand Collaboration">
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
                            Sự kết hợp giữa LuxeAura và các thương hiệu đối tác mang đến những bộ sưu tập độc đáo,
                            thể hiện tinh thần sáng tạo và văn hóa đường phố hiện đại...
                        </p>
                        <div class="related-meta">
                            <span class="tag">Hợp Tác</span>
                            <span>2 ngày trước</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include("Layout/footer.php"); ?>