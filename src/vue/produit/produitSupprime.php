<?php
/** @var string $nomProduit */
/** @var int $idProduit */
?>
<div class="success-page">
    <div class="success-container">
        <div class="success-icon">🗑️</div>
        <h2>Produit supprimé&nbsp;!</h2>
        <p>
            Le produit <span style="font-weight:700;color:#c62828"><?= htmlspecialchars($nomProduit) ?></span>
            (ID n°<?= htmlspecialchars($idProduit) ?>) a bien été supprimé du catalogue.<br>
            Vous pouvez consulter la liste des produits ou en ajouter un nouveau.
        </p>
        <div style="margin-top:30px;">
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="button button-secondary">
                Liste des produits
            </a>
            <a href="controleurFrontal.php?controleur=produit&action=afficherFormulaireCreation" class="button button-secondary" style="margin-left:12px;">
                Ajouter un produit
            </a>
        </div>
    </div>
</div>
