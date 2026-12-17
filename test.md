Listed directory tuto
Viewed 05_architecture_et_securite.md:1-78
Viewed GUIDE_TP2_PAS_A_PAS.md:1-119

Pour passer votre projet en architecture **MVC (Modèle - Vue - Contrôleur)** propre et professionnelle, voici le guide pas à pas adapté à ce que vous avez déjà réalisé.

---

### 1. Où en êtes-vous aujourd'hui ?

Actuellement, votre projet est à mi-chemin :

- **Modèle (M)** : ✅ Vous l'avez déjà ! Vos classes [Produit.php](file:///c:/Users/kapor/Documents/COURS/ISEN3/WEB_DEV/init-php/eshop/src/Produit.php), [ProduitRepository.php](file:///c:/Users/kapor/Documents/COURS/ISEN3/WEB_DEV/init-php/eshop/src/ProduitRepository.php), [Panier.php](file:///c:/Users/kapor/Documents/COURS/ISEN3/WEB_DEV/init-php/eshop/src/Panier.php) et [Utilisateur.php](file:///c:/Users/kapor/Documents/COURS/ISEN3/WEB_DEV/init-php/eshop/src/Utilisateur.php) constituent déjà le modèle de données et la logique métier.
- **Contrôleur (C) & Vue (V)** : ❌ Ils sont actuellement **mélangés** dans vos scripts de `public/` ([catalogue.php](file:///c:/Users/kapor/Documents/COURS/ISEN3/WEB_DEV/init-php/eshop/public/catalogue.php), [produit.php](file:///c:/Users/kapor/Documents/COURS/ISEN3/WEB_DEV/init-php/eshop/public/produit.php), [panier.php](file:///c:/Users/kapor/Documents/COURS/ISEN3/WEB_DEV/init-php/eshop/public/panier.php)). Ces fichiers lisent `$_GET`/`$_POST`, manipulent les objets ET affichent du HTML en même temps.

---

### 2. L'arborescence cible en MVC

Voici l'organisation recommandée pour votre dossier `eshop/` :

```text
eshop/
├── .htaccess                   <-- Redirige TOUT vers public/index.php
├── config/                     <-- Configuration (DB, constantes si besoin)
├── src/                        <-- CODE MÉTIER (privé)
│   ├── Controllers/            <-- [C] Reçoivent les requêtes et préparent les données
│   │   ├── ProduitController.php  (catalogue, fiche produit)
│   │   ├── PanierController.php   (affichage, ajout, suppression)
│   │   └── AuthController.php     (connexion, déconnexion)
│   │
│   ├── Models/                 <-- [M] Données et logique métier (déjà faits !)
│   │   ├── Produit.php
│   │   ├── ProduitRepository.php
│   │   ├── Panier.php
│   │   └── Utilisateur.php
│   │
│   └── Views/                  <-- [V] Fichiers d'affichage HTML purs
│       ├── layout.php          (Structure HTML globale : <head>, menu, footer)
│       ├── catalogue/
│       │   ├── liste.php       (Grille des produits)
│       │   └── detail.php      (Fiche produit)
│       ├── panier/
│       │   └── index.php       (Tableau récapitulatif du panier)
│       └── auth/
│           └── connexion.php   (Formulaire de connexion)
│
└── public/                     <-- SEUL DOSSIER EXPOSÉ AU WEB
    ├── index.php               <-- LE FRONT CONTROLLER (Point d'entrée unique)
    └── assets/                 <-- Fichiers statiques (css, images, js)
```

---

### 3. Le cycle de vie d'une requête en MVC

```mermaid
sequenceDiagram
    autonumber
    actor U as Navigateur (Utilisateur)
    participant R as public/index.php (Routeur)
    participant C as ProduitController
    participant M as ProduitRepository
    participant V as Views/catalogue/liste.php

    U->>R: Requête GET /catalogue
    R->>C: Appelle la méthode index()
    C->>M: $repo->tous()
    M-->>C: Retourne array de Produit
    C->>V: Transmet les $produits à la vue
    V-->>U: Réponse HTML générée
```

---

### 4. Le plan d'action pas à pas

#### Étape 1 : Le point d'entrée unique (`public/index.php`) et le Routeur

Toutes les requêtes passent par `index.php`. Il lit l'URL ou un paramètre (par exemple `?route=catalogue` ou l'URI) pour savoir quel contrôleur appeler.

- Si la route n'existe pas : il affiche une erreur 404 propre !

#### Étape 2 : Créer les Contrôleurs dans `src/Controllers/`

Exemple pour `ProduitController.php` :

- `catalogue()` : instancie `ProduitRepository`, récupère les produits, et fait un `require` de la vue catalogue en lui passant les variables.
- `fiche(int $id)` : cherche le produit via `$repo->trouverParId($id)`. S'il n'existe pas, renvoie un code HTTP 404, sinon charge la vue fiche.

#### Étape 3 : Nettoyer les Vues dans `src/Views/`

Une vue ne contient **aucune logique métier** :

- Pas d'accès direct à la base de données ou aux repositories.
- Pas de `$_GET` ou `$_POST`.
- Uniquement de l'affichage avec des boucles simples `foreach` et `htmlspecialchars()`.

#### Étape 4 : Le fichier `.htaccess`

Il redirige toutes les URLs transparentement vers `public/index.php`.

---

### Par quoi voulez-vous commencer ?

1. **Créer le Routeur et le Front Controller (`public/index.php`)** ?
2. **Migrer la page Catalogue en Contrôleur + Vue pour tester le concept** ?
3. **Mettre en place la nouvelle structure de dossiers (`Models`, `Controllers`, `Views`)** ?
