<div style="max-width: 960px; margin: 40px auto; background: #ffffff; border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
  <h1 style="font-family:'Playfair Display',serif; color:#1c3f3a; margin-bottom: 20px;">
    Votre Panier
  </h1>

  <!-- CONDITION SI LE PANIER EST VIDE -->
  <?php if (empty($lignesPanier)): ?>
    <div style="text-align: center; padding: 40px 20px; color: #64748b;">
      <p style="font-size: 1.1rem; margin-bottom: 20px;">
        Votre panier est actuellement vide.
      </p>
      <a href="index.php?page=catalogue" class="btn-card" style="text-decoration:none; padding:12px 24px; display:inline-block;">
        Découvrir nos produits
      </a>
    </div>

  <?php else: ?>
    <!-- AFFICHAGE DU TABLEAU DES ARTICLES -->
    <table style="width: 100%; border-collapse: collapse; margin-top: 25px;">
      <thead>
        <tr>
          <th style="text-align: left; padding: 14px 16px; background: #f8fafc; color: #475569; font-weight: 600; font-size: 0.9rem; border-bottom: 2px solid #e2e8f0;">Produit</th>
          <th style="text-align: left; padding: 14px 16px; background: #f8fafc; color: #475569; font-weight: 600; font-size: 0.9rem; border-bottom: 2px solid #e2e8f0;">Prix unitaire</th>
          <th style="text-align:center; padding: 14px 16px; background: #f8fafc; color: #475569; font-weight: 600; font-size: 0.9rem; border-bottom: 2px solid #e2e8f0;">Quantité</th>
          <th style="text-align:right; padding: 14px 16px; background: #f8fafc; color: #475569; font-weight: 600; font-size: 0.9rem; border-bottom: 2px solid #e2e8f0;">Sous-total</th>
          <th style="text-align:center; padding: 14px 16px; background: #f8fafc; color: #475569; font-weight: 600; font-size: 0.9rem; border-bottom: 2px solid #e2e8f0;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lignesPanier as $ligne): ?>
          <?php 
            /** @var Produit $produit */
            $produit = $ligne['produit'];
            $quantite = $ligne['quantite'];
            $sousTotal = $ligne['sousTotal'];
          ?>
          <tr>
            <td style="padding: 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle;">
              <div style="display: flex; align-items: center; gap: 15px;">
                <img 
                  src="<?= htmlspecialchars($produit->getImage()) ?>" 
                  alt="<?= htmlspecialchars($produit->getNom()) ?>" 
                  style="width: 60px; height: 60px; border-radius: 8px; object-fit: cover;" 
                />
                <div>
                  <strong>
                    <a href="index.php?page=produit&id=<?= $produit->getId() ?>" style="color:inherit; text-decoration:none;">
                      <?= htmlspecialchars($produit->getNom()) ?>
                    </a>
                  </strong>
                </div>
              </div>
            </td>
            <td style="padding: 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle;">
              <?= number_format($produit->getPrix(), 2, ',', ' ') ?> €
            </td>
            <td style="padding: 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; text-align:center; font-weight:600;">
              <?= $quantite ?>
            </td>
            <td style="padding: 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; text-align:right; font-weight:700; color:#1c3f3a;">
              <?= number_format($sousTotal, 2, ',', ' ') ?> €
            </td>
            <td style="padding: 16px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; text-align:center;">
              <!-- Formulaire de suppression via PanierController::retirer -->
              <form method="post" action="index.php?page=panier-retirer" style="margin:0;">
                <input type="hidden" name="produit_id" value="<?= $produit->getId() ?>" />
                <button type="submit" style="background:none; border:none; color:#ef4444; cursor:pointer; font-size:0.85rem; text-decoration:underline; padding:0;">
                  Retirer
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- TOTAL GÉNÉRAL DU PANIER -->
    <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
      <span style="font-size: 1.25rem; font-weight: 600; color: #1c3f3a;">Total de la commande :</span>
      <span style="font-size: 1.8rem; font-weight: 800; color: #1c3f3a;"><?= number_format($totalGeneral, 2, ',', ' ') ?> €</span>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:30px;">
      <a href="index.php?page=catalogue" style="color:#58736e; text-decoration:none;">
        ← Continuer mes achats
      </a>
      <button class="btn-card" style="padding:14px 28px; font-size:1rem;" onclick="alert('Commande validée pour démonstration !')">
        Passer la commande
      </button>
    </div>
  <?php endif; ?>
</div>

