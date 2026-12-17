<?php
/**
 * ==============================================================================
 * LAYOUT PRINCIPAL (VUE GLOBALE MVC)
 * ==============================================================================
 * 
 * Contient la structure HTML commune à toutes les pages (head, navigation, footer).
 * La variable $content est injectée dynamiquement par le contrôleur.
 */

$nbArticlesPanier = 0;
if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
    $nbArticlesPanier = array_sum($_SESSION['panier']);
}
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($title ?? 'Kap Shop — Mobilier & Décoration') ?></title>

    <!-- Polices Google Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
      rel="stylesheet"
    />
    
    <!-- Feuilles de style CSS -->
    <link rel="stylesheet" href="assets/css/global.css" />
    <link rel="stylesheet" href="assets/css/index.css" />
    <link rel="stylesheet" href="assets/css/catalogue.css" />
    <link rel="stylesheet" href="assets/css/panier.css" />
  </head>

  <body>
    <!-- ======= HEADER / NAVIGATION ======= -->
    <header id="site-header">
      <div class="header-brand">
        <a href="index.php" class="logo">
          <span>KAPOCHAIR</span>
        </a>
      </div>

      <nav class="links-nav" id="main-nav">
        <a href="index.php">Accueil</a>
        <a href="index.php?page=catalogue">Catalogue</a>
        <a href="index.php?page=panier">
          Panier
          <?php if ($nbArticlesPanier > 0): ?>
            <span class="badge-panier" style="background:#5e8077; color:#fff; border-radius:10px; padding:2px 7px; font-size:0.75rem; font-weight:bold;">
              <?= $nbArticlesPanier ?>
            </span>
          <?php endif; ?>
        </a>

        <?php if (isset($_SESSION['utilisateur'])): ?>
          <span style="font-weight:600; color:#1c3f3a; font-size:0.9rem;">
            <?= htmlspecialchars($_SESSION['utilisateur']) ?>
          </span>
          <a href="index.php?page=deconnexion" class="link-deconnexion" style="color:#b91c1c; font-size:0.85rem;" title="Se déconnecter">
            (Déconnexion)
          </a>
        <?php else: ?>
          <a href="index.php?page=connexion">Se connecter</a>
        <?php endif; ?>
      </nav>

      <div class="header-actions">
        <a href="index.php?page=panier" class="icon-btn" aria-label="Panier">
          <img src="assets/icons/panier.png" alt="Icône Panier" class="icon" />
        </a>
        <a href="index.php?page=connexion" class="icon-btn" aria-label="Mon compte">
          <img src="assets/icons/utilisateur.png" alt="Icône Compte" class="icon" />
        </a>
      </div>
    </header>

    <!-- ======= CONTENU PRINCIPAL DE LA PAGE ======= -->
    <main>
      <?= $content ?>
    </main>

    <!-- ======= FOOTER ======= -->
    <footer>
      <p>© 2026 Eshop — Kapochair</p>
    </footer>
  </body>
</html>

