<?php

/**
 * ==============================================================================
 * CLASSE Produit (TP 2 - Exercice 1)
 * ==============================================================================
 * 
 * CONCEPT : Qu'est-ce qu'une classe en PHP ?
 * Une classe est un "moule" ou un plan de fabrication. Elle définit les caractéristiques
 * (attributs / propriétés) et les comportements (méthones) que possédera chaque objet créé.
 * 
 * CONCEPT : Encapsulation (private vs public)
 * Les attributs sont déclarés "private" pour protéger les données : ils ne peuvent
 * pas être modifiés directement depuis l'extérieur de la classe (ex: $produit->prix = -10).
 * Pour y accéder, on fournit des méthodes publiques appelées "getters" (accesseurs).
 */
class Produit {

    // --------------------------------------------------------------------------
    // ATTRIBUTS (PROPRIÉTÉS)
    // --------------------------------------------------------------------------
    // "private" signifie que ces variables ne sont accessibles qu'à l'intérieur
    // des accolades de cette classe.
    private int $id;
    private string $nom;
    private float $prix;

    // Attributs complémentaires pour enrichir le catalogue (images et description)
    private string $description;
    private string $image;

    // --------------------------------------------------------------------------
    // CONSTRUCTEUR
    // --------------------------------------------------------------------------
    /**
     * Le constructeur est une fonction magique (commence par __).
     * Elle est automatiquement exécutée dès qu'on fait un "new Produit(...)".
     * Son rôle est d'initialiser les attributs de la nouvelle instance.
     * 
     * @param int $id Identifiant unique du produit (ex: 1, 2, 3)
     * @param string $nom Nom du produit (ex: "Fauteuil Scarface")
     * @param float $prix Prix en euros (ex: 189.00)
     * @param string $description Description détaillée (optionnelle)
     * @param string $image Chemin vers l'image du produit (optionnel)
     */
    public function __construct(
        int $id,
        string $nom,
        float $prix,
        string $description = "",
        string $image = "assets/articles/produit1.avif"
    ) {
        // $this fait référence à l'objet actuellement en cours de création.
        // On affecte les valeurs reçues en paramètres aux attributs de l'objet.
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
        $this->description = $description;
        $this->image = $image;
    }

    // --------------------------------------------------------------------------
    // GETTERS (ACCESSEURS)
    // --------------------------------------------------------------------------
    // Fonctions "public" qui permettent de lire les attributs "private" depuis l'extérieur.

    /**
     * Retourne l'identifiant unique du produit
     * @return int
     */
    public function getId(): int {
        return $this->id;
    }

    /**
     * Retourne le nom du produit
     * @return string
     */
    public function getNom(): string {
        return $this->nom;
    }

    /**
     * Retourne le prix du produit
     * @return float
     */
    public function getPrix(): float {
        return $this->prix;
    }

    /**
     * Retourne la description du produit
     * @return string
     */
    public function getDescription(): string {
        return $this->description;
    }

    /**
     * Retourne le chemin de l'image du produit
     * @return string
     */
    public function getImage(): string {
        return $this->image;
    }
}
