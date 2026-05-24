<?php get_header(); ?>

<?php if (have_posts()): while (have_posts()): the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('tvx-article'); ?>>
        <?php if (has_post_thumbnail()): ?>
            <div class="tvx-article-thumb">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>
        <header class="tvx-article-header">
            <h1 class="tvx-page-title"><?php the_title(); ?></h1>
        </header>
        <div class="tvx-page-content entry-content">
            <?php the_content(); ?>
        </div>
    </article>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
