<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();

        $post_id      = get_the_ID();
        $post_content = get_post_field('post_content', $post_id);
        $blocks       = parse_blocks($post_content);

        $default_bg_url = get_template_directory_uri() . '/assets/images/tarifs-bg.jpg';
        $featured_bg    = get_the_post_thumbnail_url($post_id, 'full');
        $tarifs_bg_url  = $featured_bg ?: $default_bg_url;

        $intro_html  = '';
        $cards       = [];
        $infos_title = '';
        $infos_html  = '';
        $cta_html    = '';

        $before_cards = true;
        $in_infos     = false;

        $render_block_safe = static function (array $block): string {
            return trim(render_block($block));
        };

        $block_text = static function (array $block): string {
            return trim(wp_strip_all_tags(render_block($block)));
        };

        foreach ($blocks as $block) {
            $block_name = $block['blockName'] ?? '';

            if (empty($block_name)) {
                continue;
            }

            // CTA
            if ($block_name === 'core/buttons') {
                $cta_html = $render_block_safe($block);
                continue;
            }

            // Début de la zone "Infos pratiques"
            if ($block_name === 'core/heading') {
                $heading_text = $block_text($block);

                if (mb_strtolower($heading_text) === 'infos pratiques') {
                    $infos_title = $heading_text;
                    $in_infos    = true;
                    $before_cards = false;
                    continue;
                }
            }

            // Bloc cartes
            if ($block_name === 'core/columns') {
                $before_cards = false;

                foreach (($block['innerBlocks'] ?? []) as $column_block) {
                    if (($column_block['blockName'] ?? '') !== 'core/column') {
                        continue;
                    }

                    $card_title    = '';
                    $card_list_html = '';
                    $card_extra     = '';

                    foreach (($column_block['innerBlocks'] ?? []) as $inner_block) {
                        $inner_name = $inner_block['blockName'] ?? '';

                        if ($inner_name === 'core/heading' && $card_title === '') {
                            $card_title = $block_text($inner_block);
                            continue;
                        }

                        if ($inner_name === 'core/list' && $card_list_html === '') {
                            $card_list_html = $render_block_safe($inner_block);
                            continue;
                        }

                        // Fallback si jamais du texte est ajouté dans la carte
                        if (in_array($inner_name, ['core/paragraph', 'core/group'], true)) {
                            $card_extra .= $render_block_safe($inner_block);
                        }
                    }

                    if ($card_title !== '' || $card_list_html !== '' || $card_extra !== '') {
                        $cards[] = [
                            'title' => $card_title,
                            'list'  => $card_list_html,
                            'extra' => $card_extra,
                        ];
                    }
                }

                continue;
            }

            // Zone intro avant les cartes
            if ($before_cards && !$in_infos) {
                if (in_array($block_name, ['core/paragraph', 'core/group', 'core/list'], true)) {
                    $intro_html .= $render_block_safe($block);
                    continue;
                }
            }

            // Zone infos pratiques après le titre "Infos pratiques"
            if ($in_infos) {
                if (in_array($block_name, ['core/list', 'core/paragraph', 'core/group'], true)) {
                    $infos_html .= $render_block_safe($block);
                }
            }
        }
        ?>
        <main class="page-tarifs">
            <section class="section tarifs section-alt">
                <div
                    class="container tarifs-container"
                    style="--tarifs-bg-image: url('<?php echo esc_url($tarifs_bg_url); ?>');"
                >
                    <div class="section-heading">
                        <h1><?php the_title(); ?></h1>

                        <?php if (!empty($intro_html)) : ?>
                            <div class="tarifs-intro">
                                <?php echo wp_kses_post($intro_html); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($cards)) : ?>
                        <div class="tarifs-grid">
                            <?php foreach ($cards as $card) : ?>
                                <article class="card tarifs-block">
                                    <?php if (!empty($card['title'])) : ?>
                                        <h2><?php echo esc_html($card['title']); ?></h2>
                                    <?php endif; ?>

                                    <?php if (!empty($card['list'])) : ?>
                                        <div class="tarifs-bullet-list">
                                            <?php echo wp_kses_post($card['list']); ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($card['extra'])) : ?>
                                        <div class="tarifs-block-extra">
                                            <?php echo wp_kses_post($card['extra']); ?>
                                        </div>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($infos_title) || !empty($infos_html) || !empty($cta_html)) : ?>
                        <div class="tarifs-bottom">
                            <?php if (!empty($infos_title) || !empty($infos_html)) : ?>
                                <div class="tarifs-infos card">
                                    <?php if (!empty($infos_title)) : ?>
                                        <h2><?php echo esc_html($infos_title); ?></h2>
                                    <?php endif; ?>

                                    <?php if (!empty($infos_html)) : ?>
                                        <?php echo wp_kses_post($infos_html); ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($cta_html)) : ?>
                                <div class="tarifs-cta section-action">
                                    <?php echo wp_kses_post($cta_html); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
        <?php
    endwhile;
endif;

get_footer();