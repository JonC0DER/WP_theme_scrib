<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3 class="footer-title"><?php bloginfo('name'); ?></h3>
            <?php if (get_bloginfo('description')) : ?>
            <p class="footer-text">
                <?php bloginfo('description'); ?>
            </p>
            <?php endif; ?>
        </div>

        <div>
            <h4 class="footer-subtitle">Navigation</h4>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'footer-menu',
                'fallback_cb'    => false,
            ]);
            ?>
        </div>

        <div>
            <h4 class="footer-subtitle">Informations</h4>
            <ul class="footer-links">
                <li><a href="<?php echo esc_url(home_url('/mentions-legales')); ?>">Mentions légales</a></li>
                <li><a href="<?php echo esc_url(home_url('/politique-de-confidentialite')); ?>">Politique de confidentialité</a></li>
                <li><a href="<?php echo esc_url(home_url('/politique-de-cookies')); ?>">Politique de cookies</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. Tous droits réservés.</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>