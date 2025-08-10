<?php 
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/AvantageController.php');




    class Remise {
        private $AdminComponents ;
        private $avantagectl;


        public function __construct()
        {
            $this->AdminComponents = new AdminComponents();   
            $this->avantagectl = new AvantageController();
    
        }
        public function titre() 
        {
            echo '<h1 class="p-relative">Ajuster les Offres</h1>';
        }
        
        public function renderTrieFiltre() {
            echo '
            <div class="container mb-4">
                <div class="row">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <form id="searchOffreForm" class="input-group">
                            <input type="text" id="searchOffreInput" class="form-control" placeholder="Rechercher un offre..." aria-label="Recherche">
                            <button type="submit" class="btn btn-primary">Rechercher</button>
                        </form>
                    </div>
                </div>
            </div>
            ';
        }



        public function displayAvantageRemise($idPartenaire) {
            // Récupérer les avantages et remises pour ce partenaire
            $avantagesRemisesData = $this->avantagectl->getAvantagesEtRemisesByIdPart($idPartenaire);
        
            echo '<div class="container">';
            echo '<table id="remisePrtTable" class="table table-striped table-hover shadow-lg">';
            echo '<thead class="table-dark">
                    <tr>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Partenaire</th>
                        <th>Carte</th>
                        <th>Actions</th>
                    </tr>
                  </thead>';
            echo '<tbody>';
            if (!empty($avantagesRemisesData)) {
                foreach ($avantagesRemisesData as $item) {
                    echo '<tr>';
                    echo '<td>' . ucfirst($item['type']) . '</td>';  
                    echo '<td>' . htmlspecialchars($item['description']) . '</td>';
                    echo '<td>' . htmlspecialchars($item['partenaire_nom']) . '</td>';
                    echo '<td>' . htmlspecialchars($item['type_carte']) . '</td>';
                    echo '<td style="width: 200px; white-space: nowrap;">
                            <a data-id="' . htmlspecialchars($item['id']) . '" class="modifierRemise btn btn-outline-primary btn-sm">Modifier</a>
                            <button class="btn btn-outline-danger btn-sm" id="supprimerRms" data-id="' . htmlspecialchars($item['id']) . '">Supprimer</button>
                          </td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="5" class="text-center">Aucun avantage ou remise trouvé</td></tr>';
            }
            echo '</tbody>';
            echo '</table>';
        
            echo '<div class="text-center mt-4 d-flex justify-content-center">';
            
            echo '<div class="text-center me-4">';
            echo '<a href="/GestionAssociation/admin/partenaire/remise/addremise?idPartenaire=' . htmlspecialchars($idPartenaire) . '" class="btn btn-link">';
            echo '<i class="fa-solid fa-circle-plus" style="font-size: 3rem; color: var(--main-color-hover);"></i>';
            echo '</a>';
            echo '<p style="font-size: 1.2rem; margin-top: 10px;">Ajouter une remise</p>';
            echo '</div>';
            
            echo '<div class="text-center">';
            echo '<a href="/GestionAssociation/admin/partenaire/remise/addavantage?idPartenaire=' . htmlspecialchars($idPartenaire) . '" class="btn btn-link">';
            echo '<i class="fa-solid fa-circle-plus" style="font-size: 3rem; color: var(--main-color-hover);"></i>';
            echo '</a>';
            echo '<p style="font-size: 1.2rem; margin-top: 10px;">Ajouter un avantage</p>';
            echo '</div>';
        
            echo '</div>'; 
        
            echo '</div>'; 
        }
        
        
        
        public function displayEditRemiseForm($idRemise) {
            $remiseData = $this->avantagectl->getRemiseById($idRemise);
        
            if ($remiseData) {
                echo '<form id="editRemiseForm" method="POST" class="form-container">
                        <h1 class="p-relative">Modifier la Remise</h1>
                        <div id="alerSaveModifyRemisetMessage" class="alert alert-danger d-none text-center"></div>
                        <div class="container mb-2">
                        <div class="mb-3">
                            <label for="remise" class="form-label">Remise (%)</label>
                            <input type="number" class="form-control" id="remise" name="remise" value="' . htmlspecialchars($remiseData['remise']) . '" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" required>' . htmlspecialchars($remiseData['description']) . '</textarea>
                        </div>
                        <input type="hidden" name="idRemise" value="' . htmlspecialchars($idRemise) . '">
                        <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success" id="enregistrerRemiseModification">Enregistrer</button>
                        <button type="button" class="annulerEditOfr btn btn-secondary">Annuler</button>
                        </div>
                        </div>
                      </form>';
            } else {
                echo '<div class="alert alert-danger">Remise introuvable.</div>';
            }
        }
        
        public function displayEditAvantageForm($idAvantage) {
            $avantageData = $this->avantagectl->getAvantageById($idAvantage);
        
            if ($avantageData) {
                echo '<form id="editAvantageForm" method="POST" class="form-container">
                <h1 class="p-relative">Modifier Avantage</h1>
                <div id="alerSaveModifyAvantageMessage" class="alert alert-danger d-none text-center"></div>
                <div class="container mb-2">
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="descriptionAvantage" name="description" required>' . htmlspecialchars($avantageData['description']) . '</textarea>
                        </div>
                        <input type="hidden" name="idAvantage" value="' . htmlspecialchars($idAvantage) . '">
                        <div class="d-flex justify-content-between">
                        <button id="enregistrerAvantageModification" type="submit" class="btn btn-primary">Enregistrer</button>
                         <button type="button" class="annulerEditOfr btn btn-secondary">Annuler</button>
                        </div>
                      </form>';
            } else {
                echo '<div class="alert alert-danger">Avantage introuvable.</div>';
            };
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
                $idOffre = !empty($_GET['idOffre']) ? $_GET['idOffre'] : null;
                $typeOffre = !empty($_GET['typeOffre']) ? $_GET['typeOffre'] : null;
                if ($typeOffre == "avantage") {
                $this->displayEditAvantageForm($idOffre);
                exit;
                } else if ($typeOffre == "remise") {
                $this->displayEditRemiseForm($idOffre);
                exit;
                }
            }
            }
            $this->AdminComponents->Header();
            echo "<div class='page d-flex'>";
            $this->AdminComponents->Sidebar();
            echo "<div class='content flex-1'>";
            $this->AdminComponents->NavBar();
            $this->titre();
            $this->renderTrieFiltre();
            $partenaireId = $_GET['idPartenaire'];
            $this->displayAvantageRemise($partenaireId);
            echo "<div id='editOffreForm'>";
            echo "</div>";
            echo "</div>";
            echo "<div>";
            echo "<body>";
            echo "</body></html>";
        
        }
    }
    ?>

