<?php
// Tu peux ajouter ton header dynamique ici si tu veux plus tard
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Culture - Vintage Magazine</title>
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
        <a href="index.php" class="nav-link">Accueil</a>
        <a href="culture.php" class="nav-link active">Culture</a>
        <a href="mode.php" class="nav-link">Mode</a>
        <a href="voyages.php" class="nav-link">Voyages</a>
        <a href="art-de-vivre.php" class="nav-link">Art de Vivre</a>
        <a href="contact.php" class="nav-link">Contact</a>
      </nav>
    </header>

    <main class="main-content">
      <div class="category-header">
        <h2 class="category-title">Culture</h2>
        <p class="category-description">Explorez les trésors culturels d'hier et d'aujourd'hui</p>
      </div>

      <div class="articles-grid">
        <article class="article-card">
          <a href="index.php?page=article1" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/1090638/pexels-photo-1090638.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Machine à écrire vintage" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Culture</span>
              <h2 class="article-title">L'Art de la Correspondance</h2>
              <p class="article-excerpt">Redécouvrez le charme intemporel de l'écriture manuscrite et des lettres d'autrefois.</p>
              <time class="article-date">15 Mars 2024</time>
            </div>
          </a>
        </article>

        <article class="article-card">
          <a href="index.php?page=article4" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/1053687/pexels-photo-1053687.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Vinyle et musique" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Culture</span>
              <h2 class="article-title">Le Retour du Vinyle</h2>
              <p class="article-excerpt">Comment le disque noir a reconquis nos cœurs et nos intérieurs.</p>
              <time class="article-date">8 Mars 2024</time>
            </div>
          </a>
        </article>

        <article class="article-card">
          <a href="index.php?page=article7" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/821653/pexels-photo-821653.jpeg" alt="Photographie argentique" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Culture</span>
              <h2 class="article-title">L'Art de la Photo Argentique</h2>
              <p class="article-excerpt">Pourquoi tant de photographes reviennent à la pellicule photo traditionnelle.</p>
              <time class="article-date">1 Mars 2024</time>
            </div>
          </a>
        </article>

        <article class="article-card">
          <a href="index.php?page=article9" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/1261728/pexels-photo-1261728.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Antiquités" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Culture</span>
              <h2 class="article-title">Chiner aux Puces</h2>
              <p class="article-excerpt">Guide pratique pour dénicher les trésors cachés des marchés aux puces.</p>
              <time class="article-date">25 Février 2024</time>
            </div>
          </a>
        </article>
      </div>
    </main>

    <footer class="footer">
      <p class="footer-text">&copy; 2024 Le Vintage Magazine. Tous droits réservés.</p>
      <p class="footer-tagline">Cultivons la nostalgie avec élégance</p>
    </footer>

    <script src="js/menu.js"></script>
    <script src="js/spa-complete.js"></script>
  </body>
</html>
