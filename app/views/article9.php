<?php
// Page Culture - Chiner aux Puces
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chiner aux Puces - Vintage Magazine</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>

  <body>
    <header class="header">
      <div class="header-content">
        <a href="index.php" class="logo-link">
          <h1 class="logo-title">Le Vintage Magazine</h1>
          <p class="tagline">Chroniques d'un temps retrouvé</p>
        </a>
      </div>

      <button class="burger-menu" aria-label="Menu" id="burgerMenu">
        <span class="burger-line"></span>
        <span class="burger-line"></span>
        <span class="burger-line"></span>
      </button>
<nav class="nav" id="mainNav">
  <a href="index.php?page=home" class="nav-link">Accueil</a>
  <a href="index.php?page=culture" class="nav-link">Culture</a>
  <a href="index.php?page=mode" class="nav-link">Mode</a>
  <a href="index.php?page=voyages" class="nav-link">Voyages</a>
  <a href="index.php?page=art-de-vivre" class="nav-link">Art de Vivre</a>
</nav>
    </header>

    <main class="article-page">
      <article>
        <header class="article-header">
          <span class="article-category">Culture</span>
          <h1 class="article-hero-title">Chiner aux Puces</h1>
          <div class="article-meta">
            <time>25 Février 2024</time>
            <span>Par Léon Marchand</span>
          </div>
        </header>

        <div class="image-carousel">
          <div class="carousel-container">
            <div class="carousel-slide active">
              <img src="https://images.pexels.com/photos/1261728/pexels-photo-1261728.jpeg?auto=compress&cs=tinysrgb&w=1200"
              alt="Marché aux puces et antiquités" class="carousel-image" />
            </div>

            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/8801681/pexels-photo-8801681.jpeg"
              alt="Objets anciens et brocante" class="carousel-image" />
            </div>

            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/8937417/pexels-photo-8937417.jpeg"
              alt="Chine aux puces et découvertes" class="carousel-image" />
            </div>
          </div>

          <button class="carousel-prev" aria-label="Image précédente">‹</button>
          <button class="carousel-next" aria-label="Image suivante">›</button>

          <div class="carousel-indicators">
            <span class="indicator active" data-slide="0"></span>
            <span class="indicator" data-slide="1"></span>
            <span class="indicator" data-slide="2"></span>
          </div>
        </div>

        <div class="article-body">
          <!-- 🌟 TON TEXTE COMPLET ICI (inchangé) -->
          <?= "
          <p>Les marchés aux puces incarnent un paradoxe fascinant...</p>
          <p>Chiner aux puces est bien plus qu'une simple activité d'achat...</p>

          <h3>L'Art du Réveil Matinal</h3>
          <p>Les vrais chineurs connaissent la règle d'or...</p>

          <blockquote>
            \"Chiner, c'est donner une seconde vie aux objets...\"
          </blockquote>

          <p>L'atmosphère matinale des puces possède un charme particulier...</p>

          <h3>Développer son Œil</h3>
          <p>Reconnaître la qualité au milieu d'un fouillis...</p>
          <p>Les bons chineurs développent des spécialités...</p>

          <h3>L'Art de la Négociation</h3>
          <p>Aux puces, les prix affichés constituent rarement le prix final...</p>
          <p>Les chineurs expérimentés connaissent quelques astuces...</p>

          <h3>Les Grandes Puces de France</h3>
          <p>Chaque marché aux puces possède son caractère propre...</p>
          <p>L'Isle-sur-la-Sorgue, en Provence...</p>

          <h3>Savoir Restaurer avec Respect</h3>
          <p>La plupart des trouvailles nécessitent un minimum de restauration...</p>
          <p>Certaines interventions peuvent être réalisées soi-même...</p>

          <h3>La Chasse au Trésor Permanente</h3>
          <p>Le véritable chineur ne s'arrête jamais...</p>
          <p>Les salles des ventes offrent aux chineurs avertis...</p>

          <h3>Une Philosophie de Vie</h3>
          <p>Chiner représente bien plus qu'une simple activité de loisir...</p>
          <p>Les chineurs sont les gardiens involontaires...</p>
          <p>Alors, la prochaine fois que vous passerez devant un marché...</p>
          " ?>
        </div>

        <a href="index.php" class="back-link">Retour à l'accueil</a>
      </article>
    </main>

    <footer class="footer">
      <p class="footer-text">&copy; 2024 Le Vintage Magazine. Tous droits réservés.</p>
      <p class="footer-tagline">Cultivons la nostalgie avec élégance</p>
    </footer>

    <script src="js/menu.js"></script>
    <script src="js/spa-complete.js"></script>
  </body>
</html>
