<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/PartenaireDetailsModel.php');

class PartenaireDetailsController {
    private $partenaireDetailsModel;

    public function __construct() {
        $this->partenaireDetailsModel = new PartenaireDetailsModel();
    }
    
    // Récupérer les Remises d'un partenaire
    public function getRemises($idPartenaire) {
        return $this->partenaireDetailsModel->getRemisesByPartenaire($idPartenaire);
    }

        // Récupérer les Avantages d'un partenaire

    public function getAvantages($idPartenaire) {
        return $this->partenaireDetailsModel->getAvantagesByPartenaire($idPartenaire);
    }

    // Obtenire les details du partenaire   
    public function getPartenaireDetails($partenaireId) {
    return $this->partenaireDetailsModel->getPartenaireDetails($partenaireId);
    }
}
