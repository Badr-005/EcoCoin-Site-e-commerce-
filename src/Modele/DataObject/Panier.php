<?php

namespace App\SaeDevWeb\Modele\DataObject;

class Panier extends AbstractDataObject
{
    private int $idPanier;
    private string $loginClient;

    /** @var array<int, array{produit: Produit, quantite: int}> */

    private array $lignes = [];

    public function __construct(int $idPanier, string $loginClient)
    {
        $this->idPanier = $idPanier;
        $this->loginClient = $loginClient;
    }

    public function getIdPanier(): int { return $this->idPanier; }
    public function getLoginClient(): string { return $this->loginClient; }

    public function getLignes(): array { return $this->lignes; }

    public function setLignes(array $lignes): void
    {
        $this->lignes = $lignes;
    }

    public function getMontantTotal(): float
    {
        $total = 0;
        foreach ($this->lignes as $l) {
            $total += $l["produit"]->getPrix() * $l["quantite"];
        }
        return $total;
    }

    public function getQuantiteTotale(): int
    {
        $q = 0;
        foreach ($this->lignes as $l) {
            $q += $l["quantite"];
        }
        return $q;
    }

}
