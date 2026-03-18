<?php

namespace App\SaeDevWeb\Modele\Repository;

use App\SaeDevWeb\Modele\DataObject\AbstractDataObject;
use App\SaeDevWeb\Modele\DataObject\Client;

class ClientRepository extends AbstractRepository
{
    /**
     * Construit un objet Client à partir d'un tableau SQL
     */
    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        return new Client(
            $objetFormatTableau['login'],
            $objetFormatTableau['nomClient'],
            $objetFormatTableau['prenomClient'],
            $objetFormatTableau['mdpHache'],
            $objetFormatTableau['adressePostale'],
            $objetFormatTableau['numTel'],
            $objetFormatTableau['estAdmin'] ?? false,
            $objetFormatTableau['email'] ?? "",
            $objetFormatTableau['emailAValider'] ?? "",
            $objetFormatTableau['nonce'] ?? ""
        );
    }


    /**
     * Retourne le nom de la table
     */
    protected function getNomTable(): string
    {
        return "client";
    }

    /**
     * Retourne le nom de la clé primaire
     */
    protected function getNomClePrimaire(): string
    {
        return "login";
    }

    /**
     * Retourne la liste des colonnes de la table
     */
    protected function getNomsColonnes(): array
    {
        return [
            "login",
            "nomClient",
            "prenomClient",
            "adressePostale",
            "numTel",
            "mdpHache",
            "estAdmin",
            "email",
            "emailAValider",
            "nonce"
        ];
    }

    /**
     * Formate un objet Client en tableau SQL avec les tags
     */
    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Client $objet */
        return [
            "loginTag" => $objet->getLogin(),
            "nomClientTag" => $objet->getNomClient(),
            "prenomClientTag" => $objet->getPrenomClient(),
            "adressePostaleTag" => $objet->getAdressePostale(),
            "numTelTag" => $objet->getNumTel(),
            "mdpHacheTag" => $objet->getMdpHache(),
            "estAdminTag" => $objet->isEstAdmin() ? 1 : 0,
            "emailTag" => $objet->getEmail(),
            "emailAValiderTag" => $objet->getEmailAValider(),
            "nonceTag" => $objet->getNonce()
        ];
    }
}
