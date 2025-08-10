<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/AvantageModel.php');

class AvantageController {
    private $avantageModel;

    public function __construct() {
        $this->avantageModel = new AvantageModel();
    }

    // Méthode pour obtenir les avantages avec pagination
    public function getAvantages($page, $limit) {
        $offset = ($page - 1) * $limit;
        return $this->avantageModel->getAvantages($limit, $offset);
    }

    // Méthode pour obtenir le nombre total d'avantages
    public function countAvantages() {
        return $this->avantageModel->countAvantages();
    }


      // Obtenir tous les types de cartes
      public function getTypesCartes() {
        return $this->avantageModel->getTypesCartes();
    }

    // Obtenir les avantages par type de carte
    public function getAvantagesByTypeCarte($id_type_carte) {
        return $this->avantageModel->getAvantagesByTypeCarte($id_type_carte);
    }

    // Obtenir les remises par type de carte
    public function getRemisesByTypeCarte($id_type_carte) {
        return $this->avantageModel->getRemisesByTypeCarte($id_type_carte);
    }
    // Obtenir les remises par id de remise
    public function getRemiseById($idRemise) {
        return $this->avantageModel->getRemiseById($idRemise);
    }
    // Obtenir les avantages par id de carte
    public function getAvantageById($idAvantage) {
        return $this->avantageModel->getAvantageById($idAvantage);
    }

    // Récupérer les avantages et les remises avec pagination
public function getAvantagesEtRemises($page, $limit) {
    $offset = ($page - 1) * $limit;
    return $this->avantageModel->getAvantagesEtRemises($limit, $offset);
}

// Méthode pour obtenir le nombre total d'avantages er remises
public function countAvantagesRemises() {
    return $this->avantageModel->countAvantagesRemises();
}

 // Méthode pour récupérer les avantages et remises par type carte
 public function getAvantagesEtRemisesByIdTypeCarte($id_type_carte) {
    return $this->avantageModel->getAvantagesEtRemisesByIdTypeCarte($id_type_carte);
}

 // Méthode pour récupérer les avantages et remises par l'ID du partenaire
 public function getAvantagesEtRemisesByIdPart($idPartenaire) {
    return $this->avantageModel->getAvantagesEtRemisesByIdPart($idPartenaire);
}

  // supprimer un avantage
  public function deleteAvantage($idAvantage) {
    $success = $this->avantageModel->deleteAvantage($idAvantage);

    // Si la suppression est réussie
    if ($success) {
        $response = [
            "success" => true,
            "message" => "Avantage supprimé avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de la suppression de l'Avantage."
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
  // supprimer une remise
  public function deleteRemise($idRemise) {
    $success = $this->avantageModel->deleteRemise($idRemise);

    // Si la suppression est réussie
    if ($success) {
        $response = [
            "success" => true,
            "message" => "Remise supprimé avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de la suppression du Remise."
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

public function modifyRemise($idRemise, $remise, $description) {
        if (empty($remise) || empty($description)) {
        $response = [
            "message" => "Tous les champs doivent être remplis.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    $success = $this->avantageModel->updateRemise($idRemise, $remise, $description);
    if ($success) {
        $response = [
            "success" => true,
            "message" => "Remise mise à jour avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de la mise à jour de la remise."
        ];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}



public function modifyAvantage($idAvantage, $description) {
    if (empty($description)) {
    $response = [
        "message" => "Tous les champs doivent être remplis.",
        "success" => false
    ];
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
$success = $this->avantageModel->updateAvantage($idAvantage, $description);
if ($success) {
    $response = [
        "success" => true,
        "message" => "Remise mise à jour avec succès."
    ];
} else {
    $response = [
        "success" => false,
        "message" => "Erreur lors de la mise à jour de la remise."
    ];
}
header('Content-Type: application/json');
echo json_encode($response);
exit;
}

public function addNewRemise($remise, $description, $idPartenaire, $idTypeCarte) {
    if (empty($remise) || empty($description) || empty($idPartenaire) || empty($idTypeCarte)) {
        $response = [
            "success" => false,
            "message" => "Tous les champs doivent être remplis."
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    $success = $this->avantageModel->createRemise($remise, $description, $idPartenaire, $idTypeCarte);
    if ($success) {
        $response = [
            "success" => true,
            "message" => "Remise ajoutée avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de l'ajout de la remise."
        ];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

public function addNewAvantage($description, $idPartenaire, $idTypeCarte) {
    if (empty($description) || empty($idPartenaire) || empty($idTypeCarte)) {
        $response = [
            "success" => false,
            "message" => "Tous les champs doivent être remplis."
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    $success = $this->avantageModel->addAvantage($description, $idPartenaire, $idTypeCarte);

    if ($success) {
        $response = [
            "success" => true,
            "message" => "Avantage ajouté avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de l'ajout de l'avantage."
        ];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

public function addBeneficierOffre($userId, $partenaireId) {
    $existingBeneficiary = $this->avantageModel->checkExistingBeneficier($userId, $partenaireId);
    if ($existingBeneficiary) {
        $response = [
            "success" => true,
            "message" => "Cet utilisateur est déjà un bénéficiaire de l'offre."
        ];
    } else {
        $success = $this->avantageModel->addBeneficierOffre($userId, $partenaireId);
        if ($success) {
            $response = [
                "success" => true,
                "message" => "L'offre a été ajoutée avec succès à l'utilisateur."
            ];
        } else {
            $response = [
                "success" => false,
                "message" => "Une erreur est survenue lors de l'ajout de l'offre."
            ];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}



public function getBenificitaire($partenaireId) {
    return $this->avantageModel->getBenificitaire($partenaireId);
}

public function countBenificitaire($partenaireId) {
    return $this->avantageModel->countBenificitaire($partenaireId);
}

}
?>


