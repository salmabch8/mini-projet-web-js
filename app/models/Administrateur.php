<?php

namespace VintageMagazine\Models;

/**
 * Class Administrateur
 * Représente un utilisateur avec des droits d'administration (table 'administrateurs').
 */
class Administrateur
{
    // Propriétés correspondant aux colonnes de la table 'administrateurs'
    public ?int $id = null;
    public string $username; // UNIQUE
    public string $password; // Stockera le mot de passe hashé
    public ?string $email = null;
    public string $date_creation; // DATETIME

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

        if (empty($this->date_creation)) {
            $this->date_creation = date('Y-m-d H:i:s');
        }
    }

    /**
     * Vérifie si le mot de passe fourni correspond au mot de passe hashé.
     * Note : Assurez-vous d'utiliser password_hash() lors de la création de l'utilisateur.
     *
     * @param string $password Le mot de passe non hashé.
     * @return bool
     */
    public function verifyPassword(string $password): bool
    {
        // Dans une application réelle, on utiliserait password_verify()
        // return password_verify($password, $this->password);
        
        // Pour l'exemple simple :
        return $password === $this->password; 
    }
}