<?php
/** @var string $nomProduit */
/** @var int $idProduit */
?>

<div class="success-page">
    <div class="success-container">
        <div class="success-icon">🎉</div>
        <h2>Produit ajouté avec succès&nbsp;!</h2>
        <p>
            Le produit <span style="font-weight:700;color:#2e7d32"><?= htmlspecialchars($nomProduit) ?></span> a été enregistré.<br>
            Vous pouvez le consulter dans <a href="controleurFrontal.php?controleur=produit&action=afficherDetails&idProduit=<?= urlencode($idProduit) ?>" style="color:#1b5e20;font-weight:600;text-decoration:underline">sa fiche</a>, <br>
            ou retourner à la liste des produits, ou en ajouter un autre.
        </p>
        <div style="margin-top:30px;">
            <a href="controleurFrontal.php?controleur=produit&action=afficherDetails&idProduit=<?= urlencode($idProduit) ?>" class="button">
                Voir le produit
            </a>
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="button button-secondary" style="margin-left:12px;">
                Liste des produits
            </a>
            <a href="controleurFrontal.php?controleur=produit&action=afficherFormulaireCreation" class="button button-secondary" style="margin-left:12px;">
                Ajouter un autre produit
            </a>
        </div>
    </div>
</div>
