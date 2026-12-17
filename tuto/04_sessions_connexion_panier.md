# Guide Débutant PHP : Les Sessions Web et la Persistance

---

## 1. Pourquoi avons-nous besoin des Sessions ?

Le protocole HTTP est dit **sans état** (*stateless*).  
Cela signifie que lorsque vous cliquez sur un lien pour changer de page, le serveur web vous traite comme un inconnu total : il ne sait ni d'où vous venez, ni si vous venez de vous connecter, ni ce que vous aviez dans votre panier une seconde plus tôt !

Pour mémoriser qui est qui d'une page à l'autre, on utilise les **Sessions PHP**.

---

## 2. Comment fonctionne une session sous le capot ?

1. Au tout début d'une page PHP, vous écrivez :
   ```php
   session_start();
   ```
2. PHP génère un identifiant unique aléatoire pour ce visiteur (ex: `c8f1e29a...`).
3. PHP envoie cet identifiant au navigateur sous forme de cookie nommé **`PHPSESSID`**.
4. Sur le disque dur du serveur, PHP crée un petit fichier associé à cet identifiant.
5. À chaque nouvelle page demandée, le navigateur renvoie automatiquement ce cookie `PHPSESSID`. PHP retrouve ainsi le fichier correspondant et remplit la superglobale **`$_SESSION`**.

---

## 3. La Règle d'or de `session_start()`

> **ATTENTION PIÈGE CLASSIQUE :**  
> `session_start()` doit **TOUJOURS** être la toute première instruction exécutée, avant le moindre caractère HTML, avant la moindre balise `<!DOCTYPE>`, et même avant le moindre espace vide !

Si vous envoyez du texte ou du HTML avant `session_start()`, PHP déclenchera l'erreur :  
`Warning: session_start(): Cannot start session when headers already sent`.

---

## 4. Connexion d'un Utilisateur

Pour connecter un utilisateur :
1. On vérifie ses identifiants (email et mot de passe).
2. S'ils sont valides, on écrit dans `$_SESSION` :
   ```php
   $_SESSION['utilisateur'] = $utilisateur->getNomComplet();
   ```
3. Sur toutes les autres pages du site, il suffit de tester :
   ```php
   if (isset($_SESSION['utilisateur'])) {
       // L'utilisateur est connecté !
       echo "Bonjour " . htmlspecialchars($_SESSION['utilisateur']);
   } else {
       // C'est un simple visiteur non connecté
   }
   ```

---

## 5. Gestion du Panier en Session

Le panier est stocké sous forme de tableau associatif : `[ id_produit => quantite ]`.

Exemple :
```php
$_SESSION['panier'] = [
    1 => 2, // 2 exemplaires du produit d'id 1
    4 => 1  // 1 exemplaire du produit d'id 4
];
```

### Initialisation propre :
Avant d'ajouter un produit, on s'assure que le panier existe :
```php
$_SESSION['panier'] ??= []; // Si n'existe pas, devient un tableau vide []
```

---

## 6. La Déconnexion

Pour déconnecter un utilisateur, on supprime ses variables de session avec `unset()` :
```php
session_start();
unset($_SESSION['utilisateur']); // Supprime l'authentification
header('Location: index.php');   // Redirige vers la boutique
exit;
```
Le panier reste présent (si on le souhaite), mais l'identité de l'utilisateur est oubliée.
