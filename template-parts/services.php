    <!-- SERVICES -->
    <section id="services" class="section services section-alt">
        <div class="container">
            <?php $services_page = get_page_by_path('services');?>
            <div class="section-heading">
                <h2>
                    <?php
                    echo $services_page ? esc_html(get_the_title($services_page->ID)) : 'Mes accompagnements';
                    ?>
                </h2>

                <p>
                    <?php
                    if ($services_page) {
                        $services_excerpt = get_the_excerpt($services_page->ID);

                        if (!empty($services_excerpt)) {
                            echo esc_html($services_excerpt);
                        } else {
                            echo esc_html(wp_trim_words(strip_tags($services_page->post_content), 24));
                        }
                    } else {
                        echo 'Des prestations d’écriture sur mesure, pensées pour donner à vos mots la justesse qu’ils méritent.';
                    }
                    ?>
                </p>
            </div>

            <div class="services-carousel">
                <?php
                $services_query = new WP_Query([
                    'post_type'      => 'service',
                    'posts_per_page' => 6,
                    'post_status'    => 'publish',
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC',
                ]);

                if ($services_query->have_posts()) :
                    while ($services_query->have_posts()) :
                        $services_query->the_post();

                        $service_excerpt = get_the_excerpt();

                        if (empty($service_excerpt)) {
                            $service_excerpt = wp_trim_words(get_the_content(), 14);
                        }
                        ?>
                        <article class="card service-card">
                            <?php $service_icon = function_exists('get_field') ? get_field('service_icon') : ''; ?>
                            <div class="service-icon">
                                <?php echo esc_html($service_icon ?: '✍️'); ?>
                            </div>

                            <h3><?php the_title(); ?></h3>

                            <p><?php echo esc_html($service_excerpt); ?></p>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <article class="card service-card">
                        <?php
                        $service_icon = function_exists('get_field') ? get_field('service_icon') : null;
                        ?>
                        <div class="service-icon">
                            <?php echo esc_html($service_icon ?: '✍️'); ?>
                        </div>
                        <h3>Service à venir</h3>
                        <p>Ajoutez vos services depuis l’administration WordPress pour les afficher ici.</p>
                    </article>
                    <?php
                endif;
                ?>
            </div>

            <div class="section-action">
                <a href="<?php echo esc_url(home_url('/services')); ?>" class="btn btn-primary">
                    Découvrir les services
                </a>
            </div>
        </div>
    </section>