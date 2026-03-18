<?php
session_start();
use App\SaeDevWeb\Controleur\ControleurProduit;
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

$loader = new App\SaeDevWeb\Lib\Psr4AutoloaderClass();
$loader->register();
$loader->addNamespace('App\\SaeDevWeb', __DIR__ . '/../src');



$controleur = $_POST['controleur'] ?? $_GET['controleur'] ?? "produit";

$nomDeClasseControleur = "App\\SaeDevWeb\\Controleur\\Controleur" . ucfirst($controleur);


$action = $_POST['action'] ?? $_GET['action'] ?? "afficherListe";


if (!class_exists($nomDeClasseControleur)) {
    ControleurProduit::afficherErreur("Le contrôleur demandé n'existe pas.");
    exit();
}


if (!in_array($action, get_class_methods($nomDeClasseControleur))) {
    ControleurProduit::afficherErreur("L'action demandée n'existe pas !");
    exit();
}

$nomDeClasseControleur::$action();
?>