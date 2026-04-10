<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

function lhommedeletre_register_lhde_admin_menu(): void
{
    add_menu_page(
        __('LHDE', 'lhommedeletre'),
        __('LHDE', 'lhommedeletre'),
        'edit_posts',
        'lhde-admin',
        'lhommedeletre_render_lhde_admin_page',
        'dashicons-admin-multisite',
        20
    );
}
add_action('admin_menu', 'lhommedeletre_register_lhde_admin_menu');

function lhommedeletre_render_lhde_admin_page(): void
{
    ?>
    <div class="wrap">
        <h1>LHDE</h1>
        <p>Utilisez le menu de gauche pour gérer :</p>
        <ul>
            <li>Témoignages</li>
            <li>Services</li>
            <li>Évènements</li>
            <li>Tarifs</li>
        </ul>
    </div>
    <?php
}

function lhde_handle_contact_form() {
    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        ! isset($_POST['contact_submit']) ||
        ! isset($_POST['lhde_contact_form_nonce'])
    ) {
        return;
    }

    if (! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['lhde_contact_form_nonce'])), 'lhde_contact_form_action')) {
        wp_die('Échec de vérification de sécurité.');
    }

    $redirect_url = wp_get_referer() ? wp_get_referer() : home_url('/contact');

    $name = isset($_POST['contact_name'])
        ? sanitize_text_field(wp_unslash($_POST['contact_name']))
        : '';

    $email = isset($_POST['contact_email'])
        ? sanitize_email(wp_unslash($_POST['contact_email']))
        : '';

    $subject = isset($_POST['contact_subject'])
        ? sanitize_text_field(wp_unslash($_POST['contact_subject']))
        : '';

    $message = isset($_POST['contact_message'])
        ? sanitize_textarea_field(wp_unslash($_POST['contact_message']))
        : '';

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        wp_safe_redirect(add_query_arg('contact_status', 'empty', $redirect_url));
        exit;
    }

    if (! is_email($email)) {
        wp_safe_redirect(add_query_arg('contact_status', 'invalid_email', $redirect_url));
        exit;
    }

    $to = get_option('admin_email');

    $mail_subject = 'Nouveau message du site : ' . $subject;

    $mail_body  = "Nom : " . $name . "\n";
    $mail_body .= "Email : " . $email . "\n";
    $mail_body .= "Sujet : " . $subject . "\n\n";
    $mail_body .= "Message :\n" . $message . "\n";

    $headers = [
        'From: L\'Homme de l\'Être <' . $to . '>',
        'Reply-To: ' . $name . ' <' . $email . '>',
        'Content-Type: text/plain; charset=UTF-8',
    ];

    $sent = wp_mail($to, $mail_subject, $mail_body, $headers);

    if ($sent) {
        wp_safe_redirect(add_query_arg('contact_status', 'success', $redirect_url));
        exit;
    }

    wp_safe_redirect(add_query_arg('contact_status', 'error', $redirect_url));
    exit;
}
add_action('init', 'lhde_handle_contact_form');

function lhommedeletre_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    register_nav_menus([
        'primary' => __('Menu principal', 'lhommedeletre'),
        'footer'  => __('Menu footer', 'lhommedeletre'),
    ]);
}
add_action('after_setup_theme', 'lhommedeletre_theme_setup');

