<?php
$tarifs_page = get_field('home_tarifs_page');
?>

<section class="section tarifs-preview">
    <div class="container">

        <div class="section-heading">
            <h2><?php echo esc_html(get_field('home_tarifs_title') ?: 'Tarifs'); ?></h2>
        </div>

        <?php if ($tarifs_page) : ?>

            <div class="tarifs-preview-content">
                <?php
                $intro = get_field('tarifs_intro', $tarifs_page->ID);

                if ($intro) {
                    echo wp_kses_post(wp_trim_words($intro, 40, '...'));
                }
                ?>
            </div>

            <div class="tarifs-preview-cta">
                <a href="<?php echo get_permalink($tarifs_page->ID); ?>" class="btn btn-outline">
                    Lire la suite
                </a>
            </div>

        <?php endif; ?>

    </div>
</section>