<?php
      require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/Models/ContactModel.php');
      class ContactController {
          private $contactModel ; 
          public function __construct()
          {
              $this->contactModel = new ContactModel();
          }
          public function getContacts()
          {
              $res = $this->contactModel->getContacts() ;
              return $res ;
          }
          
      }
?>