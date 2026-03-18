<?php

namespace App\SaeDevWeb\Controleur;
use App\SaeDevWeb\Lib\ConnexionUtilisateur;
use App\SaeDevWeb\Modele\Repository\ConnexionBaseDeDonnees;
use App\SaeDevWeb\Modele\Repository\ProduitRepository;
use App\SaeDevWeb\Modele\Repository\AbstractRepository;

class ControleurProduit extends ControleurGenerique
{
    // Affiche la liste des produits
    public static function afficherListe(): void {
        if(isset($_GET['categorie'])){
            $produits = (new ProduitRepository())->recupererParCategorie($_GET['categorie']);
        }
        else{
            $produits = (new ProduitRepository())->recuperer();
        }

        self::afficherVue("vueGenerale.php", [
            "produits" => $produits,
            "titre" => "Liste des produits",
            "cheminCorpsVue" => "produit/liste.php"
        ]);
    }

    // Affiche les détails d’un produit
    public static function afficherDetails(): void {
        if (!isset($_GET['idProduit'])) {
            self::afficherErreur("Aucun produit spécifié !");
            return;
        }

        $produit = (new ProduitRepository())->recupererParClePrimaire($_GET['idProduit']);
        if ($produit === null) {
            self::afficherErreur("Produit introuvable !");
        } else {
            self::afficherVue("vueGenerale.php", [
                "produit" => $produit,
                "titre" => "Détails du produit",
                "cheminCorpsVue" => "produit/detail.php"
            ]);
        }
    }

    public static function supprimer(): void
    {
        if (!isset($_REQUEST['idProduit'])) {
            self::afficherErreur("Aucun identifiant de produit fourni pour la suppression");
            return;
        }

        $idProduit = intval($_REQUEST['idProduit']);
        $produit = (new ProduitRepository())->recupererParClePrimaire($idProduit);

        if ($produit === null) {
            self::afficherErreur("Produit introuvable");
            return;
        }

        if (!ConnexionUtilisateur::estAdministrateur()) {
            self::afficherErreur("Seuls les administrateurs peuvent supprimer des produits.");
            return;
        }

        (new ProduitRepository())->supprimer($idProduit);

        $imagePath = "../ressources/img/" . $idProduit . ".jpg";
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        self::afficherVue("vueGenerale.php", [
            "nomProduit" => $produit->getNomProduit(),
            "idProduit" => $idProduit,
            "titre" => "Produit supprimé",
            "cheminCorpsVue" => "produit/produitSupprime.php"
        ]);
        return; // <-- stop après l'affichage
    }


    public static function afficherFormulaireCreation()
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            self::afficherErreur("Accès réservé aux administrateurs.");
            return;
        }

        self::afficherVue("vueGenerale.php", [
            "titre" => "Ajouter un produit",
            "cheminCorpsVue" => "produit/formulaireCreation.php"
        ]);
    }

    public static function mettreAJourDepuisFormulaire()
    {
        if (!isset($_POST['idProduit'])) {
            MessageFlash::ajouter("danger", "Produit introuvable.");
            ControleurProduit::afficherListe();
            return;
        }

        $idProduit = $_POST['idProduit'];
        $repo = new ProduitRepository();
        $produit = $repo->recupererParClePrimaire($idProduit);

        if (!$produit) {
            MessageFlash::ajouter("danger", "Produit non trouvé.");
            ControleurProduit::afficherListe();
            return;
        }

        $produit->setNomProduit($_POST['nomProduit']);
        $produit->setDescription($_POST['description']);
        $produit->setPrix($_POST['prix']);
        $produit->setNbStock($_POST['stock']);
        $produit->setNomCategorie($_POST['categorie']);

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['image']['tmp_name'];
            $destDir = __DIR__ . '/../../ressources/img/';
            $filename = $idProduit . ".jpg";
            $destPath = $destDir . $filename;
            if (file_exists($destPath)) {
                unlink($destPath);
            }
            move_uploaded_file($tmpName, $destPath);
        }

        $repo->mettreAJour($produit);

        self::afficherVue("vueGenerale.php", [
            "nomProduit" => $produit->getNomProduit(),
            "idProduit" => $produit->getIdProduit(),
            "titre" => "Produit mis à jour",
            "cheminCorpsVue" => "produit/produitMiseAJour.php"
        ]);
        return; // <-- stop après l'affichage
    }




    public static function afficherFormulaireMiseAJour(): void
    {
        // Vérifier que l'id du produit est fourni
        if (!isset($_REQUEST['idProduit'])) {
            self::afficherErreur("Aucun identifiant de produit fourni pour la mise à jour");
            return;
        }

        $idProduit = intval($_REQUEST['idProduit']);

        // Récupérer le produit
        $produit = (new ProduitRepository())->recupererParClePrimaire($idProduit);

        // Vérifier que le produit existe
        if ($produit === null) {
            self::afficherErreur("Produit introuvable");
            return;
        }

        // Vérifier l'autorisation : uniquement administrateur
        if (!ConnexionUtilisateur::estAdministrateur()) {
            self::afficherErreur("Seuls les administrateurs peuvent modifier un produit");
            return;
        }

        // Afficher le formulaire
        self::afficherVue("vueGenerale.php", [
            "produit" => $produit,
            "titre" => "Mise à jour du produit",
            "cheminCorpsVue" => "produit/formulaireMiseAJour.php"
        ]);
    }


    public static function creerDepuisFormulaire()
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("danger", "Action réservée aux administrateurs.");
            ControleurProduit::afficherListe();
            return;
        }

        $nomProduit = $_POST['nomProduit'] ?? null;
        $description = $_POST['description'] ?? "";
        $prix = $_POST['prix'] ?? null;
        $categorie = $_POST['categorie'] ?? null;
        $nbStock = $_POST['stock'] ?? null;

        if (!$nomProduit || !$prix || !$categorie || !$nbStock) {
            MessageFlash::ajouter("danger", "Informations insuffisantes pour créer un produit.");
            ControleurProduit::afficherListe();
            return;
        }

        $repo = new ProduitRepository();
        $idProduit = $repo->creerProduit($nomProduit, $description, $prix, $categorie, $nbStock);

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['image']['tmp_name'];
            $destDir = __DIR__ . '/../../ressources/img/';
            $filename = $idProduit . ".jpg";
            $destPath = $destDir . $filename;
            if (file_exists($destPath)) {
                unlink($destPath);
            }
            move_uploaded_file($tmpName, $destPath);
        }

        self::afficherVue("vueGenerale.php", [
            "nomProduit" => $nomProduit,
            "idProduit" => $idProduit,
            "titre" => "Création Réussie",
            "cheminCorpsVue" => "produit/produitCree.php"
        ]);
        return; // <-- stop après l'affichage
    }



}

