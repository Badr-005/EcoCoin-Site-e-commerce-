<h1>Nos Produits - EcoCoin</h1>
<link rel="stylesheet" href="../ressources/css/navstyles.css" />

<main>
    <section class="admin-product-grid">
        <?php
        /** @var \App\SaeDevWeb\Modele\DataObject\Produit[] $produits */

        foreach ($produits as $produit) {
            $idProduit = htmlspecialchars($produit->getIdProduit());
            $nom = htmlspecialchars($produit->getNomProduit());
            $prix = number_format($produit->getPrix(), 2);
            $stock = htmlspecialchars($produit->getNbStock());
            $categorie = htmlspecialchars($produit->getNomCategorie());
            $idURL = urlencode($idProduit);

            $imagePath = "../ressources/img/{$idProduit}.jpg";
            $defaultImg = "../ressources/img/placeholder.jpg";

            $badge = "";
            $stockClass = "";

            if ($stock <= 0) {
                $badge = "<span class='admin-badge admin-badge-rupture'>Rupture</span>";
                $stockClass = "admin-out-of-stock";
            } elseif ($stock <= 2) {
                $badge = "<span class='admin-badge admin-badge-faible'>Stock faible</span>";
                $stockClass = "admin-low-stock";
            }

            echo "
            <article class='admin-product-card {$stockClass}'>
                <div class='admin-product-image'>
                    <img src='{$imagePath}' alt='Image du produit {$nom}' onerror=\"this.src='{$defaultImg}';\">
                    {$badge}
                </div>

                <div class='admin-product-info'>
                    <h2 class='admin-product-name'>{$nom}</h2>
                    <p class='admin-product-price'>{$prix}€</p>

                    <div class='admin-product-meta'>
                        <span class='admin-meta-item'>📦 Stock : {$stock}</span>
                        <span class='admin-meta-item'>🏷️ {$categorie}</span>
                    </div>

                    <div class='admin-product-actions'>
                        <a href='controleurFrontal.php?controleur=produit&action=afficherFormulaireMiseAJour&idProduit={$idURL}' class='admin-btn-update'>
                            Mettre à jour
                        </a>
                        <a href='controleurFrontal.php?controleur=produit&action=supprimer&idProduit={$idURL}' class='admin-btn-delete'>
                            Supprimer
                        </a>
                    </div>
                </div>
            </article>";
        }
        ?>
    </section>
</main>
