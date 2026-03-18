<?php
/** @var \App\SaeDevWeb\Modele\DataObject\Client $client */

$login = htmlspecialchars($client->getLogin());
$nom = htmlspecialchars($client->getNomClient());
$prenom = htmlspecialchars($client->getPrenomClient());
$email = htmlspecialchars($client->getEmail());
$adresse = htmlspecialchars($client->getAdressePostale());
$numTel = htmlspecialchars($client->getNumTel());
?>

<div class="profil-box">

    <h1>👤 Profil de <?= $login ?></h1>

    <div class="profil-info">
        <p><strong>Nom :</strong> <?= $nom ?></p>
        <p><strong>Prénom :</strong> <?= $prenom ?></p>
        <p><strong>Email :</strong> <?= $email ?></p>
        <p><strong>Adresse :</strong> <?= $adresse ?></p>
        <p><strong>Téléphone :</strong> <?= $numTel ?></p>
    </div>

    <div class="profil-actions">
        <a href="controleurFrontal.php?controleur=client&action=afficherFormulaireMiseAJour&login=<?= urlencode($login) ?>"
           class="admin">
            Modifier le profil
        </a>

        <a href="controleurFrontal.php?controleur=client&action=supprimer&login=<?= urlencode($login) ?>"
           class="suppression">
            Supprimer le compte
        </a>
    </div>

</div>
