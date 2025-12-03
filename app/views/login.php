<?php
// login.php
// Cette page ne contient que le formulaire et l'affichage des erreurs passées depuis le controller
$error = $error ?? ''; // récupéré via $this->render
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Vintage Magazine</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --dark-brown: #3b2f2f;
            --brown: #8b7355;
            --burgundy: #800020;
            --gold: #d4af37;
            --text-light: #5a4630;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f1ea;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(248,244,235,0.98));
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            border: 2px solid rgba(139,115,85,0.15);
        }
        .login-container h1 {
            text-align: center;
            color: var(--dark-brown);
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--brown);
            font-weight: 600;
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid rgba(139,115,85,0.2);
            border-radius: 8px;
            font-size: 1rem;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--burgundy);
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #fcc;
        }
        .submit-btn {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, var(--burgundy), var(--gold));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
        }
        .info-box {
            margin-top: 1.5rem;
            padding: 1rem;
            background: rgba(201,169,97,0.1);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--text-light);
        }
        .login-container a {
            color: var(--burgundy);
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>🔐 Connexion Admin</h1>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/admin.php?action=login" autocomplete="off">
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>

            <button type="submit" class="submit-btn">Se connecter</button>
        </form>

        <div class="info-box">
            <strong>Connexion simplifiée :</strong><br>
            Entrez simplement le nom d'utilisateur : <code>admin</code><br>
            <small>⚠️ Aucun mot de passe requis</small>
        </div>

        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="index.php?page=home">← Retour au site</a>
        </div>
    </div>
</body>
</html>
