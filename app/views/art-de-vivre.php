<?php
// Aucun traitement PHP nécessaire pour l'instant.
// Ce fichier agit comme une page HTML mais avec l'extension .php
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Art de Vivre - Vintage Magazine</title>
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
        <a href="culture.php" class="nav-link">Culture</a>
        <a href="mode.php" class="nav-link">Mode</a>
        <a href="voyages.php" class="nav-link">Voyages</a>
        <a href="art-de-vivre.php" class="nav-link active">Art de Vivre</a>
        <a href="contact.php" class="nav-link">Contact</a>
      </nav>
    </header>

    <main class="main-content">
      <div class="category-header">
        <h2 class="category-title">Art de Vivre</h2>
        <p class="category-description">Savourez les plaisirs raffinés du quotidien</p>
      </div>

      <div class="articles-grid">
        <article class="article-card">
          <a href="article2.php" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/1336873/pexels-photo-1336873.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Café vintage" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Art de Vivre</span>
              <h2 class="article-title">Les Cafés Parisiens d'Antan</h2>
              <p class="article-excerpt">Un voyage dans le temps à travers les établissements mythiques de la capitale.</p>
              <time class="article-date">12 Mars 2024</time>
            </div>
          </a>
        </article>

        <article class="article-card">
          <a href="article6.php" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/1090387/pexels-photo-1090387.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Décoration vintage" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Art de Vivre</span>
              <h2 class="article-title">Décorer avec Nostalgie</h2>
              <p class="article-excerpt">Les secrets d'un intérieur vintage authentique et chaleureux.</p>
              <time class="article-date">3 Mars 2024</time>
            </div>
          </a>
        </article>

        <article class="article-card">
          <a href="article8.php" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/1854652/pexels-photo-1854652.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Cuisine vintage" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Art de Vivre</span>
              <h2 class="article-title">Recettes de Nos Grand-Mères</h2>
              <p class="article-excerpt">Les plats traditionnels qui ont traversé les générations avec délice.</p>
              <time class="article-date">28 Février 2024</time>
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
