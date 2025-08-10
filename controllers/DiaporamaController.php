<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DiaporamaModel.php');

class DiaporamaController {
    private $diaporamaModel;

    public function __construct() {
        $this->diaporamaModel = new DiaporamaModel();
    }

    // Méthode pour obtenir les éléments du diaporama
    public function getDiaporama() {
        return $this->diaporamaModel->getDiaporamaElements();
    }
}
?>
