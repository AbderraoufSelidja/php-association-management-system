<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/DiaporamaController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/AvantageController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php'); // Include the PartenaireController
class LandingPage {
    private $UserComponents ;
    private $diapoctl;   
    private $avantagectl;
    private $partenairectl;
    public function __construct()
    {
        $this->UserComponents = new UserComponents();
        $this->diapoctl = new DiaporamaController();
        $this->avantagectl = new AvantageController();
        $this->partenairectl = new PartenaireController();
    }

    public function Diaporama() {
        // Récupérer les données du diaporama via le contrôleur
        $diaporamaData = $this->diapoctl->getDiaporama();
        echo '<div class="LatestNews-container container">
        <div class="container-diapo">
        <h1 class="p-relative title">Découvrez nos Partenaires et News</h1>
            <div class="diapo-text" style="margin-top: 30px;">
            </div>
            <div class="LatestNews">
                <div id="demo" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-indicators">';
                        // Boucle pour générer les indicateurs
                        foreach ($diaporamaData as $index => $el) {
                            echo '<button type="button" data-bs-target="#demo" data-bs-slide-to="'.$index.'" class="'.($index == 0 ? 'active' : '').'"></button>';
                        }
    
                    echo '</div>
                    <div class="carousel-inner">';
                    foreach ($diaporamaData as $index => $el) {
                        echo '<div class="carousel-item '.($index == 0 ? 'active' : '').'">';
                        echo '<img src="'.$el['image'].'" class="d-block w-100" alt="Image">';
                        if (isset($el['nom'])) {
                            echo '<img src="' . $el["logo"] . '" alt="' . $el["nom"] . '" class="carousel-partenaire-logo">'; 
                            echo '<h3 class="diapo-type">Partenaire: '.$el['nom'].'</h3>';
                            echo '<p>'.$el['description'].'</p>';
                            echo '<a class="details btn btn-primary mt-3" href="/GestionAssociation/partenaire">Voir plus <i class="fa-solid fa-angles-right" style="margin-left: 5px;"></i></a>';
                        } else {
                            echo '<h3 class="diapo-type">News: '.$el['titre'].'</h3>';
                            echo '<p>'.$el['description'].'</p>';
                            echo '<a class="details btn btn-primary mt-3" href="/GestionAssociation/news">Voir plus <i class="fa-solid fa-angles-right" style="margin-left: 5px;"></i></a>';
                        }
                        echo '</div>';
                    }
    
        echo '        </div>
    
                            <!-- Left and right controls -->
                            <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>
                    </div>
                </div>
              </div>';
    }


    public function Avantages($currentPage = 1, $limit = 10) {
        // Récupérer les avantages pour la page actuelle
        $avantagesData = $this->avantagectl->getAvantages($currentPage, $limit);
        $totalAvantages = $this->avantagectl->countAvantages();
        $totalPages = ceil($totalAvantages / $limit);

        echo '<div>';
        echo '<h1 class="p-relative title" text-center mb-4">Avantages Offerts aux Membres</h1>';
        echo '<table class="table table-striped table-hover shadow-lg">';
        echo '<thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>Description</th>
                    <th>Partenaire</th>
                    <th>Type de Carte</th>
                </tr>
              </thead>';
        echo '<tbody>';
        foreach ($avantagesData as $avantage) {
            echo '<tr>';
            echo '<td>' . $avantage['id_avantage'] . '</td>';
            echo '<td>' . $avantage['description'] . '</td>';
            echo '<td>' . $avantage['partenaire_nom'] . '</td>';
            echo '<td>' . $avantage['type_carte'] . '</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        echo '</table>';

        // Barre de pagination
        echo '<nav>';
        echo '<ul class="pagination justify-content-center">';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<li class="page-item ' . ($i == $currentPage ? 'active' : '') . '">
                    <a class="page-link pagination-1" href="?page=' . $i . '" data-page="' . $i . '">' . $i . '</a>
                  </li>';
        }
        echo '</ul>';
        echo '</nav>';

        echo '</div>';
    }
/**
 * Méthode pour générer uniquement la table des avantages avec pagination
 */
private function renderAvantagesTable($avantagesData, $currentPage, $totalPages) {
    echo '<h1 class="p-relative title">Avantages Offerts aux Membres</h1>';
    echo '<table class="table table-striped table-hover shadow-lg">';
    echo '<thead class="table-dark">
            <tr>
                <th>Id</th>
                <th>Description</th>
                <th>Partenaire</th>
                <th>Type de Carte</th>
            </tr>
          </thead>';

    echo '<tbody>';
    foreach ($avantagesData as $avantage) {
        echo '<tr>';
        echo '<td>' . $avantage['id_avantage'] . '</td>';
        echo '<td>' . $avantage['description'] . '</td>';
        echo '<td>' . $avantage['partenaire_nom'] . '</td>';
        echo '<td>' . $avantage['type_carte'] . '</td>';
        echo '</tr>';
    }
    echo '</tbody>';
    echo '</table>';

    // Barre de pagination
    echo '<nav>';
    echo '<ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $totalPages; $i++) {
        echo '<li class="page-item ' . ($i == $currentPage ? 'active' : '') . '">
                <a class="page-link pagination-1" href="#" data-page="' . $i . '">' . $i . '</a>
              </li>';
    }
    echo '</ul>';
    echo '</nav>';
}



public function displayLogos() {
    $partenaires = $this->partenairectl->getLogoIdPartenaire();
    echo'<div class="container">';
    echo'<h1 class="p-relative title">Découvrez nos Partenaires</h1>';
    echo '<div class="partner-logos">';
    foreach ($partenaires as $partenaire) {
        echo '<div class="prtnr-container">';
        echo "<a href='/GestionAssociation/partenaireDetails?id_partenaire={$partenaire['id_partenaire']}' class='partner-logo-container'>";
        echo "<img src='{$partenaire['logo']}' alt='{$partenaire['nom']}' class='partner-logo'>";
        echo "</a>";
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
}



    public function getPage()
    {
         // Vérifier si la requête est AJAX ou un chargement normal
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
        $page = !empty($_GET['page']) ? $_GET['page'] : 1;
        $limit = 10; 
        // Récupérer et afficher uniquement la table des avantages
        $avantagesData = $this->avantagectl->getAvantages($page, $limit);
        $totalAvantages = $this->avantagectl->countAvantages();
        $totalPages = ceil($totalAvantages / $limit);

        $this->renderAvantagesTable($avantagesData, $page, $totalPages);
        exit; 
    }
        // Si la requête n'est pas AJAX, afficher la page complète
        $this->UserComponents->Header();
        echo "<body style=' background-color: #f1f5f9;'>";
        $this->UserComponents->NavBar();
        $this->UserComponents->Menu();
        $this->Diaporama();  
        echo "<div class='avtg-ctnr'>";
        echo "<div id='avantages-container' class='container'>";
        $this->Avantages(); 
        echo "</div>";
        echo "</div>";
        $this->displayLogos();
        $this->UserComponents->footer() ; 
        echo "</body> </html>";
    }
}

?>


<script>
$(document).on('click', '.pagination-1', function(event) {
    event.preventDefault(); 

    // Récupérer le numéro de page depuis l'attribut data-page
    var page = $(this).data('page');
    $.ajax({
        url: '/GestionAssociation/',
        type: 'GET',
        data: { page: page },
        success: function(response) {
            console.log("Réponse du serveur:", response);
            $('#avantages-container').html(response);
        },
        error: function(xhr, status, error) {
            console.error("Erreur AJAX: " + error);
        }
    });
});

</script>