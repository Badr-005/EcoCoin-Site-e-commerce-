<?php
use App\SaeDevWeb\Configuration\ConfigurationSite;
$methodeFormulaire = ConfigurationSite::getDebug() ? "get" : "post";
?>

<div class="auth-box">
    <div class="auth-header">
        <h1>🔐 Connexion</h1>
        <p>Accédez à votre compte EcoCoin</p>
    </div>

    <form method="<?= $methodeFormulaire ?>" action="controleurFrontal.php" class="auth-form">
        <input type="hidden" name="action" value="connecter">
        <input type="hidden" name="controleur" value="client">

        <div class="form-group">
            <label for="login">Login</label>
            <input type="text" name="login" id="login" placeholder="Votre login" required autofocus>
        </div>

        <div class="form-group">
            <label for="mdp">Mot de passe</label>
            <input type="password" name="mdp" id="mdp" placeholder="Votre mot de passe" required>
        </div>

        <button type="submit" class="btn-submit">Se connecter</button>
    </form>

    <div class="auth-divider">
        <span>Nouveau sur EcoCoin ?</span>
    </div>

    <a href="controleurFrontal.php?controleur=client&action=afficherFormulaireCreation" class="btn-secondary">
        Créer un compte
    </a>
</div>
