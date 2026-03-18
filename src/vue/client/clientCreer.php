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

        <h1 class="eco-title">Inscription réussie ! 🎉</h1>
        <p class="eco-subtitle">Bienvenue sur EcoCoin, <?= htmlspecialchars($client->getPrenomClient()) ?> !</p>

        <div class="eco-info">
            <div class="info-icon">📧</div>
            <div class="info-text">
                <h3>Validez votre email</h3>
                <p>Un email de confirmation a été envoyé à <strong><?= htmlspecialchars($client->getEmailAValider()) ?></strong></p>
                <p>Cliquez sur le lien dans l'email pour activer votre compte.</p>
            </div>
        </div>

        <div class="eco-steps">
            <div class="step">
                <div class="step-number">1</div>
                <p>Vérifiez votre boîte mail</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <p>Cliquez sur le lien de validation</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <p>Connectez-vous et commencez !</p>
            </div>
        </div>

        <div class="eco-buttons">
            <a href="controleurFrontal.php?action=afficherFormulaireAuth&controleur=client" class="eco-btn primary">
                Se connecter
            </a>
            <a href="controleurFrontal.php" class="eco-btn outline">
                Découvrir les produits
            </a>
        </div>

        <p class="eco-help">
            Vous n'avez pas reçu l'email ? Vérifiez vos spams ou <a href="mailto:support@ecocoin.fr">contactez le support</a>
        </p>
    </div>
</div>
