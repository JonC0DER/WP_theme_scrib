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
        $tarifs_bg_url  = $featured_bg ? $featured_bg : $default_bg_url;

        $intro_html  = '';
        $cards       = [];
        $infos_title = '';
        $infos_html  = '';
        $cta_html    = '';

        $before_cards = true;
        $in_infos     = false;

        foreach ($blocks as $block) {
            $block_name = isset($block['blockName']) ? $block['blockName'] : '';

            if ($block_name === '') {
                continue;
            }

            // Boutons = CTA
            if ($block_name === 'core/buttons') {
                $cta_html = trim(render_block($block));
                continue;
            }

            // Titre "Infos pratiques"
            if ($block_name === 'core/heading') {
                $heading_text = trim(wp_strip_all_tags(render_block($block)));

                if (strtolower($heading_text) === 'infos pratiques') {
                    $infos_title  = $heading_text;
                    $in_infos     = true;
                    $before_cards = false;
                    continue;
                }
            }

            // Colonnes = cartes
            if ($block_name === 'core/columns') {
                $before_cards = false;

                $columns = isset($block['innerBlocks']) ? $block['innerBlocks'] : [];

                foreach ($columns as $column_block) {
                    if (!isset($column_block['blockName']) || $column_block['blockName'] !== 'core/column') {
                        continue;
                    }

                    $card_title = '';
                    $card_list  = '';
                    $card_extra = '';

                    $inner_blocks = isset($column_block['innerBlocks']) ? $column_block['innerBlocks'] : [];

                    foreach ($inner_blocks as $inner_block) {
                        $inner_name = isset($inner_block['blockName']) ? $inner_block['blockName'] : '';

                        if ($inner_name === 'core/heading' && $card_title === '') {
                            $card_title = trim(wp_strip_all_tags(render_block($inner_block)));
                            continue;
                        }

                        if ($inner_name === 'core/list' && $card_list === '') {
                            $card_list = trim(render_block($inner_block));
                            continue;
                        }

                        if (in_array($inner_name, ['core/paragraph', 'core/group'], true)) {
                            $card_extra .= trim(render_block($inner_block));
                        }
                    }

                    if ($card_title !== '' || $card_list !== '' || $card_extra !== '') {
                        $cards[] = [
                            'title' => $card_title,
                            'list'  => $card_list,
                            'extra' => $card_extra,
                        ];
                    }
                }

                continue;
            }

            // Intro avant les cartes
            if ($before_cards && !$in_infos) {
                if (in_array($block_name, ['core/paragraph', 'core/group'], true)) {
                    $intro_html .= trim(render_block($block));
                }
                continue;
            }

            // Infos après le titre "Infos pratiques"
            if ($in_infos) {
                if (in_array($block_name, ['core/list', 'core/paragraph', 'core/group'], true)) {
                    $infos_html .= trim(render_block($block));
                }
            }
        }
        ?>

        <section class="section tarifs section-alt">
            <div
                class="container tarifs-container"
                style="--tarifs-bg-image: url('<?php echo esc_url($tarifs_bg_url); ?>');"
            >
                <div class="section-heading">
                    <h1><?php the_title(); ?></h1>
                    <?php if ($intro_html !== '') : ?>
                        <div class="tarifs-intro">
                            <?php echo wp_kses_post($intro_html); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($cards)) : ?>
                    <div class="tarifs-grid">
                        <?php foreach ($cards as $card) : ?>
                            <article class="card tarifs-block">
                                <?php if ($card['title'] !== '') : ?>
                                    <h2><?php echo esc_html($card['title']); ?></h2>
                                <?php endif; ?>
                                <?php if ($card['list'] !== '') : ?>
                                    <div class="tarifs-bullet-list">
                                        <?php echo wp_kses_post($card['list']); ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($card['extra'] !== '') : ?>
                                    <div class="tarifs-block-extra">
                                        <?php echo wp_kses_post($card['extra']); ?>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if ($infos_title !== '' || $infos_html !== '' || $cta_html !== '') : ?>
                    <div class="tarifs-bottom">
                        <?php if ($infos_title !== '' || $infos_html !== '') : ?>
                            <div class="tarifs-infos card">
                                <?php if ($infos_title !== '') : ?>
                                    <h2><?php echo esc_html($infos_title); ?></h2>
                                <?php endif; ?>
                                <?php if ($infos_html !== '') : ?>
                                    <?php echo wp_kses_post($infos_html); ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($cta_html !== '') : ?>
                            <div class="tarifs-cta section-action">
                                <?php echo wp_kses_post($cta_html); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <?php
    endwhile;
endif;

get_footer();