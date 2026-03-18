<?php

namespace App\SaeDevWeb\Controleur;

use App\SaeDevWeb\Lib\ConnexionUtilisateur;
use App\SaeDevWeb\Lib\MotDePasse;
use App\SaeDevWeb\Lib\VerificationEmail;
use App\SaeDevWeb\Modele\DataObject\Client;
use App\SaeDevWeb\Modele\Repository\ClientRepository;
use App\SaeDevWeb\Modele\Repository\AbstractRepository;
use App\SaeDevWeb\Modele\Repository\ProduitRepository;

class ControleurClient extends ControleurGenerique
{
    // ========== AFFICHAGE LISTE ==========

    public static function afficherListe(): void
    {
        $titre = "Liste des Clients";
        $clients = (new ClientRepository())->recuperer();
        $cheminCorpsVue = "client/afficher.php";
        $parametres = [
            "titre" => $titre,
            "clients" => $clients,
            "cheminCorpsVue" => $cheminCorpsVue
        ];
        self::afficherVue("vueGenerale.php", $parametres);
    }

    public static function afficherProfil(): void
    {
        $titre = "Mon Profil";
        $clientId=ConnexionUtilisateur::getLoginClientConnecte();
        $client= (new ClientRepository())->recupererParClePrimaire($clientId);
        $cheminCorpsVue = "client/clientProfil.php";
        $parametres = [
            "titre" => $titre,
            "client" => $client,
            "cheminCorpsVue" => $cheminCorpsVue
        ];
        self::afficherVue("vueGenerale.php", $parametres);
    }

    // ========== AFFICHAGE DÉTAIL ==========

    public static function afficherDetail(): void
    {
        if (!isset($_REQUEST['login'])) {
            self::afficherErreur("Aucun login fourni");
            return;
        }

        $titre = "Détail client";
        $client = (new ClientRepository())->recupererParClePrimaire($_REQUEST['login']);
        $cheminCorpsVue = "client/detail.php";

        if ($client !== null) {
            $parametres = [
                "titre" => $titre,
                "cheminCorpsVue" => $cheminCorpsVue,
                "client" => $client
            ];
            self::afficherVue("vueGenerale.php", $parametres);
        } else {
            self::afficherErreur("Client introuvable");
        }
    }

    // ========== INSCRIPTION ==========

