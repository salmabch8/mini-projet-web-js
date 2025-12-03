<?php
// voyages.php
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Voyager comme Autrefois - Vintage Magazine</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>

    <?php include __DIR__ . '/views/layouts/header.php'; ?>

    <main class="article-page">
      <article>
        <header class="article-header">
          <span class="article-category">Voyages</span>
          <h1 class="article-hero-title">Voyager comme Autrefois</h1>
          <div class="article-meta">
            <time>5 Mars 2024</time>
            <span>Par Antoine Beaumont</span>
          </div>
        </header>

        <div class="image-carousel">
          <div class="carousel-container">
            <div class="carousel-slide active">
              <img src="https://images.pexels.com/photos/1252500/pexels-photo-1252500.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Voyage vintage en train" class="carousel-image" />
            </div>
            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/2533092/pexels-photo-2533092.jpeg" alt="Paquebot transatlantique" class="carousel-image" />
            </div>
            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/18496013/pexels-photo-18496013.jpeg" alt="Voyage en Orient-Express" class="carousel-image" />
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
            Il fut un temps où voyager était une aventure en soi, bien avant que les vols low-cost 
            ne transforment Paris-Rome en un banal trajet de deux heures. [...]
          </p>

          <h3>L'Âge d'Or des Trains de Luxe</h3>

          <p>
            L'Orient-Express incarne mieux que tout autre la splendeur du voyage ferroviaire d'antan. [...]
          </p>

          <blockquote>
            "Le voyage est la seule chose qu'on achète qui nous rend plus riches. Et le chemin 
            compte autant que la destination." - Agatha Christie
          </blockquote>

          <p>
            Voyager en train de luxe permettait d'admirer les paysages défiler lentement [...]
          </p>

          <h3>Les Géants des Mers</h3>

          <p>
            Les paquebots transatlantiques représentaient le summum du luxe voyageur. [...]
          </p>

          <h3>Le Rituel de la Préparation</h3>

          <p>Partir en voyage autrefois nécessitait une préparation minutieuse [...]</p>

          <h3>L'Art de la Correspondance en Voyage</h3>

          <p>Avant l'ère du téléphone portable, les voyageurs entretenaient le contact [...]</p>

          <h3>La Découverte Lente</h3>

          <p>Contrairement au tourisme moderne qui privilégie l'accumulation frénétique [...]</p>

          <h3>Retrouver l'Esprit du Voyage</h3>

          <p>Aujourd'hui, certains cherchent à retrouver cette magie [...]</p>
        </div>

        <a href="index.php" class="back-link">Retour à l'accueil</a>
      </article>
    </main>

    <?php include __DIR__ . '/views/layouts/footer.php'; ?>

    <script src="js/menu.js"></script>
    <script src="js/spa-complete.js"></script>

  </body>
</html>
