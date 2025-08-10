<?php

    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DataBase.php') ; 
    class ContactModel{
    private $db;

    public function __construct()
    {
        $this->db = new DataBaseModel();
    }
    public function getContacts()
    {
        $conn = $this->db->connexion();
        $requet="SELECT id , contact.url,contact.logo FROM `contact`";
        $result = $this->db->requete($conn,$requet);
        $this->db->deconnexion($conn);
        return $result;
    }
    }
?>