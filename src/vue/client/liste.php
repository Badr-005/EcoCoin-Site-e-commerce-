<body>
<h1>Liste des clients</h1>

<?php
use App\SaeDevWeb\Modele\DataObject\Client;
/** @var Client[] $clients */

if (empty($clients)) {
    echo "<p>Aucun client trouvé.</p>";
} else {
    echo '<div class="clients-container">';
    echo "<a href='controleurFrontal.php?controleur=client&action=afficherFormulaireCreation' class='admin'><p>Ajouter</p></a>";
    foreach ($clients as $client) {

        // On sécurise toujours ce qu’on affiche
        $login = htmlspecialchars($client->getLogin());
        $nom = htmlspecialchars($client->getNomClient());
        $prenom = htmlspecialchars($client->getPrenomClient());
        $adresse = htmlspecialchars($client->getAdressePostale());
        $tel = htmlspecialchars($client->getNumTel());
        $email = htmlspecialchars($client->getEmail());
        $estAdmin = $client->isEstAdmin() ? "Oui" : "Non";

        echo "
        <div class='client-card'>
            <h2>$prenom $nom</h2>
            <p><strong>Login :</strong> $login</p>
            <p><strong>Email :</strong> $email</p>
            <p><strong>Adresse :</strong> $adresse</p>
            <p><strong>Téléphone :</strong> $tel</p>
            <p><strong>Admin :</strong> $estAdmin</p>
            <a href='controleurFrontal.php?controleur=client&action=afficherFormulaireMiseAJour&login={$login}' class='admin'><p>Mettre à jour</p></a>
            <a href='controleurFrontal.php?controleur=client&action=supprimer&login={$login}' class='suppression'><p>Supprimer</p></a>
        </div>";
    }

    echo '</div>';
}
?>
</body>
