<!-- A PROPOS -->
<?php
$home_page_id = get_queried_object_id();

$about_fields = function_exists('get_field')
    ? get_field('about_section_fields', $home_page_id)
    : [];

$about_author_title = $about_fields['about_author_title'] ?? 'À propos de l’auteur';
$about_method_title = $about_fields['about_method_title'] ?? 'Approche / Méthode';
$about_source_slug = $about_fields['about_source_slug'] ?? 'a-propos';
$about_author_fallback = $about_fields['about_author_fallback'] ?? 'Présentation de l’auteur à venir.';
$about_method_fallback = $about_fields['about_method_fallback'] ?? 'La méthode sera prochainement ajoutée.';

$about_page = get_page_by_path($about_source_slug);
?>

<?php if ($about_page) : ?>
<section class="section about section-alt">
    <div class="container about-block">

        <!-- 
            IMAGE
        -->

        <div class="about-texts">

            <!-- AUTEUR -->
            <div class="section-heading section-heading--narrow">
                <h2><?php echo esc_html($about_author_title); ?></h2>
            </div>

            <div class="about-content">
                <?php
                $about_excerpt = get_the_excerpt($about_page->ID);

                if (!empty($about_excerpt)) {
                    echo wpautop(wp_kses_post($about_excerpt));
                } else {
                    echo '<p>' . esc_html($about_author_fallback) . '</p>';
                }
                ?>
            </div>

            <!-- METHODE -->
            <div class="section-heading section-heading--narrow">
                <h2><?php echo esc_html($about_method_title); ?></h2>
            </div>

            <div class="about-method">
                <?php
                $about_content = get_post_field('post_content', $about_page->ID);

                if (!empty(trim($about_content))) {
                    echo apply_filters('the_content', $about_content);
                } else {
                    echo '<p>' . esc_html($about_method_fallback) . '</p>';
                }
                ?>
            </div>

            <!-- CTA -->
            <a href="<?php echo esc_url(get_permalink($about_page->ID)); ?>" class="btn btn-outline">
                Lire la biographie
            </a>

        </div>

    </div>
</section>
<?php endif; ?>