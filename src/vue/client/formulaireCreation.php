<?php
use App\SaeDevWeb\Configuration\ConfigurationSite;
use App\SaeDevWeb\Lib\ConnexionUtilisateur;

$methodeFormulaire = ConfigurationSite::getDebug() ? "get" : "post";
?>

<div class="auth-box">
    <div class="auth-header">
        <h1>✍️ Créer un compte</h1>
        <p>Rejoignez la communauté EcoCoin</p>
    </div>

    <form method="<?= $methodeFormulaire ?>" action="controleurFrontal.php" class="auth-form">
        <input type="hidden" name="action" value="creerDepuisFormulaire">
        <input type="hidden" name="controleur" value="client">

        <div class="form-row">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" placeholder="Dupont" required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" placeholder="Jean" required>
            </div>
        </div>

        <div class="form-group">
            <label for="login">Login</label>
            <input type="text" name="login" id="login" placeholder="jeandupont" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="jean@example.com" required>
        </div>

        <!-- ✅ AJOUTE CES DEUX CHAMPS -->
        <div class="form-group">
            <label for="adressePostale">Adresse postale</label>
            <input type="text" name="adressePostale" id="adressePostale" placeholder="123 Rue de la Paix, 75000 Paris" required>
        </div>

        <div class="form-group">
            <label for="numTel">Numéro de téléphone</label>
            <input type="tel" name="numTel" id="numTel" placeholder="0123456789" pattern="^0[0-9]{9}$" required>
        </div>

        <?php if(ConnexionUtilisateur::estAdministrateur()){
            echo'<label>Administrateur :</label>
    <div class="radio-group">
        <label>
            <input type="radio" name="admin" value="1" required> True
        </label>
        <label>
            <input type="radio" name="admin" value="0" required> False
        </label>
    </div>';
        }
        ?>
        <!-- FIN DES CHAMPS AJOUTÉS -->

        <div class="form-group">
            <label for="mdp">Mot de passe</label>
            <input type="password" name="mdp" id="mdp" placeholder="Au moins 8 caractères" required>
        </div>

        <div class="form-group">
            <label for="mdp2">Confirmer le mot de passe</label>
            <input type="password" name="mdp2" id="mdp2" placeholder="Retapez votre mot de passe" required>
        </div>

        <button type="submit" class="btn-submit">S'inscrire</button>
    </form>

    <div class="auth-divider">
        <span>Déjà un compte ?</span>
    </div>

    <a href="controleurFrontal.php?controleur=client&action=afficherFormulaireAuth" class="btn-secondary">
        Se connecter
    </a>
</div>
