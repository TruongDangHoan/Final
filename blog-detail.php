<?php
require_once('database/config.php');
require_once('database/dbhelper.php');
include("Layout/header.php");

$slug = $_GET['slug'] ?? '';

if (!$slug) {
    header('Location: blog.php');
    exit();
}

// Get blog post by slug
$blog_sql = "SELECT * FROM blog WHERE slug = ? AND status = 'published'";
$blog_post = executeSingleResult($blog_sql, [$slug]);

if (!$blog_post) {
    header('Location: blog.php');
    exit();
}

// Update view count
$update_sql = "UPDATE blog SET view_count = view_count + 1 WHERE id = ?";
execute($update_sql, [$blog_post['id']]);

// Get related posts
$related_sql = "SELECT * FROM blog WHERE status = 'published' AND id != ? ORDER BY published_at DESC LIMIT 3";
$related_posts = executeResult($related_sql, [$blog_post['id']]);

// Get recent posts
$recent_sql = "SELECT * FROM blog WHERE status = 'published' AND id != ? ORDER BY published_at DESC LIMIT 5";
$recent_posts = executeResult($recent_sql, [$blog_post['id']]);

// Parse gallery images
$gallery_images = [];
if ($blog_post['gallery_images']) {
    $gallery_images = explode(',', $blog_post['gallery_images']);
    $gallery_images = array_map('trim', $gallery_images);
}
?>

