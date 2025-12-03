<?php

namespace VintageMagazine\Models;

/**
 * Class Commentaire
 * Représente un commentaire lié à un article (table 'commentaires').
 */
class Commentaire
{
    // Propriétés correspondant aux colonnes de la table 'commentaires'
    public ?int $id = null;
    public int $article_id; // Clé étrangère vers Article
    public string $auteur = 'Anonyme';
    public string $contenu;
    public string $date_commentaire; // DATETIME
    public int $approuve = 1; // TINYINT(1) - 1 par défaut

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

        if (empty($this->date_commentaire)) {
            $this->date_commentaire = date('Y-m-d H:i:s');
        }
    }
}