<?php
/** @var \App\SaeDevWeb\Modele\DataObject\Client $client */
?>

<div class="auth-box">
    <div class="auth-header">
        <h1>✅ Profil mis à jour</h1>
        <p>Les informations du compte ont bien été mises à jour.</p>
    </div>

    <div class="auth-content">
        <ul>
            <li><strong>Login :</strong> <?= htmlspecialchars($client->getLogin()) ?></li>
            <li><strong>Nom :</strong> <?= htmlspecialchars($client->getNomClient()) ?></li>
            <li><strong>Prénom :</strong> <?= htmlspecialchars($client->getPrenomClient()) ?></li>
            <li><strong>Email :</strong> <?= htmlspecialchars($client->getEmail()) ?></li>
            <li><strong>Adresse :</strong> <?= htmlspecialchars($client->getAdressePostale()) ?></li>
            <li><strong>Téléphone :</strong> <?= htmlspecialchars($client->getNumTel()) ?></li>
        </ul>
    </div>
    <br>
    <div class="auth-actions">
        <a href="controleurFrontal.php?controleur=client&action=afficherProfil&login=<?= htmlspecialchars($client->getLogin()) ?>" class="btn-submit">
            Retour au profil
        </a>
    </div>
    <br>
    <div>
        <a href="controleurFrontal.php?controleur=accueil&action=afficher" class="btn-secondary">
            Accueil
        </a>
    </div>
    <br>
</div>
