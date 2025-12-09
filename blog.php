<?php
require_once('database/config.php');
require_once('database/dbhelper.php');
include("Layout/header.php");

// Get blog posts from database
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 8;
$offset = ($page - 1) * $limit;

// Get total count for pagination
$total_sql = "SELECT COUNT(*) as total FROM blog WHERE status = 'published'";
$total_result = executeSingleResult($total_sql);
$total_posts = $total_result['total'];
$total_pages = ceil($total_posts / $limit);

// Get blog posts
$blog_sql = "SELECT * FROM blog WHERE status = 'published' ORDER BY published_at DESC LIMIT $limit OFFSET $offset";
$blog_posts = executeResult($blog_sql);

// Get featured posts
$featured_sql = "SELECT * FROM blog WHERE status = 'published' AND is_featured = 1 ORDER BY published_at DESC LIMIT 3";
$featured_posts = executeResult($featured_sql);

// Get recent posts
$recent_sql = "SELECT * FROM blog WHERE status = 'published' ORDER BY published_at DESC LIMIT 5";
$recent_posts = executeResult($recent_sql);
?>

<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 80px 0; margin-bottom: 60px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 style="color: white; font-size: 3.5em; font-weight: bold; margin-bottom: 20px; font-family: 'Poppins', sans-serif;">
                    LuxeAura <span style="color: #d4af37;">Blog</span>
                </h1>
                <p style="color: rgba(255,255,255,0.9); font-size: 1.2em; max-width: 600px; margin: 0 auto; line-height: 1.6;">
                    Khám phá những xu hướng thời trang mới nhất, tips phối đồ và những câu chuyện thú vị về thế giới fashion
                </p>
                <div class="breadcrumb-nav" style="margin-top: 30px;">
                    <a href="index.php" style="color: rgba(255,255,255,0.8); text-decoration: none; margin: 0 10px;">Trang chủ</a>
                    <span style="color: rgba(255,255,255,0.6);">/</span>
                    <span style="color: #d4af37; margin: 0 10px;">Blog</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Posts Section -->
<?php if (!empty($featured_posts)): ?>
    <section class="featured-posts" style="margin-bottom: 80px;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 style="text-align: center; color: #333; font-size: 2.5em; font-weight: bold; margin-bottom: 50px; font-family: 'Poppins', sans-serif;">
                        Bài Viết <span style="color: #d4af37;">Nổi Bật</span>
                    </h2>
                </div>
            </div>

            <div class="row">
                <?php foreach ($featured_posts as $index => $post): ?>
                    <div class="col-lg-<?= $index == 0 ? '6' : '3' ?> col-md-<?= $index == 0 ? '6' : '6' ?> col-sm-12 mb-4">
                        <div class="featured-post-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; height: 100%;">
                            <div class="post-image" style="position: relative; overflow: hidden;">
                                <a href="blog-detail.php?slug=<?= $post['slug'] ?>">
                                    <img src="<?= $post['featured_image'] ?>" alt="<?= htmlspecialchars($post['title']) ?>"
                                        style="width: 100%; height: <?= $index == 0 ? '400px' : '250px' ?>; object-fit: cover; transition: transform 0.3s ease;">
                                </a>
                                <div class="featured-badge" style="position: absolute; top: 15px; left: 15px; background: #d4af37; color: white; padding: 8px 15px; border-radius: 25px; font-size: 12px; font-weight: bold; text-transform: uppercase;">
                                    Nổi bật
                                </div>
                            </div>

                            <div class="post-content" style="padding: 25px;">
                                <div class="post-meta" style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px; font-size: 0.85em; color: #888;">
                                    <span><i class="fa fa-calendar" style="color: #d4af37;"></i> <?= date('d/m/Y', strtotime($post['published_at'])) ?></span>
                                    <span><i class="fa fa-user" style="color: #d4af37;"></i> <?= htmlspecialchars($post['author_name']) ?></span>
                                    <span><i class="fa fa-eye" style="color: #d4af37;"></i> <?= number_format($post['view_count']) ?> lượt xem</span>
                                </div>

                                <h3 class="post-title" style="color: #333; font-size: <?= $index == 0 ? '1.4em' : '1.1em' ?>; font-weight: bold; margin-bottom: 15px; line-height: 1.4; font-family: 'Poppins', sans-serif;">
                                    <a href="blog-detail.php?slug=<?= $post['slug'] ?>" style="color: inherit; text-decoration: none; transition: color 0.3s ease;">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </a>
                                </h3>

                                <p class="post-excerpt" style="color: #666; font-size: 0.9em; line-height: 1.6; margin-bottom: 20px;">
                                    <?= htmlspecialchars(substr($post['excerpt'], 0, 120)) ?>...
                                </p>

                                <a href="blog-detail.php?slug=<?= $post['slug'] ?>" class="read-more"
                                    style="color: #d4af37; text-decoration: none; font-weight: 500; font-size: 0.9em; transition: color 0.3s ease;">
                                    Đọc thêm <i class="fa fa-arrow-right" style="margin-left: 5px;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Main Blog Content -->
