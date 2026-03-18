<?php
/** @var \App\SaeDevWeb\Modele\DataObject\Commande[] $commandes */

use App\SaeDevWeb\Modele\Repository\ProduitRepository;
use App\SaeDevWeb\Modele\Repository\ConnexionBaseDeDonnees;

$pdo = ConnexionBaseDeDonnees::getPdo();
$repoProduit = new ProduitRepository($pdo);
?>

<link rel="stylesheet" href="../ressources/css/navstyles.css" />
<h1>🗂️ Historique des commandes</h1>



<div class="historique-commandes">
    <?php if (empty($commandes)): ?>
        <p>Aucune commande passée.</p>
    <?php else: ?>
        <?php foreach ($commandes as $commande): ?>
            <div class="commande-card">
                <h3>
                    Commande n°<?= $commande->getIdCommande(); ?>
                    <span class="statut"><?= htmlspecialchars($commande->getStatutCommande()) ?></span>
                </h3>
                <p>Date : <?= htmlspecialchars($commande->getDateCommande()) ?></p>
                <p>Total : <strong><?= number_format($commande->getMontantTotal(), 2) ?> €</strong></p>
                <ul>
                    <?php foreach ($commande->getProduits() as $prod): ?>
                        <?php
                        $produit = $repoProduit->recupererParClePrimaire($prod['idProduit']);
                        $nomProduit = $produit ? htmlspecialchars($produit->getNomProduit()) : "Produit supprimé";
                        ?>
                        <li>
                            <span class="prod-nom"><?= $nomProduit ?></span>
                            <span class="prod-quant">× <?= $prod['quantite'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
