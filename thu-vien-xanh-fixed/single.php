<?php
defined('ABSPATH') || exit;

get_header();
?>

<main class="tvx-single-wrap">
    <?php if (have_posts()): while (have_posts()): the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('tvx-single-post'); ?>>
            <header class="tvx-single-header">
                <div class="tvx-single-meta">
                    <span><?php echo esc_html(get_the_date('d/m/Y')); ?></span>
                    <?php
                    $categories = get_the_category();
                    if (!empty($categories)): ?>
                        <span><?php echo esc_html($categories[0]->name); ?></span>
                    <?php endif; ?>
                </div>
                <h1><?php the_title(); ?></h1>
            </header>

            <?php if (has_post_thumbnail()): ?>
                <div class="tvx-single-thumb">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <div class="tvx-single-content entry-content">
                <?php the_content(); ?>
            </div>

            <footer class="tvx-single-footer">
                <a href="<?php echo esc_url(tvx_blog_url()); ?>">Quay lại Blog</a>
            </footer>
        </article>
    <?php endwhile; endif; ?>
</main>

<style>
.tvx-single-wrap{max-width:920px;margin:0 auto;padding:32px 24px 56px}
.tvx-single-post{background:#fff;border-radius:12px;padding:30px;box-shadow:0 2px 10px rgba(0,0,0,.07)}
.tvx-single-header{margin-bottom:22px}
.tvx-single-meta{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px;color:#6c757d;font-size:.82rem}
.tvx-single-meta span{background:#f0f5fa;border-radius:20px;padding:4px 10px}
.tvx-single-header h1{font-family:var(--font-serif);font-size:2rem;line-height:1.25;color:#1a3a5c;margin:0}
.tvx-single-thumb{margin:0 0 24px;border-radius:12px;overflow:hidden;background:#f0f5fa}
.tvx-single-thumb img{width:100%;height:auto}
.tvx-single-content{font-size:1rem;color:#343a40;line-height:1.8}
.tvx-single-content p,.tvx-single-content ul,.tvx-single-content ol,.tvx-single-content blockquote{margin-bottom:18px}
.tvx-single-content h2,.tvx-single-content h3{color:#1a3a5c;margin:26px 0 12px;line-height:1.35}
.tvx-single-content ul,.tvx-single-content ol{padding-left:22px}
.tvx-single-footer{border-top:1px solid #e8e8e4;margin-top:28px;padding-top:18px}
.tvx-single-footer a{display:inline-flex;border-radius:8px;background:#1a3a5c;color:#fff;text-decoration:none;font-weight:700;padding:9px 14px}
.tvx-single-footer a:hover{background:#0f2540;color:#fff}
@media(max-width:640px){.tvx-single-wrap{padding:18px 12px 40px}.tvx-single-post{padding:20px}.tvx-single-header h1{font-size:1.55rem}}
</style>

<?php get_footer(); ?>
