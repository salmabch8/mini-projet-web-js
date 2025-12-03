<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Liste autorisée des vues
$allowed_pages = [
  'home','culture','mode','voyages','art-de-vivre','contact',
  'article1','article2','article3','article4','article5','article6','article7','article8','article9',
  'dashboard','login'
];

// page demandée
$page = $_GET['page'] ?? 'home';

if (!in_array($page, $allowed_pages, true)) {
    http_response_code(404);
    echo "Page non trouvée";
    exit;
}

// Résolution sécurisée du chemin de la vue
$views_dir = realpath(__DIR__ . '/../app/views');
$requested = realpath(__DIR__ . "/../app/views/$page.php");

if ($requested === false || strpos($requested, $views_dir) !== 0) {
    http_response_code(404);
    echo "Page non trouvée";
    exit;
}

// inclure la vue
require $requested;
