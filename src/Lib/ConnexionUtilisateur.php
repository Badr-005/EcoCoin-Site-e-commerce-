<?php

namespace App\SaeDevWeb\Lib;

use App\SaeDevWeb\Modele\Repository\ClientRepository;
use App\SaeDevWeb\Configuration\ConfigurationSite;
use App\SaeDevWeb\Modele\DataObject\Client;


class ConnexionUtilisateur
{
    private static string $cleConnexion = "_clientConnecte";

    public static function connecter(string $loginClient): void
    {
        $_SESSION[self::$cleConnexion] = $loginClient;
    }

    public static function estConnecte(): bool
    {
        return isset($_SESSION[self::$cleConnexion]);
    }

    public static function deconnecter(): void
    {
        unset($_SESSION[self::$cleConnexion]);
    }

    public static function getLoginClientConnecte(): ?string
    {
        if (self::estConnecte()) {
            return $_SESSION[self::$cleConnexion];
        }
        return null;
    }

    public static function estUtilisateur($login): bool
    {
        return self::estConnecte() && self::getLoginClientConnecte() === $login;
    }

    public static function estAdministrateur(): bool
    {
        if (!self::estConnecte()) {
            return false;
        }

        $login = self::getLoginClientConnecte();
        $client = (new ClientRepository())->recupererParClePrimaire($login);

        if ($client == null) {
            return false;
        }

        return $client->isEstAdmin();
    }
}