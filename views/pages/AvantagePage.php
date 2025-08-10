<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/AvantageController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');

class AvantagePage {
    private $avantagectl;
    private $UserComponents;

    public function __construct() {
        $this->UserComponents = new UserComponents();
        $this->avantagectl = new AvantageController();
    }

    // Méthode pour afficher les avantages et remises avec pagination
    public function AvantagesEtRemises($currentPage = 1, $limit = 10) {
        // Récupérer les avantages et remises
        $avantagesRemisesData = $this->avantagectl->getAvantagesEtRemises($currentPage, $limit);
        $totalItems = $this->avantagectl->countAvantagesRemises();  
        $totalPages = ceil($totalItems / $limit);
    
        echo '<div class="container">'; 
    
        echo '
            <div class="mb-4">
                <form id="searchForm" class="d-flex justify-content-center">
                    <input type="text" id="searchInput" class="form-control w-50" placeholder="Rechercher une offre..." aria-label="Recherche">
                    <button type="submit" class="btn btn-primary ms-2">Rechercher</button>
                </form>
            </div>
        ';
        echo '<div class="mx-auto" style="max-width: 80%;">';
        echo '<h1 class="title p-relative" >Avantages et Remises Offerts aux Membres</h1>';
        echo '<table id="offersTable" class="table table-striped table-hover shadow-lg">';
        echo '<thead class="table-dark">
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Partenaire</th>
                    <th style="white-space: nowrap;">Type de Carte</th>
                </tr>
              </thead>';
        echo '<tbody>';
        foreach ($avantagesRemisesData as $item) {
            echo '<tr>';
            echo '<td>' . ucfirst($item['type']) . '</td>';  
            echo '<td>' . $item['description'] . '</td>';
            echo '<td>' . $item['partenaire_nom'] . '</td>';
            echo '<td>' . $item['type_carte'] . '</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    
        echo '<nav>';
        echo '<ul class="pagination justify-content-center">';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<li class="page-item ' . ($i == $currentPage ? 'active' : '') . '">
                    <a class="page-link pagination-2" href="#" data-pagination="' . $i . '">' . $i . '</a>
                  </li>';
        }
        echo '</ul>';
        echo '</nav>';
        echo '</div>';
    }
    

    private function renderAvantagesRemisesTable($avantagesremisesData, $currentPage, $totalPages) {
          echo '
          <div class="mb-4">
              <form id="searchForm" class="d-flex justify-content-center">
                  <input type="text" id="searchInput" class="form-control w-50" placeholder="Rechercher une offre..." aria-label="Recherche">
                  <button type="submit" class="btn btn-primary ms-2">Rechercher</button>
              </form>
          </div>
      ';
        echo '<h2 class="title text-center mb-4" style="max-width: 80%; margin: 0 auto;">Avantages et Remises Offerts aux Membres</h2>'; // Le titre aura la même largeur que le tableau
        echo '<table id="offersTable" class="table table-striped table-hover shadow-lg mx-auto" style="max-width: 80%;">'; // Table centrée avec largeur limitée
        echo '<thead class="table-dark">
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Partenaire</th>
                    <th>Type de Carte</th>
                </tr>
              </thead>';    
        
        echo '<tbody>';
        foreach ($avantagesremisesData as $avantage) {
            echo '<tr>';
            echo '<td>' . ucfirst($avantage['type']) . '</td>';  
            echo '<td>' . $avantage['description'] . '</td>';
            echo '<td>' . $avantage['partenaire_nom'] . '</td>';
            echo '<td>' . $avantage['type_carte'] . '</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        echo '</table>';
    
        echo '<nav>';
        echo '<ul class="pagination justify-content-center">';
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<li class="page-item ' . ($i == $currentPage ? 'active' : '') . '">
                    <a class="page-link pagination-2" href="#" data-pagination="' . $i . '">' . $i . '</a>
                  </li>';
        }
        echo '</ul>';
        echo '</nav>';
    }
    
    // Générer la page complète
    public function getPage() {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
            $page = !empty($_GET['page']) ? $_GET['page'] : 1;
            $limit = 10; 

            // Récupérer les données de la page courante
            $avantagesremisesData = $this->avantagectl->getAvantagesEtRemises($page, $limit);
            $totalAvantagesRemises = $this->avantagectl->countAvantagesRemises();
            $totalPages = ceil($totalAvantagesRemises / $limit);

            // Afficher uniquement la table des avantages et remises
            $this->renderAvantagesRemisesTable($avantagesremisesData, $page, $totalPages);
            exit; 
        }

        $this->UserComponents->Header();
        echo "<body style='background-color: #f1f5f9;'>";
        $this->UserComponents->NavBar();
        $this->UserComponents->Menu();
        echo "<div class='avtg-ctnr'>";
        echo "<div id='avantagesremises-container' class='container'>";
        $this->AvantagesEtRemises();
        echo "</div>";
        echo "</div>";
        $this->UserComponents->footer();
        echo "</body> </html>";
    }
}
?>


<script>
$(document).on('click', '.pagination-2', function(event) {
    event.preventDefault(); 

    var page = $(this).data('pagination');
    
    $.ajax({
        url: '/GestionAssociation/avantage', 
        type: 'GET',
        data: { page: page }, 
        success: function(response) {
            console.log("Réponse du serveur:", response);
            $('#avantagesremises-container').html(response); 
        },
        error: function(xhr, status, error) {
            console.error("Erreur AJAX: " + error);
        }
    });
});
</script>



<script>
$(document).ready(function () {
  $("#searchForm").on("submit", function(e) {
    e.preventDefault(); 
    const searchTerm = $("#searchInput").val().toLowerCase();  
    $("#offersTable tbody tr").each(function () {
      const rowText = $(this).text().toLowerCase();  
      
      if (rowText.includes(searchTerm)) {
        $(this).css("display", "table-row");  
      } else {
        $(this).css("display", "none"); 
      }
    });
  });
});
</script>