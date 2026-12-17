<?php

require_once __DIR__ . '/Controller.php';

/**
 * ==============================================================================
 * CONTRÔLEUR D'ACCUEIL (HomeController)
 * ==============================================================================
 * 
 * Gère l'affichage de la page vitrine (Landing Page).
 */
class HomeController extends Controller {

    public function index(): void {
        $this->render('home/index', [
            'title' => 'Kap Shop — Collection Exclusive'
        ]);
    }
}

