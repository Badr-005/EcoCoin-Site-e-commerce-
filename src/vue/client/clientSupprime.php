<?php
/** @var \App\SaeDevWeb\Modele\DataObject\Client $client */
?>

<div class="auth-box">
    <div class="auth-header">
        <h1>🗑️ Compte supprimé</h1>
        <p>Le client <strong><?=$login?></strong> a bien été supprimé.</p>
    </div>

    <div class="success-message">
        <p>
            L'opération s'est déroulée avec succès.
        </p>
    </div>

    <div class="back-actions">
        <a href="controleurFrontal.php?controleur=accueil&action=afficher">
            Retour à la page d'acceuil
        </a>
    </div>
</div>
