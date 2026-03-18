<?php

namespace App\SaeDevWeb\Modele\DataObject;

class Client extends AbstractDataObject
{
    private string $login;

    private string $nomClient;

    private string $prenomClient;

    private string $adressePostale;

    private string $numTel;
    private string $mdpHache;
    private bool $estAdmin;
    private string $email;
    private string $emailAValider;
    private string $nonce;



    //getters

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getNomClient(): string
    {
        return $this->nomClient;
    }

    public function getPrenomClient(): string
    {
        return $this->prenomClient;
    }

    public function getAdressePostale(): string
    {
        return $this->adressePostale;
    }

    public function getNumTel(): string
    {
        return $this->numTel;
    }

    public function getMdpHache(): string
    {
        return $this->mdpHache;
    }

    public function setMdpHache(string $mdpHache): void
    {
        $this->mdpHache = $mdpHache;
    }

    public function isEstAdmin(): bool
    {
        return $this->estAdmin;
    }

    public function setEstAdmin(bool $estAdmin): void
    {
        $this->estAdmin = $estAdmin;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getEmailAValider(): string
    {
        return $this->emailAValider;
    }

    public function setEmailAValider(string $emailAValider): void
    {
        $this->emailAValider = $emailAValider;
    }

    public function getNonce(): string
    {
        return $this->nonce;
    }

    public function setNonce(string $nonce): void
    {
        $this->nonce = $nonce;
    }


    //setters

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }

    public function setNomClient(string $nomClient): void
    {
        $this->nomClient = $nomClient;
    }

    public function setPrenomClient(string $prenomClient): void
    {
        $this->prenomClient = $prenomClient;
    }

    public function setAdressePostale(string $adressePostale): void
    {
        $this->adressePostale = $adressePostale;
    }

    public function setNumTel(string $numTel): void
    {
        $this->numTel = $numTel;
    }


    public function __construct(
        string $login,
        string $nomClient,
        string $prenomClient,
        string $mdpHache,
        string $adressePostale,
        string $numTel,
        bool $estAdmin = false,
        string $email = "",
        string $emailAValider = "",
        string $nonce = ""
    ) {
        $this->login = $login;
        $this->nomClient = $nomClient;
        $this->prenomClient = $prenomClient;
        $this->adressePostale = $adressePostale;
        $this->numTel = $numTel;
        $this->mdpHache = $mdpHache;
        $this->estAdmin = $estAdmin;
        $this->email = $email;
        $this->emailAValider = $emailAValider;
        $this->nonce = $nonce;
    }


}