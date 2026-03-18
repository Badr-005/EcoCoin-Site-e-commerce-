<?php
/** @var object $panier */

use App\SaeDevWeb\Lib\ConnexionUtilisateur;
?>

<div class="panier-container">
    <h1>🛒 Mon panier</h1>
    <link rel="stylesheet" href="../ressources/css/navstyles.css" />

    <?php
    $lignes = is_callable([$panier, 'getLignes']) ? $panier->getLignes() : [];
    $montantTotal = is_callable([$panier, 'getMontantTotal']) ? $panier->getMontantTotal() : 0;
    $quantiteTotale = is_callable([$panier, 'getQuantiteTotale']) ? $panier->getQuantiteTotale() : 0;
    ?>

    <?php if (empty($lignes)): ?>
        <div class="panier-vide">
            <p>Votre panier est vide.</p>
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="button">Voir les produits</a>
        </div>
    <?php else: ?>
        <div class="panier-liste">
            <?php foreach ($lignes as $ligne): ?>
                <?php
                $produit = $ligne["produit"];
                $imagePath = "../ressources/img/" . htmlspecialchars($produit->getIdProduit()) . ".jpg";
                $defaultImage = "../ressources/img/placeholder.jpg";
                ?>
                <div class="panier-item">
                    <img src="<?= $imagePath ?>" alt="Image de <?= htmlspecialchars($produit->getNomProduit()) ?>"
                         onerror="this.onerror=null;this.src='<?= $defaultImage ?>';" />
                    <div class="info">
                        <h3><?= htmlspecialchars($produit->getNomProduit()) ?></h3>
                        <p>Prix : <?= number_format($produit->getPrix(), 2) ?> €</p>
                        <p>Quantité : <?= $ligne["quantite"] ?></p>
                    </div>
                    <div class="actions">
                        <a href="controleurFrontal.php?controleur=panier&action=retirer&idProduit=<?= $produit->getIdProduit() ?>" class="button">
                            Retirer
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="panier-total">
            <h2>Total : <?= number_format($montantTotal, 2) ?> € (<?= $quantiteTotale ?> articles)</h2>
        </div>

        <div class="panier-actions">
            <a href="controleurFrontal.php?controleur=panier&action=vider" class="button">Vider le panier</a>
            <?php if (ConnexionUtilisateur::estConnecte()): ?>
                <a href="controleurFrontal.php?controleur=commande&action=valider" class="button primary">Commander</a>
            <?php else: ?>
                <a href="controleurFrontal.php?controleur=client&action=afficherFormulaireAuth" class="button outline">Connecte-toi pour commander</a>
                <p class="panier-info">Vous pouvez ajouter des produits au panier sans compte, mais une connexion est requise pour commander.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>