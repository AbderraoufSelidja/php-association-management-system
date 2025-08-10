<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php');  
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/AvantageController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/NewsController.php');
$user = new UserController();
$partenaireController = new PartenaireController(); 
$avantagectl = new AvantageController();
$newsctl = new NewsController();
if (isset($_POST["action"])) {
    if ($_POST["action"] == "signup") {
        $user->register(); 
    } else if ($_POST["action"] == "login") {
        $user->login(); 
    } else if ($_POST["action"] == "signupMembre") {
        $user->registerMembre(); 
    } else if ($_POST['action'] == 'logout') {
        $user->logout();
    } else if ($_POST['action'] == 'modifyProfile') {
        $user->modifyProfile();
    } else if ($_POST['action'] == 'deleteProfile') {
        $user->deleteProfile();
    } else if ($_POST['action'] == 'deleteFavoris') {
        $idPartenaire = $_POST['idPartenaire'];
        $idUser = $_POST['idUser'];
        $partenaireController->deleteFavoris($idPartenaire, $idUser);
    } else if ($_POST['action'] == 'addFavoris') {
        $idPartenaire = $_POST['idPartenaire'];
        $idUser = $_POST['idUser'];
        $partenaireController->addFavoris($idPartenaire, $idUser);
    } else if ($_POST['action'] == 'verifyUsername') {
        $user->verifyUsername();
    } else if ($_POST['action'] == 'deletePartenaire') {
        $idPartenaire = $_POST['idPartenaire'];
        $partenaireController->deletePartenaire($idPartenaire);
    } else if ($_POST['action'] == 'deleteNews') {
        $idNews = $_POST['idNews'];
        $newsctl->deleteNews($idNews);
    } 

// -----------------------------------Admin-----------------------------------------------

    

    else if ($_POST["action"] == "loginAdmin") {
        $user->loginAdmin(); 
    }  else if ($_POST["action"] == "saveModifyPartenaire") {
        $partenaireController->modifyPartenaire(); 
    } else if ($_POST["action"] == "saveNewPartenaire") {
        $partenaireController->addPartenaire(); 
    } else if ($_POST["action"] == "saveNewNews") {
        $newsctl->addNews(); 
    } else if ($_POST["action"] == "deleteRemise") {
        $idRemise = $_POST['idOffre'];
        $avantagectl->deleteRemise($idRemise);
    } else if ($_POST["action"] == "deleteAvantage") {
        $idAvantage = $_POST['idOffre'];
        $avantagectl->deleteAvantage($idAvantage);
    }  else if ($_POST["action"] == "saveModifyRemise") {
        $idRemise = $_POST['idRemise'];
        $remise = $_POST['remise'];
        $description = $_POST['description'];
        $avantagectl->modifyRemise($idRemise, $remise, $description);
    } else if ($_POST["action"] == "saveModifyAvantage") {
        $idAvantage = $_POST['idAvantage'];
        $description = $_POST['description'];
        $avantagectl->modifyAvantage($idAvantage, $description);
    } else if ($_POST["action"] == "saveNewRemise") {
        $remise = $_POST['remise'];
        $description = $_POST['description'];
        $idPartenaire = $_POST['partenaireId'];
        $idTypeCarte = $_POST['typeCarteId'];
        $avantagectl->addNewRemise($remise, $description, $idPartenaire, $idTypeCarte);
    } else if ($_POST["action"] == "saveNewAvantage") {
        $description = $_POST['description'];
        $idPartenaire = $_POST['partenaireId'];
        $idTypeCarte = $_POST['typeCarteId'];
        $avantagectl->addNewAvantage($description, $idPartenaire, $idTypeCarte);
    } else if ($_POST["action"] == "bloquerMembre") {
        $user->bloquerMembre(); 
    } else if ($_POST["action"] == "accepterMembre") {
        $idMembre = $_POST['idMembre'];  
        $result = $user->accepterMembre($idMembre);
    } else if ($_POST["action"] == "refuserMembre") {
        $idMembre = $_POST['idMembre'];  
        $result = $user->refuserMembre($idMembre);
    } else if ($_POST["action"] == "faireDon") {
        $result = $user->saveDon();
    } else if ($_POST["action"] == "getUserIdByUsername") {
        $result = $user->getUserIdByUsername();
    } else if ($_POST["action"] == "accepterDon") {
        $idDon = $_POST['idDon'];  
        $result = $user->accepterDon($idDon);
    } else if ($_POST["action"] == "refuserDon") {
        $idDon = $_POST['idDon'];  
        $result = $user->refuserDon($idDon);
    }

     // ----------------------------------- Traitement pour les remises et avantages -----------------------------------

     else if ($_POST["action"] == "beneficierOffre") {
        $userId = $_POST['userId'];
        $partenaireId = $_POST['partenaireId'];
        $result = $avantagectl->addBeneficierOffre($userId, $partenaireId);
}

}