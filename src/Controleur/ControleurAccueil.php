<?php

namespace App\SaeDevWeb\Controleur;

class ControleurAccueil extends ControleurGenerique
{
    public static function afficher(): void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Accueil - EcoCoin",
            "cheminCorpsVue" => "accueil/accueil.php"
        ]);
    }



}