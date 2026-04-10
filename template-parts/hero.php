    <?php
    $home_page_id = get_queried_object_id();

    $hero_content = function_exists('get_field')
    ? get_field('hero_content', $home_page_id)
    : [];

    $hero_eyebrow = $hero_content['hero_eyebrow'] ?? '';
    $hero_title   = $hero_content['hero_title'] ?? '';
    $hero_quote   = $hero_content['hero_quote'] ?? '';
    $hero_image   = $hero_content['hero_image'] ?? '';
    ?>

    <!-- HERO -->
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-content">
                <p class="eyebrow">
                    <?php echo esc_html($hero_eyebrow ?: 'Écrivain public & auteur'); ?>
                </p>

                <h1 class="hero-title">
                    <?php echo esc_html($hero_title ?: get_bloginfo('name')); ?>
                </h1>

                <p class="hero-quote">
                    <?php echo esc_html($hero_quote ?: '« Les mots donnent forme à ce que nous ressentons »'); ?>
                </p>

                <div class="hero-actions">
                    <a href="#services" class="btn btn-outline">Découvrir</a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary">Me contacter</a>
                </div>
            </div>

            <div class="hero-media">
                <?php if (!empty($hero_image) && !empty($hero_image['url'])) : ?>
                    <img
                        src="<?php echo esc_url($hero_image['url']); ?>"
                        alt="<?php echo esc_attr(!empty($hero_image['alt']) ? $hero_image['alt']: ($hero_title ?: 'Portrait de l’auteur')); ?>"
                    >
                <?php else : ?>
                    <img
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/auteur.jpg'); ?>"
                        alt="<?php esc_attr(bloginfo('name'));?>"
                    >
                <?php endif; ?>
            </div>
        </div>
    </section>