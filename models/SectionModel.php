<?php

    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DataBase.php') ; 

    class SectionModel{
        private $db;

        public function __construct()
        {
            $this->db = new DataBaseModel();
        }
        public function getSections()
        {
            $conn = $this->db->connexion();
            $requet="SELECT * FROM section";
            $result = $this->db->requete($conn,$requet);
            $this->db->deconnexion($conn);
            return $result;
            
        }
    }

?>