<?php
namespace App\SaeDevWeb\Controleur;

use App\SaeDevWeb\Modele\Repository\CommandeRepository;
use App\SaeDevWeb\Modele\Repository\ConnexionBaseDeDonnees;
use App\SaeDevWeb\Lib\ConnexionUtilisateur;
use App\SaeDevWeb\Modele\Repository\PanierRepository;
use App\SaeDevWeb\Controleur\ControleurProduit;
class ControleurCommande
{
    public static function afficherHistorique() {

        $login = ConnexionUtilisateur::getLoginClientConnecte();
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $repository = new CommandeRepository($pdo);
        $commandes = $repository->recupererParLogin($login);

        $titre = "Mes commandes";
        $cheminCorpsVue = "commande/historique.php";
        require __DIR__ . "/../vue/vueGenerale.php";
    }
    public static function valider() {
        if (!ConnexionUtilisateur::estConnecte()) {
            \App\SaeDevWeb\Controleur\ControleurProduit::afficherErreur("Vous devez être connecté pour passer commande.");
            return;
        }

        $login = ConnexionUtilisateur::getLoginClientConnecte();
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $repoPanier = new PanierRepository($pdo);
        $repoCommande = new CommandeRepository($pdo);

        $panier = $repoPanier->recupererParLogin($login);
        if (!$panier || empty($panier->getLignes())) {
            ControleurProduit::afficherErreur("Votre panier est vide.");
            return;
        }

        // montant calcul
        $montantTotal = $panier->getMontantTotal();

        // je créer la commande
        $sqlCommande = "INSERT INTO p_commande (login, montantTotal) VALUES (:login, :montantTotal)";
        $stmt = $pdo->prepare($sqlCommande);
        $stmt->execute(['login' => $login, 'montantTotal' => $montantTotal]);
        $idCommande = $pdo->lastInsertId();

        // j'ajoute les produit dedans
        $sqlLigne = "INSERT INTO p_contenir_commande (idCommande, idProduit, quantite) VALUES (:idCommande, :idProduit, :quantite)";
        $stmtLigne = $pdo->prepare($sqlLigne);
        foreach ($panier->getLignes() as $ligne) {
            $idProduit = $ligne['produit']->getIdProduit();
            $quantite = $ligne['quantite'];
            $stmtLigne->execute(['idCommande' => $idCommande, 'idProduit' => $idProduit, 'quantite' => $quantite]);
        }
        // Mettre à jour le stock produit
        foreach ($panier->getLignes() as $ligne) {
            $idProduit = $ligne['produit']->getIdProduit();
            $quantite = $ligne['quantite'];

            $sqlMajStock = "
        UPDATE p_produit 
        SET nbStock = GREATEST(nbStock - :quantite, 0) 
        WHERE idProduit = :idProduit";
            $stmtUpd = $pdo->prepare($sqlMajStock);
            $stmtUpd->execute([
                'quantite' => $quantite,
                'idProduit' => $idProduit
            ]);
        }

        // j'enleve les produit de la commande
        $repoPanier->viderPanier($panier->getIdPanier());

        // validation / message
        header("Location: controleurFrontal.php?controleur=commande&action=afficherHistorique");
        exit();
    }

}
