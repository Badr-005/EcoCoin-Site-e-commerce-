<?php
// TODO : nameSpace a modifier
namespace App\SaeDevWeb\Modele\Repository;
use App\SaeDevWeb\Configuration\ConfigurationBaseDeDonnees as ConfigurationBaseDeDonnees;
use \PDO as PDO;
class ConnexionBaseDeDonnees
{
    private static ?ConnexionBaseDeDonnees $instance = null;

    private PDO $pdo;
    private string $port;
    private string $nomBaseDeDonnees;
    private string $login;
    private string $motDePasse;
    private string $nomHote;



    /**
     * @return PDO
     */
    public static function getPdo() : PDO
    {
        return ConnexionBaseDeDonnees::getInstance()->pdo;
    }


    private function __construct()
    {
        $this->port=ConfigurationBaseDeDonnees::getPort();
        $this->nomBaseDeDonnees=ConfigurationBaseDeDonnees::getNomBaseDeDonnees();
        $this->login=ConfigurationBaseDeDonnees::getLogin();
        $this->motDePasse=ConfigurationBaseDeDonnees::getMotDePasse();
        $this->nomHote=ConfigurationBaseDeDonnees::getNomHote();
        $this->pdo=new PDO("mysql:host=$this->nomHote;
        port=$this->port;
        dbname=$this->nomBaseDeDonnees",$this->login,$this->motDePasse,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    private static function getInstance() : ConnexionBaseDeDonnees {
        // L'attribut statique $instance s'obtient avec la syntaxe ConnexionBaseDeDonnees::$instance
        if (is_null(ConnexionBaseDeDonnees::$instance))
            // Appel du constructeur
            ConnexionBaseDeDonnees::$instance = new ConnexionBaseDeDonnees();
        return ConnexionBaseDeDonnees::$instance;
    }

}