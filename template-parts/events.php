
    <!-- EVENEMENTS -->
    <section class="section events">
        <div class="container">
            <div class="section-heading">
                <h2>Évènements à venir</h2>
            </div>

            <div class="cards-grid cards-grid--3">
                <?php
                $today = current_time('Y-m-d');

                $events_query = new WP_Query([
                    'post_type'      => 'event',
                    'posts_per_page' => 6,
                    'post_status'    => 'publish',
                    'meta_key'       => 'event_date',
                    'orderby'        => 'meta_value',
                    'order'          => 'ASC',
                    'meta_query'     => [
                        [
                            'key'     => 'event_date',
                            'value'   => $today,
                            'compare' => '>=',
                            'type'    => 'DATE',
                        ],
                    ],
                ]);

                if ($events_query->have_posts()) :
                    while ($events_query->have_posts()) :
                        $events_query->the_post();

                        $event_city = get_post_meta(get_the_ID(), 'event_city', true);
                        $event_date = get_post_meta(get_the_ID(), 'event_date', true);
                        $event_link = get_post_meta(get_the_ID(), 'event_link', true);

                        $formatted_date = '';
                        if (!empty($event_date)) {
                            $timestamp = strtotime($event_date);
                            if ($timestamp) {
                                $formatted_date = date_i18n('j F Y', $timestamp);
                            }
                        }
                        ?>
                        <article class="card event-card">
                            <h3><?php the_title(); ?></h3>

                            <?php if (!empty($event_city)) : ?>
                                <p><?php echo esc_html($event_city); ?></p>
                            <?php endif; ?>

                            <?php if (!empty($formatted_date)) : ?>
                                <p><?php echo esc_html($formatted_date); ?></p>
                            <?php endif; ?>

                            <?php if (!empty($event_link)) : ?>
                                <a href="<?php echo esc_url($event_link); ?>" class="btn btn-primary btn-small">
                                    S’inscrire
                                </a>
                            <?php else : ?>
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-small">
                                    En savoir plus
                                </a>
                            <?php endif; ?>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <article class="card event-card">
                        <h3>Aucun évènement programmé</h3>
                        <p>Les prochains rendez-vous apparaîtront ici.</p>
                    </article>
                    <?php
                endif;
                ?>
            </div>
        </div>
    </section>