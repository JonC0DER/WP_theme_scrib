<?php

get_header();
?>

  <section class="shop-hero section">
    <div class="container narrow">
      <p class="section-kicker">L’Homme de l’Être</p>
      <h1 class="shop-title">Boutique</h1>
      <p class="shop-subtitle">Un prolongement naturel de l’écriture</p>

      <div class="shop-divider"></div>

      <p class="shop-intro">
        Certains mots prennent forme autrement.<br>
        Objets simples, pensés pour accompagner le quotidien.
      </p>

      <a href="#boutique-notify" class="btn btn-outline">Être informé du lancement</a>
    </div>
  </section>

  <section class="shop-preview section">
    <div class="container">
      <h2 class="section-title with-lines">À venir</h2>

      <div class="shop-grid">
        <article class="shop-card">
          <div class="shop-card-media">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/boutique-marque-page.png'); ?>" alt="Marque-pages">
          </div>
          <div class="shop-card-body">
            <h3>Marque-pages</h3>
            <p>Fragments à emporter avec soi</p>
            <span class="shop-badge">Bientôt disponible</span>
          </div>
        </article>

        <article class="shop-card">
          <div class="shop-card-media">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/boutique-mug.png'); ?>" alt="Objets du quotidien">
          </div>
          <div class="shop-card-body">
            <h3>Objets du quotidien</h3>
            <p>Mugs, textiles, supports</p>
            <span class="shop-badge">Bientôt disponible</span>
          </div>
        </article>

        <article class="shop-card">
          <div class="shop-card-media">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/boutique-livre.png'); ?>" alt="Livres">
          </div>
          <div class="shop-card-body">
            <h3>Livres</h3>
            <p>À venir</p>
            <span class="shop-badge">Bientôt disponible</span>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="shop-manifesto section">
    <div class="container narrow">
      <div class="shop-manifesto-text">
        <p>Ces objets ne sont pas pensés <em>comme des produits</em>.</p>
        <p>Ils prolongent un travail d’écriture.</p>
        <p>Ils accompagnent des moments de vie.</p>
      </div>
    </div>
  </section>

  <section id="boutique-notify" class="shop-notify section">
    <div class="container narrow">
      <h2 class="section-title with-lines">Être informé</h2>

      <form class="shop-notify-form" action="#" method="post">
        <label class="screen-reader-text" for="shop-email">Votre adresse e-mail</label>
        <input
          type="email"
          id="shop-email"
          name="shop_email"
          placeholder="Votre adresse e-mail…"
          required
        >
        <button type="submit" class="btn btn-solid">Envoyer</button>
      </form>

      <p class="shop-notify-note">Une seule notification, à l’ouverture.</p>
    </div>
  </section>

  <section class="shop-footer-note section">
    <div class="container shop-footer-row">
      <a href="<?php echo esc_url(home_url('/contact')); ?>" class="shop-back-link">← Contact</a>
      <p>Ouverture prochaine</p>
    </div>
  </section>

<?php get_footer(); ?>