<?php
// Tu peux ajouter du PHP ici si tu veux, sinon le fichier fonctionne comme du HTML
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Décorer avec Nostalgie - Vintage Magazine</title>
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
          <span class="article-category">Art de Vivre</span>
          <h1 class="article-hero-title">Décorer avec Nostalgie</h1>
          <div class="article-meta">
            <time>3 Mars 2024</time>
            <span>Par Claire Fontaine</span>
          </div>
        </header>

        <div class="image-carousel">
          <div class="carousel-container">
            <div class="carousel-slide active">
              <img src="https://images.pexels.com/photos/1090387/pexels-photo-1090387.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Décoration vintage et meubles anciens" class="carousel-image" />
            </div>
            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/994164/pexels-photo-994164.jpeg" alt="Intérieur vintage avec meubles patinés" class="carousel-image" />
            </div>
            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/6957817/pexels-photo-6957817.jpeg" alt="Objets décoratifs anciens et textiles" class="carousel-image" />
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
          <p>
            Créer un intérieur vintage authentique ne se résume pas à accumuler des objets anciens. 
            C'est un art délicat qui consiste à mêler l'histoire, le caractère et le charme d'époques 
            révolues tout en préservant le confort et la fonctionnalité modernes.
          </p>

          <p>
            Le secret d'une décoration vintage réussie réside dans l'équilibre…
          </p>

          <h3>Les Fondamentaux du Style Vintage</h3>

          <p>
            Commencez par choisir votre époque de prédilection…
          </p>

          <blockquote>
            "La décoration vintage, c'est l'art de faire revivre le passé sans y rester prisonnier." - Charlotte Perriand
          </blockquote>

          <p>
            Les meubles constituent la colonne vertébrale…
          </p>

          <h3>La Magie des Détails</h3>

          <p>
            Ce sont les petits objets qui font vraiment vivre un intérieur vintage…
          </p>

          <p>Le textile joue un rôle capital…</p>

          <h3>L'Éclairage d'Ambiance</h3>

          <p>La lumière transforme radicalement l'atmosphère d'un intérieur…</p>

          <p>Multipliez les sources lumineuses…</p>

          <h3>Chiner avec Discernement</h3>

          <p>Les brocantes, vide-greniers et marchés aux puces…</p>

          <p>Recherchez la qualité plutôt que la quantité…</p>

          <h3>Créer son Propre Style</h3>

          <p>L'erreur à éviter serait de copier servilement un intérieur…</p>

          <p>La décoration vintage n'est pas figée…</p>

          <p>
            En définitive, décorer avec nostalgie, c'est créer un sanctuaire…
          </p>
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