<section class="blog-main" style="margin-bottom: 80px;">
    <div class="container">
        <div class="row">
            <!-- Blog Posts Column -->
            <div class="col-lg-8">
                <div class="blog-posts">
                    <?php if (!empty($blog_posts)): ?>
                        <?php foreach ($blog_posts as $post): ?>
                            <article class="blog-post-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 40px; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                <div class="post-image" style="position: relative;">
                                    <a href="blog-detail.php?slug=<?= $post['slug'] ?>">
                                        <img src="<?= $post['featured_image'] ?>" alt="<?= htmlspecialchars($post['title']) ?>"
                                            style="width: 100%; height: 300px; object-fit: cover; transition: transform 0.3s ease;">
                                    </a>
                                    <?php if ($post['is_featured']): ?>
                                        <div class="featured-badge" style="position: absolute; top: 15px; left: 15px; background: #d4af37; color: white; padding: 8px 15px; border-radius: 25px; font-size: 12px; font-weight: bold; text-transform: uppercase;">
                                            Nổi bật
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="post-content" style="padding: 30px;">
                                    <div class="post-meta" style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px; font-size: 0.9em; color: #888;">
                                        <span><i class="fa fa-calendar" style="color: #d4af37;"></i> <?= date('d/m/Y', strtotime($post['published_at'])) ?></span>
                                        <span><i class="fa fa-user" style="color: #d4af37;"></i> <?= htmlspecialchars($post['author_name']) ?></span>
                                        <span><i class="fa fa-eye" style="color: #d4af37;"></i> <?= number_format($post['view_count']) ?> lượt xem</span>
                                    </div>

                                    <h2 class="post-title" style="color: #333; font-size: 1.8em; font-weight: bold; margin-bottom: 20px; line-height: 1.3; font-family: 'Poppins', sans-serif;">
                                        <a href="blog-detail.php?slug=<?= $post['slug'] ?>" style="color: inherit; text-decoration: none; transition: color 0.3s ease;">
                                            <?= htmlspecialchars($post['title']) ?>
                                        </a>
                                    </h2>

                                    <p class="post-excerpt" style="color: #666; font-size: 1em; line-height: 1.7; margin-bottom: 25px;">
                                        <?= htmlspecialchars($post['excerpt']) ?>
                                    </p>

                                    <div class="post-footer" style="display: flex; justify-content: space-between; align-items: center;">
                                        <a href="blog-detail.php?slug=<?= $post['slug'] ?>" class="read-more-btn"
                                            style="background: #d4af37; color: white; padding: 12px 25px; border-radius: 25px; text-decoration: none; font-weight: 500; transition: all 0.3s ease;">
                                            Đọc thêm <i class="fa fa-arrow-right" style="margin-left: 8px;"></i>
                                        </a>

                                        <div class="post-tags" style="display: flex; gap: 10px;">
                                            <?php if ($post['meta_keywords']): ?>
                                                <?php
                                                $keywords = explode(',', $post['meta_keywords']);
                                                foreach (array_slice($keywords, 0, 3) as $keyword):
                                                ?>
                                                    <span class="tag" style="background: #f8f9fa; color: #666; padding: 5px 12px; border-radius: 15px; font-size: 0.8em;">
                                                        <?= trim($keyword) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>

                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <div class="pagination-wrapper" style="text-align: center; margin-top: 50px;">
                                <nav aria-label="Blog pagination">
                                    <ul class="pagination justify-content-center" style="gap: 10px;">
                                        <?php if ($page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $page - 1 ?>" style="border-radius: 25px; border: 2px solid #d4af37; color: #d4af37; padding: 10px 20px; transition: all 0.3s ease;">
                                                    <i class="fa fa-chevron-left"></i> Trước
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <?php if ($i == $page): ?>
                                                <li class="page-item active">
                                                    <span class="page-link" style="background: #d4af37; border-color: #d4af37; border-radius: 25px; padding: 10px 20px;">
                                                        <?= $i ?>
                                                    </span>
                                                </li>
                                            <?php else: ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?= $i ?>" style="border-radius: 25px; border: 2px solid #d4af37; color: #d4af37; padding: 10px 20px; transition: all 0.3s ease;">
                                                        <?= $i ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        <?php endfor; ?>

                                        <?php if ($page < $total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $page + 1 ?>" style="border-radius: 25px; border: 2px solid #d4af37; color: #d4af37; padding: 10px 20px; transition: all 0.3s ease;">
                                                    Sau <i class="fa fa-chevron-right"></i>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="no-posts" style="text-align: center; padding: 80px 20px;">
                            <i class="fa fa-newspaper-o" style="font-size: 4em; color: #ddd; margin-bottom: 20px;"></i>
                            <h3 style="color: #666; margin-bottom: 15px;">Chưa có bài viết nào</h3>
                            <p style="color: #999;">Hãy quay lại sau để xem những bài viết mới nhất!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="blog-sidebar">
                    <!-- Search Widget -->
                    <div class="sidebar-widget" style="background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                        <h4 style="color: #333; font-size: 1.3em; font-weight: bold; margin-bottom: 20px; font-family: 'Poppins', sans-serif;">
                            <i class="fa fa-search" style="color: #d4af37; margin-right: 10px;"></i>
                            Tìm kiếm
                        </h4>
                        <form action="blog.php" method="GET" class="search-form">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm bài viết..."
                                    style="border-radius: 25px 0 0 25px; border: 2px solid #eee; padding: 12px 20px;">
                                <button type="submit" class="btn" style="background: #d4af37; color: white; border-radius: 0 25px 25px 0; border: 2px solid #d4af37; padding: 12px 20px;">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Recent Posts Widget -->
                    <?php if (!empty($recent_posts)): ?>
                        <div class="sidebar-widget" style="background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                            <h4 style="color: #333; font-size: 1.3em; font-weight: bold; margin-bottom: 20px; font-family: 'Poppins', sans-serif;">
                                <i class="fa fa-clock-o" style="color: #d4af37; margin-right: 10px;"></i>
                                Bài viết gần đây
                            </h4>
                            <div class="recent-posts">
                                <?php foreach ($recent_posts as $recent_post): ?>
                                    <div class="recent-post-item" style="display: flex; align-items: center; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
                                        <div class="post-thumb" style="width: 60px; height: 60px; border-radius: 10px; overflow: hidden; margin-right: 15px; flex-shrink: 0;">
                                            <a href="blog-detail.php?slug=<?= $recent_post['slug'] ?>">
                                                <img src="<?= $recent_post['featured_image'] ?>" alt="<?= htmlspecialchars($recent_post['title']) ?>"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="post-info">
                                            <h6 style="margin: 0 0 5px 0; font-size: 0.9em; line-height: 1.3;">
                                                <a href="blog-detail.php?slug=<?= $recent_post['slug'] ?>" style="color: #333; text-decoration: none; transition: color 0.3s ease;">
                                                    <?= htmlspecialchars(substr($recent_post['title'], 0, 50)) ?>...
                                                </a>
                                            </h6>
                                            <small style="color: #888; font-size: 0.8em;">
                                                <i class="fa fa-calendar" style="color: #d4af37;"></i>
                                                <?= date('d/m/Y', strtotime($recent_post['published_at'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Categories Widget -->
                    <div class="sidebar-widget" style="background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                        <h4 style="color: #333; font-size: 1.3em; font-weight: bold; margin-bottom: 20px; font-family: 'Poppins', sans-serif;">
                            <i class="fa fa-tags" style="color: #d4af37; margin-right: 10px;"></i>
                            Danh mục
                        </h4>
                        <ul class="category-list" style="list-style: none; padding: 0; margin: 0;">
                            <li style="margin-bottom: 10px;">
                                <a href="blog.php?category=fashion" style="color: #666; text-decoration: none; transition: color 0.3s ease; display: flex; justify-content: space-between; align-items: center; padding: 8px 0;">
                                    <span>Thời trang</span>
                                    <span style="background: #d4af37; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.8em;">5</span>
                                </a>
                            </li>
                            <li style="margin-bottom: 10px;">
                                <a href="blog.php?category=style" style="color: #666; text-decoration: none; transition: color 0.3s ease; display: flex; justify-content: space-between; align-items: center; padding: 8px 0;">
                                    <span>Phong cách</span>
                                    <span style="background: #d4af37; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.8em;">3</span>
                                </a>
                            </li>
                            <li style="margin-bottom: 10px;">
                                <a href="blog.php?category=care" style="color: #666; text-decoration: none; transition: color 0.3s ease; display: flex; justify-content: space-between; align-items: center; padding: 8px 0;">
                                    <span>Chăm sóc</span>
                                    <span style="background: #d4af37; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.8em;">2</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Newsletter Widget -->
                    <div class="sidebar-widget" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                        <h4 style="color: white; font-size: 1.3em; font-weight: bold; margin-bottom: 15px; font-family: 'Poppins', sans-serif;">
                            <i class="fa fa-envelope" style="margin-right: 10px;"></i>
                            Đăng ký nhận tin
                        </h4>
                        <p style="color: rgba(255,255,255,0.9); margin-bottom: 20px; font-size: 0.9em;">
                            Nhận những bài viết mới nhất về thời trang và phong cách sống
                        </p>
                        <form class="newsletter-form">
                            <div class="input-group">
                                <input type="email" class="form-control" placeholder="Email của bạn"
                                    style="border-radius: 25px 0 0 25px; border: none; padding: 12px 20px;">
                                <button type="submit" class="btn" style="background: #d4af37; color: white; border-radius: 0 25px 25px 0; border: none; padding: 12px 20px;">
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Hover effects */
    .blog-post-card:hover,
    .featured-post-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .blog-post-card:hover .post-image img,
    .featured-post-card:hover .post-image img {
        transform: scale(1.05);
    }

    .blog-post-card:hover .post-title a,
    .featured-post-card:hover .post-title a {
        color: #d4af37 !important;
    }

    .read-more-btn:hover {
        background: #333 !important;
        transform: translateY(-2px);
    }

    .page-link:hover {
        background: #d4af37 !important;
        color: white !important;
        transform: translateY(-2px);
    }

    .recent-post-item:hover .post-info h6 a {
        color: #d4af37 !important;
    }

    .category-list li a:hover {
        color: #d4af37 !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .featured-post-card {
            margin-bottom: 30px;
        }

        .blog-post-card {
            margin-bottom: 30px;
        }

        .sidebar-widget {
            margin-bottom: 20px;
        }
    }
</style>

<?php include 'Layout/footer.php'; ?>