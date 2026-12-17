# Guide Débutant PHP : Syntaxe et Bases Fondamentales

Bienvenue dans l'apprentissage de PHP ! Ce guide a été conçu pour vous si vous n'avez **jamais fait de PHP** auparavant.

---

## 1. Comment fonctionne PHP ?

- **HTML / CSS / JavaScript** : S'exécutent sur la machine du visiteur (**côté client**, dans son navigateur).
- **PHP (Hypertext Preprocessor)** : S'exécute sur le serveur web (**côté serveur**).

### Le cycle de vie d'une requête :
1. Le navigateur demande une page : `http://localhost/eshop/index.php`.
2. Le serveur web (Apache) lit le fichier `.php` et exécute tout le code PHP.
3. Le code PHP produit du texte pur (généralement du HTML dynamique).
4. Le serveur envoie ce HTML final au navigateur.
5. **Le visiteur ne voit JAMAIS le code source PHP**, seulement le HTML résultant !

---

## 2. Les Balises PHP

Pour indiquer au serveur qu'une portion de code doit être exécutée en PHP, on l'englobe dans des balises :

```php
<?php
    // Mon code PHP ici
    echo "Bonjour le monde !";
?>
```

### Le raccourci d'affichage `<?= ... ?>`
Très utilisé dans les vues HTML pour afficher rapidement une variable :
```php
<!-- Écriture classique -->
<p><?php echo $produit->getNom(); ?></p>

<!-- Écriture raccourcie moderne (équivalente) -->
<p><?= $produit->getNom() ?></p>
```

---

## 3. Les Variables en PHP

En PHP, toute variable commence **obligatoirement** par le symbole dollar (`$`) :

```php
$age = 22;                  // Entier (int)
$prix = 189.99;             // Flottant / Décimal (float)
$nom = "Fauteuil Scarface"; // Chaîne de caractères (string)
$estDisponible = true;      // Booléen (bool : true ou false)
```

### Règles importantes :
- PHP est à typage dynamique (il devine le type), mais depuis PHP 7 et 8, on peut et **doit** typer nos classes et fonctions pour écrire du code robuste.
- Chaque instruction se termine obligatoirement par un **point-virgule (`;`)**.
- La concaténation de texte se fait avec l'opérateur point (`.`) :
  ```php
  $prenom = "Jean";
  $nom = "Dupont";
  $nomComplet = $prenom . " " . $nom; // "Jean Dupont"
  ```

---

## 4. Les Tableaux en PHP (`array`)

Le tableau est le couteau suisse de PHP. Il en existe deux formes principales :

### A. Les tableaux indexés numériquement
```php
$fruits = ["Pomme", "Poire", "Banane"];
echo $fruits[0]; // Affiche "Pomme" (les indices commencent à 0)
```

### B. Les tableaux associatifs (Clé => Valeur)
Chaque élément est repéré par une clé (souvent une chaîne ou un identifiant) :
```php
$utilisateur = [
    'nom' => 'Dupont',
    'prenom' => 'Jean',
    'email' => 'jean@email.com'
];

echo $utilisateur['prenom']; // Affiche "Jean"
```

> **Lien avec le TP :**  
> Notre panier est un tableau associatif où la clé est l'identifiant du produit et la valeur est la quantité :  
> `$_SESSION['panier'] = [ 1 => 2, 3 => 1 ];` (2 fois le produit n°1, et 1 fois le produit n°3).

---

## 5. La Boucle `foreach` (Indispensable !)

La boucle `foreach` permet de parcourir un tableau du premier au dernier élément, sans avoir à gérer d'indice `i` manuel.

```php
// Parcourir les valeurs :
foreach ($produits as $produit) {
    echo $produit->getNom();
}

// Parcourir les clés ET les valeurs :
foreach ($quantites as $idProduit => $quantite) {
    echo "Produit n°" . $idProduit . " : Quantité = " . $quantite;
}
```

---

## 6. Les Opérateurs Modernes très utiles

- **L'opérateur Ternaire (`? :`)** :
  ```php
  $titre = $estConnecte ? "Mon Compte" : "Se connecter";
  ```
- **L'opérateur Null-Coalescing (`??`)** :  
  Permet de donner une valeur par défaut si une variable n'existe pas ou vaut `null` (évite les avertissements PHP) :
  ```php
  $page = $_GET['page'] ?? 1; // Si $_GET['page'] existe, on la prend, sinon 1
  ```
- **L'assignation Null-Coalescing (`??=`) (PHP 7.4+)** :  
  Utilisé dans le TP pour initialiser le panier s'il n'existe pas encore :
  ```php
  $_SESSION['panier'] ??= []; // Crée un tableau vide si $_SESSION['panier'] n'existe pas
  ```
