<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/NewsModel.php');

class NewsController {
    private $newsModel;

    public function __construct() {
        $this->newsModel = new NewsModel();
    }

    public function getAllNews() {
        return $this->newsModel->getAllNews();
    }

    public function getCategories() {
        return $this->newsModel->getCategories();
    }

      // supprimer un news
   public function deleteNews($idNews) {
    $success = $this->newsModel->deleteNews($idNews);

    // Si la suppression est réussie
    if ($success) {
        $response = [
            "success" => true,
            "message" => "Partenaire supprimé avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de la suppression du partenaire."
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


public function addNews() {
    $categorieNewsId = $_POST['categorieNewsId'] ?? null;
    $titre = $_POST['titre'] ?? null;
    $dateCreation = $_POST['date_creation'] ?? null;
    $dateDebut = $_POST['date_debut'] ?? null;
    $dateFin = $_POST['date_fin'] ?? null;
    $description = $_POST['description'] ?? null;
    $text = $_POST['text'] ?? null;
    $image = $_FILES['image'] ?? null;
    if (empty($dateCreation) || empty($categorieNewsId) || empty($titre) || empty($dateDebut) || empty($dateFin) || empty($description) || empty($text) || empty($image)) {
        $response = [
            "message" => "Tous les champs vdsfsobligatoires doivent être remplis.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GestionAssociation/assets/';
    $relativeDir = '/GestionAssociation/assets/';
    $imagePath = null;
    if ($image && $image['tmp_name']) {
        $imagePathAbsolute = $uploadDir . basename($image['name']);
        if (move_uploaded_file($image['tmp_name'], $imagePathAbsolute)) {
            $imagePath = $relativeDir . basename($image['name']);
        } else {
            $response = [
                "message" => "Erreur lors du téléchargement de l'image.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }
    $success = $this->newsModel->createNews(
        $categorieNewsId,
        $titre,
        $dateCreation,
        $dateDebut,
        $dateFin,
        $description,
        $text,
        $imagePath
    );
    if ($success) {
        $response = [
            "success" => true,
            "message" => "News ajoutée avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de l'ajout de la news."
        ];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


}
