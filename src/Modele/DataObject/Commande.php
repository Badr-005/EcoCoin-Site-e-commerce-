<?php
namespace App\SaeDevWeb\Modele\DataObject;

class Commande {
    private int $idCommande;
    private string $login;
    private string $dateCommande;
    private string $statutCommande;
    private float $montantTotal;
    private array $produits; // Tableau des produits associés

    public function __construct(array $data) {
        $this->idCommande = $data['idCommande'];
        $this->login = $data['login'];
        $this->dateCommande = $data['dateCommande'];
        $this->statutCommande = $data['statutCommande'];
        $this->montantTotal = $data['montantTotal'];
        $this->produits = $data['produits'] ?? [];
    }

    public function getIdCommande(): int { return $this->idCommande; }
    public function getLogin(): string { return $this->login; }
    public function getDateCommande(): string { return $this->dateCommande; }
    public function getStatutCommande(): string { return $this->statutCommande; }
    public function getMontantTotal(): float { return $this->montantTotal; }
    public function getProduits(): array { return $this->produits; }
}
