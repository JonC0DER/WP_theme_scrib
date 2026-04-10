<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="site-main section">
    <div class="container container-narrow">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article <?php post_class('single-content'); ?>>
                <header class="page-header">
                    <h1><?php the_title(); ?></h1>
                    <p class="post-meta">
                        Publié le <?php echo esc_html(get_the_date()); ?>
                    </p>
                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="single-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</main>

<?php get_footer(); ?>