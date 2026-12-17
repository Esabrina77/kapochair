<?php

// Inclusion de la classe Produit requise pour le typage des paramètres
require_once __DIR__ . '/Produit.php';

/**
 * ==============================================================================
 * CLASSE Panier (TP 2 - Exercice 5)
 * ==============================================================================
 * 
 * CONCEPT CRUCIAL : Le passage par référence (l'esperluette &)
 * En PHP, par défaut, quand on passe un tableau à une fonction ou un constructeur,
 * PHP en fait une COPIE intégrale en mémoire.
 * Si le constructeur modifiait cette copie, la variable d'origine (notre $_SESSION['panier'])
 * ne serait PAS mise à jour !
 * 
 * Grâce à l'esperluette (&), on transmet l'adresse mémoire du tableau d'origine.
 * Ainsi, toute modification effectuée dans $this->quantites modifie DIRECTEMENT $_SESSION['panier'] !
 * 
 * PRINCIPE D'INVERSION DE DÉPENDANCE & TESTABILITÉ :
 * La classe Panier n'appelle JAMAIS $_SESSION directement.
 * Elle ne sait même pas que les données viennent d'une session ! Elle manipule juste
 * un tableau de quantités associant [ id_produit => quantite ].
 */
class Panier {

    /**
     * Référence vers le tableau des quantités : [ id_produit => quantite ]
     * Exemple : [ 1 => 2, 3 => 1 ] (2 fauteuils d'id 1 et 1 fauteuil d'id 3)
     */
    private array $quantites;

    /**
     * Le constructeur lie l'attribut $quantites à la variable passée en argument par référence.
     * 
     * @param array $quantites Référence vers le tableau de session (ex: $_SESSION['panier'])
     */
    public function __construct(array &$quantites) {
        // En affectant par référence (&$), $this->quantites et $_SESSION['panier']
        // désignent exactement le même espace en mémoire.
        $this->quantites = &$quantites;
    }

    /**
     * Ajoute un produit au panier ou incrémente sa quantité s'il s'y trouve déjà.
     * 
     * @param Produit $produit L'objet Produit à ajouter
     * @return void (ne renvoie rien)
     */
    public function ajouter(Produit $produit): void {
        $id = $produit->getId();

        // Si le produit existe déjà dans le panier, on incrémente sa quantité
        if (isset($this->quantites[$id])) {
            $this->quantites[$id]++;
        } else {
            // Sinon, on démarre sa quantité à 1
            $this->quantites[$id] = 1;
        }
    }

    /**
     * Retire un produit du panier ou décrémente sa quantité (Option TP 2 - Section 9).
     * 
     * @param int $produitId L'identifiant du produit à retirer
     * @return void
     */
    public function retirer(int $produitId): void {
        if (isset($this->quantites[$produitId])) {
            unset($this->quantites[$produitId]); // Supprime l'entrée du tableau
        }
    }

    /**
     * Renvoie un tableau structuré représentant chaque ligne du panier :
     * - l'objet Produit complet
     * - la quantité commandée
     * - le sous-total (prix * quantité)
     * 
     * @param Produit[] $produits Le catalogue complet (ou issu du ProduitRepository)
     * @return array Tableau de lignes, où chaque ligne est un tableau associatif
     */
    public function getLignes(array $produits): array {
        $lignes = [];

        // Pour associer rapidement les ids aux objets Produit, on peut indexer par ID
        $produitsParId = [];
        foreach ($produits as $produit) {
            $produitsParId[$produit->getId()] = $produit;
        }

        // On parcourt chaque produit présent dans le panier
        foreach ($this->quantites as $id => $quantite) {
            // Si le produit existe bien dans le catalogue
            if (isset($produitsParId[$id])) {
                $produit = $produitsParId[$id];
                $sousTotal = $produit->getPrix() * $quantite;

                $lignes[] = [
                    'produit'   => $produit,
                    'quantite'  => $quantite,
                    'sousTotal' => $sousTotal
                ];
            }
        }

        return $lignes;
    }

    /**
     * Calcule et renvoie le montant total général du panier en euros.
     * 
     * @param Produit[] $produits Le catalogue de produits
     * @return float Le total en euros
     */
    public function calculerTotal(array $produits): float {
        $total = 0.0;
        $lignes = $this->getLignes($produits);

        foreach ($lignes as $ligne) {
            $total += $ligne['sousTotal'];
        }

        return $total;
    }

    /**
     * Compte le nombre total d'articles physiques dans le panier (somme des quantités).
     * Utile pour afficher le badge sur l'icône du panier dans l'en-tête (Option TP 2 - Section 9).
     * 
     * @return int
     */
    public function getNombreArticles(): int {
        return array_sum($this->quantites);
    }
}
