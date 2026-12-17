<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/Utilisateur.php';

/**
 * ==============================================================================
 * CONTRÔLEUR AUTHENTIFICATION (AuthController)
 * ==============================================================================
 * 
 * Gère la connexion et la déconnexion des utilisateurs.
 */
class AuthController extends Controller {

    /** @var Utilisateur[] */
    private array $utilisateurs;

    public function __construct() {
        // Jeu de données de test (Exercice 2.2.2)
        $this->utilisateurs = [
            new Utilisateur(
                nom: "Dupont",
                prenom: "Jean",
                email: "jean.dupont@email.com",
                adresse: "12 Rue de la République, 75001 Paris",
                motDePasse: "azerty123"
            ),
            new Utilisateur(
                nom: "Martin",
                prenom: "Sophie",
                email: "sophie.martin@email.com",
                adresse: "45 Avenue des Fleurs, 69002 Lyon",
                motDePasse: "secret2026"
            ),
            new Utilisateur(
                nom: "Kaporal",
                prenom: "Alex",
                email: "alex@kapchair.com",
                adresse: "8 Rue de l'Innovation, 33000 Bordeaux",
                motDePasse: "adminpass"
            )
        ];
    }

    /**
     * Affiche le formulaire de connexion ou traite la soumission (POST).
     */
    public function connexion(): void {
        $messageErreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $emailSaisi = trim($_POST['email'] ?? '');
            $motDePasseSaisi = $_POST['mot_de_passe'] ?? '';

            $utilisateurTrouve = null;
            foreach ($this->utilisateurs as $u) {
                if ($u->getEmail() === $emailSaisi) {
                    $utilisateurTrouve = $u;
                    break;
                }
            }

            if ($utilisateurTrouve !== null && $utilisateurTrouve->verifierMotDePasse($motDePasseSaisi)) {
                // Succès : mémorisation en session
                $_SESSION['utilisateur'] = $utilisateurTrouve->getNomComplet();
                $_SESSION['utilisateur_email'] = $utilisateurTrouve->getEmail();
                $_SESSION['utilisateur_adresse'] = $utilisateurTrouve->getAdresse();

                $this->redirect('index.php?page=connexion');
            } else {
                $messageErreur = "Email ou mot de passe incorrect.";
            }
        }

        $this->render('auth/connexion', [
            'title' => 'Connexion — Kap Shop',
            'messageErreur' => $messageErreur
        ]);
    }

    /**
     * Déconnecte l'utilisateur et détruit ses données de session de compte.
     */
    public function deconnexion(): void {
        unset($_SESSION['utilisateur']);
        unset($_SESSION['utilisateur_email']);
        unset($_SESSION['utilisateur_adresse']);

        $this->redirect('index.php');
    }
}

