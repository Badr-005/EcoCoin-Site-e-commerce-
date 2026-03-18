<?php

namespace App\SaeDevWeb\Modele\Repository;

use App\SaeDevWeb\Modele\DataObject\AbstractDataObject;

abstract class AbstractRepository
{
    protected abstract function getNomTable(): string;
    protected abstract function getNomClePrimaire(): string;
    protected abstract function getNomsColonnes(): array;
    protected abstract function formatTableauSQL(AbstractDataObject $objet): array;
    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject;

    /**
     * @return AbstractDataObject[]
     */
    public function recuperer(): array
    {
        $nomTable = $this->getNomTable();
        $sql = "SELECT * FROM p_$nomTable";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query($sql);

        $resultats = [];
        foreach ($pdoStatement as $row) {
            $resultats[] = $this->construireDepuisTableauSQL($row);
        }

        return $resultats;
    }

    public function recupererParClePrimaire(string $valeurClePrimaire): ?AbstractDataObject
    {
        $nomTable = $this->getNomTable();
        $nomClePrimaire = $this->getNomClePrimaire();

        $sql = "SELECT * FROM p_$nomTable WHERE $nomClePrimaire = :cleTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['cleTag' => $valeurClePrimaire]);

        $objetFormatTableau = $pdoStatement->fetch();

        if ($objetFormatTableau === false) {
            return null;
        }

        return $this->construireDepuisTableauSQL($objetFormatTableau);
    }

    public function ajouter(AbstractDataObject $objet): bool
    {
        $nomTable = $this->getNomTable();
        $nomsColonnes = $this->getNomsColonnes();
        $nomClePrimaire = $this->getNomClePrimaire();
        $tableauSQL = $this->formatTableauSQL($objet);

        // Exclure la clé primaire si AUTO_INCREMENT
        $colonnesAInserer = [];
        $valeursAInserer = [];

        foreach ($nomsColonnes as $colonne) {
            // Si c'est la clé primaire et qu'elle vaut 0, on la saute
            if ($colonne === $nomClePrimaire && isset($tableauSQL[$colonne . 'Tag']) && $tableauSQL[$colonne . 'Tag'] == 0) {
                continue;
            }
            $colonnesAInserer[] = $colonne;
            $valeursAInserer[] = ':' . $colonne . 'Tag';
        }

        $colonnes = implode(', ', $colonnesAInserer);
        $tags = implode(', ', $valeursAInserer);

        $sql = "INSERT INTO p_$nomTable ($colonnes) VALUES ($tags)";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        return $pdoStatement->execute($tableauSQL);
    }

    public function mettreAJour(AbstractDataObject $objet): void
    {
        $nomTable = $this->getNomTable();
        $clePrimaire = $this->getNomClePrimaire();
        $colonnes = $this->getNomsColonnes();

        // Enlever la clé primaire pour ne pas la modifier
        $colonnesSansCle = array_filter($colonnes, fn($col) => $col !== $clePrimaire);

        // Construction de la clause SET
        $setClause = implode(", ", array_map(fn($col) => "$col = :{$col}Tag", $colonnesSansCle));

        $sql = "UPDATE p_$nomTable SET $setClause WHERE $clePrimaire = :{$clePrimaire}Tag";

        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $values = $this->formatTableauSQL($objet);
        $pdoStatement->execute($values);
    }

    public function supprimer(string $valeurClePrimaire): void
    {
        $nomTable = $this->getNomTable();
        $clePrimaire = $this->getNomClePrimaire();

        $sql = "DELETE FROM p_$nomTable WHERE $clePrimaire = :cleTag";  // je met p_
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['cleTag' => $valeurClePrimaire]);
    }
}
