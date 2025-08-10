<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');

class DonSuccess {
    private $UserComponents; 

    public function __construct() {
        $this->UserComponents = new UserComponents();
    }

    private function pageSucess() {
        ?>
        <div class="container mt-5 text-center">
            <div class="alert alert-success" role="alert">
                <h4 class="alert-heading">Don effectué avec succès !</h4>
                <p class="success">Votre don a été reçu avec succès. Nous vous remercions chaleureusement pour votre générosité. Votre contribution est en cours de traitement.</p>
                <hr>
                <p class="mb-0">
                    <a href="/GestionAssociation/" class="success btn btn-success">Retour à l'accueil <i title="Retour à l'accueil" class="fas fa-home" style="margin-left: 8px; font-size: 23px;"></i></a>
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
