<div style="max-width: 480px; margin: 40px auto; background: #ffffff; padding: 35px 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
  <?php if (isset($_SESSION['utilisateur'])): ?>
    <div style="background-color: #dcfce7; color: #15803d; padding: 16px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
      <h2 style="margin: 0 0 8px 0;">Bienvenue !</h2>
      <p style="margin: 0;">
        Utilisateur connecté : <strong><?= htmlspecialchars($_SESSION['utilisateur']) ?></strong>
      </p>
      <?php if (isset($_SESSION['utilisateur_email'])): ?>
        <p style="font-size:0.85rem; color:#475569; margin: 8px 0 0 0;">
          Email : <?= htmlspecialchars($_SESSION['utilisateur_email']) ?>
        </p>
        <p style="font-size:0.85rem; color:#475569; margin: 4px 0 0 0;">
          Adresse : <?= htmlspecialchars($_SESSION['utilisateur_adresse']) ?>
        </p>
      <?php endif; ?>
    </div>

    <div style="text-align:center; margin-top:20px;">
      <a href="index.php?page=catalogue" class="btn-card" style="display:inline-block; text-decoration:none; padding:10px 20px;">
        Retourner au catalogue
      </a>
      <div style="margin-top:15px;">
        <a href="index.php?page=deconnexion" style="color:#b91c1c; font-size:0.9rem;">
          Se déconnecter
        </a>
      </div>
    </div>

  <?php else: ?>

    <h2 style="font-family:'Playfair Display',serif; text-align:center; margin-bottom:20px; color:#1c3f3a;">
      Connexion à votre compte
    </h2>

    <?php if (!empty($messageErreur)): ?>
      <div style="background-color: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
        <?= htmlspecialchars($messageErreur) ?>
      </div>
    <?php endif; ?>

    <!-- Formulaire de connexion traité par AuthController::connexion -->
    <form method="post" action="index.php?page=connexion">
      <div style="margin-bottom: 20px;">
        <label for="email" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.9rem;">Adresse email :</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          required 
          placeholder="ex: jean.dupont@email.com"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box;"
        />
      </div>

      <div style="margin-bottom: 20px;">
        <label for="mot_de_passe" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.9rem;">Mot de passe :</label>
        <input 
          type="password" 
          id="mot_de_passe" 
          name="mot_de_passe" 
          required 
          placeholder="Votre mot de passe"
          style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box;"
        />
      </div>

      <button type="submit" class="btn-submit" style="width: 100%; padding: 12px; background-color: #5e8077; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
        Se connecter
      </button>
    </form>

    <div style="margin-top:25px; padding:12px; background:#f8fafc; border-radius:8px; font-size:0.8rem; color:#64748b;">
      <strong>Comptes de test disponibles :</strong><br>
      • <code>jean.dupont@email.com</code> / mot de passe : <code>azerty123</code><br>
      • <code>sophie.martin@email.com</code> / mot de passe : <code>secret2026</code>
    </div>

  <?php endif; ?>
</div>

