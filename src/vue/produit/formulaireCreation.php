<?php
use App\SaeDevWeb\Lib\ConnexionUtilisateur;
/** @var $produit \App\SaeDevWeb\Modele\DataObject\Produit|null */
if (!isset($produit)) { $produit = null; }

if (!ConnexionUtilisateur::estAdministrateur()) {
    echo "<div class='eco-block-card'><p>Accès interdit : seuls les administrateurs peuvent ajouter ou modifier des produits.</p></div>";
    return;
}
?>
<link rel="stylesheet" href="../ressources/css/form-produit.css">
<div class="eco-block-card">
    <h1 class="eco-block-title">
        <?= $produit ? "Modifier un produit" : "Ajouter un produit" ?>
    </h1>

    <form class="eco-form" action="controleurFrontal.php" method="post" enctype="multipart/form-data">

        <input type="hidden" name="controleur" value="produit">
        <input type="hidden" name="action" value="<?= $produit ? "mettreAJourDepuisFormulaire" : "creerDepuisFormulaire" ?>">
        <?php if ($produit): ?>
            <input type="hidden" name="idProduit" value="<?= htmlspecialchars($produit->getIdProduit()) ?>">
        <?php endif; ?>

        <div class="eco-form-row">
            <div class="eco-form-group">
                <label>Nom du produit</label>
                <input type="text" name="nomProduit" value="<?= $produit ? htmlspecialchars($produit->getNomProduit()) : "" ?>" required>
            </div>
            <div class="eco-form-group">
                <label>Prix (€)</label>
                <input type="number" step="0.01" name="prix" value="<?= $produit ? htmlspecialchars($produit->getPrix()) : "" ?>" required>
            </div>
        </div>

        <div class="eco-form-row">
            <div class="eco-form-group">
                <label>Stock disponible</label>
                <input type="number" name="stock" value="<?= $produit ? htmlspecialchars($produit->getNbStock()) : "" ?>" required>
            </div>
            <div class="eco-form-group">
                <label>Catégorie</label>
                <select name="categorie" required>
                    <option value="" disabled <?= !$produit || !$produit->getNomCategorie() ? "selected" : "" ?>>Catégorie...</option>
                    <option value="Consommable" <?= $produit && $produit->getNomCategorie() === 'Consommable' ? 'selected' : '' ?>>Consommable</option>
                    <option value="Non-consommable" <?= $produit && $produit->getNomCategorie() === 'Non-consommable' ? 'selected' : '' ?>>Non-consommable</option>
                </select>
            </div>
        </div>

        <div class="eco-form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Décris le produit..."><?= $produit ? htmlspecialchars($produit->getDescription()) : "" ?></textarea>
        </div>

        <div class="eco-form-group">
            <label>Image du produit (JPG)</label>
            <input type="file" name="image" accept="image/jpeg">
            <?php
            if ($produit) {
                $imgPath = "../ressources/img/" . $produit->getIdProduit() . ".jpg";
                if (file_exists($imgPath)) {
                    echo '<img src="' . $imgPath . '" alt="Image actuelle" class="eco-form-img">';
                }
            }
            ?>
        </div>

        <div class="eco-form-actions">
            <button type="submit" class="eco-btn primary">
                <?= $produit ? "Enregistrer" : "Créer le produit" ?>
            </button>
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="eco-btn outline">Annuler</a>
        </div>
    </form>
</div>
