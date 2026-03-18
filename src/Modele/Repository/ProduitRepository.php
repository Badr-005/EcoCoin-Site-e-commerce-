<?php
namespace App\SaeDevWeb\Modele\Repository;

use App\SaeDevWeb\Modele\DataObject\AbstractDataObject;
use App\SaeDevWeb\Modele\DataObject\Produit;
use PDO;

class ProduitRepository extends AbstractRepository {

    // Transforme un tableau SQL en objet Produit
    protected function construireDepuisTableauSQL(array $produitFormatTableau): Produit {
        return new Produit(
            $produitFormatTableau['idProduit'] ?? 0,
            $produitFormatTableau['nomProduit'] ?? "",
            $produitFormatTableau['prix'] ?? 0.0,
            $produitFormatTableau['nbStock'] ?? 0,
            $produitFormatTableau['nomCategorie'] ?? "",
            $produitFormatTableau['description'] ?? ""
        );
    }

    // Nom de la table
    protected function getNomTable(): string {
        return "produit";
    }

    // Clé primaire
    protected function getNomClePrimaire(): string {
        return "idProduit";
    }

    // Noms des colonnes
    protected function getNomsColonnes(): array {
        return ["idProduit", "nomProduit", "description", "prix", "nbStock", "nomCategorie"];
    }

    // Transforme un objet Produit en tableau pour SQL
    protected function formatTableauSQL(AbstractDataObject $produit): array {
        /** @var Produit $produit */
        return [
            "idProduitTag" => $produit->getIdProduit(),
            "nomProduitTag" => $produit->getNomProduit(),
            "descriptionTag" => $produit->getDescription(),
            "prixTag" => $produit->getPrix(),
            "nbStockTag" => $produit->getNbStock(),
            "nomCategorieTag" => $produit->getNomCategorie(),
        ];
    }


    public function recupererParClePrimaire(string $cle): ?AbstractDataObject
    {
        $sql = "SELECT * FROM p_produit WHERE idProduit = :cleTag";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        $values = [
            "cleTag" => $cle
        ];

        $pdoStatement->execute($values);

        $resultat = $pdoStatement->fetch(PDO::FETCH_ASSOC);

        if (!$resultat) {
            return null;
        }

        return $this->construireDepuisTableauSQL($resultat);
    }

    public function recupererCategories(): array
    {
        $sql = "SELECT DISTINCT nomCategorie FROM p_produit ORDER BY nomCategorie";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);
        $categories = [];

        foreach ($pdoStatement as $ligne) {
            $categories[] = $ligne['nomCategorie'];
        }

        return $categories;
    }

    public function recupererParCategorie(String $categorie): array
    {
        $nomTable = $this->getNomTable();
        $sql = "SELECT * FROM p_produit WHERE nomCategorie = :categorie";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(["categorie" => $categorie]);

        $resultats = [];
        foreach ($pdoStatement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $resultats[] = $this->construireDepuisTableauSQL($row);
        }

        return $resultats;
    }

    public function recupererIdMaxProduit(): int{
        $sql="SELECT MAX(idProduit) FROM p_produit";
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement= $pdo->query($sql);
        $id=$statement->fetch();

        return $id[0];
    }


    public function creerProduit(string $nom, string $description, float $prix, string $categorie, int $stock): int
    {
        $id=$this->recupererIdMaxProduit()+1;
        $sql = "INSERT INTO p_produit (idProduit,nomProduit, description, prix, nomCategorie, nbStock)
            VALUES (:id, :nom, :description, :prix, :categorie, :stock)";

        $pdo = ConnexionBaseDeDonnees::getPdo();
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "id"=>$id,
            "nom" => $nom,
            "description" => $description,
            "prix" => $prix,
            "categorie" => $categorie,
            "stock" => $stock
        ]);

        return $id;
    }


}