    public static function afficherFormulaireCreation(): void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Inscription",
            "cheminCorpsVue" => "client/formulaireCreation.php"
        ]);
    }

    public static function creerDepuisFormulaire(): void
    {
        // Vérification des champs obligatoires
        // ✅ Ajoute numTel et adressePostale dans la vérification
        if (!isset($_REQUEST['nom'], $_REQUEST['prenom'], $_REQUEST['login'],
            $_REQUEST['email'], $_REQUEST['mdp'], $_REQUEST['mdp2'],
            $_REQUEST['numTel'])) {
            self::afficherErreur("Formulaire incomplet - Tous les champs sont obligatoires");
            return;
        }

        // Vérification que les deux mots de passe coïncident
        if ($_REQUEST['mdp'] !== $_REQUEST['mdp2']) {
            self::afficherErreur("Les mots de passe ne correspondent pas");
            return;
        }

        // Validation du format de l'email
        $email = $_REQUEST['email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            self::afficherErreur("Format d'email invalide");
            return;
        }

        // Vérifier si le login existe déjà
        $clientExistant = (new ClientRepository())->recupererParClePrimaire($_REQUEST['login']);
        if ($clientExistant !== null) {
            self::afficherErreur("Ce login est déjà utilisé");
            return;
        }

        // Création du client
        $client = self::construireDepuisFormulaire($_REQUEST);

        // Sauvegarder le client
        (new ClientRepository())->ajouter($client);

        // Envoyer l'email de validation
        VerificationEmail::envoiEmailValidation($client);

        self::afficherVue("vueGenerale.php", [
            "titre" => "Inscription réussie",
            "cheminCorpsVue" => "client/clientCreer.php",
            "client" => $client
        ]);
    }

    private static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Client
    {
        $login = $tableauDonneesFormulaire['login'];
        $nom = $tableauDonneesFormulaire['nom'];
        $prenom = $tableauDonneesFormulaire['prenom'];
        $mdpHache = MotDePasse::hacher($tableauDonneesFormulaire['mdp']);
        $adressePostale = $tableauDonneesFormulaire['adressePostale'];
        $numTel = $tableauDonneesFormulaire['numTel'];
        $estAdmin=false;
        if(isset($tableauDonneesFormulaire['admin'])){
            if($tableauDonneesFormulaire['admin']=="1"){$estAdmin=true;}
        }
        $email = "";
        $emailAValider = $tableauDonneesFormulaire['email'];
        $nonce = MotDePasse::genererChaineAleatoire();

        return new Client(
            $login,
            $nom,
            $prenom,
            $mdpHache,
            $adressePostale,
            $numTel,
            $estAdmin,
            $email,
            $emailAValider,
            $nonce
        );
    }

    // VALIDATION EMAIL

    public static function validerEmail(): void
    {
        if (!isset($_REQUEST['login'], $_REQUEST['nonce'])) {
            self::afficherErreur("Paramètres manquants pour la validation de l'email");
            return;
        }

        $login = $_REQUEST['login'];
        $nonce = $_REQUEST['nonce'];

        $validationReussie = VerificationEmail::traiterEmailValidation($login, $nonce);

        if (!$validationReussie) {
            self::afficherErreur("Échec de la validation de l'email. Lien invalide ou expiré.");
            return;
        }

        $client = (new ClientRepository())->recupererParClePrimaire($login);

        self::afficherVue("vueGenerale.php", [
            "client" => $client,
            "titre" => "Email validé",
            "cheminCorpsVue" => "client/emailValide.php"
        ]);
    }

    // CONNEXION


    public static function connecter(): void
    {
        // Vérification des paramètres
        if (!isset($_REQUEST['login'], $_REQUEST['mdp'])) {
            self::afficherErreur("Login et/ou mot de passe manquant");
            return;
        }

        $login = $_REQUEST['login'];
        $mdpClair = $_REQUEST['mdp'];

        // Récupérer le client
        $client = (new ClientRepository())->recupererParClePrimaire($login);

        // Vérifier l'existence et le mot de passe
        if ($client === null || !MotDePasse::verifier($mdpClair, $client->getMdpHache())) {
            self::afficherErreur("Login et/ou mot de passe incorrect");
            return;
        }

        // Vérification que le client a validé son email
        if (!VerificationEmail::aValideEmail($client)) {
            self::afficherErreur("Vous devez valider votre adresse email avant de vous connecter");
            return;
        }

        // Connexion
        ConnexionUtilisateur::connecter($login);

        self::afficherVue("vueGenerale.php", [
            "client" => $client,
            "titre" => "Connexion réussie",
            "cheminCorpsVue" => "client/clientConnecte.php"
        ]);
    }

    // DÉCONNEXION

    public static function deconnecter(): void
    {
        ConnexionUtilisateur::deconnecter();
        header("Location: controleurFrontal.php");
        exit;
    }

    // MISE À JOUR

    public static function afficherFormulaireMiseAJour(): void
    {
        // Vérifier que le login est fourni
        if (!isset($_REQUEST['login'])) {
            self::afficherErreur("Aucun login fourni pour la mise à jour");
            return;
        }

        $login = $_REQUEST['login'];

        // Récupérer le client
        $client = (new ClientRepository())->recupererParClePrimaire($login);

        // Vérifier que le client existe
        if ($client === null) {
            self::afficherErreur("Client introuvable");
            return;
        }

        // Vérifier l'autorisation (soit le client lui-même, soit un admin)
        if (!ConnexionUtilisateur::estUtilisateur($login) && !ConnexionUtilisateur::estAdministrateur()) {
            self::afficherErreur("La mise à jour n'est possible que pour le client connecté");
            return;
        }

        // Afficher le formulaire
        self::afficherVue("vueGenerale.php", [
            "client" => $client,
            "titre" => "Mise à jour du profil",
            "cheminCorpsVue" => "client/formulaireMiseAJour.php"
        ]);
    }

    public static function mettreAJour(): void
    {
        // Vérifier les champs obligatoires correspondant au formulaire
        if (!isset(
            $_POST['login'],
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['email'],
            $_POST['adressePostale'],
            $_POST['numTel']
        )) {
            self::afficherErreur("Formulaire incomplet");
            return;
        }

        $login        = $_POST['login'];
        $nom          = $_POST['nom'];
        $prenom       = $_POST['prenom'];
        $emailNouveau = $_POST['email'];
        $adresse      = $_POST['adressePostale'];
        $numTel       = $_POST['numTel'];

        // Récupérer le client
        $client = (new ClientRepository())->recupererParClePrimaire($login);

        if ($client == null) {
            self::afficherErreur("Client introuvable");
            return;
        }

        // Vérifier que l'utilisateur a le droit de modifier ce compte
        if (!ConnexionUtilisateur::estAdministrateur()) {
            if(!ConnexionUtilisateur::getLoginClientConnecte()==$login) {
                //var_dump(ConnexionUtilisateur::estUtilisateur($login));
                //var_dump(ConnexionUtilisateur::estAdministrateur());
                self::afficherErreur("Mise à jour impossible : accès non autorisé");
                return;
            }
        }

        // Mettre à jour les champs
        $client->setNomClient($nom);
        $client->setPrenomClient($prenom);
        $client->setAdressePostale($adresse);
        $client->setNumTel($numTel);

        // Gestion particulière de l'email
        $emailActuel = $client->getEmail() !== "" ? $client->getEmail() : $client->getEmailAValider();

        if ($emailNouveau !== $emailActuel) {
            // Vérifier format email
            if (!filter_var($emailNouveau, FILTER_VALIDATE_EMAIL)) {
                self::afficherErreur("Format d'email invalide");
                return;
            }

            // Mettre email à valider + nonce
            $client->setEmailAValider($emailNouveau);
            $client->setNonce(MotDePasse::genererChaineAleatoire());

            // Sauvegarder
            (new ClientRepository())->mettreAJour($client);

            // Envoyer mail de validation
            VerificationEmail::envoiEmailValidation($client);
        }

        // Sauvegarder toutes les modifications en BDD
        (new ClientRepository())->mettreAJour($client);

        // Afficher la vue finale
        self::afficherVue("vueGenerale.php", [
            "client" => $client,
            "titre" => "Profil mis à jour",
            "cheminCorpsVue" => "client/clientMisAJour.php"
        ]);
    }


    // ========== SUPPRESSION ==========

    public static function supprimer(): void
    {
        // Vérifier que le login est transmis
        if (!isset($_REQUEST['login'])) {
            self::afficherErreur("Aucun login fourni pour la suppression");
            return;
        }

        $login = $_REQUEST['login'];

        // Récupérer le client
        $client = (new ClientRepository())->recupererParClePrimaire($login);

        if ($client === null) {
            self::afficherErreur("Client introuvable");
            return;
        }

        // Vérifier l'autorisation
        if (!ConnexionUtilisateur::estUtilisateur($login) && !ConnexionUtilisateur::estAdministrateur()) {
            self::afficherErreur("La suppression n'est possible que pour le client connecté");
            return;
        }

        // Supprimer
        (new ClientRepository())->supprimer($login);

        // Déconnecter si c'est le client lui-même qui se supprime
        if (ConnexionUtilisateur::estUtilisateur($login)) {
            ConnexionUtilisateur::deconnecter();
        }

        self::afficherVue("vueGenerale.php", [
            "titre" => "Compte supprimé",
            "login" => $login,
            "cheminCorpsVue" => "client/clientSupprime.php"
        ]);
    }

    // ========== MÉTHODES UTILITAIRES ==========



    // Connexion (affiche formulaireAuth.php)
    public static function afficherFormulaireAuth(): void
    {
        self::afficherVue("vueGenerale.php", [
            "titre" => "Connexion",
            "cheminCorpsVue" => "client/formulaireAuth.php"
        ]);
    }

    public static function afficherPanneauAdministrateur(): void
    {
        $clients= (new ClientRepository())->recuperer();
        self::afficherVue("vueGenerale.php", [
            "titre" => "Panneau Administrateur",
            "cheminCorpsVue" => "client/PanneauAdministrateur.php",
            "clients" => $clients
        ]);
    }
    public static function afficherPanneauAdministrateurClient(): void
    {
        $clients= (new ClientRepository())->recuperer();
        self::afficherVue("vueGenerale.php", [
            "titre" => "Panneau Administrateur Client",
            "cheminCorpsVue" => "client/liste.php",
            "clients" => $clients
        ]);
    }
    public static function afficherPanneauAdministrateurProduit(): void
    {
        $produits= (new ProduitRepository())->recuperer();
        self::afficherVue("vueGenerale.php", [
            "titre" => "Panneau Administrateur Produit",
            "cheminCorpsVue" => "produit/listeAdmin.php",
            "produits" => $produits
        ]);
    }

}
