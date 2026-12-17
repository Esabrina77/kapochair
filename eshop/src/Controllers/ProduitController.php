<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/Produit.php';
require_once __DIR__ . '/../Models/ProduitRepository.php';

/**
 * ==============================================================================
 * CONTRÔLEUR PRODUIT (ProduitController)
 * ==============================================================================
 * 
 * Orchestre l'affichage du catalogue et le détail de chaque produit.
 */
class ProduitController extends Controller {

    private ProduitRepository $repository;

    public function __construct() {
        $this->repository = new ProduitRepository();
    }

    /**
     * Affiche la grille de tous les produits du catalogue.
     */
    public function catalogue(): void {
        $produits = $this->repository->tous();

        $this->render('catalogue/liste', [
            'title' => 'Catalogue — Kap Shop',
            'produits' => $produits
        ]);
    }

    /**
     * Affiche la fiche détaillée d'un produit par son ID.
     */
    public function detail(int $id): void {
        $produit = $this->repository->trouverParId($id);

        if ($produit === null) {
            http_response_code(404);
            $title = 'Produit introuvable — Kap Shop';
        } else {
            $title = $produit->getNom() . ' — Kap Shop';
        }

        $this->render('catalogue/detail', [
            'title' => $title,
            'produit' => $produit
        ]);
    }
}

