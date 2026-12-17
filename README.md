 

# 🛒 TP 2 Web Dev — E-Shop PHP & Panier en Session

Bienvenue sur le projet **E-Shop (KAPOCHAIR)** développé en **PHP Objet** et conteneurisé avec **Docker** / compatible **XAMPP**.
Ce projet implémente l'ensemble des exercices du **TP 2 : Catalogue en PHP et panier en session**.

---

## 📋 Table des matières

1. [Fonctionnalités du projet](#-fonctionnalités-du-projet)
2. [Lancement rapide (Docker / XAMPP)](#-lancement-rapide)
3. [Architecture du code (`src/` vs `public/`)](#-architecture-du-code)
4. [Identifiants de test pour la connexion](#-identifiants-de-test)
5. [Comment ajouter un nouveau produit](#-comment-ajouter-un-nouveau-produit)
6. [Tutos &amp; Fiches de révision pour les oraux](#-tutos--fiches-de-révision)
7. [Concepts clés de PHP abordés](#-concepts-clés-de-php-abordés)

---

## ✨ Fonctionnalités du projet

- 🛋️ **Landing Page vitrine (`index.php`)** : Présentation haut de gamme de la marque et bouton vers le catalogue.
- 📦 **Catalogue dynamique (`catalogue.php`)** : Généré entièrement en PHP orienté objet avec la classe `Produit`.
- 🔍 **Fiche produit détaillée (`produit.php?id=...`)** : Affichage dynamique selon l'identifiant URL avec gestion propre de l'erreur **HTTP 404 (Produit introuvable)**.
- 🛍️ **Panier persistant en session (`panier.php`)** :
  - Ajout d'articles depuis le catalogue ou la fiche produit.
  - Calcul automatique des sous-totaux et du total général.
  - Possibilité de retirer un article.
  - Badge dynamique dans l'en-tête affichant le nombre d'articles dans le panier.
- 🔐 **Système d'authentification (`connexion.php` / `deconnexion.php`)** :
  - Classe `Utilisateur` (mot de passe sécurisé sans getter).
  - Traitement sécurisé en méthode `POST`.
  - Maintien de l'état connecté dans l'en-tête (`entete.php`) sur l'ensemble du site.
- 🛡️ **Sécurité & Architecture (`.htaccess`)** :
  - Dossier `src/` (code métier) rendu inaccessible depuis le web (erreur 404 automatique en cas d'accès direct).
  - Protection contre les failles XSS via `htmlspecialchars()`.

---

## 🚀 Lancement rapide

### Option 1 : Avec Docker (Recommandé)

1. Ouvrez un terminal dans le dossier du projet :
   ```bash
   docker compose up
   ```
2. Ouvrez votre navigateur sur :
   👉 **[http://localhost:8000/eshop/](http://localhost:8000/eshop/)**
   _(ou simplement [http://localhost:8000/](http://localhost:8000/))_

### Option 2 : Avec XAMPP (Windows)

1. Placez le dossier `eshop` dans `C:\xampp\htdocs\`.
2. Démarrez le module **Apache** depuis le panneau de contrôle XAMPP.
3. Rendez-vous sur :
   👉 **`http://localhost/eshop/`**

---

## 🗂️ Architecture du code

Le projet respecte scrupuleusement la séparation demandée dans l'exercice 4 :

```text
init-php/
├── docker-compose.yml              # Configuration Docker (PHP 8.2 Apache sur le port 8000)
├── README.md                       # Cette documentation
├── tuto/                           # 📚 Guides et tutoriels complets pour réviser
│   ├── 01_bases_php_syntaxe.md
│   ├── 02_programmation_orientee_objet.md
│   ├── 03_superglobales_et_formulaires.md
│   ├── 04_sessions_connexion_panier.md
│   ├── 05_architecture_et_securite.md
│   └── GUIDE_TP2_PAS_A_PAS.md     # Questions types posées par les profs et réponses
│
└── eshop/
    ├── .htaccess                   # Redirection interne vers public/ et blocage de src/
    │
    ├── src/                        # 🔒 CODE MÉTIER PRIVÉ (classes PHP)
    │   ├── Produit.php             # Modèle d'un produit (id, nom, prix, getters)
    │   ├── Utilisateur.php         # Modèle utilisateur (authentification sécurisée)
    │   ├── ProduitRepository.php   # Centralisation et dépôt des produits (tous, trouverParId)
    │   └── Panier.php              # Gestion métier du panier (passage par référence &$quantites)
    │
    └── public/                     # 🌐 RACINE WEB PUBLIQUE
        ├── index.php               # Landing Page d'accueil
        ├── catalogue.php           # Catalogue complet des articles
        ├── produit.php             # Fiche détaillée avec gestion 404
        ├── connexion.php           # Formulaire de login et persistance en session
        ├── deconnexion.php         # Déconnexion et nettoyage de session
        ├── panier.php              # Gestion du panier et récapitulatif
        ├── entete.php              # Navbar commune incluse avec include
        └── assets/                 # Ressources statiques
            ├── css/                # Feuilles de styles (global.css, catalogue.css, index.css)
            ├── icons/              # Icônes de l'interface
            └── articles/           # Photos des produits de la boutique
```

---

## 🔑 Identifiants de test

Trois comptes utilisateurs sont préconfigurés dans `connexion.php` pour tester l'authentification :

| Utilisateur       | Adresse Email             | Mot de passe | Rôle           |
| ----------------- | ------------------------- | ------------ | -------------- |
| **Jean Dupont**   | `jean.dupont@email.com`   | `azerty123`  | Client         |
| **Sophie Martin** | `sophie.martin@email.com` | `secret2026` | Client         |
| **Alex Kaporal**  | `alex@kapchair.com`       | `adminpass`  | Administrateur |

---

## ➕ Comment ajouter un nouveau produit ?

Grâce au pattern **Repository**, l'ajout d'un produit ne nécessite **aucune modification de code HTML** :

1. Déposez votre image dans :`eshop/public/assets/articles/votre_image.jpg`
2. Ouvrez le fichier **[`eshop/src/ProduitRepository.php`](eshop/src/ProduitRepository.php)** et ajoutez votre produit dans le tableau `$this->produits` :
   ```php
   new Produit(
       id: 11,
       nom: "Mon Nouveau Fauteuil",
       prix: 249.00,
       description: "Description élégante et détaillée du produit.",
       image: "assets/articles/votre_image.jpg"
   ),
   ```
3. Sauvegardez : il apparaît **automatiquement** dans le catalogue, sur sa fiche dédiée `produit.php?id=11` et peut être ajouté au panier !

---

## 📚 Tutos & Fiches de révision

Si vous débutez en PHP ou souhaitez préparer l'oral de soutenance, consultez le dossier **[`tuto/`](tuto/)** :

- **[01. Les Bases et la Syntaxe](tuto/01_bases_php_syntaxe.md)** : Variables `$`, types, tableaux associatifs, boucle `foreach`.
- **[02. La POO en PHP](tuto/02_programmation_orientee_objet.md)** : Classes, attributs `private`, constructeur `__construct`, getters et le passage par référence `&`.
- **[03. Superglobales et Sécurité](tuto/03_superglobales_et_formulaires.md)** : `$_GET`, `$_POST`, protection contre les failles XSS avec `htmlspecialchars()`.
- **[04. Les Sessions](tuto/04_sessions_connexion_panier.md)** : Règle d'or de `session_start()`, fonctionnement des cookies de session et panier.
- **[05. Architecture et Sécurité](tuto/05_architecture_et_securite.md)** : Pourquoi isoler dans `public/` et comment fonctionne le `.htaccess`.
- **[GUIDE RÉCAPITULATIF &amp; QUESTIONS D&#39;ORAL](tuto/GUIDE_TP2_PAS_A_PAS.md)** : Résumé complet exercice par exercice avec **les questions types posées par les profs et leurs réponses idéales**.

---

## 💡 Concepts clés de PHP à retenir

- **`session_start()`** : Doit toujours être appelé en toute première ligne avant le moindre caractère HTML ou espace vide.
- **`htmlspecialchars()`** : Indispensable pour toute variable affichée issue d'un formulaire ou d'une session afin de bloquer les attaques XSS.
- **Passage par référence `&$quantites`** : Utilisé dans `Panier.php` pour que l'objet modifie directement le tableau `$_SESSION['panier']` sans en faire une copie temporaire.
- **Pattern PRG (Post/Redirect/Get)** : Après un formulaire POST (ex: ajout au panier), on redirige avec `header('Location: ...'); exit;` pour éviter les doublons si l'utilisateur appuie sur F5.
