<?php

// Inclusion de la définition de la classe Produit pour pouvoir instancier des objets Produit
require_once __DIR__ . '/Produit.php';

/**
 * ==============================================================================
 * CLASSE ProduitRepository (TP 2 - Exercice 3)
 * ==============================================================================
 * 
 * CONCEPT : Le pattern "Repository" (Dépôt)
 * En génie logiciel, un "Repository" est une classe dont le rôle unique est de gérer
 * l'accès aux données (rechercher, lister, filtrer les entités).
 * 
 * AVANTAGE : Centralisation !
 * Plutôt que de redéfinir le tableau des produits dans index.php, dans produit.php
 * et dans panier.php, on centralise tout ici.
 * Plus tard (au TP 4), le code ira chercher les données dans une base de données MySQL
 * au lieu d'un tableau codé en dur, et le reste du site n'aura presque pas besoin de changer !
 */
class ProduitRepository {

    /**
     * Tableau privé contenant toutes les instances de Produit.
     * @var Produit[]
     */
    private array $produits;

    /**
     * Le constructeur initialise la liste des produits disponibles dans la boutique.
     */
    public function __construct() {
        // On remplit le tableau avec 6 produits représentatifs de notre boutique
        $this->produits = [

            new Produit(
                id: 6,
                nom: "Fauteuil Gazou",
                prix: 489.00,
                description: "Un fauteuil velours de caractère aux finitions métalliques dorées pour sublimer votre intérieur.",
                image: "assets/articles/test.jpg"
            ),
            new Produit(
                id: 10,
                nom: "Roh Roh",
                prix: 37.50,
                description: "Pour les fadas de la fiestas, un canapé qui sent bon le Alkohol et la sueur. 37.5% d'alcool!",
                image: "assets/articles/gabriel.png"
            ),
            new Produit(
                id: 7,
                nom: "Collection PORTA\"I\"L",
                prix: 1999.00,
                description: "Plus qu'un meuble, un symbole du luxe et de l'art contemporain. Création exclusive.",
                image: "assets/articles/portal.jpg"
            ),
            new Produit(
                id: 1,
                nom: "Fauteuil Scarface",
                prix: 189.00,
                description: "L'un des fauteuils les plus emblématiques de notre collection. Design sobre, assise ultra confortable en cuir végan.",
                image: "assets/articles/produit1.avif"
            ),
            new Produit(
                id: 2,
                nom: "Fauteuil Bop l'éponge",
                prix: 149.00,
                description: "Un fauteuil confortable et stylé, parfait pour votre salon moderne ou votre espace détente.",
                image: "assets/articles/produit2.avif"
            ),
            new Produit(
                id: 3,
                nom: "Fauteuil Natura",
                prix: 79.00,
                description: "Confort et élégance dans un design scandinave épuré en bois naturel et tissu respirant.",
                image: "assets/articles/produit3.avif"
            ),
            new Produit(
                id: 4,
                nom: "Fauteuil MJ",
                prix: 199.00,
                description: "Confort suprême et lignes courbées modernes pour une immersion totale dans vos moments de lecture.",
                image: "assets/articles/produit4.avif"
            ),
            new Produit(
                id: 5,
                nom: "Canapé Marion Sucré",
                prix: 299.00,
                description: "Le canapé élégant et spacieux que tout le monde s'arrache. Tissu doux et assise moelleuse.",
                image: "assets/articles/marion.jpg"
            )
        ];
    }

    /**
     * Renvoie la liste complète de tous les produits du catalogue.
     * 
     * @return Produit[] Tableau contenant tous les objets Produit
     */
    public function tous(): array {
        return $this->produits;
    }

    /**
     * Recherche un produit précis par son identifiant unique.
     * 
     * CONCEPT : Le type de retour nullable "?Produit"
     * Le point d'interrogation (?Produit) signifie que cette fonction renvoie :
     * SOIT une instance de Produit (si trouvé)
     * SOIT la valeur null (si aucun produit ne correspond à cet id).
     * 
     * @param int $id Identifiant du produit cherché
     * @return Produit|null
     */
    public function trouverParId(int $id): ?Produit {
        foreach ($this->produits as $produit) {
            if ($produit->getId() === $id) {
                return $produit;
            }
        }

        return null;
    }
}
