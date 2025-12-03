<?php

namespace VintageMagazine\Models;

/**
 * Class Like
 * Représente un "J'aime" attribué à un article (table 'likes').
 */
class Like
{
    // Propriétés correspondant aux colonnes de la table 'likes'
    public ?int $id = null;
    public int $article_id; // Clé étrangère vers Article
    public ?string $ip_address = null; // Adresse IP de l'utilisateur
    public string $date_like; // DATETIME

    /**
     * @param array $data Données d'hydratation.
     */
    public function __construct(array $data = []) 
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
        
        if (empty($this->date_like)) {
            $this->date_like = date('Y-m-d H:i:s');
        }
    }
}