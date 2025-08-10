<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
if (isset($_SESSION['admin'])) {
    unset($_SESSION['admin']);
};
header("Location: /GestionAssociation/admin/login");
?>


