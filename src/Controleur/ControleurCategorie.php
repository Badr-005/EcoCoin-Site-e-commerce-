<?php

namespace App\SaeDevWeb\Controleur;

use App\SaeDevWeb\Modele\Repository\ProduitRepository;

class ControleurCategorie extends ControleurGenerique
{
    public static function afficherListe(): void
    {
        // Récupère les catégories uniques depuis la base
        $categories = (new ProduitRepository())->recupererCategories();

        self::afficherVue("vueGenerale.php", [
            "titre" => "Nos Catégories",
            "cheminCorpsVue" => "categorie/liste.php",
            "categories" => $categories
        ]);
    }
}