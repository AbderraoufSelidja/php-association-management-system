<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php');

class UserCarte {
    private $UserComponents;
    private $UserController;
    private $PartenaireController;

    public function __construct()
    {
        $this->UserComponents = new UserComponents();
        $this->UserController = new UserController();
        $this->PartenaireController = new PartenaireController();
    }

    public function afficherCard($userDetails)
    {
        echo '
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-5"> 
                    <div class="card shadow-lg border-0" id="carteImpression">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h4 class="mb-0">Carte ' . (isset($userDetails['id_partenaire']) ? 'de Partenaire' : 'de Membre') . '</h4>
                        </div>
                        <div class="card-body" style="padding: 0;">
                            <div class="p-3 d-flex justify-content-between align-items-center mb-4">
                                <div class="text-left">
                                    <a class="logo text-primary font-weight-bold h5 text-decoration-none">
                                        Elmountada
                                    </a>
                                </div>
                                <div class="text-center">
                                    <img src="' . 
                                        (isset($userDetails['id_partenaire']) ? htmlspecialchars($userDetails['logo']) : 
                                        ($userDetails['photo'] ? htmlspecialchars($userDetails['photo']) : '/GestionAssociation/assets/user.png')) . '" 
                                        style="' . (isset($_SESSION["partenaire"]) ? 'width: 100px; height: 60px;' : 'width: 75px; height: 75px; border-radius: 50%; border: 2px solid #007bff;') . '"
                                        alt="Photo de profil">
                                </div>
                            </div>
                            <div class="mt-4 p-3">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Nom :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['nom']) . '</span>
                                    </li>';
    
                                    if (isset($userDetails['id_partenaire'])) {
                                        echo '
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Lieu :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['lieu']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Téléphone :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['tel']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Email :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['email']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Ville :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['ville']) . '</span>
                                    </li>';
                                } else {
                                    echo '
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Prénom :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['prenom']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Identifiant du Membre :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['id_user']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Type de Carte :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['type_carte']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Statut de la Carte :</strong></span>
                                        <span class="' . 
                                            ($userDetails['status_carte'] == 'Active' ? 'text-success' : 'text-danger') . ' font-weight-bold">
                                            ' . htmlspecialchars($userDetails['status_carte']) . '
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Date de Création :</strong></span>
                                        <span>' . 
                                            (!empty($userDetails['date_creation']) ? htmlspecialchars($userDetails['date_creation']) : '/') . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Date d\'Expiration :</strong></span>
                                        <span>' . 
                                            (!empty($userDetails['date_expiration']) ? htmlspecialchars($userDetails['date_expiration']) : '/') . '</span>
                                    </li>';
                            }
                        
                            if (!isset($userDetails['id_partenaire'])) {
                                echo '
                                                    <div class="d-flex justify-content-end mt-3 mb-3">
                                                        <img src="' . htmlspecialchars($userDetails['code_qr']) . '" alt="QR Code" class="img-fluid rounded shadow" style="max-width: 80px;">
                                                    </div>';
                            }
                        
                            echo '
                            </ul>
                        </div>
                        <div class="card-footer bg-primary text-white text-center py-2">
                            <small>© Elmountada Association - Tous droits réservés</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container text-center mt-4">
            <button class="btn btn-primary d-flex align-items-center justify-content-center mx-auto" style="width: auto;" onclick="window.print();">
                <i class="fas fa-print me-2"></i> Imprimer ma carte
            </button>
        </div>';
    }
    

    

    
    public function getPage()
    {
        $this->UserComponents->Header();
        echo "<body>";
        $this->UserComponents->NavBar();
        if (!isset($_SESSION['partenaire'])) {
            $this->UserComponents->Menu(); 
        }
        $username = isset($_SESSION['user']) ? $_SESSION['user'] : (isset($_SESSION['membre']) ? $_SESSION['membre'] : $_SESSION['partenaire']);
        if (isset($_SESSION['partenaire'])) {
            $partenaireId = $this->PartenaireController->getPartenaireId($username);
            $userDetails = $this->PartenaireController->getPartenaireById($partenaireId);
        } else {
            $userDetails = $this->UserController->getUserProfile($username);
        }        
        $this->afficherCard($userDetails);
        echo "</div>";
        $this->UserComponents->footer();
        echo "</body> </html>";
    }
}
?>
