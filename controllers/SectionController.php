<?php
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/Models/SectionModel.php');
    class SectionController {
        private $sectionModel ; 
        public function __construct()
        {
            $this->sectionModel = new SectionModel();
        }
        public function getSections()
        {
            return $this->sectionModel->getSections();
        }
       
    }


?>