<script>
 $(document).ready(function() {
     $(".modifierRemise").on('click', function(event) {
         event.preventDefault();  
        const idOffre = $(this).data('id');
        const typeOffre = $(this).closest('tr').find('td:first').text().toLowerCase();
         $.ajax({
            url: '/GestionAssociation/admin/partenaire/remise', 
            type: 'GET',
            data: { idOffre: idOffre, typeOffre: typeOffre }, 
            success: function(response) {
                console.log("Réponse du serveur:", response);
                 $('#editOffreForm').html(response);
             },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
            }
        });
     });
});
$(document).on('click', '.annulerEditOfr', function(e) {
        location.reload();
    });
</script>



<script>
$(document).ready(function () {
  $("#searchOffreForm").on("submit", function(e) {
    e.preventDefault(); 
    const searchTerm = $("#searchOffreInput").val().toLowerCase();  
    $("#remisePrtTable tbody tr").each(function () {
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
  $(document).on('click', '#supprimerRms', function(e) {
    e.preventDefault();
   
    const idOffre = $(this).data('id');
    const typeOffre = $(this).closest('tr').find('td:first').text().toLowerCase();
    const action = typeOffre === 'remise' ? 'deleteRemise' : 'deleteAvantage';
    console.log(action);
    const data = {
        idOffre: idOffre,
        action: action
        };

    if (confirm(`Êtes-vous sûr de vouloir supprimer cette ${typeOffre} ? Cette action est irréversible.`)) {
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
                alert("Une erreur s'est produite lors de la suppression.");
            }
        });
    } else {
        console.log("Suppression annulée");
    }
});
</script>


<script>
    $(document).on('click', '#enregistrerRemiseModification', function(e) {
        e.preventDefault();
        const idRemise = $("input[name='idRemise']").val();
        const remise = $("#remise").val(); 
        const description = $("#description").val();
        console.log(idRemise);
        console.log(remise);
        console.log(description);
        const formData = new FormData();
        formData.append('idRemise', idRemise);
        formData.append('remise', remise);
        formData.append('description', description);
        formData.append('action', "saveModifyRemise");
        const alert = $("#alerSaveModifyRemisetMessage");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php', 
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    location.reload();
                } else {
                    alert
                        .removeClass("d-none") 
                        .html(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: ", error);
                alert
                    .removeClass("d-none") 
                    .html("Une erreur est survenue lors de l'enregistrement.");
            }
        });
    });
</script>
<script>
    $(document).on('click', '#enregistrerAvantageModification', function(e) {
        e.preventDefault();
        const idAvantage = $("input[name='idAvantage']").val();
        const description = $("#descriptionAvantage").val();
        console.log(idAvantage);
        console.log(description);
        const formData = new FormData();
        formData.append('idAvantage', idAvantage);
        formData.append('description', description);
        formData.append('action', "saveModifyAvantage");
        const alert = $("#alerSaveModifyAvantageMessage");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php', 
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    location.reload();
                } else {
                    alert
                        .removeClass("d-none") 
                        .html(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: ", error);
                alert
                    .removeClass("d-none") 
                    .html("Une erreur est survenue lors de l'enregistrement.");
            }
        });
    });
</script>
