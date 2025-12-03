<?php
// Tu peux ajouter ton header dynamique ici si tu veux plus tard
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mode - Vintage Magazine</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>
    <header class="header">
      <div class="header-content">
        <a href="index.html" class="logo-link">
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
        <a href="index.html" class="nav-link">Accueil</a>
        <a href="culture.html" class="nav-link">Culture</a>
        <a href="mode.html" class="nav-link active">Mode</a>
        <a href="voyages.html" class="nav-link">Voyages</a>
        <a href="art-de-vivre.html" class="nav-link">Art de Vivre</a>
        <a href="contact.html" class="nav-link">Contact</a>
      </nav>
    </header>

    <main class="main-content">
      <div class="category-header">
        <h2 class="category-title">Mode</h2>
        <p class="category-description">L'élégance intemporelle à travers les décennies</p>
      </div>

      <div class="articles-grid">
        <article class="article-card">
          <a href="index.php?page=article3" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/1148957/pexels-photo-1148957.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Mode vintage" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Mode</span>
              <h2 class="article-title">La Garde-Robe des Années 50</h2>
              <p class="article-excerpt">L'élégance intemporelle d'une décennie qui a marqué l'histoire de la mode.</p>
              <time class="article-date">10 Mars 2024</time>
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
