<div class="categories-page">
    <div class="categories-header">
        <h1>Nos Catégories</h1>
        <p>Découvrez tous nos produits classés par type</p>
    </div>

    <div class="categories-grid">
        <!-- Catégorie Consommable -->
        <a href="controleurFrontal.php?controleur=produit&action=afficherListe&categorie=Consommable"
           class="category-card consommable">
            <div class="category-icon">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8h1a4 4 0 0 1 0 8h-1"/>
                    <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>
                    <line x1="6" y1="1" x2="6" y2="4"/>
                    <line x1="10" y1="1" x2="10" y2="4"/>
                    <line x1="14" y1="1" x2="14" y2="4"/>
                </svg>
            </div>

            <h2 class="category-name">Consommable</h2>

            <p class="category-description">
                Produits alimentaires, boissons et articles à usage unique pour le quotidien
            </p>

            <span class="category-link">
                Voir les produits
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </span>
        </a>

        <!-- Catégorie Non-Consommable -->
        <a href="controleurFrontal.php?controleur=produit&action=afficherListe&categorie=Non-Consommable"
           class="category-card non-consommable">
            <div class="category-icon">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                </svg>
            </div>

            <h2 class="category-name">Non-Consommable</h2>

            <p class="category-description">
                Électronique, vêtements, accessoires et objets réutilisables de seconde main
            </p>

            <span class="category-link">
                Voir les produits
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="5" y1="12" x2="19" y2="12"/>
                    <polyline points="12 5 19 12 12 19"/>
                </svg>
            </span>
        </a>
    </div>
</div>
