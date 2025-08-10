<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');

class GestionMembre {
    private $AdminComponents;
    private $user;

    public function __construct()
    {
        $this->AdminComponents = new AdminComponents();   
        $this->user = new UserController();
    }

    public function titre() {
        echo '<h1 class="p-relative">Gestion des membres</h1>';
    }
    

    public function renderTrieFiltre() {
        echo '
        <div class="container mb-4">
            <div class="row">
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <form id="searchAdminMembreForm" class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un membre..." aria-label="Recherche">
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </form>
                </div>
    
                <div class="col-12 col-md-6">
                    <form id="sortMembreForm" class="input-group">
                        <select id="sortColumn" name="sortMembreColumn" class="form-select">
                            <option value="" disabled selected>Trier par</option>
                            <option value="date_creation" id="option-dateInscription" )>Date Inscription</option>
                            <option value="type_carte" id="option-typeCarte")>Type Carte</option>
                            <option value="nom" id="option-nom")>Nom</option>
                            <option value="prenom" id="option-prenom")>Prenom</option>
                        </select>
                        <button type="submit" class="btn btn-primary ms-2">Appliquer</button>
                    </form>
                </div>
            </div>
        </div>
        ';
    }
    


    public function Membre($critere=null)
    { 
        // Récupérer les membres
        $members = $this->user->getMembre($critere); 

        echo '<div class="container">';
        echo '<table id="membersTable" class="table table-striped table-hover shadow-lg mx-auto" style="max-width: 100%;">';
        echo '<thead class="table-dark">
                <tr>
                    <th style="white-space: nowrap;">Nom</th>
                    <th style="white-space: nowrap;">Prénom</th>
                    <th style="white-space: nowrap;">Numéro de téléphone</th>
                    <th style="white-space: nowrap;">Type de carte</th>
                    <th style="white-space: nowrap;">Date d\'inscription</th> <!-- Nouvelle colonne -->
                    <th style="white-space: nowrap;">Actions</th>
                </tr>
              </thead>';
        echo '<tbody>';
        
        if (!empty($members)) {
            foreach ($members as $member) {                
                echo '<tr>';
                echo '<td>' . htmlspecialchars($member['nom']) . '</td>';
                echo '<td>' . htmlspecialchars($member['prenom']) . '</td>';
                echo '<td>' . htmlspecialchars($member['numero_tlpn']) . '</td>';
                echo '<td>' . htmlspecialchars($member['type_carte']) . '</td>';
                echo '<td>' . htmlspecialchars($member['date_creation']) . '</td>';
                
                echo '<td>
                <a href="/GestionAssociation/admin/membre/details?idMembre=' . htmlspecialchars($member['id_user']) . '" class="btn btn-outline-primary btn-sm">
                    Voir plus
                </a>
        
                <button class="btn btn-outline-danger btn-sm" id="bloquerMembre" data-id="' . htmlspecialchars($member['id_user']) . '">
                    Bloquer
                </button>
              </td>';
        echo '</tr>';
        
            }
        } else {
            echo '<tr><td colspan="8" class="text-center">Aucun membre trouvé</td></tr>';
        }

        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }








    public function newMembre()
    { 
        $members = $this->user->getNewMembre(); 
    
        echo '<div class="container">';
        
        echo '<h1 class="p-relative title">Membres en Attente</h1>';
        
        echo '<table id="membersTable" class="table table-striped table-hover shadow-lg mx-auto" style="max-width: 100%;">';
        echo '<thead class="table-dark">
                <tr>
                    <th style="white-space: nowrap;">Nom</th>
                    <th style="white-space: nowrap;">Prénom</th>
                    <th style="white-space: nowrap;">Numéro de téléphone</th>
                    <th style="white-space: nowrap;">Type de carte</th>
                    <th style="white-space: nowrap;">Username</th>
                    <th style="white-space: nowrap;">Date de Naissance</th>
                    <th style="white-space: nowrap;">Actions</th>
                </tr>
              </thead>';
        echo '<tbody>';
        
        if (!empty($members)) {
            foreach ($members as $member) {                
                echo '<tr>';
                echo '<td>' . htmlspecialchars($member['nom']) . '</td>';
                echo '<td>' . htmlspecialchars($member['prenom']) . '</td>';
                echo '<td>' . htmlspecialchars($member['numero_tlpn']) . '</td>';
                echo '<td>' . htmlspecialchars($member['type_carte']) . '</td>';
                echo '<td>' . htmlspecialchars($member['username']) . '</td>';
                echo '<td>' . htmlspecialchars($member['date_naissance']) . '</td>';
                echo '<td>
                <a href="/GestionAssociation/admin/membre/details?idMembre=' . htmlspecialchars($member["id_user"]) . '" class="btn btn-outline-primary btn-sm">
                   Consulter
                </a>
                <a class="btn btn-outline-success btn-sm" id="accepterMembre" data-id="' . htmlspecialchars($member["id_user"]) . '">
                   Accepter
                </a>
                <a class="btn btn-outline-danger btn-sm" id="refuserMembre" data-id="' . htmlspecialchars($member["id_user"]) . '">
                    Refuser
                </a>
              </td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="7" class="text-center">Aucun membre trouvé</td></tr>';
        }
    
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }
    
    



    public function getPage()
    {
        if (!isset($_SESSION['admin'])) {
            echo "<script>window.location.href = '/GestionAssociation/admin/login';</script>";
            exit();
        }
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') 
            {
            $critere = !empty($_GET['critere']) ? $_GET['critere'] : null;
            $this->Membre($critere);
            exit;
        }
        $this->AdminComponents->Header();
        echo "<div class='page d-flex'>";
        $this->AdminComponents->Sidebar();
        echo "<div class='content flex-1'>";
        $this->AdminComponents->NavBar();
        echo "<div>";
        $this->titre();
        $this->renderTrieFiltre();
        echo "<div id='tableMembre'>";
        $this->Membre();
        $this->newMembre();
        echo "</div>";
        echo "</div>";
        
        echo "</div></div></body></html>";
    }
}
?>




    <script>
