<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');

class ProfilePage {
    private $UserComponents;
    private $UserController;

    public function __construct()
    {
        $this->UserComponents = new UserComponents();
        $this->UserController = new UserController();
    }

    /**
     * Affiche les sections du profil utilisateur.
     */
    private function displayProfileSections()
    {
        // Récupérer l'utilisateur de la session
        $username = 
        isset($_SESSION['user']) ? $_SESSION['user'] : 
        (isset($_SESSION['membre']) ? $_SESSION['membre'] : 
        (isset($_SESSION['partenaire']) ? $_SESSION['partenaire'] : null));    
        // Si l'utilisateur est connecté, récupérer ses informations
        if ($username) {
            $userDetails = $this->UserController->getUserProfile($username);
    
            // Vérifier si l'utilisateur a une carte (avoir_carte == 1) pour ensuite l'afficher si il a une carte.
            if ($userDetails['avoir_carte'] == 1) {
                $showCardSection = true;
            } else {
                $showCardSection = false;
            }
        } else {
            $showCardSection = false;
        }
    
        echo '
        <div class="container mt-5 page-container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="title p-relative">Bienvenue sur votre profil</h1>
                </div>
            </div>';
            if (!isset($_SESSION['partenaire'])) {
            echo '
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card shadow-sm p-2">
                        <img src="/GestionAssociation/assets/profile_details.webp" class="card-img-top" alt="Mes Informations" style="height: 157px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Mes Informations</h5>
                            <p class="card-text mb-2">Consultez et modifiez vos informations personnelles.</p>
                            <a href="/GestionAssociation/profiledetails" class="btn btn-primary">Voir Mes Infos</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm p-2">
                        <img src="/GestionAssociation/assets/donate-image.jpg" class="card-img-top" alt="Mes Informations" style="height: 157px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Mes Dons</h5>
                            <p class="card-text mb-2">Consultez et gérez vos dons effectués.</p>
                            <a href="/GestionAssociation/profiledon" class="btn btn-primary">Voir Mes Dons</a>
                        </div>
                    </div>
                </div>
    
                <div class="col-md-3">
                    <div class="card shadow-sm p-2">
                        <img src="/GestionAssociation/assets/favoris-icon.png" class="card-img-top" alt="Paramètres" style="height: 157px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Mes Partenaires Favoris</h5>
                            <p class="card-text mb-2">Accédez rapidement à vos partenaires favoris.</p>
                            <a href="/GestionAssociation/partenairefavoris" class="btn btn-primary">Voir Mes Favoris</a>
                        </div>
                    </div>
                </div>';
            }
                // Afficher la section "Ma Carte" si l'utilisateur a une carte
                if ($showCardSection) {
                    echo '
                    <div class="col-md-3">
                        <div class="card shadow-sm p-2">
                            <img src="/GestionAssociation/assets/carte_membre.jpg" class="card-img-top" alt="Ma Carte" style="height: 157px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h5 class="card-title">Ma Carte</h5>
                                <p class="card-text mb-2">Consultez les détails de votre carte d\'utilisateur.</p>
                                <a href="/GestionAssociation/usercarte" class="btn btn-primary">Voir Ma Carte</a>
                            </div>
                        </div>
                    </div>';
                }
    
        echo '
            </div>
        </div>';
    }
    

    /**
     * Affiche la page du profil utilisateur.
     */
    public function getPage()
    {
        $this->UserComponents->Header();
        echo "<body style='background-color: #f1f5f9;'>";
        $this->UserComponents->NavBar();
        if (!isset($_SESSION['partenaire'])) {
            $this->UserComponents->Menu(); 
        }

        $this->displayProfileSections();

        $this->UserComponents->footer();
        echo "</body> </html>";
    }
}
?>
