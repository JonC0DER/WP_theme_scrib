<?php
declare(strict_types=1);

get_header();
?>

<main class="site-main">
    <section class="contact-page section">
        <div class="container">
            <header class="contact-header">
                <!--p class="section-eyebrow">Contact</p-->
                <h1 class="section-title">Me contacter</h1>
                <p class="section-intro">
                    Une question, un besoin, un projet d’écriture ? Envoyez-moi un message via ce formulaire.
                </p>
            </header>

            <?php get_template_part('template-parts/contact', 'form'); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>