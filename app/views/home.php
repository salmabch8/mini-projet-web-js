<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vintage Magazine - Accueil</title>
  <!-- Chemin absolu pour s'assurer que la feuille de style est servie depuis /public/css/ -->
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
  <a href="index.php?page=home">Accueil</a>
<a href="index.php?page=culture">Culture</a>
<a href="index.php?page=mode">Mode</a>
<a href="index.php?page=voyages">Voyages</a>
<a href="index.php?page=art-de-vivre">Art de Vivre</a>
<a href="index.php?page=contact">Contact</a>
</nav>
    </header>

    <main class="main-content">
      <div class="search-container">
        <input id="searchInput" type="search" placeholder="Rechercher des articles..." aria-label="Rechercher des articles" />
        <select id="categoryFilter" aria-label="Filtrer par catégorie">
          <option value="">Toutes catégories</option>
          <option value="Culture">Culture</option>
          <option value="Mode">Mode</option>
          <option value="Voyages">Voyages</option>
          <option value="Art de Vivre">Art de Vivre</option>
        </select>
        <p id="searchCount" class="search-count" aria-live="polite"></p>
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
          <a href="index.php?page=article2" class="article-link">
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

        <article class="article-card">
          <a href="index.php?page=article6" class="article-link">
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
          <a href="index.php?page=article8" class="article-link">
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

      <!-- Section Témoignages Défilants -->
      <section class="testimonials-section">
        <div class="testimonials-container">
          <h2 class="testimonials-title">Ce que disent nos lecteurs</h2>
          <div class="testimonials-wrapper">
            <div class="testimonials-track">
              <div class="testimonial-card">
                <div class="testimonial-content">
                  <blockquote class="testimonial-quote">
                    "Ce magazine me transporte dans une époque où la vie était plus simple et plus élégante. Chaque article est une petite madeleine de Proust."
                  </blockquote>
                  <div class="testimonial-author">
                    <div class="author-avatar">M</div>
                    <div class="author-info">
                      <cite class="author-name">Marie Dubois</cite>
                      <span class="author-location">Paris, France</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="testimonial-card">
                <div class="testimonial-content">
                  <blockquote class="testimonial-quote">
                    "Enfin un magazine qui célèbre la beauté du temps qui passe. Les articles sur la photographie argentique m'ont donné envie de ressortir mon vieil appareil."
                  </blockquote>
                  <div class="testimonial-author">
                    <div class="author-avatar">J</div>
                    <div class="author-info">
                      <cite class="author-name">Jean-Pierre Moreau</cite>
                      <span class="author-location">Lyon, France</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="testimonial-card">
                <div class="testimonial-content">
                  <blockquote class="testimonial-quote">
                    "Le Vintage Magazine est ma pause hebdomadaire. Il me rappelle que la vraie élégance vient de l'authenticité et non de la modernité forcée."
                  </blockquote>
                  <div class="testimonial-author">
                    <div class="author-avatar">S</div>
                    <div class="author-info">
                      <cite class="author-name">Sophie Laurent</cite>
                      <span class="author-location">Bordeaux, France</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="testimonial-card">
                <div class="testimonial-content">
                  <blockquote class="testimonial-quote">
                    "Grâce à vos articles, j'ai redécouvert le plaisir des choses simples : une bonne lettre manuscrite, un café dans un établissement traditionnel..."
                  </blockquote>
                  <div class="testimonial-author">
                    <div class="author-avatar">A</div>
                    <div class="author-info">
                      <cite class="author-name">Antoine Bernard</cite>
                      <span class="author-location">Toulouse, France</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="testimonial-card">
                <div class="testimonial-content">
                  <blockquote class="testimonial-quote">
                    "Vos chroniques sur l'art de vivre m'inspirent au quotidien. Le vintage n'est pas qu'une mode, c'est une philosophie de vie."
                  </blockquote>
                  <div class="testimonial-author">
                    <div class="author-avatar">C</div>
                    <div class="author-info">
                      <cite class="author-name">Claire Martin</cite>
                      <span class="author-location">Nice, France</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Dupliquer les témoignages pour l'effet de boucle infinie -->
              <div class="testimonial-card">
                <div class="testimonial-content">
                  <blockquote class="testimonial-quote">
                    "Ce magazine me transporte dans une époque où la vie était plus simple et plus élégante. Chaque article est une petite madeleine de Proust."
                  </blockquote>
                  <div class="testimonial-author">
                    <div class="author-avatar">M</div>
                    <div class="author-info">
                      <cite class="author-name">Marie Dubois</cite>
                      <span class="author-location">Paris, France</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="testimonial-card">
                <div class="testimonial-content">
                  <blockquote class="testimonial-quote">
                    "Enfin un magazine qui célèbre la beauté du temps qui passe. Les articles sur la photographie argentique m'ont donné envie de ressortir mon vieil appareil."
                  </blockquote>
                  <div class="testimonial-author">
                    <div class="author-avatar">J</div>
                    <div class="author-info">
                      <cite class="author-name">Jean-Pierre Moreau</cite>
                      <span class="author-location">Lyon, France</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <footer class="footer">
      <p class="footer-text">&copy; 2024 Le Vintage Magazine. Tous droits réservés.</p>
      <p class="footer-tagline">Cultivons la nostalgie avec élégance</p>
    </footer>

    <script src="js/menu.js"></script>
    <script src="js/spa-complete.js"></script> 
  </body>
</html>
