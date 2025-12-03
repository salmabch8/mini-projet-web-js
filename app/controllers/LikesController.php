<?php

require_once __DIR__ . '/../config/database.php';

class LikesController {

    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * GET /likes?article_id=X
     */
    public function index() {
        $id = $_GET['article_id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'article_id manquant']);
            return;
        }

        // Compter
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM likes WHERE article_id = ?");
        $stmt->execute([$id]);
        $total = $stmt->fetch()['total'];

        // Vérifier like IP
        $ip = $this->getIP();
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE article_id = ? AND ip_address = ?");
        $stmt->execute([$id, $ip]);
        $liked = $stmt->fetchColumn() > 0;

        echo json_encode([
            'total' => (int)$total,
            'liked' => $liked
        ]);
    }

    /**
     * POST /likes
     */
    public function toggle() {
        $data = json_decode(file_get_contents('php://input'), true);
        $articleId = $data['article_id'] ?? null;

        if (!$articleId) {
            http_response_code(400);
            echo json_encode(['error' => 'article_id manquant']);
            return;
        }

        $ip = $this->getIP();

        // Check
        $stmt = $this->db->prepare("SELECT id FROM likes WHERE article_id = ? AND ip_address = ?");
        $stmt->execute([$articleId, $ip]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Remove
            $stmt = $this->db->prepare("DELETE FROM likes WHERE id = ?");
            $stmt->execute([$existing['id']]);
            $action = "removed";
        } else {
            // Add
            $stmt = $this->db->prepare("INSERT INTO likes (article_id, ip_address) VALUES (?, ?)");
            $stmt->execute([$articleId, $ip]);
            $action = "added";
        }

        // New total
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM likes WHERE article_id = ?");
        $stmt->execute([$articleId]);
        $total = $stmt->fetchColumn();

        echo json_encode([
            'success' => true,
            'action' => $action,
            'total' => (int)$total,
            'liked' => $action === "added"
        ]);
    }

    private function getIP() {
        return $_SERVER['REMOTE_ADDR'] ?? "0.0.0.0";
    }
}
?>