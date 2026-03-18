<?php

namespace App\SaeDevWeb\Controleur;

class ControleurApropos extends ControleurGenerique {
    public static function afficher(): void {
        $titre = "À propos";
        $cheminCorpsVue = "apropos/afficher.php";
        $parametres = [
            "titre" => $titre,
            "cheminCorpsVue" => $cheminCorpsVue
        ];
        self::afficherVue("vueGenerale.php", $parametres);
    }
}
