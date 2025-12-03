<?php

require_once __DIR__ . '/../config/database.php';

class ArticlesController {

    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Cette méthode sert maintenant à afficher la page HTML
    public function index() {
        $categorie = $_GET['categorie'] ?? null;
        $articles = $this->getAll($categorie);

        // Inclure le template principal
        include __DIR__ . '/../../public/template-home.php';
    }

    private function getAll($categorie = null, $limit = 9) {
        $sql = "
            SELECT a.*
            FROM articles a
            WHERE a.statut = 'publie'
        ";

        $params = [];

        if ($categorie) {
            $sql .= " AND a.categorie = ?";
            $params[] = $categorie;
        }

        $sql .= " ORDER BY a.date_publication DESC LIMIT ?";
        $params[] = $limit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
