# Guide Débutant PHP : La Programmation Orientée Objet (POO)

La Programmation Orientée Objet (POO) est la manière moderne et professionnelle d'organiser du code informatique en le structurant sous forme d'**objets** autonomes.

---

## 1. Métaphore : Le moule et le gâteau

- **La Classe (`class`)** : C'est le **moule à gâteau** (ou le plan d'architecte). Elle n'existe que sur le papier, elle décrit comment un objet sera constitué.
- **L'Objet (Instance)** : C'est le **gâteau bien réel** cuit à partir de ce moule. On peut créer autant d'objets qu'on veut à partir d'une seule classe grâce au mot-clé `new`.

```php
// La classe Produit = le moule
class Produit {
    // Caractéristiques
}

// Les objets = les instances concrètes
$fauteuil1 = new Produit(1, "Scarface", 189.00);
$fauteuil2 = new Produit(2, "Bop", 149.00);
```

---

## 2. Attributs et Encapsulation (`private` vs `public`)

L'**encapsulation** est un principe de sécurité et de propreté fondamental en programmation :

- `private` : L'attribut est **verrouillé**. Seul le code situé à l'intérieur de la classe peut y toucher.
- `public` : L'attribut ou la méthode est accessible de partout.

### Pourquoi mettre `private` ?
Imaginez si le prix d'un produit était public :
```php
$produit->prix = -50.0; // Une faille de sécurité ou un bug permettrait de vendre à perte !
```
En mettant `private float $prix;`, on interdit cette manipulation directe.

---

## 3. Le Constructeur (`__construct`) et le mot-clé `$this`

Le constructeur est une méthode magique (son nom commence par deux underscores `__`). Elle est automatiquement appelée dès que vous faites un `new MaClasse(...)`.

```php
class Produit {
    private int $id;
    private string $nom;
    private float $prix;

    // Le constructeur initialise les données
    public function __construct(int $id, string $nom, float $prix) {
        // $this représente l'objet en cours de fabrication
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
    }
}
```

> **À retenir :** `$this` signifie « moi-même » (l'instance courante).  
> `$this->prix = $prix;` veut dire : « Mets la valeur reçue en paramètre `$prix` dans mon attribut interne `$this->prix` ».

---

## 4. Les Getters (Accesseurs)

Puisque les attributs sont `private`, comment le reste de notre site peut-il afficher le nom et le prix du produit ?  
Grâce à des **méthodes publiques** appelées des **Getters** :

```php
public function getId(): int {
    return $this->id;
}

public function getNom(): string {
    return $this->nom;
}

public function getPrix(): float {
    return $this->prix;
}
```

Dans nos pages d'affichage (`index.php`), on peut alors écrire proprement :
```php
<h2><?= $produit->getNom() ?></h2>
<p><?= $produit->getPrix() ?> €</p>
```

---

## 5. Le Type Nullable (`?Produit`)

Dans `ProduitRepository.php`, vous avez cette fonction :
```php
public function trouverParId(int $id): ?Produit
```

Le point d'interrogation devant le type `?Produit` indique un **type nullable** :
- Si un produit avec cet identifiant existe, la méthode retourne une instance de `Produit`.
- Si l'identifiant n'existe pas dans le catalogue (ex: produit n°999), la méthode retourne `null`.

Cela nous permet de gérer facilement l'erreur 404 dans `produit.php` :
```php
$produit = $produitRepository->trouverParId($id);

if ($produit === null) {
    http_response_code(404);
    echo "Produit introuvable";
}
```

---

## 6. Le Passage par Référence (`&`) — La notion clé de l'Exercice 5 !

En PHP standard, quand on passe une variable à une fonction, PHP fait une **copie** :
```php
function doubler($nombre) {
    $nombre = $nombre * 2;
}

$x = 10;
doubler($x);
echo $x; // Affiche toujours 10 ! Car la fonction a modifié une copie.
```

Pour que la fonction modifie la variable d'origine, on utilise une **référence** grâce au symbole **esperluette (`&`)** :
```php
function doubler(&$nombre) { // Notez le &
    $nombre = $nombre * 2;
}

$x = 10;
doubler($x);
echo $x; // Affiche 20 !
```

### Application au Panier du TP :
Dans `Panier.php` :
```php
public function __construct(private array &$quantites) {}
```
Quand on instancie le panier dans `panier.php` :
```php
$panier = new Panier($_SESSION['panier']);
```
Grâce à l'esperluette `&`, le panier ne travaille **PAS sur une copie**, mais sur la véritable variable de session `$_SESSION['panier']`. Quand on fait `$panier->ajouter($produit)`, la session du visiteur est instantanément modifiée en mémoire et conservée pour les prochaines pages !
