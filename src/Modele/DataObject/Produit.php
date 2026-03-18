<?php
namespace App\SaeDevWeb\Modele\DataObject;

use App\SaeDevWeb\Modele\Repository\ConnexionBaseDeDonnees;

class Produit extends AbstractDataObject {

    private int $idProduit;
    private string $nomProduit;
    private float $prix;
    private int $nbStock;
    private string $nomCategorie;

    private string $description;

    // ----------------------
    // Constructeur
    // ----------------------
    public function __construct(
        int $idProduit,
        string $nomProduit,
        float $prix,
        int $nbStock,
        string $nomCategorie,
        string $description = ''
    ) {
        $this->idProduit = $idProduit;
        $this->nomProduit = substr($nomProduit, 0, 64);
        $this->prix = $prix;
        $this->nbStock = $nbStock;
        $this->nomCategorie = substr($nomCategorie, 0, 64);
        $this->description = $description;
    }

    // ----------------------
    // Getters et Setters
    // ----------------------
    public function getIdProduit(): int
    {
        return $this->idProduit;
    }

    public function getNomProduit(): string
    {
        return $this->nomProduit;
    }

    public function setNomProduit(string $nomProduit)
    {
        $this->nomProduit = substr($nomProduit, 0, 64);
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    public function setPrix(float $prix)
    {
        $this->prix = $prix;
    }

    public function getNbStock(): int
    {
        return $this->nbStock;
    }

    public function setNbStock(int $nbStock)
    {
        $this->nbStock = $nbStock;
    }

    public function getNomCategorie(): string
    {
        return $this->nomCategorie;
    }

    public function setNomCategorie(string $nomCategorie)
    {
        $this->nomCategorie = substr($nomCategorie, 0, 64);
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function setDescription(string $description)
        {
        $this->description = $description;
        }

    /*
    // Pour pouvoir convertir un objet en chaîne de caractères mais au cas ou
    public function __toString(): string {
        return "Produit : " . $this->nomProduit .
               " | Prix : " . $this->prix .
               " | Stock : " . $this->nbStock .
               " | Catégorie : " . $this->nomCategorie;
    }
    */
}
