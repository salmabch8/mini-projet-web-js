<?php

require_once __DIR__ . '/../config/database.php';

class CommentairesController {

    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * GET /commentaires?article_id=X
     */
    public function index() {
        $id = $_GET['article_id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'article_id manquant']);
            return;
        }

        $stmt = $this->db->prepare("
            SELECT id, auteur, contenu, date_commentaire
            FROM commentaires
            WHERE article_id = ? AND approuve = 1
            ORDER BY date_commentaire DESC
        ");
        $stmt->execute([$id]);

        echo json_encode($stmt->fetchAll());
    }

    /**
     * POST /commentaires
     */
    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);

        $article_id = $data['article_id'] ?? null;
        $contenu = trim($data['contenu'] ?? "");
        $auteur = trim($data['auteur'] ?? "Anonyme");

        if (!$article_id || $contenu === "") {
            http_response_code(400);
            echo json_encode(['error' => 'Données invalides']);
            return;
        }

        $stmt = $this->db->prepare("SELECT id FROM articles WHERE id = ? AND statut = 'publie'");
        $stmt->execute([$article_id]);

        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Article introuvable']);
            return;
        }

        // Insert
        $stmt = $this->db->prepare("
            INSERT INTO commentaires (article_id, auteur, contenu, approuve)
            VALUES (?, ?, ?, 1)
        ");
        $stmt->execute([$article_id, htmlspecialchars($auteur), htmlspecialchars($contenu)]);

        $id = $this->db->lastInsertId();

        // Retourner le commentaire
        $stmt = $this->db->prepare("
            SELECT id, auteur, contenu, date_commentaire
            FROM commentaires
            WHERE id = ?
        ");
        $stmt->execute([$id]);

        echo json_encode($stmt->fetch());
    }

    /**
     * DELETE /commentaires?id=X
     */
    public function delete() {
        if (!$this->isAdmin()) {
            http_response_code(401);
            echo json_encode(['error' => 'Non autorisé']);
            return;
        }

        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant']);
            return;
        }

        $stmt = $this->db->prepare("DELETE FROM commentaires WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(['success' => true]);
    }

    private function isAdmin() {
        session_start();
        return $_SESSION['admin_logged_in'] ?? false;
    }
}
