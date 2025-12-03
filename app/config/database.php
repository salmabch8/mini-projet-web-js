<?php
/**
 * Configuration de la base de données
 * 
 * IMPORTANT : Modifiez ces valeurs selon votre configuration WAMP
 */

// Paramètres de connexion
define('DB_HOST', 'localhost');
define('DB_NAME', 'vintage_magazine');
define('DB_USER', 'root');        // Par défaut dans WAMP
define('DB_PASS', '');            // Par défaut vide dans WAMP
define('DB_CHARSET', 'utf8mb4');

/**
 * Classe Database - Gestion de la connexion à la base de données
 */
class Database {
    private static $instance = null;
    private $connection;

    /**
     * Constructeur privé (pattern Singleton)
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    /**
     * Obtenir l'instance unique de la connexion
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtenir la connexion PDO
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Empêcher la duplication de l'instance
     */
    private function __clone() {}
    
    /**
     * Empêcher la désérialisation
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

/**
 * Fonction helper pour obtenir la connexion
 */
function getDB() {
    return Database::getInstance()->getConnection();
}
