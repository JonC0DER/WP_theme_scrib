    <?php
    $testimonial_fields = function_exists('get_field')
        ? get_field('testimonial_fields', $home_page_id)
        : [];

    $testimonials_title = $testimonial_fields['testimonials_title'] ?? '';
    $testimonials_count = $testimonial_fields['testimonials_count'] ?? '';
    $testimonials_empty_message = $testimonial_fields['testimonials_empty_message'] ?? '';

    $testimonials_count = !empty($testimonials_count) ? intval($testimonials_count) : 6;
    ?>
    <!-- TEMOIGNAGES -->
    <section class="section testimonials section-alt">
        <div class="container">
            <div class="section-heading">
                <h2><?php echo esc_html($testimonials_title ?: 'Témoignages'); ?></h2>
            </div>

            <div class="cards-grid cards-grid--3">
                <?php
                $testimonials = new WP_Query([
                    'post_type'      => 'testimonial',
                    'posts_per_page' => $testimonials_count,
                    'post_status'    => 'publish',
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                    'no_found_rows' => true,
                ]);

                if ($testimonials->have_posts()) :
                    while ($testimonials->have_posts()) :
                        $testimonials->the_post();

                        $author_name = get_the_title();
                        $quote_text = get_the_excerpt();

                        if (empty($quote_text)) {
                            $quote_text = wp_strip_all_tags(get_the_content());
                            $quote_text = wp_trim_words($quote_text, 24);
                        }

                        $rating = function_exists('get_field') ? get_field('rating', get_the_ID()) : '';
                        $rating = !empty($rating) ? intval($rating) : 5;
                        $rating = max(0, min(5, $rating));
                        ?>
                        <article class="card quote-card">
                            <div class="stars">
                                <?php
                                for ($i = 1; $i <= 5; $i++) {
                                    echo ($i <= $rating) ? '★' : '☆';
                                }
                                ?>
                            </div>

                            <p class="quote-card-text">
                                <?php echo esc_html($quote_text); ?>
                            </p>

                            <p class="quote-card-author">
                                — <?php echo esc_html($author_name); ?>
                            </p>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <article class="card quote-card">
                        <div class="stars">★★★★★</div>
                        <p class="quote-card-text">
                            <?php echo esc_html($testimonials_empty_message ?: 'Les témoignages apparaîtront ici dès qu’ils seront ajoutés dans le menu Témoignages de WordPress.'); ?>
                        </p>
                        <p class="quote-card-author">— Administration du site</p>
                    </article>
                    <?php
                endif;
                ?>
            </div>
        </div>
    </section>