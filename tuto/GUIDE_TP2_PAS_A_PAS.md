# TP 2 — Guide Récapitulatif Pas à Pas & Questions d'Oral

Ce document résume l'intégralité du TP 2, exercice par exercice, avec les justifications de chaque choix de code et les réponses aux questions classiques posées par les professeurs lors des évaluations.

---

## Sommaire des Fichiers Réalisés

| Exercice | Fichiers impliqués | Rôle principal |
|---|---|---|
| **Exercice 1** | `src/Produit.php` & `public/index.php` | Modélisation d'un produit avec attributs privés et affichage dynamique du catalogue par boucle `foreach`. |
| **Exercice 2** | `src/Utilisateur.php`, `public/connexion.php` & `public/entete.php` | Modélisation utilisateur, formulaire POST, vérification mot de passe et affichage de l'état connecté en session. |
| **Exercice 3** | `src/ProduitRepository.php` & `public/produit.php` | Centralisation des données (pattern Repository), lecture de `$_GET['id']`, gestion du code HTTP 404 et fiche détaillée. |
| **Exercice 4** | Dossier `public/`, `src/` & `.htaccess` | Sécurisation de l'application en isolant les points d'entrée publics et en masquant le code source métier. |
| **Exercice 5** | `src/Panier.php` & `public/panier.php` | Panier persistant en session, manipulation par référence `&$quantites`, ajout via formulaires POST et calcul des totaux. |
| **Options 9** | `public/deconnexion.php` & boutons retirer | Déconnexion sécurisée, badge nombre d'articles dans l'en-tête, suppression d'un article du panier. |

---

## Exercice 1 — La classe Produit et le Catalogue

### 1.1. Dans `src/Produit.php`
- Trois attributs obligatoires `private int $id`, `private string $nom`, `private float $prix`.
- Un constructeur `public function __construct(...)` pour hydrater l'objet.
- Des getters `getId()`, `getNom()`, `getPrix()`.
- **Pourquoi `private` ?** Pour respecter le principe d'encapsulation : le code externe ne doit pas pouvoir corrompre l'état de l'objet (ex: changer le prix arbitrairement).

### 1.2. Dans `public/index.php`
- Inclusion avec `require_once __DIR__ . '/../src/Produit.php'`.
- Boucle `foreach ($produits as $produit)` pour générer dynamiquement les cartes de produits à partir des getters.

---

## Exercice 2 — La Connexion avec Utilisateur

### 2.1. Dans `src/Utilisateur.php`
- Attributs privés : `nom`, `prenom`, `email`, `adresse`, `motDePasse`.
- Méthode `getNomComplet(): string` qui concatène `$this->prenom . " " . $this->nom`.
- Méthode `verifierMotDePasse(string $motDePasse): bool` qui compare `$this->motDePasse === $motDePasse`.
- **Pourquoi pas de getter pour le mot de passe ?** Règle d'or de sécurité : un mot de passe ne doit jamais pouvoir être extrait de l'objet.

### 2.2. Dans `public/connexion.php`
- Démarre la session : `session_start()`.
- Tableau de test de 3 utilisateurs.
- Si requête `POST` : recherche de l'email et appel de `verifierMotDePasse()`.
  - Si valide : `$_SESSION['utilisateur'] = $utilisateur->getNomComplet();`
  - Si invalide : Message d'erreur générique `Email ou mot de passe incorrect.` (pour ne pas indiquer à un attaquant si l'email existe).

### 2.3. Dans `public/entete.php`
- Condition d'affichage :
  ```php
  <?php if (isset($_SESSION['utilisateur'])): ?>
    <span>Connecté en tant que <?= htmlspecialchars($_SESSION['utilisateur']) ?></span>
    <a href="deconnexion.php">(Déconnexion)</a>
  <?php else: ?>
    <a href="connexion.php">Se connecter</a>
  <?php endif; ?>
  ```

---

## Exercice 3 — La Fiche Produit et ProduitRepository

