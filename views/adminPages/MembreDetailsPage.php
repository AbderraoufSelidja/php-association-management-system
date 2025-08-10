<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');

class MembreDetails {
    private $AdminComponents;
    private $userController;

    public function __construct()
    {
        $this->AdminComponents = new AdminComponents();   
        $this->userController = new UserController();
    }

    public function titre() {
        echo '<h1 class="p-relative">Détails du Membre</h1>';
    }

    public function afficherInformationsSupplementaires($userDetails) {
        echo '
            <div class="row" style="width: fit-content;">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-body" style="width: 100%;">';
    
        if (!empty($userDetails['nom'])) { echo '<li class="list-group-item"><strong>Nom : </strong>' . htmlspecialchars($userDetails['nom']) . '</li>'; }
        if (!empty($userDetails['prenom'])) { echo '<li class="list-group-item"><strong>Prénom : </strong>' . htmlspecialchars($userDetails['prenom']) . '</li>'; }
        if (!empty($userDetails['numero_tlpn'])) { echo '<li class="list-group-item"><strong>Numéro de Téléphone : </strong>' . htmlspecialchars($userDetails['numero_tlpn']) . '</li>'; }
        if (!empty($userDetails['username'])) { echo '<li class="list-group-item"><strong>Nom d\'utilisateur : </strong>' . htmlspecialchars($userDetails['username']) . '</li>'; }
        if (!empty($userDetails['date_naissance'])) { echo '<li class="list-group-item"><strong>Date de Naissance : </strong>' . htmlspecialchars($userDetails['date_naissance']) . '</li>'; }
    
        if (!empty($userDetails['identite'])) {
            echo '
                <li class="list-group-item">
                    <strong>Identité : </strong>
                    <div class="mt-2">
                        <img src="' . htmlspecialchars($userDetails['identite']) . '" alt="Identité" class="img-fluid rounded shadow" style="max-width: 250px;">
                    </div>
                </li>';
        } else {
            echo '<li class="list-group-item"><strong>Identité : </strong> Non disponible</li>';
        }
    
        if (!empty($userDetails['recu'])) {
            echo '
                <li class="list-group-item">
                    <strong>Reçu de Paiement : </strong>
                    <div class="mt-2">
                        <img src="' . htmlspecialchars($userDetails['recu']) . '" alt="Reçu de Paiement" class="img-fluid rounded shadow" style="max-width: 250px;">
                    </div>
                </li>';
        } else {
            echo '<li class="list-group-item"><strong>Reçu de Paiement : </strong> Non disponible</li>';
        }
    
        if (!empty($userDetails['photo'])) {
            echo '<li class="list-group-item">
                    <strong>Photo : </strong>
                    <div class="mt-2">
                        <img src="' . htmlspecialchars($userDetails['photo']) . '" alt="Photo de Profil" class="img-fluid rounded shadow" style="max-width: 250px;">
                    </div>
                  </li>';
        }
    
        echo '
                        </div>
                    </div>
                </div>
            </div>';
    }
    
    
    

    public function afficherCard($userDetails) {
        if (isset($userDetails['avoir_carte']) && $userDetails['avoir_carte'] == 1) {
        echo '
                <div class="col-md-4"> 
                    <div class="card shadow-lg border-0" id="carteImpression">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h4 class="mb-0">Carte ' . (isset($userDetails['is_partenaire']) && $userDetails['is_partenaire'] ? 'de Partenaire' : 'de Membre') . '</h4>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="text-left">
                                    <a style="font-weight: bold;" class="logo text-primary font-weight-bold h5 text-decoration-none">
                                        Elmountada
                                    </a>
                                </div>
                                <div class="text-center">
                                    <img src="' . 
                                        (!empty($userDetails['photo']) ? htmlspecialchars($userDetails['photo']) : '/GestionAssociation/assets/user.png') . '" 
                                        style="width: 75px; height: 75px; border-radius: 50%; border: 2px solid #007bff;"
                                        alt="Photo de profil">
                                </div>
                            </div>
                            <div class="mt-4">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Nom :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['nom']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Prénom :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['prenom']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Numéro de Téléphone :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['numero_tlpn']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Type de Carte :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['type_carte']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Statut de la Carte :</strong></span>
                                        <span class="' . 
                                            ($userDetails['status_carte'] === 'Active' ? 'text-success' : 'text-danger') . ' font-weight-bold">
                                            ' . htmlspecialchars($userDetails['status_carte']) . '
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Date de Création :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['date_creation']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Date d\'Expiration :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['date_expiration']) . '</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-end mt-3">
                                <img src="' . htmlspecialchars($userDetails['code_qr']) . '" alt="QR Code" class="img-fluid rounded shadow" style="max-width: 80px;">
                            </div>
                        </div>
                        <div class="card-footer bg-primary text-white text-center py-2">
                            <small>© Elmountada Association - Tous droits réservés</small>
                        </div>
                    </div>
        </div>';
        }
    }

    public function getPage() {
        if (!isset($_SESSION['admin'])) {
            echo "<script>window.location.href = '/GestionAssociation/admin/login';</script>";
            exit();
        }

        $idMembre = $_GET['idMembre'] ?? null;

        if (!$idMembre) {
            echo '<div class="alert alert-danger">Identifiant du membre introuvable.</div>';
            return;
        }

        $userDetails = $this->userController->getUserInfosId($idMembre);

        if (!$userDetails) {
            echo '<div class="alert alert-danger">Aucun membre trouvé avec cet identifiant.</div>';
            return;
        }

        $this->AdminComponents->Header();
        echo "<div class='page d-flex'>";
        $this->AdminComponents->Sidebar();
        echo "<div class='content flex-1'>";
        $this->AdminComponents->NavBar();
        $this->titre();
        echo "<div class='container mb-2' style='display: flex; justify-content: left; gap: 20px'>";
        $this->afficherInformationsSupplementaires($userDetails);
        $this->afficherCard($userDetails);
        echo '<div class="mt-4 text-center" style="position: absolute; right: 13px; top: 55px;">
                  <a href="/GestionAssociation/admin/membre" class="btn btn-secondary">
                      <i class="fas fa-arrow-left" ></i> Retourner
                  </a>
              </div>';
        echo "</div>";
        echo "</div></div>";
    }
}
?>
