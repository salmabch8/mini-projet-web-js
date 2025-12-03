<?php


/**
 * Class Article
 * Représente un article de blog stocké dans la table 'articles'.
 */
class Article
{
    // Propriétés correspondant aux colonnes de la table 'articles'
    public ?int $id = null;
    public string $titre;
    public string $categorie;
    public string $contenu;
    public string $extrait;
    public ?string $image_url = null;
    public string $auteur = 'Admin';
    public string $date_publication; // DATETIME, stocké en string ou DateTime objet
    public ?string $date_modification = null; // DATETIME NULL
    public string $statut = 'publie'; // ENUM('brouillon', 'publie')

    // Note : Dans un modèle réel, vous ajouteriez ici des méthodes 
    // pour interagir avec la base de données (ex: save(), findById(), getComments()).
    
    /**
     * Constructeur pour initialiser les propriétés.
     * @param array $data Les données d'article à hydrater.
     */
    public function __construct(array $data = []) 
    {
        // Hydratation : permet d'initialiser l'objet avec des données du tableau
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }

        // Assure que la date de publication est définie par défaut
        if (empty($this->date_publication)) {
            $this->date_publication = date('Y-m-d H:i:s');
        }
    }
}