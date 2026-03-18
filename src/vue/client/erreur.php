<!-- erreur.php -->
<div class="error-page">
    <div class="error-container">
        <div class="error-icon">❌</div>
        <h1>Une erreur est survenue</h1>
        <p class="error-message"><?= htmlspecialchars($messageErreur) ?></p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="button button-secondary">Retour</a>
            <a href="controleurFrontal.php" class="button">Accueil</a>
        </div>
    </div>
</div>