### 3.1. Dans `src/ProduitRepository.php`
- Contient la liste des produits dans `$this->produits`.
- Méthode `tous(): array` retourne tous les produits.
- Méthode `trouverParId(int $id): ?Produit` parcourt les produits et retourne l'instance ou `null`.
- **Pourquoi ce pattern ?** Découplage : si demain les produits viennent d'une base MySQL (TP 4), seule cette classe sera modifiée ; le catalogue et la fiche produit n'auront pas besoin de changer !

### 3.2. Dans `public/produit.php`
- Récupération de l'identifiant dans l'URL : `$id = (int)($_GET['id'] ?? 0);`
- Si le produit est introuvable (`$produit === null`) :
  - `http_response_code(404);`
  - Affichage d'un message d'erreur avec lien vers le catalogue.
- Si le produit existe : affichage de la fiche complète avec nom, prix, photo et bouton d'ajout au panier.

---

## Exercice 4 — Isolation dans `public/`

- Tout ce que le navigateur doit pouvoir demander (`index.php`, `connexion.php`, `produit.php`, `panier.php`, `assets/`) est placé dans `public/`.
- Le dossier `src/` reste en dehors de `public/`.
- Le fichier `.htaccess` à la racine redirige toutes les requêtes vers `public/`.
- **Test de sécurité :** Si on tente d'accéder à `http://localhost:8000/eshop/src/Utilisateur.php`, le serveur répond désormais `404 Not Found`.

---

## Exercice 5 — Le Panier en Session

### 5.1. Dans `src/Panier.php`
- Constructeur avec esperluette :
  ```php
  public function __construct(private array &$quantites) {}
  ```
- **Pourquoi le `&` est capital ?** Sans l'esperluette, PHP créerait une copie locale de `$_SESSION['panier']`. Toute modification dans le panier serait perdue à la fin du script. Avec le `&`, toute action modifie directement la session du visiteur.
- La classe `Panier` ne fait AUCUN appel direct à `$_SESSION` : elle est 100% autonome et testable.

### 5.2. Dans `public/panier.php`
- Initialisation : `$_SESSION['panier'] ??= [];`
- Instanciation : `$panier = new Panier($_SESSION['panier']);`
- Si POST : ajout ou suppression, puis redirection `header("Location: panier.php"); exit;` (pattern Post/Redirect/Get pour éviter les doublons lors d'un rafraîchissement F5).
- Affichage du récapitulatif avec quantités, sous-totaux et total général.

---

## Questions Types de Soutenance / Oral

### Q1 : Pourquoi doit-on appeler `session_start()` tout en haut du fichier ?
> **Réponse :** `session_start()` doit envoyer un cookie HTTP (`PHPSESSID`) au navigateur dans les en-têtes HTTP. En protocole HTTP, les en-têtes doivent impérativement être transmis avant le corps du document (HTML). Si du HTML ou un espace est envoyé avant, PHP ne peut plus envoyer d'en-tête et génère une erreur *"headers already sent"*.

### Q2 : Quelle est la différence entre `$_GET` et `$_POST` ?
> **Réponse :** `$_GET` transmet les données en clair dans l'URL (`?id=3`), ce qui est adapté aux recherches, filtres et liens bookmarkables. `$_POST` transmet les données dans le corps de la requête HTTP, invisible dans l'URL, ce qui est obligatoire pour les mots de passe et les actions modifiant des données (connexion, ajout au panier).

### Q3 : Pourquoi avoir utilisé `htmlspecialchars()` ?
> **Réponse :** C'est la protection essentielle contre les failles XSS (Cross-Site Scripting). Elle neutralise les caractères réservés comme `<` et `>` saisis par les utilisateurs pour empêcher qu'un script malveillant JavaScript ne soit injecté et exécuté par le navigateur.

### Q4 : Pourquoi le constructeur de `Panier` prend un tableau par référence `&$quantites` ?
> **Réponse :** En PHP, les tableaux sont passés par valeur (copie). Si on ne mettait pas l'esperluette `&`, le panier manipulerait une copie temporaire et `$_SESSION['panier']` resterait vide d'une page à l'autre. La référence permet de manipuler directement l'adresse mémoire du tableau de session.
