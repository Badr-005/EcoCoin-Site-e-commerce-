<?php
use App\SaeDevWeb\Lib\ConnexionUtilisateur;
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="../ressources/css/styles.css">
    <link rel="shortcut icon" type="image/x-icon" href="../../../EcoCoin-Site-e-commerce-/ressources/img/icon.ico">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titre ?? "EcoCoin"; ?></title>
</head>
<body>

<header>
    <nav>
        <ul class="nav-left">
            <li><a href="controleurFrontal.php?controleur=accueil&action=afficher">Accueil</a></li>
            <li><a href="controleurFrontal.php?controleur=produit&action=afficherListe">Produits</a></li>
            <li><a href="controleurFrontal.php?controleur=categorie&action=afficherListe">Catégorie</a></li>
            <li><a href="controleurFrontal.php?controleur=panier&action=afficher">Panier</a></li>
            <li><a href="controleurFrontal.php?controleur=apropos&action=afficher">À propos</a></li>
        </ul>
        <ul class="nav-right">
            <?php if (!ConnexionUtilisateur::estConnecte()): ?>
                <li><a href="controleurFrontal.php?controleur=client&action=afficherFormulaireAuth">Se connecter</a></li>
            <?php else: ?>
                <?php if(ConnexionUtilisateur::estAdministrateur()): ?>
                    <li><a href="controleurFrontal.php?controleur=client&action=afficherPanneauAdministrateur">Panneau Administrateur</a></li>
                <?php endif; ?>
                <li><a href="controleurFrontal.php?controleur=commande&action=afficherHistorique">🗂️ Mes Commandes</a></li>
                <li><a href="controleurFrontal.php?controleur=client&action=afficherProfil">Mon Profil</a></li>
                <li><a href="controleurFrontal.php?controleur=client&action=deconnecter">Déconnexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <?php
    if(isset($cheminCorpsVue) && file_exists(__DIR__ . "/{$cheminCorpsVue}")) {
        require __DIR__ . "/{$cheminCorpsVue}";
    } else {
        echo "<p>Vue introuvable !</p>";
    }
    ?>
</main>

<footer class="footer">
    <p>&copy; <?= date('Y'); ?> EcoCoin — Donnons une seconde vie aux objets ♻️ - Sendouk Mohamed - Hernandez Vautier Amaru - Belaid Badr</p>
</footer>

</body>
</html>
