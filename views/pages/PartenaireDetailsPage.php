<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireDetailsController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');

class PartenaireDetailsPage {
    private $partenaireDetailsctl;
    private $UserComponents;

    public function __construct() {
        $this->UserComponents = new UserComponents();
        $this->partenaireDetailsctl = new PartenaireDetailsController();
    }

    // Afficher les détails du partenaire
    public function afficherDetails($idPartenaire) {
        // Récupérer les détails du partenaire, les remises et les avantages
        $partenaireDetails = $this->partenaireDetailsctl->getPartenaireDetails($idPartenaire);
        $partenaireDetails = $partenaireDetails;
        $remises = $this->partenaireDetailsctl->getRemises($idPartenaire);
        $avantages = $this->partenaireDetailsctl->getAvantages($idPartenaire);
    
        if ($partenaireDetails) {
            // Afficher les détails du partenaire sur la page
            echo "
            <div class='partenaire-details'>
                <div class='partenaire-header'>
                    <img src='{$partenaireDetails['image']}' alt='{$partenaireDetails['nom']}' class='partenaire-image'>
                    <img src='{$partenaireDetails['logo']}' alt='{$partenaireDetails['nom']}' class='partenaire-logo'>
                    <div class='partenaire-info'>
                        <h2>{$partenaireDetails['nom']}</h2>
                        <p><strong>Lieu :</strong> {$partenaireDetails['lieu']}</p>
                        <p><strong>Téléphone :</strong> {$partenaireDetails['tel']}</p>
                        <p><strong>Email :</strong> <a href='mailto:{$partenaireDetails['email']}'>{$partenaireDetails['email']}</a></p>
                        <p><strong>Description :</strong> {$partenaireDetails['description']}</p>
                    </div>
                </div>
    
                <div class='partenaire-category-city'>
                    <p><strong>Catégorie :</strong> {$partenaireDetails['categorie']}</p>
                    <p><strong>Ville :</strong> {$partenaireDetails['ville']}</p>
                </div>
    
                <div class='partenaire-remises-avantages'>
                    <h3>Remises</h3>
                    <ul>";
                    foreach ($remises as $remise) {
                        echo "<li>{$remise['description']}</li>";
                    }
                    echo "</ul>
                    
                    <h3>Avantages</h3>
                    <ul>";
                    foreach ($avantages as $avantage) {
                        echo "<li>{$avantage['description']}</li>";
                    }
                    echo "</ul>
                </div>
            </div>";
        } else {
            echo "<p>Aucun partenaire trouvé.</p>";
        }
    }
    

    // Générer la page complète avec les détails
    public function getPage() {
        $idPartenaire = $_GET['id_partenaire'];
        if ($idPartenaire) {
            // Afficher les détails du partenaire
            $this->UserComponents->Header();
            echo "<body style='background-color: #f1f5f9;'>";
            $this->UserComponents->NavBar();
            $this->UserComponents->Menu();
            $this->afficherDetails($idPartenaire);
            $this->UserComponents->footer();
            echo "</body></html>";
        } else {
            echo "<p>ID de partenaire manquant.</p>";
        }
    }
}
?>
