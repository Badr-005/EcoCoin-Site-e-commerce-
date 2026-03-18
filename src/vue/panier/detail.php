<?php
/** @var \App\SaeDevWeb\Modele\DataObject\Panier $panier */
/** @var array<int, array{produit: \App\SaeDevWeb\Modele\DataObject\Produit, quantite: int}> $lignesPanier */
?>


<h1>Panier n°<?= htmlspecialchars((string)$panier->getIdPanier()) ?></h1>
<p><strong>Client :</strong> <?= htmlspecialchars($panier->getLoginClient()) ?></p>

<?php if (empty($lignesPanier)) : ?>
    <p>Ce panier est actuellement vide.</p>
<?php else : ?>
    <table class="table-panier">
        <thead>
        <tr>
            <th>Produit</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
            <th>Sous-total</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $total = 0.0;
        foreach ($lignesPanier as $ligne):
            $produit = $ligne['produit'];
            $quantite = $ligne['quantite'];
            $sousTotal = $produit->getPrix() * $quantite;
            $total += $sousTotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($produit->getNomProduit()) ?></td>
                <td><?= number_format($produit->getPrix(), 2, ',', ' ') ?> €</td>
                <td><?= (int)$quantite ?></td>
                <td><?= number_format($sousTotal, 2, ',', ' ') ?> €</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p><strong>Total :</strong> <?= number_format($total, 2, ',', ' ') ?> €</p>
<?php endif; ?>

<p>
    <a href="controleurFrontal.php?controleur=panier&action=afficherListe">← Retour à la liste des paniers</a>
</p>
