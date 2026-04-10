<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="home-page">
    <?php
    get_template_part('template-parts/hero');
    get_template_part('template-parts/services');
    get_template_part('template-parts/tarifs');
    get_template_part('template-parts/testimonials');
    get_template_part('template-parts/events');
    get_template_part('template-parts/about');
    get_template_part('template-parts/boutique');
    get_template_part('template-parts/blog');
    ?>
</main>

<?php get_footer(); ?>