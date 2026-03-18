<?php

namespace App\SaeDevWeb\Configuration;


class ConfigurationSite
{
    public static function getURLAbsolue(): string
    {
        return "http://localhost/sae_dev_web/web/controleurFrontal.php";
    }

    public static function getDebug(): bool
    {
        return true; // true = GET (dev), false = POST (prod)
    }
}
