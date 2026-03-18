<h1>Nos Produits - EcoCoin</h1>
<link rel="stylesheet" href="../ressources/css/navstyles.css" />

<main>
    <section class="product-grid">
        <?php
        /** @var \App\SaeDevWeb\Modele\DataObject\Produit[] $produits */

        foreach ($produits as $produit) {
            $idProduit = htmlspecialchars($produit->getIdProduit());
            $nom = htmlspecialchars($produit->getNomProduit());
            $prix = number_format($produit->getPrix(), 2);
            $stock = htmlspecialchars($produit->getNbStock());
            $categorie = htmlspecialchars($produit->getNomCategorie());
            $idURL = urlencode($idProduit);
            $stockClass = ($produit->getNbStock() <= 0) ? "rupture-stock" : "";



            $imagePath = "../ressources/img/{$idProduit}.jpg";
            $defaultImg = "../ressources/img/placeholder.jpg";

            // Badge dynamique
            $badge = "";
            $stockClass = "";

            if ($stock <= 0) {
                $badge = "<span class='badge badge-rupture'>Rupture</span>";
                $stockClass = "out-of-stock";
            } elseif ($stock <= 2) {
                $badge = "<span class='badge badge-faible'>Stock faible</span>";
                $stockClass = "low-stock";
            }

            echo "
            <article class='product-card {$stockClass}'>
                <a href='controleurFrontal.php?controleur=produit&action=afficherDetails&idProduit={$idURL}' class='product-link'>
                    <div class='product-image'>
                        <img src='{$imagePath}' alt='Image du produit {$nom}' onerror=\"this.src='{$defaultImg}';\">
                        {$badge}
                    </div>

                    <div class='product-info'>
                        <h2 class='product-name'>{$nom}</h2>
                        <p class='product-price'>{$prix}€</p>

                        <div class='product-meta'>
                            <span class='meta-item'>📦 Stock : {$stock}</span>
                            <span class='meta-item'>🏷️ {$categorie}</span>
                        </div>

                        <div class='product-action'>
                            <span class='button-hover'>
                                Voir les détails →
                            </span>
                        </div>
                    </div>
                </a>
            </article>";
        }
        ?>
    </section>
</main>
