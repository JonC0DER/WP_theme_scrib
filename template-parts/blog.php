   <!-- BLOG -->
    <section class="section blog-preview section-alt">
        <div class="container">
            <div class="section-heading">
                <h2>Actualités</h2>
            </div>

            <div class="cards-grid cards-grid--3">
                <?php
                $latest_posts = new WP_Query([
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                ]);

                if ($latest_posts->have_posts()) :
                    while ($latest_posts->have_posts()) :
                        $latest_posts->the_post();
                        ?>
                        <article class="card post-card">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>" class="post-card-thumb">
                                    <?php the_post_thumbnail('medium_large'); ?>
                                </a>
                            <?php endif; ?>

                            <div class="post-card-content">
                                <h3 class="post-card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="post-card-excerpt">
                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?>
                                </p>
                                <a class="post-card-link" href="<?php the_permalink(); ?>">
                                    Lire l’article
                                </a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <article class="card post-card">
                        <div class="post-card-content">
                            <h3 class="post-card-title">Premier article à venir</h3>
                            <p class="post-card-excerpt">
                                Ajoute quelques actualités dans WordPress pour alimenter cette section.
                            </p>
                        </div>
                    </article>
                    <?php
                endif;
                ?>
            </div>

            <div class="section-action">
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/actualites')); ?>" class="btn btn-primary">
                    Voir le blog
                </a>
            </div>
        </div>
    </section>