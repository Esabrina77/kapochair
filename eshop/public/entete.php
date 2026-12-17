<?php
/**
 * ==============================================================================
 * EN-TÊTE COMMUN (TP 2 - Exercice 2.3 & 4)
 * ==============================================================================
 * 
 * CONCEPT : Factorisation du code HTML/PHP avec "include"
 * Au lieu de copier-coller le menu de navigation dans chaque fichier PHP,
 * on le stocke dans ce fichier 'entete.php' et on l'appelle via :
 * <?php include 'entete.php'; ?>
 * 
 * SÉCURITÉ : La fonction htmlspecialchars()
 * IMPORTANT : Toujours utiliser htmlspecialchars() quand on affiche des données
 * issues de la session ou des formulaires ! Cela protège le site contre les failles XSS
 * (Cross-Site Scripting) en neutralisant les balises HTML/JavaScript potentielles.
 */

// Calcul du nombre d'articles dans le panier pour le badge de notification (Option 9)
$nbArticlesPanier = 0;
if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
    $nbArticlesPanier = array_sum($_SESSION['panier']);
}
?>
<!-- ======= HEADER / NAVIGATION ======= -->
<header id="site-header">
  <div class="header-brand">
    <a href="index.php" class="logo">
      <span>KAPOCHAIR</span>
    </a>
  </div>

  <nav class="links-nav" id="main-nav">
    <a href="index.php">Accueil</a>
    <a href="catalogue.php">Catalogue</a>
    <a href="panier.php">
      Panier
      <?php if ($nbArticlesPanier > 0): ?>
        <span class="badge-panier" style="background:#5e8077; color:#fff; border-radius:10px; padding:2px 7px; font-size:0.75rem; font-weight:bold;">
          <?= $nbArticlesPanier ?>
        </span>
      <?php endif; ?>
    </a>

    <!-- TEST DE CONNEXION (TP 2 - Section 4.3) -->
    <?php if (isset($_SESSION['utilisateur'])): ?>
      <!-- Si l'utilisateur est authentifié, on affiche son nom et un lien de déconnexion -->
      <!-- <span class="user-status" style="font-weight:600; color:#1c3f3a;">
        <!-- Connecté en tant que <?= htmlspecialchars($_SESSION['utilisateur']) ?> -->
      </span> -->
      <a href="deconnexion.php" class="link-deconnexion" style="color:#b91c1c; font-size:0.85rem;" title="Se déconnecter">
        (Déconnexion)
      </a>
    <?php else: ?>
      <!-- Sinon, on propose le lien de connexion standard -->
      <a href="connexion.php">Se connecter</a>
    <?php endif; ?>
  </nav>

  <div class="header-actions">
    <a href="panier.php" class="icon-btn" aria-label="Panier">
      <img src="assets/icons/panier.png" class="icon" alt="Panier" />
    </a>
    <a href="connexion.php" class="icon-btn" aria-label="Compte">
      <img src="assets/icons/utilisateur.png" class="icon" alt="Compte" />
    </a>
  </div>
</header>
