<?php
/** @var string $nomProduit */
/** @var int $idProduit */
?>
<div class="success-page">
    <div class="success-container">
        <div class="success-icon">📝</div>
        <h2>Produit mis à jour&nbsp;!</h2>
        <p>
            Le produit <span style="font-weight:700;color:#2e7d32"><?= htmlspecialchars($nomProduit) ?></span>
            (ID n°<?= htmlspecialchars($idProduit) ?>) a été modifié avec succès.<br>
            Vous pouvez consulter la fiche ou revenir à la liste.
        </p>
        <div style="margin-top:30px;">
            <a href="controleurFrontal.php?controleur=produit&action=afficherDetails&idProduit=<?= urlencode($idProduit) ?>" class="button">
                Voir le produit
            </a>
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="button button-secondary" style="margin-left:12px;">
                Liste des produits
            </a>
        </div>
    </div>
</div>
