<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/NewsController.php');

class GestionNews {
    private $AdminComponents;
    private $newsCtl;

    public function __construct() {
        $this->AdminComponents = new AdminComponents();   
        $this->newsCtl = new NewsController();  
    }

    public function titre() {
        echo '<h1 class="p-relative">Gestion des News</h1>';
    }
    
    public function renderTrieFiltre() {
        echo '
        <div class="container mb-4">
            <div class="row">
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <form id="searchAdminNewsForm" class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Rechercher une news..." aria-label="Recherche">
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </form>
                </div>
            </div>
        </div>
        ';
    }

    public function News()
    {
        // Récupérer toutes les news
        $news = $this->newsCtl->getAllNews();
    
        echo '<div class="container">';
        echo '<table id="newsTable" class="table table-striped table-hover shadow-lg mx-auto" style="max-width: 100%;">';
        echo '<thead class="table-dark">
                <tr>
                    <th style="white-space: nowrap;">Titre</th>
                    <th style="white-space: nowrap;">Image</th>
                    <th style="white-space: nowrap;">Description</th>
                    <th style="white-space: nowrap;">Date de création</th>
                    <th style="white-space: nowrap;">Date de début</th>
                    <th style="white-space: nowrap;">Date de fin</th>
                    <th style="white-space: nowrap;">Catégorie</th>
                    <th style="white-space: nowrap;">Actions</th>
                </tr>
              </thead>';
        echo '<tbody>';
    
        if (!empty($news)) {
            foreach ($news as $item) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($item['titre']) . '</td>';
                echo '<td><img src="' . htmlspecialchars($item['image']) . '" alt="Image" style="max-width: 150px; max-height: 150px;"></td>';
                echo '<td>' . htmlspecialchars($item['description']) . '</td>';
                echo '<td>' . htmlspecialchars($item['date_creation']) . '</td>';
                echo '<td>' . htmlspecialchars($item['date_debut']) . '</td>';
                echo '<td>' . htmlspecialchars($item['date_fin']) . '</td>';
                echo '<td>' . htmlspecialchars($item['categorie']) . '</td>';
    
                // Bouton de suppression
                echo '<td>
                        <button class="btn btn-outline-danger btn-sm" id="supprimerNews" data-id="' . htmlspecialchars($item['id_news']) . '">
                            Supprimer
                        </button>
                      </td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="8" class="text-center">Aucune news trouvée</td></tr>';
        }
    
        echo '</tbody>';
        echo '</table>';
        echo '<div class="text-center mt-4">
        <a href="/GestionAssociation/admin/news/add" class="btn btn-link">
            <i class="fa-solid fa-circle-plus" style="font-size: 3rem; color: #007bff;"></i>
        </a>
        <p class="mt-2" style="font-size: 1.2rem;">Ajouter un news</p>
        </div>';
        echo '</div>';
    }

    public function getPage() {
        if (!isset($_SESSION['admin'])) {
            echo "<script>window.location.href = '/GestionAssociation/admin/login';</script>";
            exit();
        }
        $this->AdminComponents->Header();
        echo "<div class='page d-flex'>";
        $this->AdminComponents->Sidebar();
        echo "<div class='content flex-1'>";
        $this->AdminComponents->NavBar();
        $this->titre();
        $this->renderTrieFiltre();
        $this->News();
        echo "</div></div></body></html>";
    }
}
?>


<script>
   $(document).on('click', '#supprimerNews', function(e) {
    e.preventDefault();
    const idNews = $(this).data('id'); 
    if (confirm("Êtes-vous sûr de vouloir supprimer le partenaire ? Cette action est irréversible.")) {
        const data = {
            idNews: idNews,
            action: "deleteNews" 
        };
        
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    window.location.href = '/GestionAssociation/admin/news';
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
                alert("Une erreur s'est produite lors de la suppression du profil.");
            }
        }).fail(function(err) {
            console.error("Erreur AJAX: " + err);
        });
    } else {
        console.log("Suppression annulée");
    }
});
</script>


<script>
$(document).ready(function () {
  $("#searchAdminNewsForm").on("submit", function(e) {
    e.preventDefault(); 
    const searchTerm = $("#searchInput").val().toLowerCase();  
    $("#newsTable tbody tr").each(function () {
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