<?php
// Tu peux ajouter ton header dynamique ici si tu veux plus tard
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Voyages - Vintage Magazine</title>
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
        <a href="mode.html" class="nav-link">Mode</a>
        <a href="voyages.html" class="nav-link active">Voyages</a>
        <a href="art-de-vivre.html" class="nav-link">Art de Vivre</a>
        <a href="contact.html" class="nav-link">Contact</a>
      </nav>
    </header>

    <main class="main-content">
      <div class="category-header">
        <h2 class="category-title">Voyages</h2>
        <p class="category-description">Découvrez les destinations avec un charme d'antan</p>
      </div>

      <div class="articles-grid">
        <article class="article-card">
          <a href="index.php?page=article5" class="article-link">
            <div class="article-image-wrapper">
              <img src="https://images.pexels.com/photos/1252500/pexels-photo-1252500.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Voyage vintage" class="article-image" />
              <div class="article-overlay">
                <span class="read-more">Lire l'article</span>
              </div>
            </div>
            <div class="article-content">
              <span class="article-category">Voyages</span>
              <h2 class="article-title">Voyager comme Autrefois</h2>
              <p class="article-excerpt">L'époque dorée des grands voyages en train et en paquebot transatlantique.</p>
              <time class="article-date">5 Mars 2024</time>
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
