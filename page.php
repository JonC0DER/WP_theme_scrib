<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="site-main section">
    <div class="container container-narrow">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article <?php post_class('page-content'); ?>>
                <header class="page-header">
                    <h1><?php the_title(); ?></h1>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</main>

<?php get_footer(); ?>