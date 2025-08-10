<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');

class DonDetails {
    private $AdminComponents;
    private $userController;

    public function __construct()
    {
        $this->AdminComponents = new AdminComponents();   
        $this->userController = new UserController();
    }

    public function titre() {
        echo '<h1 class="p-relative">Détails du Don</h1>';
    }

    public function afficherInformations($donDetails) {
        echo '
            <div class="row" style="width: fit-content;">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-body" style="width: 100%;">';
    
        if (!empty($donDetails['username'])) { 
            echo '<li class="list-group-item"><strong>Nom d\'utilisateur : </strong>' . htmlspecialchars($donDetails['username']) . '</li>'; 
        }
    
        if (!empty($donDetails['nom'])) {
            echo '<li class="list-group-item"><strong>Nom : </strong>' . htmlspecialchars($donDetails['nom']) . '</li>';
        }
    
        if (!empty($donDetails['prenom'])) {
            echo '<li class="list-group-item"><strong>Prénom : </strong>' . htmlspecialchars($donDetails['prenom']) . '</li>';
        }
    
        if (!empty($donDetails['numero_tlpn'])) {
            echo '<li class="list-group-item"><strong>Numéro de téléphone : </strong>' . htmlspecialchars($donDetails['numero_tlpn']) . '</li>';
        }
    
        if (!empty($donDetails['date_don'])) { 
            echo '<li class="list-group-item"><strong>Date du Don : </strong>' . htmlspecialchars($donDetails['date_don']) . '</li>'; 
        }
    
        if (!empty($donDetails['montant'])) { 
            echo '<li class="list-group-item"><strong>Montant du Don : </strong>' . htmlspecialchars($donDetails['montant']) . ' €</li>'; 
        }
    
        if (!empty($donDetails['recu_path'])) {
            echo '
                <li class="list-group-item">
                    <strong>Reçu du Don : </strong>
                    <div class="mt-2">
                        <img src="' . htmlspecialchars($donDetails['recu_path']) . '" alt="Reçu du Don" class="img-fluid rounded shadow" style="max-width: 250px;">
                    </div>
                </li>';
        } else {
            echo '<li class="list-group-item"><strong>Reçu du Don : </strong> Non disponible</li>';
        }
    
        echo '
                        </div>
                    </div>
                </div>
            </div>';
    }
    
    
    
    
    

  

    public function getPage() {
        if (!isset($_SESSION['admin'])) {
            echo "<script>window.location.href = '/GestionAssociation/admin/login';</script>";
            exit();
        }

        $idDon = $_GET['idDon'] ?? null;

        if (!$idDon) {
            echo '<div class="alert alert-danger">Identifiant du don introuvable.</div>';
            return;
        }

        $donDetails = $this->userController->getDonInfosId($idDon);

        if (!$donDetails) {
            echo '<div class="alert alert-danger">Aucun don trouvé avec cet identifiant.</div>';
            return;
        }

        $this->AdminComponents->Header();
        echo "<div class='page d-flex'>";
        $this->AdminComponents->Sidebar();
        echo "<div class='content flex-1'>";
        $this->AdminComponents->NavBar();
        $this->titre();
        echo "<div class='container mb-2' style='display: flex; justify-content: left; gap: 20px'>";
        $this->afficherInformations($donDetails);
        echo '<div class="mt-4 text-center" style="position: absolute; right: 13px; top: 55px;">
                  <a href="/GestionAssociation/admin/don" class="btn btn-secondary">
                      <i class="fas fa-arrow-left" ></i> Retourner
                  </a>
              </div>';
        echo "</div>";
        echo "</div></div>";
    }
}
?>
