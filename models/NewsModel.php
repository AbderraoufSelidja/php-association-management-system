<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DataBase.php');

class NewsModel {
    private $db;

    public function __construct() {
        $this->db = new DataBaseModel();
    }

    // Méthode pour récupérer toutes les news
    public function getAllNews() {
        $conn = $this->db->connexion();
        $requet = "SELECT n.id_news, n.titre, n.image, n.date_creation, n.date_debut, n.description, n.text, n.date_fin, c.titre AS categorie
                   FROM news n
                   LEFT JOIN categorie_news c ON n.id_categorie_news = c.id_categorie_news
                   ORDER BY n.date_creation DESC";

        $result = $this->db->requete($conn, $requet);
        $this->db->deconnexion($conn);
        return $result;
    }


    public function deleteNews($idNews) {
        $conn = $this->db->connexion();
        $requete = "DELETE FROM news WHERE id_news = :id_news";
        $stmt = $conn->prepare($requete);
        $stmt->bindParam(':id_news', $idNews, PDO::PARAM_INT);
        $result = $stmt->execute();
        $this->db->deconnexion($conn);
        return $result;
    }


    public function getCategories() {
        $conn = $this->db->connexion();
        $requete = "SELECT id_categorie_news, titre FROM categorie_news ORDER BY titre ASC";
        $result = $this->db->requete($conn, $requete);
        $this->db->deconnexion($conn);
        return $result;
    }

    public function createNews($categorieNewsId,$titre,$dateCreation,$dateDebut,$dateFin,$description,$text,$imagePath) {
    $conn = $this->db->connexion();
    $query = "INSERT INTO news (
                titre,
                description,
                text,
                date_creation,
                date_debut,
                date_fin,
                id_categorie_news,
                image
            ) VALUES (
                :titre,
                :description,
                :text,
                :dateCreation,
                :dateDebut,
                :dateFin,
                :categorieNewsId,
                :image
            )";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':titre', $titre, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':text', $text, PDO::PARAM_STR);
    $stmt->bindParam(':dateCreation', $dateCreation, PDO::PARAM_STR);
    $stmt->bindParam(':dateDebut', $dateDebut, PDO::PARAM_STR);
    $stmt->bindParam(':dateFin', $dateFin, PDO::PARAM_STR);
    $stmt->bindParam(':categorieNewsId', $categorieNewsId, PDO::PARAM_INT);
    $stmt->bindParam(':image', $imagePath, PDO::PARAM_STR);
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}

}
