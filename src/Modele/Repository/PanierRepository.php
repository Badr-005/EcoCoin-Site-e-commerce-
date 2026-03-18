<?php

namespace App\SaeDevWeb\Modele\Repository;

use App\SaeDevWeb\Modele\DataObject\Panier;
use App\SaeDevWeb\Modele\DataObject\Produit;
use App\SaeDevWeb\Modele\DataObject\AbstractDataObject;
use App\SaeDevWeb\Modele\Repository\ConnexionBaseDeDonnees;
use App\SaeDevWeb\Modele\Repository\ProduitRepository;
use PDO;

class PanierRepository extends AbstractRepository
{
    protected function getNomTable(): string { return "p_panier"; }
    protected function getNomClePrimaire(): string { return "idPanier"; }
    protected function getNomsColonnes(): array { return ["idPanier", "loginClient"]; }

    protected function construireDepuisTableauSQL(array $t): Panier
    {
        return new Panier($t["idPanier"], $t["loginClient"]);
    }

    protected function formatTableauSQL(AbstractDataObject $panier): array
    {
        return [
            "idPanier" => $panier->getIdPanier(),
            "loginClient" => $panier->getLoginClient()
        ];
    }

    public function recupererParLogin(string $login): ?Panier
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $sql = "SELECT * FROM p_panier WHERE loginClient = :login";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["login" => $login]);

        $t = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$t) return null;

        $panier = $this->construireDepuisTableauSQL($t);
        $panier->setLignes($this->recupererLignes($panier->getIdPanier()));

        return $panier;
    }

    public function creer(string $loginClient): Panier
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $sql = "INSERT INTO p_panier(loginClient) VALUES (:login)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["login" => $loginClient]);

        $id = $pdo->lastInsertId();
        return new Panier($id, $loginClient);
    }

    public function recupererLignes(int $idPanier): array
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $sql = "SELECT p.*, c.quantite
            FROM p_contenir c
            JOIN p_produit p ON p.idProduit = c.idProduit
            WHERE c.idPanier = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(["id" => $idPanier]);

        $result = [];
        $repoProduit = new ProduitRepository();

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $t) {
            $produit = $repoProduit->recupererParClePrimaire($t["idProduit"]);

            $result[] = [
                "produit" => $produit,
                "quantite" => $t["quantite"]
            ];
        }
        return $result;
    }

    public function ajouterProduit(int $idPanier, int $idProduit, int $quantite)
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $sql = "SELECT quantite 
            FROM p_contenir 
            WHERE idPanier = :p AND idProduit = :prod";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "p" => $idPanier,
            "prod" => $idProduit
        ]);

        $row = $stmt->fetch();

        if ($row) {
            $sql = "UPDATE p_contenir
                SET quantite = quantite + :q
                WHERE idPanier = :p AND idProduit = :prod";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                "q" => $quantite,
                "p" => $idPanier,
                "prod" => $idProduit
            ]);

        } else {
            $sql = "INSERT INTO p_contenir (idPanier, idProduit, quantite)
                VALUES (:p, :prod, :q)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                "p" => $idPanier,
                "prod" => $idProduit,
                "q" => $quantite
            ]);
        }
    }



    public function retirerProduit(int $idPanier, int $idProduit)
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $sql = "DELETE FROM p_contenir WHERE idPanier = :p AND idProduit = :prod";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["p" => $idPanier, "prod" => $idProduit]);
    }

    public function viderPanier(int $idPanier)
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $sql = "DELETE FROM p_contenir WHERE idPanier = :p";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["p" => $idPanier]);
    }
}
