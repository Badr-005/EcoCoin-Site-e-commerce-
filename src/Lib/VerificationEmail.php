<?php

namespace App\SaeDevWeb\Lib;
use App\SaeDevWeb\Modele\DataObject\Client;
use App\SaeDevWeb\Configuration\ConfigurationSite;
use App\SaeDevWeb\Modele\Repository\ClientRepository;

class VerificationEmail
{
    public static function envoiEmailValidation(Client $client): void
    {
        $destinataire = $client->getEmailAValider();
        $sujet = "Validation de l'adresse email";

        $enTete = "MIME-Version: 1.0\r\n";
        $enTete .= "Content-type:text/html;charset=UTF-8\r\n";

        $loginURL = rawurlencode($client->getLogin());
        $nonceURL = rawurlencode($client->getNonce());

        $URLAbsolue = ConfigurationSite::getURLAbsolue();

        $parsed = parse_url($URLAbsolue);
        $cheminRelatif = $parsed['path'] ? basename($parsed['path']) : 'controleurFrontal.php';

        // je construit URL relative à partir du fichier
        $lienValidationEmail = $cheminRelatif
            . '?action=validerEmail'
            . '&controleur=client'
            . '&login=' . $loginURL
            . '&nonce=' . $nonceURL;

        $corpsEmailHTML = "<a href=\"$lienValidationEmail\">Cliquez ici pour valider votre email</a>";
        // Simu de l'envoie de l'email
        echo "<div style='border:2px solid green; padding:10px; margin:10px;'>";
        echo "<h3>📧 Simulation d'envoi d'email</h3>";
        echo "<p><strong>Destinataire :</strong> $destinataire</p>";
        echo "<p><strong>Sujet :</strong> $sujet</p>";
        echo "<p><strong>Lien de validation :</strong><br>$corpsEmailHTML</p>";
        echo "</div>";


    }



    public static function traiterEmailValidation($login, $nonce): bool
    {
        $client = (new ClientRepository())->recupererParClePrimaire($login);

        if ($client === null) {
            return false;
        }

        if ($client->getNonce() !== $nonce) {
            return false;
        }

        // Validation réussie
        $client->setEmail($client->getEmailAValider());
        $client->setNonce("");

        (new ClientRepository())->mettreAJour($client);

        return true;
    }

    public static function aValideEmail(Client $client): bool
    {
        return $client->getEmail() !== "";
    }
}