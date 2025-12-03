<?php
// app/controllers/AdminArticleController.php
namespace VintageMagazine\Controllers;
use VintageMagazine\Models\Article;
use function getDB;

class AdminArticleController extends BaseController {

    private function checkAuth() {
        session_start();
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: /admin.php?action=login');
            exit;
        }
    }

    public function dashboard() {
        $this->checkAuth();
        $db = getDB();
        $total_articles = $db->query("SELECT COUNT(*) as total FROM articles")->fetch()['total'];
        $articles_publies = $db->query("SELECT COUNT(*) as total FROM articles WHERE statut = 'publie'")->fetch()['total'];
        $total_commentaires = $db->query("SELECT COUNT(*) as total FROM commentaires")->fetch()['total'];
        $total_likes = $db->query("SELECT COUNT(*) as total FROM likes")->fetch()['total'];
        $articles_recents = Article::getRecentWithCounts($db, 10);
        $this->render('admin/dashboard.php', compact(
            'total_articles','articles_publies','total_commentaires','total_likes','articles_recents'
        ));
    }

    public function edit() {
        $this->checkAuth();
        $db = getDB();
        $is_edit = false;
        $article = null;

        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $article = Article::findById($db, $id);
            if (!$article) { header('Location: /admin.php?action=dashboard'); exit; }
            $is_edit = true;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titre' => trim($_POST['titre'] ?? ''),
                'categorie' => trim($_POST['categorie'] ?? ''),
                'contenu' => trim($_POST['contenu'] ?? ''),
                'extrait' => trim($_POST['extrait'] ?? ''),
                'image_url' => trim($_POST['image_url'] ?? ''),
                'auteur' => trim($_POST['auteur'] ?? 'Admin'),
                'statut' => $_POST['statut'] ?? 'publie'
            ];
            if ($is_edit) {
                Article::update($db, $article['id'], $data);
            } else {
                $id = Article::create($db, $data);
                header("Location: /admin.php?action=edit&id=$id&success=created");
                exit;
            }
        }

        $this->render('admin/article_edit.php', ['article' => $article, 'is_edit' => $is_edit]);
    }

    public function delete() {
        $this->checkAuth();
        $db = getDB();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if (!$id) { header('Location: /admin.php?action=dashboard'); exit; }
        $ok = Article::deleteById($db, $id);
        if ($ok) header('Location: /admin.php?action=dashboard&deleted=1');
        else header('Location: /admin.php?action=dashboard&error=1');
        exit;
    }
}