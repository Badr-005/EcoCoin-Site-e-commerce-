<?php

namespace App\SaeDevWeb\Controleur;

class ControleurGenerique
{

    public static function afficherErreur(string $messageErreur): void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Page d'erreur",
            "cheminCorpsVue" => "client/erreur.php","produit/erreur.php",
            "messageErreur" => $messageErreur
        ]);
    }

    protected static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres);
        require __DIR__ . "/../vue/$cheminVue";
    }
}