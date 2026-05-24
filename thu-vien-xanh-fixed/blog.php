<?php
/**
 * Template Name: Blog
 * Description: Hien thi danh sach bai viet WordPress.
 */

defined('ABSPATH') || exit;

get_header();

$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
$blog_query = new WP_Query([
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 9,
    'paged'               => $paged,
    'ignore_sticky_posts' => false,
]);
?>

<main class="tvx-blog-wrap">
    <section class="tvx-blog-hero">
        <div>
            <p class="tvx-blog-kicker">Tin tức và bài viết</p>
            <h1>Blog Thư Viện Xanh</h1>
            <p>Cập nhật tin tức, hướng dẫn sử dụng thư viện, giới thiệu sách và các hoạt động mới.</p>
        </div>
    </section>

    <?php if ($blog_query->have_posts()): ?>
        <div class="tvx-blog-grid">
            <?php while ($blog_query->have_posts()): $blog_query->the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('tvx-post-card'); ?>>
                    <a class="tvx-post-thumb" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                        <?php if (has_post_thumbnail()): ?>
                            <?php the_post_thumbnail('medium_large'); ?>
                        <?php else: ?>
                            <div class="tvx-post-thumb-fallback">
                                <span>Blog</span>
                            </div>
                        <?php endif; ?>
                    </a>

                    <div class="tvx-post-body">
                        <div class="tvx-post-meta">
                            <span><?php echo esc_html(get_the_date('d/m/Y')); ?></span>
                            <?php
                            $category = get_the_category();
                            if (!empty($category)): ?>
                                <span><?php echo esc_html($category[0]->name); ?></span>
                            <?php endif; ?>
                        </div>

                        <h2 class="tvx-post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>

                        <p class="tvx-post-excerpt">
                            <?php echo esc_html(wp_trim_words(get_the_excerpt(), 24, '...')); ?>
                        </p>

                        <a class="tvx-post-link" href="<?php the_permalink(); ?>">Đọc bài viết</a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <?php if ($blog_query->max_num_pages > 1): ?>
            <nav class="tvx-blog-pagination" aria-label="Phân trang blog">
                <?php
                echo paginate_links([
                    'total'     => $blog_query->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => 'Trước',
                    'next_text' => 'Sau',
                ]);
                ?>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <div class="tvx-blog-empty">
            <h2>Chưa có bài viết</h2>
            <p>Khi bạn tạo bài viết trong WordPress, bài viết sẽ tự xuất hiện tại đây.</p>
        </div>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</main>

<style>
.tvx-blog-wrap{max-width:1200px;margin:0 auto;padding:32px 24px 56px}
.tvx-blog-hero{background:#12324f;color:#fff;border-radius:14px;padding:34px 30px;margin-bottom:28px}
.tvx-blog-kicker{margin:0 0 8px;color:#c9d8e6;font-size:.86rem;text-transform:uppercase;letter-spacing:.04em}
.tvx-blog-hero h1{margin:0 0 8px;font-size:2rem;font-family:var(--font-serif)}
.tvx-blog-hero p{margin:0;max-width:720px;color:#eef5fb}
.tvx-blog-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px}
.tvx-post-card{background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.07);display:flex;flex-direction:column;transition:transform .25s,box-shadow .25s}
.tvx-post-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,0,0,.12)}
.tvx-post-thumb{display:block;height:190px;background:#f0f5fa;overflow:hidden}
.tvx-post-thumb img{width:100%;height:100%;object-fit:cover;transition:transform .3s}
.tvx-post-card:hover .tvx-post-thumb img{transform:scale(1.04)}
.tvx-post-thumb-fallback{height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#e8f0f8,#f7fafc);color:#1a3a5c;font-weight:700;font-size:1.1rem}
.tvx-post-body{padding:16px;display:flex;flex-direction:column;gap:8px;flex:1}
.tvx-post-meta{display:flex;flex-wrap:wrap;gap:8px;color:#6c757d;font-size:.78rem}
.tvx-post-meta span{background:#f0f5fa;border-radius:20px;padding:3px 9px}
.tvx-post-title{font-size:1.05rem;line-height:1.35;margin:0}
.tvx-post-title a{color:#1a3a5c;text-decoration:none}
.tvx-post-title a:hover{color:#2a5080}
.tvx-post-excerpt{font-size:.9rem;color:#5f6973;line-height:1.55;margin:0;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.tvx-post-link{margin-top:auto;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;background:#1a3a5c;color:#fff;text-decoration:none;font-weight:700;padding:9px 14px;font-size:.88rem}
.tvx-post-link:hover{background:#0f2540;color:#fff}
.tvx-blog-pagination{display:flex;justify-content:center;gap:8px;margin-top:34px;flex-wrap:wrap}
.tvx-blog-pagination .page-numbers{padding:8px 14px;background:#fff;border-radius:8px;text-decoration:none;color:#343a40;box-shadow:0 1px 4px rgba(0,0,0,.08)}
.tvx-blog-pagination .page-numbers.current,.tvx-blog-pagination .page-numbers:hover{background:#1a3a5c;color:#fff}
.tvx-blog-empty{text-align:center;background:#fff;border-radius:12px;padding:54px 20px;box-shadow:0 2px 10px rgba(0,0,0,.07)}
.tvx-blog-empty h2{margin:0 0 8px;color:#1a3a5c}
.tvx-blog-empty p{margin:0;color:#6c757d}
@media(max-width:640px){.tvx-blog-wrap{padding:18px 12px 40px}.tvx-blog-hero{padding:24px 18px}.tvx-blog-grid{grid-template-columns:1fr}}
</style>

<?php get_footer(); ?>
