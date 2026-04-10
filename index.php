<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="site-main section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="cards-grid cards-grid--3">
                <?php while (have_posts()) : the_post(); ?>
                    <article <?php post_class('card post-card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="post-card-thumb">
                                <?php the_post_thumbnail('medium_large'); ?>
                            </a>
                        <?php endif; ?>

                        <div class="post-card-content">
                            <h2 class="post-card-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <p class="post-card-excerpt">
                                <?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?>
                            </p>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php the_posts_pagination(); ?>
            </div>
        <?php else : ?>
            <p>Aucun contenu trouvé.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>