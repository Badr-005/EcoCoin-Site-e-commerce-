<?php
/** @var string $messageErreur */
?>

<div class="error-page">
    <div class="error-container">
        <div class="error-icon">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#c62828" stroke-width="2">
                ircle cx="12" cy="12"2" r="10"/>
                <line x1="15" y1="9" x2="9" y2="15"/>
                <line x1="9" y1="9" x2="15" y2="15"/>
            </svg>
        </div>

        <h1 class="error-title">Oups ! Une erreur est survenue</h1>

        <div class="error-message">
            <p><?= htmlspecialchars($messageErreur) ?></p>
        </div>

        <div class="error-actions">
            <a href="javascript:history.back()" class="btn-secondary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                Retour
            </a>
            <a href="controleurFrontal.php?controleur=produit&action=afficherListe" class="btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Voir les produits
            </a>
            <a href="controleurFrontal.php" class="btn-outline">
                Retour à l'accueil
            </a>
        </div>

        <div class="error-help">
            <p>💡 <strong>Besoin d'aide ?</strong></p>
            <p>Si le problème persiste, <a href="mailto:support@ecocoin.fr">contactez notre support</a></p>
        </div>
    </div>
</div>
