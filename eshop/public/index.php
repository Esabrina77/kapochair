<?php
/**
 * ==============================================================================
 * FRONT CONTROLLER & ROUTEUR (public/index.php)
 * ==============================================================================
 * 
 * En architecture MVC, le Front Controller est l'unique point d'entrée de l'application.
 * 1. Il démarre la session.
 * 2. Il charge les contrôleurs nécessaires.
 * 3. Il analyse la requête ($_GET['page'] ou $_GET['route']).
 * 4. Il délègue l'exécution de la requête au bon Contrôleur et à la bonne Action.
 */

session_start();

// Chargement des contrôleurs
require_once __DIR__ . '/../src/Controllers/HomeController.php';
require_once __DIR__ . '/../src/Controllers/ProduitController.php';
require_once __DIR__ . '/../src/Controllers/PanierController.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';

// Détermination de la page / route demandée (par défaut : 'home')
$page = $_GET['page'] ?? $_GET['route'] ?? 'home';

// Aiguillage vers les contrôleurs
switch ($page) {
    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

    case 'catalogue':
        $controller = new ProduitController();
        $controller->catalogue();
        break;

    case 'produit':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $controller = new ProduitController();
        $controller->detail($id);
        break;

    case 'panier':
        $controller = new PanierController();
        $controller->index();
        break;

    case 'panier-ajouter':
        $controller = new PanierController();
        $controller->ajouter();
        break;

    case 'panier-retirer':
        $controller = new PanierController();
        $controller->retirer();
        break;

    case 'connexion':
        $controller = new AuthController();
        $controller->connexion();
        break;

    case 'deconnexion':
        $controller = new AuthController();
        $controller->deconnexion();
        break;

    default:
        // Cas d'une route inconnue (Code HTTP 404)
        http_response_code(404);
        require_once __DIR__ . '/../src/Controllers/Controller.php';
        // Affiche une page 404 propre dans le layout
        $errorController = new class extends Controller {
            public function error404(): void {
                $this->render('catalogue/detail', [
                    'title' => 'Page introuvable (404) — Kap Shop',
                    'produit' => null
                ]);
            }
        };
        $errorController->error404();
        break;
}
