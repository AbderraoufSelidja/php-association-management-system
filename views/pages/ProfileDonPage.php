<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');   

class ProfileDon {
    private $UserComponents;
    private $UserController;

    public function __construct()
    {
        $this->UserComponents = new UserComponents();
        $this->UserController = new UserController();
    }

    private function displayDons($userDons)
{
    if (!empty($userDons)) {
        echo '<div class="container mt-4">';
        echo '<h1 class="p-relative title">Vos Dons</h1>';
        foreach ($userDons as $don) {
            echo '<div class="mb-3" role="alert" style="box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); padding: 20px; border-radius: 8px; background-color: transparent; transition: box-shadow 0.3s ease;">';
            echo '<h5 class="alert-heading">Vous avez fait un don le ' . htmlspecialchars($don['date_don']) . ' !</h5>';
            echo '<p><strong>Montant :</strong> ' . htmlspecialchars($don['montant']) . ' €</p>';
            echo '<p>';
            if (!empty($don['recu_path'])) {
                echo '<strong>Reçu :</strong> <img src="' . htmlspecialchars($don['recu_path']) . '" alt="Reçu" style="max-width: 200px;">';
            } else {
                echo '<strong>Reçu :</strong> Non disponible';
            }
            echo '</p>';
            echo '</div>';
        }
        echo '</div>';
    } else {
        echo '<div class="container mt-4" style="box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); padding: 20px; border-radius: 8px; background-color: transparent; transition: box-shadow 0.3s ease;"><p class="alert alert-danger">Aucun don trouvé.</p></div>';
    }
}


    public function getPage()
    {
        $this->UserComponents->Header();
        echo "<body style='background-color: #f1f5f9;'>";
        $this->UserComponents->NavBar();
        $this->UserComponents->Menu();
        $username = isset($_SESSION['user']) ? $_SESSION['user'] : (isset($_SESSION['membre']) ? $_SESSION['membre'] : null);
        $userId = $this->UserController->getIdUserByUsername($username);
        $userDons = $this->UserController->getUserDons($userId);

        echo "<div id='profile-cont'>";
        $this->displayDons($userDons);
        echo "</div>"; 
        $this->UserComponents->footer(); 
        echo "</body></html>";
    }
}
?>
