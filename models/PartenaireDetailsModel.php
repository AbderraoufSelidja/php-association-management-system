<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DataBase.php');

class PartenaireDetailsModel {
    private $db;
    public function __construct()
    {
        $this->db = new DataBaseModel();
    }

    public function getPartenaireDetails($idPartenaire) {
      $conn = $this->db->connexion();
      $requet = "SELECT p.*, v.titre AS ville, c.titre AS categorie
                 FROM partenaire p
                 LEFT JOIN categorie_partenaire c ON p.id_categorie_partenaire = c.id_categorie_partenaire
                 LEFT JOIN ville v ON p.id_ville = v.id_ville
                 WHERE p.id_partenaire = :idPartenaire";
      $stmt = $conn->prepare($requet);
      $stmt->bindParam(':idPartenaire', $idPartenaire, PDO::PARAM_INT);
      $stmt->execute();
      
      $result = $stmt->fetch(PDO::FETCH_ASSOC);
      $this->db->deconnexion($conn);
      return $result;
  }
  

      // Récupérer les Remises d'un partenaire
      public function getRemisesByPartenaire($idPartenaire) {
        $conn = $this->db->connexion();
        $requet = "SELECT r.description 
                    FROM remise r 
                    WHERE r.id_partenaire = $idPartenaire";
        $result = $this->db->requete($conn, $requet);
        $this->db->deconnexion($conn);
        return $result;
        }
    
        // Récupérer les Avantages d'un partenaire
        public function getAvantagesByPartenaire($idPartenaire) {
            $conn = $this->db->connexion();
            $requet = "SELECT a.description
                    FROM avantage a 
                    WHERE a.id_partenaire = $idPartenaire";
             $result = $this->db->requete($conn, $requet);
             $this->db->deconnexion($conn);
             return $result;
        }
}
