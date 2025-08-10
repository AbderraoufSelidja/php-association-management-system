<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DataBase.php');

class DiaporamaModel {
    private $db;

    public function __construct() {
        $this->db = new DataBaseModel();
    }

    // Méthode pour récupérer les éléments du diaporama (partenaires ou news)
    public function getDiaporamaElements() {
        $conn = $this->db->connexion();
        $requet = "SELECT d.id_element, d.type_element FROM diaporama d";  
        $stmt = $conn->prepare($requet);
        $stmt->execute();
        
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $diaporamaData = [];
    
        // Parcours les résultats et récupération des données
        foreach ($result as $item) {
            if ($item['type_element'] == 'partenaire') {
                // Récupérer les informations du partenaire
                $partnerData = $this->getPartenaireData($item['id_element']);
                if ($partnerData) {
                    $diaporamaData[] = $partnerData;
                }
            } else if ($item['type_element'] == 'news') {
                // Récupérer les informations de la news
                $newsData = $this->getNewsData($item['id_element']);
                if ($newsData) {
                    $diaporamaData[] = $newsData;
                }
            }
        }
    
        $this->db->deconnexion($conn);
        return $diaporamaData;
    }
    

    // Récupérer les informations d'un partenaire
    public function getPartenaireData($idPartenaire) {
        $conn = $this->db->connexion();
        $requet = "SELECT p.image, p.logo, p.id_partenaire, p.nom, p.lieu, p.description, c.titre AS categorie, v.titre AS ville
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
    

    // Récupérer les informations d'une news
    public function getNewsData($idNews) {
        $conn = $this->db->connexion();
        $requet = "SELECT n.image, id_news, n.titre, n.description, c.titre AS categorie
                   FROM news n
                   LEFT JOIN categorie_news c ON n.id_categorie_news = c.id_categorie_news
                   WHERE n.id_news = :idNews";
        $stmt = $conn->prepare($requet);
        $stmt->bindParam(':idNews', $idNews, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->db->deconnexion($conn);
        
        return $result ;

    }
    
}
?>