<!-- Page Header -->
<section class="page-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 60px 0; margin-bottom: 50px;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="breadcrumb-nav" style="margin-bottom: 20px;">
                    <a href="index.php" style="color: rgba(255,255,255,0.8); text-decoration: none; margin: 0 10px;">Trang chủ</a>
                    <span style="color: rgba(255,255,255,0.6);">/</span>
                    <a href="blog.php" style="color: rgba(255,255,255,0.8); text-decoration: none; margin: 0 10px;">Blog</a>
                    <span style="color: rgba(255,255,255,0.6);">/</span>
                    <span style="color: #d4af37; margin: 0 10px;"><?= htmlspecialchars($blog_post['title']) ?></span>
                </div>
                <h1 style="color: white; font-size: 2.5em; font-weight: bold; margin-bottom: 15px; font-family: 'Poppins', sans-serif; line-height: 1.3;">
                    <?= htmlspecialchars($blog_post['title']) ?>
                </h1>
                <div class="post-meta" style="display: flex; justify-content: center; align-items: center; gap: 20px; color: rgba(255,255,255,0.9); font-size: 0.9em;">
                    <span><i class="fa fa-calendar" style="color: #d4af37;"></i> <?= date('d/m/Y', strtotime($blog_post['published_at'])) ?></span>
                    <span><i class="fa fa-user" style="color: #d4af37;"></i> <?= htmlspecialchars($blog_post['author_name']) ?></span>
                    <span><i class="fa fa-eye" style="color: #d4af37;"></i> <?= number_format($blog_post['view_count']) ?> lượt xem</span>
                    <?php if ($blog_post['is_featured']): ?>
                        <span style="background: #d4af37; color: white; padding: 5px 12px; border-radius: 15px; font-size: 0.8em; font-weight: bold;">
                            <i class="fa fa-star"></i> Nổi bật
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Blog Content -->
<section class="blog-detail" style="margin-bottom: 80px;">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article class="blog-post" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                    <!-- Featured Image -->
                    <div class="post-image" style="position: relative;">
                        <img src="<?= $blog_post['featured_image'] ?>" alt="<?= htmlspecialchars($blog_post['title']) ?>"
                            style="width: 100%; height: 400px; object-fit: cover;">
                    </div>

                    <!-- Post Content -->
                    <div class="post-content" style="padding: 40px;">
                        <!-- Excerpt -->
                        <?php if ($blog_post['excerpt']): ?>
                            <div class="post-excerpt" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 30px; border-left: 4px solid #d4af37;">
                                <p style="color: #666; font-size: 1.1em; line-height: 1.6; margin: 0; font-style: italic;">
                                    "<?= htmlspecialchars($blog_post['excerpt']) ?>"
                                </p>
                            </div>
                        <?php endif; ?>

                        <!-- Main Content -->
                        <div class="post-body" style="color: #333; font-size: 1.1em; line-height: 1.8; margin-bottom: 30px;">
                            <?= $blog_post['content'] ?>
                        </div>

                        <!-- Gallery Images -->
                        <?php if (!empty($gallery_images)): ?>
                            <div class="post-gallery" style="margin: 40px 0;">
                                <h4 style="color: #333; font-size: 1.3em; font-weight: bold; margin-bottom: 20px; font-family: 'Poppins', sans-serif;">
                                    <i class="fa fa-images" style="color: #d4af37; margin-right: 10px;"></i>
                                    Hình ảnh gallery
                                </h4>
                                <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                                    <?php foreach ($gallery_images as $image): ?>
                                        <div class="gallery-item" style="border-radius: 10px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                                            <img src="<?= $image ?>" alt="Gallery image"
                                                style="width: 100%; height: 200px; object-fit: cover; transition: transform 0.3s ease; cursor: pointer;"
                                                onclick="openImageModal('<?= $image ?>')">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Tags -->
                        <?php if ($blog_post['meta_keywords']): ?>
                            <div class="post-tags" style="margin: 30px 0; padding-top: 30px; border-top: 1px solid #eee;">
                                <h5 style="color: #333; font-size: 1.1em; font-weight: bold; margin-bottom: 15px; font-family: 'Poppins', sans-serif;">
                                    <i class="fa fa-tags" style="color: #d4af37; margin-right: 8px;"></i>
                                    Tags:
                                </h5>
                                <div class="tags-list" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                    <?php
                                    $keywords = explode(',', $blog_post['meta_keywords']);
                                    foreach ($keywords as $keyword):
                                    ?>
                                        <span class="tag" style="background: #f8f9fa; color: #666; padding: 8px 15px; border-radius: 20px; font-size: 0.9em; border: 1px solid #eee;">
                                            <?= trim($keyword) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Share Buttons -->
                        <div class="post-share" style="margin: 30px 0; padding-top: 30px; border-top: 1px solid #eee;">
                            <h5 style="color: #333; font-size: 1.1em; font-weight: bold; margin-bottom: 15px; font-family: 'Poppins', sans-serif;">
                                <i class="fa fa-share" style="color: #d4af37; margin-right: 8px;"></i>
                                Chia sẻ bài viết:
                            </h5>
                            <div class="share-buttons" style="display: flex; gap: 10px;">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($_SERVER['REQUEST_URI']) ?>"
                                    target="_blank" class="share-btn"
                                    style="background: #1877f2; color: white; padding: 10px 15px; border-radius: 25px; text-decoration: none; font-size: 0.9em; transition: all 0.3s ease;">
                                    <i class="fa fa-facebook"></i> Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?= urlencode($_SERVER['REQUEST_URI']) ?>&text=<?= urlencode($blog_post['title']) ?>"
                                    target="_blank" class="share-btn"
                                    style="background: #1da1f2; color: white; padding: 10px 15px; border-radius: 25px; text-decoration: none; font-size: 0.9em; transition: all 0.3s ease;">
                                    <i class="fa fa-twitter"></i> Twitter
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($_SERVER['REQUEST_URI']) ?>"
                                    target="_blank" class="share-btn"
                                    style="background: #0077b5; color: white; padding: 10px 15px; border-radius: 25px; text-decoration: none; font-size: 0.9em; transition: all 0.3s ease;">
                                    <i class="fa fa-linkedin"></i> LinkedIn
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Related Posts -->
                <?php if (!empty($related_posts)): ?>
                    <section class="related-posts" style="margin-top: 60px;">
                        <h3 style="color: #333; font-size: 2em; font-weight: bold; margin-bottom: 30px; font-family: 'Poppins', sans-serif; text-align: center;">
                            Bài Viết <span style="color: #d4af37;">Liên Quan</span>
                        </h3>
                        <div class="row">
                            <?php foreach ($related_posts as $related_post): ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="related-post-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; height: 100%;">
                                        <div class="post-image" style="position: relative; overflow: hidden;">
                                            <a href="blog-detail.php?slug=<?= $related_post['slug'] ?>">
                                                <img src="<?= $related_post['featured_image'] ?>" alt="<?= htmlspecialchars($related_post['title']) ?>"
                                                    style="width: 100%; height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                                            </a>
                                        </div>

                                        <div class="post-content" style="padding: 20px;">
                                            <div class="post-meta" style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; font-size: 0.8em; color: #888;">
                                                <span><i class="fa fa-calendar" style="color: #d4af37;"></i> <?= date('d/m/Y', strtotime($related_post['published_at'])) ?></span>
                                                <span><i class="fa fa-eye" style="color: #d4af37;"></i> <?= number_format($related_post['view_count']) ?></span>
                                            </div>

                                            <h4 class="post-title" style="color: #333; font-size: 1.1em; font-weight: bold; margin-bottom: 10px; line-height: 1.3; font-family: 'Poppins', sans-serif;">
                                                <a href="blog-detail.php?slug=<?= $related_post['slug'] ?>" style="color: inherit; text-decoration: none; transition: color 0.3s ease;">
                                                    <?= htmlspecialchars($related_post['title']) ?>
                                                </a>
                                            </h4>

                                            <p class="post-excerpt" style="color: #666; font-size: 0.9em; line-height: 1.5; margin-bottom: 15px;">
                                                <?= htmlspecialchars(substr($related_post['excerpt'], 0, 80)) ?>...
                                            </p>

                                            <a href="blog-detail.php?slug=<?= $related_post['slug'] ?>" class="read-more"
                                                style="color: #d4af37; text-decoration: none; font-weight: 500; font-size: 0.9em; transition: color 0.3s ease;">
                                                Đọc thêm <i class="fa fa-arrow-right" style="margin-left: 5px;"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="blog-sidebar">
                    <!-- Author Info -->
                    <div class="sidebar-widget" style="background: white; border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); text-align: center;">
                        <div class="author-avatar" style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; margin: 0 auto 15px; border: 3px solid #d4af37;">
                            <img src="images/avt.png" alt="Author" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <h4 style="color: #333; font-size: 1.2em; font-weight: bold; margin-bottom: 5px; font-family: 'Poppins', sans-serif;">
                            <?= htmlspecialchars($blog_post['author_name']) ?>
                        </h4>
                        <p style="color: #666; font-size: 0.9em; margin-bottom: 15px;">Tác giả chuyên môn</p>
                        <div class="author-social" style="display: flex; justify-content: center; gap: 10px;">
                            <a href="#" style="color: #d4af37; font-size: 1.2em; transition: color 0.3s ease;"><i class="fa fa-facebook"></i></a>
                            <a href="#" style="color: #d4af37; font-size: 1.2em; transition: color 0.3s ease;"><i class="fa fa-twitter"></i></a>
                            <a href="#" style="color: #d4af37; font-size: 1.2em; transition: color 0.3s ease;"><i class="fa fa-instagram"></i></a>
                        </div>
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

                    <!-- Newsletter Widget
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
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Xem hình ảnh</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Gallery image" style="max-width: 100%; height: auto;">
            </div>
        </div>
    </div>
</div>

<style>
    /* Hover effects */
    .blog-post:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .related-post-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .related-post-card:hover .post-image img {
        transform: scale(1.05);
    }

    .related-post-card:hover .post-title a {
        color: #d4af37 !important;
    }

    .gallery-item:hover img {
        transform: scale(1.05);
    }

    .share-btn:hover {
        transform: translateY(-2px);
        opacity: 0.9;
    }

    .recent-post-item:hover .post-info h6 a {
        color: #d4af37 !important;
    }

    .author-social a:hover {
        color: #333 !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .post-content {
            padding: 20px !important;
        }

        .gallery-grid {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)) !important;
        }

        .share-buttons {
            flex-direction: column;
        }

        .share-btn {
            text-align: center;
        }
    }
</style>

<script>
    function openImageModal(imageSrc) {
        document.getElementById('modalImage').src = imageSrc;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }

    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>

<?php include 'Layout/footer.php'; ?>