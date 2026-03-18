<?php
/** @var \App\SaeDevWeb\Modele\DataObject\Client $client */
?>

<div class="eco-welcome">
    <div class="eco-container">
        <div class="eco-check">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" fill="#2e7d32"/>
                <path d="M8 12L11 15L16 9" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
        </div>

        <h1 class="eco-title">Bienvenue, <?= htmlspecialchars($client->getPrenomClient()) ?> ! 👋</h1>
        <p class="eco-subtitle">Vous êtes connecté(e) à votre compte EcoCoin</p>

        <div class="eco-actions">
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="eco-card">
                <div class="eco-icon">🛍️</div>
                <h3>Découvrir les produits</h3>
                <p>Parcourez notre catalogue</p>
            </a>

            <a href="controleurFrontal.php?controleur=panier&action=afficherListe" class="eco-card">
                <div class="eco-icon">🛒</div>
                <h3>Mon panier</h3>
                <p>Articles en attente</p>
            </a>

        </div>

        <div class="eco-buttons">
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="eco-btn primary">
                Continuer mes achats
            </a>
            <a href="controleurFrontal.php" class="eco-btn outline">
                Retour à l'accueil
            </a>
        </div>
    </div>
</div>
