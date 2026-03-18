<?php
/** @var \App\SaeDevWeb\Modele\DataObject\Produit $produit */

// Sécurité : vérifie que le produit existe
if (!$produit) {
    echo "<p>Produit introuvable.</p>";
    return;
}

// Image principale basée sur l'ID
$imagePath = "../ressources/img/" . $produit->getIdProduit() . ".jpg";
$defaultImg = "../ressources/img/placeholder.jpg";
$srcImage = file_exists($imagePath) ? $imagePath : $defaultImg;
?>


<main class="product-detail">
    <div class="product-container">
        <!-- Colonne gauche : Image -->
        <div class="product-gallery">
            <div class="main-image-wrapper">
                <img class="main-image"
                     src="<?= $srcImage ?>"
                     alt="<?= htmlspecialchars($produit->getNomProduit()) ?>" width="100" height="100">

            </div>
        </div>

        <!-- Colonne droite : Infos produit -->
        <div class="product-info">
            <h1 class="product-title"><?= htmlspecialchars($produit->getNomProduit()) ?></h1>

            <div class="product-meta">
                <span class="category-badge">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                        <line x1="7" y1="7" x2="7.01" y2="7"/>
                    </svg>
                    <?= htmlspecialchars($produit->getNomCategorie()) ?>
                </span>

                <?php if ($produit->getNbStock() > 0): ?>
                    <span class="stock-badge <?= $produit->getNbStock() <= 2 ? 'low-stock' : 'in-stock' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <?= $produit->getNbStock() <= 2 ? 'Stock faible (' . $produit->getNbStock() . ' restants)' : 'En stock' ?>
                    </span>
                <?php else: ?>
                    <span class="stock-badge out-of-stock">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                        Rupture de stock
                    </span>
                <?php endif; ?>
            </div>

            <div class="product-price-section">
                <p class="product-price"><?= number_format($produit->getPrix(), 2, ',', ' ') ?> €</p>
                <p class="price-info">TVA incluse</p>
            </div>

            <!-- Actions d'achat -->
            <?php if ($produit->getNbStock() > 0): ?>
                <form method="get" action="controleurFrontal.php" class="product-actions">
                    <input type="hidden" name="controleur" value="panier">
                    <input type="hidden" name="action" value="ajouter">
                    <input type="hidden" name="idProduit" value="<?= $produit->getIdProduit() ?>">

                    <div class="quantity-selector">
                        <label for="quantity">Quantité</label>
                        <div class="quantity-controls">
                            <button type="button" class="qty-btn" onclick="decrementQty()">−</button>
                            <input type="number"
                                   id="quantity"
                                   name="quantite"
                                   value="1"
                                   min="1"
                                   max="<?= $produit->getNbStock() ?>"
                                   >
                            <button type="button" class="qty-btn" onclick="incrementQty(<?= $produit->getNbStock() ?>)">+</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary btn-large">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                        Ajouter au panier
                    </button>
                </form>
            <?php else: ?>
                <button class="btn-disabled btn-large" disabled>
                    Produit indisponible
                </button>
            <?php endif; ?>

            <!-- Informations complémentaires -->
            <div class="product-details">
                <div class="detail-section">
                    <h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                            <polyline points="10 9 9 9 8 9"/>
                        </svg>
                        Description
                    </h3>
                    <p class="detail-content">
                        <?= nl2br(htmlspecialchars($produit->getDescription() ?: "Ce produit n'a pas encore de description détaillée.")) ?>
                    </p>
                </div>

                <div class="detail-section">
                    <h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                            <line x1="12" y1="22.08" x2="12" y2="12"/>
                        </svg>
                        Livraison & Retours
                    </h3>
                    <ul class="detail-list">
                        <li>📦 Livraison standard : 3-5 jours ouvrés</li>
                        <li>🚚 Livraison express disponible</li>
                        <li>↩️ Retours gratuits sous 14 jours</li>
                        <li>✅ Garantie satisfait ou remboursé</li>
                    </ul>
                </div>

                <div class="detail-section">
                    <h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                        </svg>
                        Détails techniques
                    </h3>
                    <ul class="detail-list">
                        <li><strong>Référence :</strong> #<?= $produit->getIdProduit() ?></li>
                        <li><strong>Catégorie :</strong> <?= htmlspecialchars($produit->getNomCategorie()) ?></li>
                        <li><strong>Stock disponible :</strong> <?= $produit->getNbStock() ?> unité(s)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function incrementQty(max) {
        const input = document.getElementById('quantity');
        const currentValue = parseInt(input.value);
        if (currentValue < max) {
            input.value = currentValue + 1;
        }
    }

    function decrementQty() {
        const input = document.getElementById('quantity');
        const currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
        }
    }
</script>
