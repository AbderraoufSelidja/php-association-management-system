<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
if (isset($_SESSION['user']) )
{
        unset($_SESSION['user']);
} else if (isset($_SESSION['partenaire']))
{
        unset($_SESSION['partenaire']);
}  else if (isset($_SESSION['membre']))
{
        unset($_SESSION['membre']);
};
header("Location: /GestionAssociation/");
?>


