<?php
use App\SaeDevWeb\Lib\ConnexionUtilisateur;
/** @var $produit \App\SaeDevWeb\Modele\DataObject\Produit */

if (!ConnexionUtilisateur::estAdministrateur()) {
    echo "<div class='eco-block-card'><p>Accès interdit : seuls les administrateurs peuvent modifier des produits.</p></div>";
    return;
}
?>
<link rel="stylesheet" href="../ressources/css/form-produit.css">
<div class="eco-block-card">
    <h1 class="eco-block-title">Modifier le produit : <?= htmlspecialchars($produit->getNomProduit()) ?></h1>

    <form class="eco-form" action="controleurFrontal.php" method="post" enctype="multipart/form-data">

        <input type="hidden" name="controleur" value="produit">
        <input type="hidden" name="action" value="mettreAJourDepuisFormulaire">
        <input type="hidden" name="idProduit" value="<?= $produit->getIdProduit() ?>">

        <div class="eco-form-row">
            <div class="eco-form-group">
                <label for="nomProduit">Nom du produit</label>
                <input type="text" id="nomProduit" name="nomProduit" value="<?= htmlspecialchars($produit->getNomProduit()) ?>" required>
            </div>
            <div class="eco-form-group">
                <label for="prix">Prix (€)</label>
                <input type="number" step="0.01" id="prix" name="prix" value="<?= $produit->getPrix() ?>" required>
            </div>
        </div>

        <div class="eco-form-row">
            <div class="eco-form-group">
                <label for="stock">Stock disponible</label>
                <input type="number" id="stock" name="stock" value="<?= $produit->getNbStock() ?>" required>
            </div>
            <div class="eco-form-group">
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie" required>
                    <option value="" disabled>Catégorie...</option>
                    <option value="Consommable" <?= $produit->getNomCategorie() === 'Consommable' ? 'selected' : '' ?>>Consommable</option>
                    <option value="Non-consommable" <?= $produit->getNomCategorie() === 'Non-consommable' ? 'selected' : '' ?>>Non-consommable</option>
                </select>
            </div>
        </div>

        <div class="eco-form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?= htmlspecialchars($produit->getDescription()) ?></textarea>
        </div>

        <div class="eco-form-group">
            <label for="image">Image du produit (JPG)</label>
            <input type="file" id="image" name="image" accept="image/jpeg">
            <?php
            $imagePath = "../ressources/img/" . $produit->getIdProduit() . ".jpg";
            if (file_exists($imagePath)) {
                echo "<p class='current-image'>Image actuelle : <img src='{$imagePath}' alt='Produit' class='eco-form-img'></p>";
            }
            ?>
        </div>

        <div class="eco-form-actions">
            <button type="submit" class="eco-btn primary">Mettre à jour le produit</button>
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="eco-btn outline">Annuler</a>
        </div>
    </form>
</div>
