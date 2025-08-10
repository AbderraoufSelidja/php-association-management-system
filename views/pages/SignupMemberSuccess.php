<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
class SignupMemberSuccess {
    private $UserComponents; 

    public function __construct() {
        $this->UserComponents = new UserComponents();
    }
    private function pageSucess() {
        ?>
        <div class="container mt-5 text-center">
            <div class="alert alert-success" role="alert">
                <h4 class="alert-heading">Demande de carte en cours !</h4>
                <p class="success">Votre demande d'achat de carte a été reçue avec succès. Elle est actuellement en cours de traitement. Vous serez informé dès que votre carte sera prête.</p>
                <hr>
                <p class="mb-0">
                    <a href="/GestionAssociation/login" class="success btn btn-success">Aller à la Connexion <i title="Connexion" class="fas fa-sign-in-alt"style="margin-left: 8px; font-size: 23px;"></i></a>
                </p>
            </div>
        </div>
        <img class="mt-5 success" src="/GestionAssociation/assets/signupSuccess.png"/>
        <?php
    }
    // Générer la page complète
    public function getPage() {
        $this->UserComponents->Header();
        echo "<body>";
        $this->pageSucess();
        echo "</body> </html>";

    }
}
?>
