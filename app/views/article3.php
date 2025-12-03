<?php
// mode-annees50.php
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>La Garde-Robe des Années 50 - Vintage Magazine</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="article-page">
      <article>
        <header class="article-header">
          <span class="article-category">Mode</span>
          <h1 class="article-hero-title">La Garde-Robe des Années 50</h1>
          <div class="article-meta">
            <time>10 Mars 2024</time>
            <span>Par Sophie Martin</span>
          </div>
        </header>

        <div class="image-carousel">
          <div class="carousel-container">
            <div class="carousel-slide active">
              <img src="https://images.pexels.com/photos/1148957/pexels-photo-1148957.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Mode vintage années 50 avec robe" class="carousel-image" />
            </div>
            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/6068958/pexels-photo-6068958.jpeg" alt="Vêtements rétro et accessoires" class="carousel-image" />
            </div>
            <div class="carousel-slide">
              <img src="https://images.pexels.com/photos/30433852/pexels-photo-30433852.jpeg" alt="Style vintage et élégance" class="carousel-image" />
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
            Les années 1950 représentent un âge d'or de l'élégance vestimentaire. Après les privations
            de la guerre, la mode retrouve ses lettres de noblesse avec des silhouettes structurées,
            des tissus somptueux et une attention méticuleuse aux détails. Cette décennie a défini des
            codes vestimentaires qui continuent d'inspirer les créateurs contemporains.
          </p>

          <p>
            La femme des années 50 incarne une féminité affirmée : taille marquée, jupes amples ou
            crayon, hauts ajustés qui sculptent la silhouette. Christian Dior révolutionne la mode avec
            son "New Look" en 1947, une esthétique qui dominera toute la décennie suivante et redonnera
            à la haute couture parisienne son statut de référence mondiale.
          </p>

          <h3>Les Pièces Iconiques</h3>

          <p>
            Certaines pièces sont devenues emblématiques de cette époque. La robe à corsage ajusté et
            jupe évasée, portée avec un jupon en tulle pour plus de volume, reste un symbole intemporel
            d'élégance rétro. Le tailleur en tweed, popularisé par Coco Chanel, incarne la sophistication
            décontractée de la femme moderne.
          </p>

          <blockquote>
            "La mode n'est pas quelque chose qui existe seulement dans les vêtements. La mode est dans
            le ciel, dans la rue, la mode a à voir avec les idées, la façon dont nous vivons, ce qui se
            passe." - Christian Dior
          </blockquote>

          <p>
            Les accessoires jouaient un rôle crucial dans la tenue vestimentaire. Les gants en cuir fin,
            portés jusqu'au coude pour les occasions élégantes, les chapeaux-cloches ou les toques de
            velours, les sacs à main structurés et les escarpins à talons hauts complétaient chaque
            ensemble avec raffinement.
          </p>

          <h3>L'Art de la Couture</h3>

          <p>
            Dans les années 50, beaucoup de femmes cousaient leurs propres vêtements. Les magazines
            féminins publiaient des patrons détaillés, et la machine à coudre trônait dans le salon
            familial. Cette pratique permettait non seulement des économies, mais aussi une créativité
            personnelle et un ajustement parfait aux mesures de chacune.
          </p>

          <p>
            La qualité des tissus était primordiale : soie véritable pour les robes de soirée, laine
            épaisse pour les manteaux d'hiver, coton piqué pour les tenues d'été. Les motifs géométriques,
            les pois et les imprimés floraux dominaient, apportant une note de gaieté optimiste après les
            années sombres de la guerre.
          </p>

          <h3>L'Héritage Contemporain</h3>

          <p>
            Aujourd'hui, la mode des années 50 connaît un regain d'intérêt remarquable. Les boutiques
            vintage spécialisées se multiplient, et des marques contemporaines s'inspirent ouvertement
            de cette esthétique intemporelle. Ce retour en grâce s'explique par plusieurs facteurs.
          </p>

          <p>
            D'abord, la qualité de fabrication : les vêtements des années 50 étaient conçus pour durer.
            Les coutures doubles, les ourlets soignés, les doublures en soie témoignent d'un savoir-faire
            artisanal aujourd'hui rare. Ensuite, l'élégance universelle de ces coupes flatteuses pour
            toutes les morphologies.
          </p>

          <p>
            Porter du vintage des années 50, c'est affirmer un choix esthétique conscient, un refus de
            la fast fashion et de ses dérives. C'est célébrer une époque où on s'habillait pour soi et
            pour les autres, où l'apparence était une forme de respect social et de créativité personnelle.
          </p>

          <p>
            La garde-robe des années 50 nous rappelle qu'élégance ne rime pas avec complication.
            Quelques pièces bien choisies, de qualité, entretenues avec soin, suffisent à composer
            un vestiaire versatile et raffiné. Une leçon de style qui n'a rien perdu de sa pertinence
            soixante-dix ans plus tard.
          </p>
        </div>

        <a href="index.php" class="back-link">Retour à l'accueil</a>
      </article>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>

    <script src="js/menu.js"></script>
    <script src="js/spa-complete.js"></script>
  </body>
</html>
