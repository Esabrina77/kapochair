<?php if ($produit === null): ?>
  <!-- AFFICHAGE EN CAS DE PRODUIT INCONNU (404) -->
  <div style="max-width: 600px; margin: 60px auto; text-align: center; background: white; padding: 50px 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <h1 style="color: #b91c1c; margin-bottom: 15px;">Produit introuvable</h1>
    <p style="color: #64748b; margin-bottom: 25px;">
      Le produit demandé n'existe pas ou a été retiré de notre catalogue.
    </p>
    <a href="index.php?page=catalogue" class="btn-card" style="text-decoration:none; padding:12px 24px; display:inline-block;">
      ← Retour vers le catalogue
    </a>
  </div>

<?php else: ?>
  <!-- AFFICHAGE DE LA FICHE DU PRODUIT EXISTANT -->
  <div style="max-width: 960px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; display: flex; flex-wrap: wrap; box-shadow: 0 4px 25px rgba(28,63,58,0.06);">
    <div style="flex: 1; min-width: 300px; max-height: 480px; background: #f1f5f9;">
      <img 
        src="<?= htmlspecialchars($produit->getImage()) ?>" 
        alt="<?= htmlspecialchars($produit->getNom()) ?>" 
        style="width: 100%; height: 100%; object-fit: cover;"
      />
    </div>

    <div style="flex: 1.1; min-width: 300px; padding: 40px; display: flex; flex-direction: column; justify-content: center;">
      <h1 style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: #1c3f3a; margin-bottom: 12px;">
        <?= htmlspecialchars($produit->getNom()) ?>
      </h1>

      <div style="font-size: 1.8rem; font-weight: 700; color: #1c3f3a; margin-bottom: 20px;">
        <?= number_format($produit->getPrix(), 2, ',', ' ') ?> €
      </div>

      <p style="color: #58736e; line-height: 1.7; margin-bottom: 30px; font-size: 1.05rem;">
        <?= htmlspecialchars($produit->getDescription()) ?>
      </p>

      <!-- Formulaire d'ajout au panier depuis la fiche produit -->
      <form method="post" action="index.php?page=panier-ajouter" style="margin-top:10px;">
        <input type="hidden" name="produit_id" value="<?= $produit->getId() ?>" />
        <button type="submit" class="btn-card" style="padding:14px 30px; font-size:1rem;">
          Ajouter au panier
        </button>
      </form>

      <div>
        <a href="index.php?page=catalogue" style="display:inline-block; margin-top:20px; color:#58736e; text-decoration:none; font-size:0.95rem;">
          ← Retourner au catalogue
        </a>
      </div>
    </div>
  </div>
<?php endif; ?>

