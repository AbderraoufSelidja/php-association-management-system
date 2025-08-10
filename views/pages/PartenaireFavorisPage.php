<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php');

class PartenaireFavorisPage {
    private $partenairectl;   
    private $UserComponents; 

    public function __construct() {
        $this->UserComponents = new UserComponents();
        $this->partenairectl = new PartenaireController();
    }

   // Générer la carte d'un partenaire
public function partenaireCard($partenaire) {
    $remises = $this->partenairectl->getRemise($partenaire['id_partenaire']);
    $avantages = $this->partenairectl->getAvantage($partenaire['id_partenaire']);

    $username = isset($_SESSION['user']) ? $_SESSION['user'] : (isset($_SESSION['membre']));
    $idUser = $this->partenairectl->getIdUser($username);  // Récupérer l'ID de l'utilisateur

    // Vérifiez si ce partenaire est déjà favori de l'utilisateur
    $isFavori = $this->partenairectl->isFavori($idUser, $partenaire['id_partenaire']) ? 'fa-solid fa-star' : 'fa-regular fa-star'; 

    echo "
    <div class='partenaire-card position-relative' style='display: flex; flex-direction: column;'>
        <i class='{$isFavori} favorite-star position-absolute top-0 end-0 p-2' data-partenaire-id='{$partenaire['id_partenaire']}' data-user-id='{$idUser}' style='cursor: pointer; font-size: 2rem; color: #FFD700;'></i>
        <img src='{$partenaire['image']}' alt='{$partenaire['nom']}' class='card-img-top'>
        <div class='content p-3' style='flex: 1; display: flex; flex-direction: column;'>
            <h3>{$partenaire['nom']}</h3>
            <p class='ville'><span>Ville : </span>{$partenaire['ville']}</p>";

    // Afficher les remises
    echo "<h4>Remise :</h4><ul>";
    if (!empty($remises)) {
        foreach ($remises as $remise) {
            echo "<li>{$remise['description']}</li>";
        }
    } else {
        echo "<li>Aucune remise disponible</li>";
    }
    echo "</ul>";

    // Afficher les avantages
    echo "<h4>Avantage :</h4><ul>";
    if (!empty($avantages)) {
        foreach ($avantages as $avantage) {
            echo "<li>{$avantage['description']}</li>";
        }
    } else {
        echo "<li>Aucun avantage disponible</li>";
    }
    echo "</ul>";

    echo "
        <div class='d-flex justify-content-center' style='flex: 1; align-items: flex-end'>
            <a href='/GestionAssociation/partenaireDetails?id_partenaire={$partenaire['id_partenaire']}' class='btn btn-primary'>Voir les détails</a>
        </div>
        </div>
    </div>";
}

    // Méthode pour afficher les partenaires favoris
    private function afficherFavoris() {
        if (isset($_SESSION['user']) || isset($_SESSION['membre'])) {
            $username = isset($_SESSION['user']) ? $_SESSION['user'] : (isset($_SESSION['membre']) ? $_SESSION['membre'] : $_SESSION['partenaire']);
            $favoris = $this->partenairectl->getFavorisPartenaires($username);
        } else {
            echo "<p>Vous devez être connecté pour voir vos partenaires favoris.</p>";
            return;
        }

        echo "<div class='container mt-4'>
                <h2 class='title mb-4'>Mes Partenaires Favoris</h2>
                <div class='sections-container'>";
        if (!empty($favoris)) {
            foreach ($favoris as $partenaire) {
                $this->partenaireCard($partenaire);
            }
        } else {
            echo "<div class='text-center my-5'>"; 
            echo "<p class='text-danger fs-5'>Aucun partenaire favori trouvé.</p>"; 
            echo "</div>";
        }
        echo "  </div>
              </div>";
    }

    // Générer la page complète
    public function getPage() {
        $this->UserComponents->Header();
        echo "<body>";
        $this->UserComponents->NavBar();
        $this->UserComponents->Menu();
        
        $this->afficherFavoris();

        $this->UserComponents->footer();
        echo "</body></html>";
    }
}
?>
