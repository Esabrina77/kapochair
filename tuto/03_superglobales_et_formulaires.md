# Guide Débutant PHP : Superglobales, Formulaires et Sécurité

PHP met à disposition des tableaux automatiques accessibles partout dans votre code, appelés des **Superglobales**.

---

## 1. La Superglobale `$_GET` (Données dans l'URL)

Quand un lien ou un formulaire utilise la méthode GET, les paramètres sont visibles directement dans la barre d'adresse de votre navigateur :
`http://localhost/eshop/produit.php?id=3&couleur=bleu`

PHP transforme automatiquement tout ce qui suit le point d'interrogation `?` en tableau `$_GET` :
```php
$id = $_GET['id'];           // Vaut "3"
$couleur = $_GET['couleur']; // Vaut "bleu"
```

### Cas d'usage dans le TP :
Dans la page catalogue (`index.php`), le clic sur un fauteuil renvoie vers :
```html
<a href="produit.php?id=<?= $produit->getId() ?>">Voir le produit</a>
```
Et dans `produit.php`, on récupère cet id pour afficher la bonne fiche :
```php
$id = (int)$_GET['id'];
$produit = $produitRepository->trouverParId($id);
```

---

## 2. La Superglobale `$_POST` (Données cachées dans la requête)

Quand on transmet des informations sensibles (mots de passe) ou qu'on effectue une action qui modifie les données (ajouter au panier, payer), on utilise la méthode **POST** :

```html
<form method="post" action="connexion.php">
    <input type="email" name="email">
    <input type="password" name="mot_de_passe">
    <button type="submit">Se connecter</button>
</form>
```

Dans le script PHP récepteur (`connexion.php`) :
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $mdp = $_POST['mot_de_passe'];
}
```

> **Différence clé :** Les données en POST ne s'affichent pas dans l'URL et n'ont pas de limite de longueur.

---

## 3. Sécurité Absolue : `htmlspecialchars()` contre les failles XSS

### Qu'est-ce qu'une faille XSS (Cross-Site Scripting) ?
Si un utilisateur malveillant saisit comme prénom :
`<script>alert('Piraté !');</script>`
Et que vous l'affichez directement :
```php
<!-- FAILLE DE SÉCURITÉ MAJEURE ! -->
echo $_SESSION['utilisateur'];
```
Le navigateur va exécuter le script JavaScript malveillant !

### La solution : `htmlspecialchars()`
Cette fonction convertit les caractères dangereux en entités HTML inoffensives :
- `<` devient `&lt;`
- `>` devient `&gt;`
- `"` devient `&quot;`

```php
<!-- SÉCURISÉ À 100% -->
echo htmlspecialchars($_SESSION['utilisateur']);
```
Le navigateur affichera simplement le texte sans jamais l'exécuter comme du code.

---

## 4. Redirections et Pattern PRG (Post / Redirect / Get)

Lorsqu'on traite un formulaire POST (par exemple l'ajout d'un produit au panier dans `panier.php`), si l'utilisateur appuie sur **F5 (Actualiser)**, le navigateur affiche une alerte désagréable :
*« Souhaitez-vous renvoyer le formulaire ? »*  
Et le produit est ajouté une deuxième fois par erreur !

Pour éviter cela, on utilise le pattern **PRG** :
1. L'utilisateur envoie en **POST** (ajout au panier).
2. Le serveur traite l'ajout.
3. Le serveur renvoie une **Redirection HTTP** vers la page en **GET** :
```php
header("Location: panier.php");
exit; // OBLIGATOIRE : stoppe immédiatement le script PHP
```
4. Le navigateur recharge la page en GET propre, l'actualisation avec F5 ne provoque aucun doublon !
