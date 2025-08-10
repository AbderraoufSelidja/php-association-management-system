<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/Models/PartenaireModel.php');

class PartenaireController {
    private $partenaireModel;

    public function __construct() {
        $this->partenaireModel = new PartenaireModel();
    }

    // Obtenir les catégories
    public function getCategories() {
        return $this->partenaireModel->getCategories();
    }

       // Obtenir les villes
       public function getVilles() {
        return $this->partenaireModel->getVilles();
    }

    // Obtenir le nom de la catégorie
    public function getCategoryName($categoryId) {
        $categories = $this->partenaireModel->getCategories();
        foreach ($categories as $category) {
            if ($category['id_categorie_partenaire'] == $categoryId) {
                return $category['titre'];
            }
        }
        return null;
    }

    
    // Obtenir les partenaires filtrés par catégorie
    public function getPartenairesByCategory($categoryId) {
        return $this->partenaireModel->getPartenaires($categoryId);
    }

    // Obtenir les partenaires avec les filtres catégorie et ville
    public function getPartenaires($categorie = null, $ville = null) {
        return $this->partenaireModel->getPartenaires($categorie, $ville);
    }

    // Récupérer la Remise d'un partenaire
    public function getRemise($idPartenaire) {
        return $this->partenaireModel->getRemiseByPartenaire($idPartenaire);
    }

        // Récupérer l'Avantages d'un partenaire

    public function getAvantage($idPartenaire) {
        return $this->partenaireModel->getAvantageByPartenaire($idPartenaire);
    }

    public function getLogoIdPartenaire() {
        return $this->partenaireModel->getLogoIdPartenaire();
    }

    // Ajout dans PartenaireController
    public function getFavorisPartenaires($username) {
        return $this->partenaireModel->getFavorisPartenaires($username);
    }


public function addFavoris($idPartenaire, $idUser) {
    $this->partenaireModel->addFavoris($idPartenaire, $idUser);
}

public function deleteFavoris($idPartenaire, $idUser) {
    $this->partenaireModel->deleteFavoris($idPartenaire, $idUser);
}

 // Méthode pour vérifier si un partenaire est dans les favoris
 public function isFavori($idUser, $idPartenaire) {
    return $this->partenaireModel->isFavori($idUser, $idPartenaire);
}

 // Méthode pour récupérer l'ID de l'utilisateur en fonction de son nom d'utilisateur
 public function getIdUser($username) {
    return $this->partenaireModel->getIdUserByUsername($username);
}
 // Méthode pour récupérer l'ID de l'utilisateur en fonction de son nom d'utilisateur
 public function getPartenaireId($username) {
    return $this->partenaireModel->getPartenaireId($username);
}

public function getPartenaireById($partenaireId) {
    return $this->partenaireModel->getPartenaireById($partenaireId);
}

   // Obtenir les partenaires avec les tries catégorie et ville
   public function getPartenairesTrie($critere = null) {
    return $this->partenaireModel->getPartenairesTrie($critere);
}

   // supprimer un partenaire
   public function deletePartenaire($idPartenaire) {
    $success = $this->partenaireModel->deletePartenaire($idPartenaire);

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


public function modifyPartenaire() {
    $categoriePartenaireId = $_POST['categoriePartenaireId'];
    $villePartenaireId = $_POST['villePartenaireId'];
    $nom = $_POST['nom'];
    $lieu = $_POST['lieu'];
    $tel = $_POST['tel'];
    $email = $_POST['email'];
    $description = $_POST['description'];
    $text = $_POST['text'];
    $id_partenaire = $_POST['partenaireId'];
    $image = $_FILES['image'] ?? null; 
    $logo = $_FILES['logo'] ?? null;
    if (empty($categoriePartenaireId) || empty($villePartenaireId) || empty($nom) || empty($lieu) || empty($tel) || empty($email) || empty($description)) {
        $response = [
            "message" => "Tous les champs doivent être remplis.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    $imagePath = null;
    $logoPath = null;
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GestionAssociation/assets/';
    $relativeDir = '/GestionAssociation/assets/';
    if ($image && $image['tmp_name']) {
        $imagePathAbsolute = $uploadDir . basename($image['name']);
        if (move_uploaded_file($image['tmp_name'], $imagePathAbsolute)) {
            $imagePath = $relativeDir . basename($image['name']);
        } else {
            $response = [
                "message" => "Erreur lors du déplacement du fichier image.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }
    if ($logo && $logo['tmp_name']) {
        $logoPathAbsolute = $uploadDir . basename($logo['name']);
        if (move_uploaded_file($logo['tmp_name'], $logoPathAbsolute)) {
            $logoPath = $relativeDir . basename($logo['name']);
        } else {
            $response = [
                "message" => "Erreur lors du déplacement du fichier logo.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }
    $success = $this->partenaireModel->updatePartenaireProfile($id_partenaire, $imagePath, $logoPath, $nom, $lieu, $tel, $email, $description, $text, $categoriePartenaireId, $villePartenaireId);

    if ($success) {
        $response = [
            "success" => true,
            "message" => "Profil du partenaire mis à jour avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de la mise à jour du profil."
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}



public function addPartenaire() {
    $categoriePartenaireId = $_POST['categoriePartenaireId'] ?? null;
    $villePartenaireId = $_POST['villePartenaireId'] ?? null;
    $nom = $_POST['nom'] ?? null;
    $lieu = $_POST['lieu'] ?? null;
    $tel = $_POST['tel'] ?? null;
    $email = $_POST['email'] ?? null;
    $description = $_POST['description'] ?? null;
    $text = $_POST['text'] ?? null;
    $image = $_FILES['image'] ?? null;
    $logo = $_FILES['logo'] ?? null;
    if (empty($categoriePartenaireId) || empty($villePartenaireId) || empty($nom) || empty($lieu) || empty($tel) || empty($email) || empty($description) || empty($text) || empty($image) || empty($logo)) {
        $response = [
            "message" => "Tous les champs obligatoires doivent être remplis.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GestionAssociation/assets/';
    $relativeDir = '/GestionAssociation/assets/';
    $imagePath = null;
    $logoPath = null;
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

    if ($logo && $logo['tmp_name']) {
        $logoPathAbsolute = $uploadDir . basename($logo['name']);
        if (move_uploaded_file($logo['tmp_name'], $logoPathAbsolute)) {
            $logoPath = $relativeDir . basename($logo['name']);
        } else {
            $response = [
                "message" => "Erreur lors du téléchargement du logo.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }
    $success = $this->partenaireModel->createPartenaire(
        $categoriePartenaireId,
        $villePartenaireId,
        $nom,
        $lieu,
        $tel,
        $email,
        $description,
        $text,
        $imagePath,
        $logoPath
    );

    if ($success) {
        $response = [
            "success" => true,
            "message" => "Partenaire ajouté avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de l'ajout du partenaire."
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


}
