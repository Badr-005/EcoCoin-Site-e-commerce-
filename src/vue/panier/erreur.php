<?php
/** @var string $messageErreur */
?>
<h1>Erreur panier</h1>
<p><?= htmlspecialchars($messageErreur ?? "Une erreur est survenue avec le panier.") ?></p>

<p>
    <a href="controleurFrontal.php?controleur=panier&action=afficherListe">← Retour aux paniers</a>
</p>
