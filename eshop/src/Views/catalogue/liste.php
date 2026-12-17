<!-- ======= SECTION CATALOGUE ======= -->
<section class="catalogue-section">
  <div class="catalogue-header">
    <h1>Notre Catalogue</h1>
    <p>Découvrez notre sélection exclusive de mobilier design et confort.</p>
  </div>

  <div class="products-grid">
    <!-- Boucle sur chaque produit du catalogue fourni par le Contrôleur -->
    <?php foreach ($produits as $produit): ?>
      <article class="product-card">
        <div class="product-image">
          <a href="index.php?page=produit&id=<?= $produit->getId() ?>">
            <img 
              src="<?= htmlspecialchars($produit->getImage()) ?>" 
              alt="<?= htmlspecialchars($produit->getNom()) ?>" 
            />
          </a>
        </div>
        <div class="product-info">
          <h3>
            <a href="index.php?page=produit&id=<?= $produit->getId() ?>" style="text-decoration:none; color:inherit;">
              <?= htmlspecialchars($produit->getNom()) ?>
            </a>
          </h3>

          <p class="product-desc">
            <?= htmlspecialchars($produit->getDescription()) ?>
          </p>

          <div class="product-bottom">
            <span class="product-price"><?= number_format($produit->getPrix(), 2, ',', ' ') ?> €</span>

            <!-- Formulaire d'ajout au panier traité par PanierController::ajouter -->
            <form method="post" action="index.php?page=panier-ajouter" style="margin:0;">
              <input type="hidden" name="produit_id" value="<?= $produit->getId() ?>" />
              <button type="submit" class="btn-card">Ajouter au panier</button>
            </form>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

