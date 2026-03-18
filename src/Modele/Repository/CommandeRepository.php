<?php
namespace App\SaeDevWeb\Modele\Repository;

use App\SaeDevWeb\Modele\DataObject\Commande;
use PDO;

class CommandeRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Récupérer l'historique complet des commandes d'un utilisateur
    public function recupererParLogin(string $login): array {
        $sql = "SELECT c.*, GROUP_CONCAT(CONCAT(p.idProduit, ':', cc.quantite) SEPARATOR ',') AS produit_quantite
                FROM p_commande c
                JOIN p_contenir_commande cc ON c.idCommande = cc.idCommande
                JOIN p_produit p ON cc.idProduit = p.idProduit
                WHERE c.login = :login
                GROUP BY c.idCommande
                ORDER BY c.dateCommande DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['login' => $login]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $commandes = [];
        foreach ($result as $row) {
            $produits = [];
            $liste = explode(',', $row['produit_quantite']);
            foreach ($liste as $item) {
                list($idProduit, $quantite) = explode(':', $item);
                $produits[] = ['idProduit' => (int)$idProduit, 'quantite' => (int)$quantite];
            }
            $data = $row;
            $data['produits'] = $produits;
            unset($data['produit_quantite']);
            $commandes[] = new Commande($data);
        }
        return $commandes;
    }
}
