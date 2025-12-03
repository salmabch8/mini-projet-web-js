<?php
// Aucun traitement PHP pour le moment, mais prêt à être utilisé comme page PHP
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>L'Art de la Correspondance - Vintage Magazine</title>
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
          <h1 class="article-hero-title">L'Art de la Correspondance</h1>
          <div class="article-meta">
            <time>15 Mars 2024</time>
            <span>Par Marie Dubois</span>
          </div>
        </header>

        <div class="image-carousel">
          <div class="carousel-container">
            <div class="carousel-slide active">
              <img src="https://images.pexels.com/photos/1090638/pexels-photo-1090638.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Machine à écrire vintage" class="carousel-image" />
            </div>
            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/4544732/pexels-photo-4544732.jpeg" alt="Lettres anciennes" class="carousel-image" />
            </div>
            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/6979928/pexels-photo-6979928.jpeg" alt="Encre et plume" class="carousel-image" />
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
            Dans notre époque dominée par les messages instantanés et les courriels expédiés à la hâte,
            l'art de la correspondance manuscrite semble appartenir à un monde révolu. Pourtant, cette
            pratique millénaire conserve une magie que la technologie peine à reproduire.
          </p>

          <p>
            Prendre le temps d'écrire une lettre à la main, c'est offrir bien plus que des mots sur du papier.
            C'est partager un moment d'intimité, figer sa pensée dans l'encre, et créer un objet tangible
            qui traversera le temps. Chaque courbe de l'écriture, chaque choix de papier et d'encre devient
            une extension de notre personnalité.
          </p>

          <h3>Le Rituel de l'Écriture</h3>

          <p>
            Écrire une lettre demande une préparation qui fait partie du charme de cet acte. On choisit
            avec soin son papier, peut-être légèrement teinté d'ivoire ou orné d'un filigrane discret.
            Le stylo-plume, compagnon privilégié des épistoliers, glisse sur le papier avec une douceur
            que ne connaîtra jamais le clavier le plus sophistiqué.
          </p>

          <blockquote>
            "Une lettre est toujours un cadeau, celui de notre temps, de notre attention et de notre
            présence, même à distance." - Victor Hugo
          </blockquote>

          <p>
            Dans ce moment suspendu, loin des notifications et des distractions numériques, l'esprit
            se concentre pleinement sur le destinataire. Les pensées s'organisent différemment quand
            on ne peut pas effacer d'un simple clic. Chaque phrase est pesée, réfléchie, empreinte d'une
            intentionnalité rare.
          </p>

          <h3>Le Plaisir de Recevoir</h3>

          <p>
            Mais l'art de la correspondance ne se limite pas à l'écriture. Recevoir une lettre manuscrite
            dans notre boîte aux lettres noyée sous les factures et les prospectus est un événement qui
            illumine la journée. Reconnaître l'écriture sur l'enveloppe, décacheter soigneusement ce
            précieux paquet, déplier les pages avec délicatesse : chaque geste fait partie du rituel.
          </p>

          <p>
            Une lettre peut être relue à l'infini, conservée dans une boîte à souvenirs, redécouverte
            des années plus tard. Elle devient alors un témoignage précieux d'une époque, d'une relation,
            d'un état d'esprit. Nos emails, noyés dans des serveurs informatiques, auront-ils jamais cette
            capacité à émouvoir les générations futures ?
          </p>

          <h3>Renouer avec la Tradition</h3>

          <p>
            Heureusement, un mouvement discret mais croissant redécouvre les vertus de la correspondance
            manuscrite. Les papeteries voient leurs ventes de beaux papiers et de stylos-plumes augmenter.
            Des clubs d'épistoliers se forment, des applications mettent en relation des correspondants
            du monde entier qui échangent de vraies lettres.
          </p>

          <p>
            Cette renaissance ne rejette pas la modernité, mais cherche à équilibrer le rapide et
            l'instantané avec le lent et le durable. Elle nous rappelle que certaines choses méritent
            qu'on leur consacre du temps, que la qualité de nos communications importe autant que leur
            quantité.
          </p>

          <p>
            Alors, quand avez-vous écrit votre dernière vraie lettre ? Peut-être est-il temps de ressortir
            ce joli papier qui dort dans un tiroir, de remplir votre stylo d'encre bleue, et d'offrir à
            quelqu'un le cadeau inestimable de votre attention manuscrite.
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
