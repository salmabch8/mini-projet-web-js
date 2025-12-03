<?php
// contact.php
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact - Le Vintage Magazine</title>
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
        <a href="art-de-vivre.php" class="nav-link">Art de Vivre</a>
      </nav>
    </header>

    <main class="main-content">
      <article class="article-page">
        <header class="article-header">
          <h1 class="article-hero-title">Contactez-nous</h1>
          <p class="article-meta">
            <span>Échangeons autour de la nostalgie</span>
          </p>
        </header>

        <div class="article-body">
          <p>
            Vous souhaitez partager vos souvenirs, proposer un article, ou simplement nous faire part 
            de vos impressions ? N'hésitez pas à nous contacter.
          </p>

          <div class="contact-container">
            <div class="contact-info">
              <h3>Informations de contact</h3>
              <div class="contact-details">
                
                <div class="contact-item">
                  <div class="contact-icon">📧</div>
                  <div class="contact-text">
                    <strong>Email :</strong><br>
                    redaction@vintagemagazine.fr
                  </div>
                </div>

                <div class="contact-item">
                  <div class="contact-icon">📍</div>
                  <div class="contact-text">
                    <strong>Adresse :</strong><br>
                    15 Rue des Souvenirs<br>
                    75001 Paris, France
                  </div>
                </div>

                <div class="contact-item">
                  <div class="contact-icon">📞</div>
                  <div class="contact-text">
                    <strong>Téléphone :</strong><br>
                    +33 1 42 33 44 55
                  </div>
                </div>

                <div class="contact-item">
                  <div class="contact-icon">🕒</div>
                  <div class="contact-text">
                    <strong>Horaires :</strong><br>
                    Lundi - Vendredi : 9h - 18h<br>
                    Samedi : 10h - 16h
                  </div>
                </div>

              </div>
            </div>

            <div class="contact-form-container">
              <form id="contactForm" class="contact-form" novalidate>
                <h3>Envoyez-nous un message</h3>

                <div class="form-group">
                  <label for="firstName">Prénom *</label>
                  <input type="text" id="firstName" name="firstName" required>
                  <div class="error-message" id="firstNameError"></div>
                </div>

                <div class="form-group">
                  <label for="lastName">Nom *</label>
                  <input type="text" id="lastName" name="lastName" required>
                  <div class="error-message" id="lastNameError"></div>
                </div>

                <div class="form-group">
                  <label for="email">Email *</label>
                  <input type="email" id="email" name="email" required>
                  <div class="error-message" id="emailError"></div>
                </div>

                <div class="form-group">
                  <label for="phone">Téléphone</label>
                  <input type="tel" id="phone" name="phone">
                  <div class="error-message" id="phoneError"></div>
                </div>

                <div class="form-group">
                  <label for="subject">Sujet *</label>
                  <select id="subject" name="subject" required>
                    <option value="">Choisissez un sujet</option>
                    <option value="collaboration">Proposition de collaboration</option>
                    <option value="article">Suggestion d'article</option>
                    <option value="feedback">Retour sur le magazine</option>
                    <option value="partenariat">Demande de partenariat</option>
                    <option value="technique">Problème technique</option>
                    <option value="autre">Autre</option>
                  </select>
                  <div class="error-message" id="subjectError"></div>
                </div>

                <div class="form-group">
                  <label for="message">Message *</label>
                  <textarea id="message" name="message" rows="6" required></textarea>
                  <div class="error-message" id="messageError"></div>
                </div>

                <div class="form-group checkbox-group">
                  <label class="checkbox-label">
                    <input type="checkbox" id="newsletter" name="newsletter">
                    <span class="checkmark"></span>
                    Je souhaite m'abonner à la newsletter
                  </label>
                </div>

                <div class="form-group checkbox-group">
                  <label class="checkbox-label">
                    <input type="checkbox" id="privacy" name="privacy" required>
                    <span class="checkmark"></span>
                    J'accepte la politique de confidentialité *
                  </label>
                  <div class="error-message" id="privacyError"></div>
                </div>

                <button type="submit" class="btn btn-primary submit-btn">
                  <span class="btn-text">Envoyer le message</span>
                  <span class="btn-loading" style="display: none;">
                    <span class="spinner"></span>
                    Envoi en cours...
                  </span>
                </button>

                <div id="formSuccess" class="form-success" style="display: none;">
                  <div class="success-icon">✓</div>
                  <h4>Message envoyé avec succès !</h4>
                  <p>Merci pour votre message.</p>
                </div>

              </form>
            </div>
          </div>
        </div>

        <nav class="article-navigation">
          <a href="index.php" class="nav-prev">
            <span class="nav-icon">←</span>
            <span class="nav-text">Retour à l'accueil</span>
          </a>
          <a href="index.php" class="nav-home">
            <span class="nav-icon">⌂</span>
            <span class="nav-text">Accueil</span>
          </a>
        </nav>
      </article>
    </main>

    <footer class="footer">
      <p class="footer-text">&copy; 2024 Le Vintage Magazine. Tous droits réservés.</p>
      <p class="footer-tagline">Cultivons la nostalgie avec élégance</p>
    </footer>

    <script src="js/menu.js"></script>
    <script src="js/contact-validation.js"></script>
  </body>
</html>
