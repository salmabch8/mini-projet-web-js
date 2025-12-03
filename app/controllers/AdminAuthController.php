<?php
// app/controllers/AdminAuthController.php
namespace VintageMagazine\Controllers;
use function getDB;

class AdminAuthController extends BaseController {
    public function showLogin() {
        $this->render('admin/login.php', ['error' => $_SESSION['login_error'] ?? '']);
    }

    public function login() {
        session_start();
        $username = $_POST['username'] ?? '';
        if (empty($username)) {
            $_SESSION['login_error'] = 'Veuillez entrer un nom d\'utilisateur';
            header('Location: /admin.php?action=login');
            exit;
        }
        $db = getDB();
        $stmt = $db->prepare("SELECT id, username, password FROM administrateurs WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin) {
            // ici tu peux vérifier password_verify si tu stockes des hash
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: /admin.php?action=dashboard');
            exit;
        } else {
            $_SESSION['login_error'] = 'Nom d\'utilisateur incorrect';
            header('Location: /admin.php?action=login');
            exit;
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: /admin.php?action=login');
        exit;
    }
}