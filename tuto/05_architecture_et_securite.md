# Guide Débutant PHP : Architecture et Sécurité (Le dossier `public/`)

L'Exercice 4 du TP aborde une règle fondamentale de sécurité en développement web : **la séparation entre le code public et le code privé**.

---

## 1. Le Problème sous XAMPP / Apache par défaut

Dans un serveur web classique (XAMPP ou conteneur Docker), tout fichier placé dans le dossier racine peut être demandé par n'importe qui sur Internet :
`http://localhost/eshop/src/Utilisateur.php`

### Pourquoi est-ce dangereux ?
1. **Fichiers de classes inutiles en direct** : Un fichier comme `Utilisateur.php` ne contient que la définition de la classe, pas de HTML. L'appeler directement dans un navigateur affiche une page blanche inutile.
2. **Fuite d'informations critiques** : Dans une application réelle (dès le TP 4), le dossier `src/` ou `config/` contiendra les mots de passe de votre base de données, des clés d'API secrètes, etc. Si un pirate tape l'URL directement, il pourrait y accéder !

---

## 2. La Solution : Isoler dans un dossier `public/`

On sépare notre projet en deux univers distincts :

```
eshop/
├── .htaccess                 <-- Redirige automatiquement vers public/
├── src/                      <-- CODE PRIVÉ (inaccessible depuis le web)
│   ├── Produit.php
│   ├── ProduitRepository.php
│   ├── Utilisateur.php
│   └── Panier.php
│
└── public/                   <-- CODE PUBLIC (accessible par le navigateur)
    ├── index.php
    ├── produit.php
    ├── connexion.php
    ├── deconnexion.php
    ├── panier.php
    ├── entete.php
    └── assets/
        ├── css/
        ├── icons/
        └── articles/
```

### Comment `public/` accède à `src/` ?
Les scripts PHP dans `public/` utilisent `require_once` avec le chemin relatif du système de fichiers sur le disque dur :
```php
require_once __DIR__ . '/../src/Produit.php';
```
- `__DIR__` représente le dossier courant (`.../eshop/public`).
- `/../` remonte d'un dossier vers `eshop/`.
- `/src/Produit.php` entre dans `src/`.

Le serveur exécute cela en local sur son disque, sans jamais passer par Internet !

---

## 3. Le Rôle du Fichier `.htaccess`

Le fichier `.htaccess` donne des instructions spéciales au serveur web Apache :

```apache
RewriteEngine On
# Redirige toutes les requêtes vers le dossier public/ en interne
RewriteRule ^((?!public/).*)$ public/$1 [L]
```

### Ce qu'il fait concrètement :
- Quand l'utilisateur visite `http://localhost/eshop/`, Apache le redirige de manière transparente vers `public/index.php`.
- Si quelqu'un tente d'accéder à `http://localhost/eshop/src/Utilisateur.php`, Apache cherche `public/src/Utilisateur.php` qui n'existe pas, et renvoie une erreur **404 Not Found**.
- **Résultat : Le code métier et les mots de passe sont 100% protégés !**

---

## 4. `require_once` vs `include`

- **`require_once`** : À utiliser pour les classes et fichiers cruciaux. Si le fichier est introuvable ou déjà chargé, PHP arrête tout avec une erreur fatale.
- **`include`** : À utiliser pour les éléments graphiques réutilisables (comme `entete.php` ou `footer.php`).
