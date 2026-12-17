<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/Produit.php';
require_once __DIR__ . '/../Models/ProduitRepository.php';
require_once __DIR__ . '/../Models/Panier.php';

/**
 * ==============================================================================
 * CONTRÔLEUR PANIER (PanierController)
 * ==============================================================================
 * 
 * Gère l'affichage du panier, ainsi que les ajouts et suppressions d'articles.
 */
class PanierController extends Controller {

    private ProduitRepository $repository;
    private Panier $panier;

    public function __construct() {
        // Initialisation de la session du panier par référence
        $_SESSION['panier'] ??= [];
        $this->repository = new ProduitRepository();
        $this->panier = new Panier($_SESSION['panier']);
    }

    /**
     * Affiche le récapitulatif du panier.
     */
    public function index(): void {
        $catalogue = $this->repository->tous();
        $lignesPanier = $this->panier->getLignes($catalogue);
        $totalGeneral = $this->panier->calculerTotal($catalogue);

        $this->render('panier/index', [
            'title' => 'Votre Panier — Kap Shop',
            'lignesPanier' => $lignesPanier,
            'totalGeneral' => $totalGeneral
        ]);
    }

    /**
     * Traite l'ajout d'un produit (en méthode POST).
     */
    public function ajouter(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produitId = isset($_POST['produit_id']) ? (int)$_POST['produit_id'] : 0;
            $produit = $this->repository->trouverParId($produitId);

            if ($produit !== null) {
                $this->panier->ajouter($produit);
            }
        }

        // Redirection PRG (Post/Redirect/Get)
        $this->redirect('index.php?page=panier');
    }

    /**
     * Traite le retrait d'un produit du panier.
     */
    public function retirer(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $produitId = isset($_POST['produit_id']) ? (int)$_POST['produit_id'] : 0;
            $this->panier->retirer($produitId);
        }

        $this->redirect('index.php?page=panier');
    }
}

