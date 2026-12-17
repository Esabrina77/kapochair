<?php

/**
 * ==============================================================================
 * CLASSE Utilisateur (TP 2 - Exercice 2)
 * ==============================================================================
 * 
 * CONCEPT : Modélisation d'un utilisateur du site
 * Cette classe permet de stocker les informations relatives à un client ou membre :
 * nom, prénom, email, adresse postale et mot de passe.
 * 
 * SÉCURITÉ : Pas de getter pour le mot de passe !
 * Notez bien qu'il n'y a PAS de méthode getMotDePasse().
 * On ne doit jamais pouvoir lire ou exposer un mot de passe de l'extérieur.
 * La classe fournit uniquement une méthode verifierMotDePasse() pour tester si
 * le mot de passe saisi correspond à celui enregistré.
 */
class Utilisateur {

    // --------------------------------------------------------------------------
    // ATTRIBUTS PRIVÉS
    // --------------------------------------------------------------------------
    private string $nom;
    private string $prenom;
    private string $email;
    private string $adresse;
    private string $motDePasse;

    // --------------------------------------------------------------------------
    // CONSTRUCTEUR
    // --------------------------------------------------------------------------
    /**
     * Initialise un nouvel utilisateur avec toutes ses coordonnées.
     * 
     * @param string $nom Nom de famille (ex: "Dupont")
     * @param string $prenom Prénom (ex: "Jean")
     * @param string $email Adresse email de connexion (ex: "jean.dupont@email.com")
     * @param string $adresse Adresse postale complète
     * @param string $motDePasse Mot de passe de l'utilisateur
     */
    public function __construct(
        string $nom,
        string $prenom,
        string $email,
        string $adresse,
        string $motDePasse
    ) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->adresse = $adresse;
        $this->motDePasse = $motDePasse;
    }

    // --------------------------------------------------------------------------
    // GETTERS
    // --------------------------------------------------------------------------

    /**
     * @return string Le nom de famille
     */
    public function getNom(): string {
        return $this->nom;
    }

    /**
     * @return string Le prénom
     */
    public function getPrenom(): string {
        return $this->prenom;
    }

    /**
     * @return string L'adresse email
     */
    public function getEmail(): string {
        return $this->email;
    }

    /**
     * @return string L'adresse physique
     */
    public function getAdresse(): string {
        return $this->adresse;
    }

    // --------------------------------------------------------------------------
    // MÉTHODES MÉTIER
    // --------------------------------------------------------------------------

    /**
     * Renvoie le prénom suivi d'un espace et du nom (ex: "Jean Dupont").
     * Cette méthode évite de devoir concaténer manuellement dans chaque page d'affichage.
     * 
     * @return string
     */
    public function getNomComplet(): string {
        return $this->prenom . " " . $this->nom;
    }

    /**
     * Compare le mot de passe fourni avec le mot de passe de l'utilisateur.
     * Renvoie true si les mots de passe sont identiques, false sinon.
     * 
     * @param string $motDePasseSaisi Le mot de passe entré dans le formulaire
     * @return bool
     */
    public function verifierMotDePasse(string $motDePasseSaisi): bool {
        // En PHP, l'opérateur === vérifie à la fois la valeur et le type.
        return $this->motDePasse === $motDePasseSaisi;
    }
}
