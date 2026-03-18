<?php

namespace App\SaeDevWeb\Controleur;

use App\SaeDevWeb\Modele\Repository\PanierRepository;
use App\SaeDevWeb\Lib\ConnexionUtilisateur;
use App\SaeDevWeb\Modele\Repository\ProduitRepository;

class ControleurPanier extends ControleurGenerique
{
    public static function afficher()
    {
        if (ConnexionUtilisateur::estConnecte()) {
            $login = ConnexionUtilisateur::getLoginClientConnecte();
            $repo = new PanierRepository();
            $panier = $repo->recupererParLogin($login);
            if (!$panier) { $panier = $repo->creer($login); }
            $lignes = $repo->recupererLignes($panier->getIdPanier());
            $panier->setLignes($lignes);
            self::afficherVue("vueGenerale.php", [
                "titre" => "Mon panier",
                "cheminCorpsVue" => "panier/afficher.php",
                "panier" => $panier
            ]);
        } else {
            // Transformer $_SESSION['panier'] en un objet/fake panier pour afficher les produits
            $repoProduit = (new ProduitRepository());
            $lignes = [];
            $montantTotal = 0;
            if(!empty($_SESSION['panier'])) {
                foreach ($_SESSION['panier'] as $idProduit => $quantite) {
                    $produit = $repoProduit->recupererParClePrimaire($idProduit);
                    if ($produit) {
                        $lignes[] = ["produit" => $produit, "quantite" => $quantite];
                        $montantTotal += $produit->getPrix() * $quantite;
                    }
                }
            }
            self::afficherVue("vueGenerale.php", [
                "titre" => "Mon panier",
                "cheminCorpsVue" => "panier/afficher.php",
                "panier" => (object)[
                    'getLignes' => fn() => $lignes,
                    'getMontantTotal' => fn() => $montantTotal,
                    'getQuantiteTotale' => fn() => array_sum(array_column($lignes, 'quantite'))
                ]
            ]);
        }
    }

    public static function ajouter() {

        $idProduit = $_GET["idProduit"] ?? null;
        $quantite = $_GET["quantite"] ?? 1;
        if ($idProduit == null) {
            self::afficherErreur("Produit manquant.");
            return;
        }

        if (ConnexionUtilisateur::estConnecte()) {
            $login = ConnexionUtilisateur::getLoginClientConnecte();
            $repo = new PanierRepository();
            $panier = $repo->recupererParLogin($login);
            if (!$panier) {
                $panier = $repo->creer($login);
            }
            $repo->ajouterProduit($panier->getIdPanier(), $idProduit, $quantite);
        } else {
            // Panier temporaire en session pour non-connecté
            if (!isset($_SESSION['panier'])) $_SESSION['panier'] = [];
            $_SESSION['panier'][$idProduit] = ($_SESSION['panier'][$idProduit] ?? 0) + $quantite;
        }

        header("Location: controleurFrontal.php?controleur=panier&action=afficher");
        exit();
    }




    public static function retirer()
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::afficherErreur("Vous devez être connecté pour modifier votre panier.");
            return;
        }

        $login = ConnexionUtilisateur::getLoginClientConnecte();
        $idProduit = $_GET["idProduit"] ?? null;

        if ($idProduit === null) {
            self::afficherErreur("Produit manquant.");
            return;
        }

        $repo = new PanierRepository();
        $panier = $repo->recupererParLogin($login);

        if ($panier) {
            $repo->retirerProduit($panier->getIdPanier(), $idProduit);
        }

        header("Location: controleurFrontal.php?controleur=panier&action=afficher");
        exit();
    }

    public static function vider()
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::afficherErreur("Vous devez être connecté pour vider votre panier.");
            return;
        }

        $login = ConnexionUtilisateur::getLoginClientConnecte();

        $repo = new PanierRepository();
        $panier = $repo->recupererParLogin($login);

        if ($panier) {
            $repo->viderPanier($panier->getIdPanier());
        }

        header("Location: controleurFrontal.php?controleur=panier&action=afficher");
        exit();
    }
}
