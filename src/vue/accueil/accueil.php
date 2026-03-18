<?php
use App\SaeDevWeb\Modele\Repository\ProduitRepository;

/** @var ProduitRepository $produitRepo */
$produitRepo = new ProduitRepository();

// Récupérer les produits depuis la base
$produits = $produitRepo->recuperer();

// On prend le premier produit comme vedette
$produitVedette = $produits[0] ?? null;
?>

<link rel="stylesheet" href="../ressources/css/navstyles.css" />

<main class="home-container">
    <!-- HERO -->
    <section class="home-hero">
        <div class="hero-content">
            <h1>Bienvenue sur <span class="brand">EcoCoin</span></h1>
            <p>Rachète, sauve, économise. Donne une seconde vie aux objets du quotidien et fais un geste pour la planète 🌱</p>
            <div class="hero-buttons">
                <a class="button primary" href="controleurFrontal.php?controleur=produit&action=afficherListe">
                    Voir nos produits
                </a>
                <a class="button secondary" href="#concept">Découvrir notre mission</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="../ressources/img/logo-eco-coin.png" alt="EcoCoin">
        </div>
    </section>

    <?php if ($produitVedette): ?>
        <section class="home-featured">
            <div class="section-header">
                <h2>Produit vedette</h2>
                <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="link-all">
                    Voir tout
                </a>
            </div>

            <?php
            $id = htmlspecialchars($produitVedette->getIdProduit());
            $nom = htmlspecialchars($produitVedette->getNomProduit());
            $prix = number_format($produitVedette->getPrix(), 2);
            $stock = htmlspecialchars($produitVedette->getNbStock());
            $categorie = htmlspecialchars($produitVedette->getNomCategorie());
            $imagePath = "../ressources/img/{$id}.jpg";
            $defaultImg = "../ressources/img/placeholder.jpg";
            ?>

            <div class="featured-banner">
                <div class="featured-image">
                    <img src="<?= $imagePath ?>" alt="Produit vedette : <?= $nom ?>" onerror="this.src='<?= $defaultImg ?>';">
                    <span class="badge">Vedette 🌟</span>
                </div>

                <div class="featured-content">
                    <h3><?= $nom ?></h3>
                    <p class="price"><?= $prix ?>€</p>
                    <p class="stock <?= $stock > 0 ? 'in-stock' : 'out-stock' ?>">
                        <?= $stock > 0 ? "En stock" : "Rupture de stock" ?>
                    </p>
                    <p class="category">Catégorie : <?= $categorie ?></p>
                    <a class="button" href="controleurFrontal.php?controleur=produit&action=afficherDetails&idProduit=<?= urlencode($id) ?>">
                        Découvrir ce produit
                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>


    <section class="home-about" id="concept">
        <h2>Notre concept</h2>
        <p>Chez <strong>EcoCoin</strong>, chaque objet a une histoire qui mérite d'être raconté. Nous rachetons des articles entamés ou usagés pour leur donner une nouvelle vie, réduire le gaspillage et valoriser une consommation plus responsable.</p>
    </section>
</main>