function lhommedeletre_enqueue_assets(): void
{
    $main_css = get_template_directory() . '/assets/css/main.css';

    if (file_exists($main_css)) {
        wp_enqueue_style(
            'lhommedeletre-style',
            get_template_directory_uri() . '/assets/css/main.css',
            [],
            filemtime($main_css)
        );
    } else {
        wp_enqueue_style(
            'lhommedeletre-style',
            get_stylesheet_uri(),
            [],
            '1.0'
        );
    }

    $main_js = get_template_directory() . '/assets/js/main.js';

    if (file_exists($main_js)) {
        wp_enqueue_script(
            'lhommedeletre-script',
            get_template_directory_uri() . '/assets/js/main.js',
            [],
            filemtime($main_js),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'lhommedeletre_enqueue_assets');

function lhommedeletre_register_testimonials_cpt() {

    $labels = [
        'name'               => 'Témoignages',
        'singular_name'      => 'Témoignage',
        'menu_name'          => 'Témoignages',
        'name_admin_bar'     => 'Témoignage',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter un témoignage',
        'new_item'           => 'Nouveau témoignage',
        'edit_item'          => 'Modifier le témoignage',
        'view_item'          => 'Voir le témoignage',
        'all_items'          => 'Tous les témoignages',
        'search_items'       => 'Rechercher des témoignages',
        'not_found'          => 'Aucun témoignage trouvé',
    ];

    $args = [
        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => false,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-format-quote',
        'show_in_menu'        => 'lhde-admin',
        'supports'            => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive'         => false,
        'rewrite'             => ['slug' => 'temoignages'],
    ];

    register_post_type('testimonial', $args);
}

add_action('init', 'lhommedeletre_register_testimonials_cpt');

function lhommedeletre_register_services_cpt() {
    $labels = [
        'name'               => 'Services',
        'singular_name'      => 'Service',
        'menu_name'          => 'Services',
        'name_admin_bar'     => 'Service',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter un service',
        'new_item'           => 'Nouveau service',
        'edit_item'          => 'Modifier le service',
        'view_item'          => 'Voir le service',
        'all_items'          => 'Tous les services',
        'search_items'       => 'Rechercher un service',
        'not_found'          => 'Aucun service trouvé',
        'not_found_in_trash' => 'Aucun service dans la corbeille',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'show_in_menu'       => 'lhde-admin',
        'menu_icon'          => 'dashicons-edit-large',
        'supports'           => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'has_archive'        => false,
        'rewrite'            => ['slug' => 'services'],
        'show_in_rest'       => true,
    ];

    register_post_type('service', $args);
}
add_action('init', 'lhommedeletre_register_services_cpt');

function lhommedeletre_register_events_cpt() {
    $labels = [
        'name'               => 'Évènements',
        'singular_name'      => 'Évènement',
        'menu_name'          => 'Évènements',
        'name_admin_bar'     => 'Évènement',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter un évènement',
        'new_item'           => 'Nouvel évènement',
        'edit_item'          => 'Modifier l’évènement',
        'view_item'          => 'Voir l’évènement',
        'all_items'          => 'Tous les évènements',
        'search_items'       => 'Rechercher des évènements',
        'not_found'          => 'Aucun évènement trouvé',
    ];

    $args = [
        'labels'        => $labels,
        'public'        => true,
        'show_in_rest'  => true,
        'show_in_menu'  => 'lhde-admin',
        'menu_icon'     => 'dashicons-calendar-alt',
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail'],
        'has_archive'   => true,
        'rewrite'       => ['slug' => 'evenements'],
    ];

    register_post_type('event', $args);
}
add_action('init', 'lhommedeletre_register_events_cpt');

function lhommedeletre_register_tarifs_cpt() {
    $labels = [
        'name'               => 'Tarifs',
        'singular_name'      => 'Tarif',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter un tarif',
        'edit_item'          => 'Modifier le tarif',
        'new_item'           => 'Nouveau tarif',
        'view_item'          => 'Voir le tarif',
        'search_items'       => 'Rechercher un tarif',
        'not_found'          => 'Aucun tarif trouvé',
        'not_found_in_trash' => 'Aucun tarif dans la corbeille',
        'menu_name'          => 'Tarifs',
    ];

    $args = [
        'labels'       => $labels,
        'public'       => true,
        'show_in_menu' => 'lhde-admin',
        'menu_icon'    => 'dashicons-money-alt',
        'supports'     => ['title', 'editor'],
        'has_archive'  => false,
        'show_in_rest' => true,
    ];

    register_post_type('tarif', $args);
}
add_action('init', 'lhommedeletre_register_tarifs_cpt');