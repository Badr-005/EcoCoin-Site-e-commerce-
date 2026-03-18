<?php
use App\SaeDevWeb\Configuration\ConfigurationSite;
use App\SaeDevWeb\Modele\DataObject\Client;

/** @var Client $client */

$methodeFormulaire = "POST";

// On sécurise tout ce qu'on réinjecte
$login = htmlspecialchars($client->getLogin());
$nom = htmlspecialchars($client->getNomClient());
$prenom = htmlspecialchars($client->getPrenomClient());
$adresse = htmlspecialchars($client->getAdressePostale());
$tel = htmlspecialchars($client->getNumTel());
$email = htmlspecialchars($client->getEmail());
?>

<div class="auth-box">
    <div class="auth-header">
        <h1>♻️ Mettre à jour mon compte</h1>
        <p>Mettez à jour vos informations personnelles</p>
    </div>

    <!-- Le login passe en query string -->
    <form method="<?= $methodeFormulaire ?>"
          action="controleurFrontal.php?controleur=client&action=mettreAJour&login=<?= $login ?>"
          class="auth-form">

        <input type="hidden" name="action" value="mettreAJour">
        <input type="hidden" name="controleur" value="client">

        <div class="form-row">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="<?= $nom ?>" required>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" value="<?= $prenom ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="login">Login (non modifiable)</label>
            <input type="text" id="login" name="login" value="<?= $login ?>" readonly>
        </div>

        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" name="email" id="email" value="<?= $email ?>" required>
        </div>

        <div class="form-group">
            <label for="adressePostale">Adresse postale</label>
            <input type="text" name="adressePostale" id="adressePostale" value="<?= $adresse ?>" required>
        </div>

        <div class="form-group">
            <label for="numTel">Numéro de téléphone</label>
            <input type="tel"
                   name="numTel"
                   id="numTel"
                   value="<?= $tel ?>"
                   pattern="^0[0-9]{9}$"
                   required>
        </div>

        <button type="submit" class="btn-submit">Mettre à jour</button>
    </form>

    <div class="auth-divider">
        <span>Retour</span>
    </div>

    <a href="controleurFrontal.php?controleur=accueil&action=afficher" class="btn-secondary">
        Retour à l'acceuil
    </a>
</div>
