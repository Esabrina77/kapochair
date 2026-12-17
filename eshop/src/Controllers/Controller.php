<?php

/**
 * ==============================================================================
 * CONTRÔLEUR DE BASE (MVC)
 * ==============================================================================
 * 
 * Classe abstraite dont héritent tous les contrôleurs de l'application.
 * Elle factorise le moteur de rendu des vues et les méthodes utilitaires.
 */
abstract class Controller {

    /**
     * Génère la réponse HTML en injectant la vue demandée dans le layout global.
     * 
     * @param string $view Chemin de la vue relatif à src/Views/ (ex: 'catalogue/liste')
     * @param array $data Variables transmises à la vue
     */
    protected function render(string $view, array $data = []): void {
        // Transforme les clés du tableau associatif en variables accessibles dans la vue
        // Ex: ['produits' => $p] crée la variable $produits
        extract($data);

        // Démarre la temporisation de sortie pour capturer le HTML de la vue
        ob_start();
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("La vue '{$view}' est introuvable à l'emplacement : {$viewFile}");
        }

        require $viewFile;
        $content = ob_get_clean();

        // On injecte le contenu capturé dans le layout global
        require __DIR__ . '/../Views/layout.php';
    }

    /**
     * Redirige le navigateur vers une autre URL (pattern PRG).
     * 
     * @param string $url URL de redirection
     */
    protected function redirect(string $url): void {
        header("Location: {$url}");
        exit;
    }
}