$(document).on('click', '#refuserMembre', function(e) {
    e.preventDefault();
    const idMembre = $(this).data('id');  
    if (confirm("Êtes-vous sûr de vouloir refuser ce membre ?")) {
        const data = {
            idMembre: idMembre,
            action: "refuserMembre"  
        };
        
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    window.location.href = '/GestionAssociation/admin/membre'; 
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
                alert("Une erreur s'est produite lors de l'acceptation du membre.");
            }
        }).fail(function(err) {
            console.error("Erreur AJAX: " + err);
        });
    } else {
        console.log("Acceptation annulée");
    }
});
    </script>



    <script>
$(document).on('click', '#accepterMembre', function(e) {
    e.preventDefault();
    const idMembre = $(this).data('id');  
    if (confirm("Êtes-vous sûr de vouloir accepter ce membre ?")) {
        const data = {
            idMembre: idMembre,
            action: "accepterMembre"  
        };
        
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    window.location.href = '/GestionAssociation/admin/membre'; 
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
                alert("Une erreur s'est produite lors de l'acceptation du membre.");
            }
        }).fail(function(err) {
            console.error("Erreur AJAX: " + err);
        });
    } else {
        console.log("Acceptation annulée");
    }
});
    </script>
<script>
   $(document).on('click', '#bloquerMembre', function(e) {
    e.preventDefault();
    const idMembre = $(this).data('id'); 
    if (confirm("Êtes-vous sûr de vouloir bloquer ce membre ? Cette action est irréversible.")) {
        const data = {
            idMembre: idMembre,
            action: "bloquerMembre" 
        };
        
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    window.location.href = '/GestionAssociation/admin/membre';
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
                alert("Une erreur s'est produite lors du blocage du membre.");
            }
        }).fail(function(err) {
            console.error("Erreur AJAX: " + err);
        });
    } else {
        console.log("Blocage annulé");
    }
});
</script>

<!-- Script AJAX pour gérer le trie des partenaire par ville et categorie -->
<script>
 $(document).ready(function() {
     $("#sortMembreForm").on('submit', function(event) {
         event.preventDefault();  
         var critere = $("select[name='sortMembreColumn']").val();
         $.ajax({
            url: '/GestionAssociation/admin/membre', 
            type: 'GET',
            data: { critere: critere, action: "trieTable" }, 
            success: function(response) {
                console.log("Réponse du serveur:", response);
                 $('#tableMembre').html(response);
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
  $("#searchAdminMembreForm").on("submit", function(e) {
    e.preventDefault(); 
    const searchTerm = $("#searchInput").val().toLowerCase();  
    $("#membersTable tbody tr").each(function () {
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