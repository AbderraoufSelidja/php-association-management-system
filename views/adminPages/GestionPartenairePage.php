    <?php 
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php');




    class GestionPartenaire {
        private $AdminComponents ;
        private $partenairectl;

        public function __construct()
        {
            $this->AdminComponents = new AdminComponents();   
            $this->partenairectl = new PartenaireController();   
    
        }
        public function titre() {
            echo '<h1 class="p-relative">Gestion Des Partenaires</h1>';
        }
        public function renderTrieFiltre() {
            echo '
            <div class="container mb-4">
                <div class="row">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <form id="searchAdminForm" class="input-group">
                            <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un partenaire..." aria-label="Recherche">
                            <button type="submit" class="btn btn-primary">Rechercher</button>
                        </form>
                    </div>
        
                    <div class="col-12 col-md-6">
                        <form id="sortForm" class="input-group">
                            <select id="sortColumn" name="sortColumn" class="form-select">
                                <option value="" disabled selected>Trier par</option>
                                <option value="ville" id="option-ville" )>Ville</option>
                                <option value="categorie" id="option-categorie")>Catégorie</option>
                            </select>
                            <button type="submit" class="btn btn-primary ms-2">Appliquer</button>
                        </form>
                    </div>
                </div>
            </div>
            ';
        }
        

        public function Partenaires($critere=null)
        {
            // Récupérer les partenaires triés par ville et/ou catégorie
            $partenaires = $this->partenairectl->getPartenairesTrie($critere);
        
            echo '<div class="container">';
            echo '<table id="partenairesTable" class="table table-striped table-hover shadow-lg mx-auto" style="max-width: 100%;">';
            echo '<thead class="table-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Logo</th>
                        <th>Lieu</th>
                        <th>Ville</th>
                        <th>Catégorie</th>
                        <th>Modifier</th>
                        <th>Supprimer</th>
                        <th style="min-width: 1%;">Remises</th>
                        <th>Statistiques</th>
                    </tr>
                  </thead>';
            echo '<tbody>';
        
            // Vérifier si des partenaires ont été récupérés
            if (!empty($partenaires)) {
                foreach ($partenaires as $item) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars(ucfirst($item['nom'])) . '</td>';
                    echo '<td><img src="' . htmlspecialchars($item['logo']) . '" alt="Logo" style="max-width: 50px; max-height: 50px;"></td>';
                    echo '<td>' . htmlspecialchars($item['lieu']) . '</td>';
                    echo '<td>' . htmlspecialchars($item['ville']) . '</td>';
                    echo '<td>' . htmlspecialchars($item['categorie']) . '</td>';
        
                    // Boutons d'action
                    echo '<td>
                               <a href="/GestionAssociation/admin/partenaire/edit?partenaireId=' . htmlspecialchars($item['id_partenaire']) . '" class="btn btn-outline-primary btn-sm" id="modifierPart">
                               Modifier
                            </a>

                          </td>';
                    echo '<td>
                    <button class="btn btn-outline-danger btn-sm" id="supprimerPart" data-id="' . htmlspecialchars($item['id_partenaire']) . '">
                                Supprimer
                            </button>
                          </td>';
                    echo '<td>
                            <a href="/GestionAssociation/admin/partenaire/remise?idPartenaire=' . htmlspecialchars($item['id_partenaire']) . '" class="btn btn-outline-dark btn-sm" id="ajusterRms">
                                Ajuster
                            </a>
                          </td>';
                    echo '<td>
                            <a href="/GestionAssociation/admin/partenaire/statistique?idPartenaire=' . htmlspecialchars($item['id_partenaire']) . '" class="btn btn-outline-success btn-sm">Statistiques</a>                          </td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="8" class="text-center">Aucun partenaire trouvé</td></tr>';
            }
        
            echo '</tbody>';
            echo '</table>';
            echo '<div class="text-center mt-4">
            <a href="/GestionAssociation/admin/partenaire/add" class="btn btn-link">
                <i class="fa-solid fa-circle-plus" style="font-size: 3rem; color: #007bff;"></i>
            </a>
            <p class="mt-2" style="font-size: 1.2rem;">Ajouter un partenaire</p>
            </div>';
    
            echo '</div>';
            echo '</div>';
        }
        
      


        public function getPage()
        {
        
            if (!isset($_SESSION['admin'])) {
                echo "<script>window.location.href = '/GestionAssociation/admin/login';</script>";
                exit();
            }

            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
                {
                $critere = !empty($_GET['critere']) ? $_GET['critere'] : null;
                $this->Partenaires($critere);
                exit;
            }
            }
            $this->AdminComponents->Header();
            echo "<div class='page d-flex'>";
            $this->AdminComponents->Sidebar();
            echo "<div class='content flex-1'>";
            $this->AdminComponents->NavBar();
            echo "<div>";
            $this->titre();
            $this->renderTrieFiltre();
            echo "<div id='tablePart'>";
            $this->Partenaires();
            echo "<div>";
            echo "<div>";
            echo "<div>";
            echo "<div>";
            echo "<body>";
            echo "</body></html>";
        
        }
    
    }

    ?>
<!-- Script AJAX pour gérer le trie des partenaire par ville et categorie -->
<script>
 $(document).ready(function() {
     $("#sortForm").on('submit', function(event) {
         event.preventDefault();  
         var critere = $("select[name='sortColumn']").val();
         $.ajax({
            url: '/GestionAssociation/admin/partenaire', 
            type: 'GET',
            data: { critere: critere, action: "trieTable" }, 
            success: function(response) {
                console.log("Réponse du serveur:", response);
                 $('#tablePart').html(response);
             },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
            }
        });
     });
});
</script>

<script>
$(document).ready(function () {
  $("#searchAdminForm").on("submit", function(e) {
    e.preventDefault(); 
    const searchTerm = $("#searchInput").val().toLowerCase();  
    $("#partenairesTable tbody tr").each(function () {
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


<script>
   $(document).on('click', '#supprimerPart', function(e) {
    e.preventDefault();
    const idPartenaire = $(this).data('id'); 
    if (confirm("Êtes-vous sûr de vouloir supprimer le partenaire ? Cette action est irréversible.")) {
        const data = {
            idPartenaire: idPartenaire,
            action: "deletePartenaire" 
        };
        
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    window.location.href = '/GestionAssociation/admin/partenaire';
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
