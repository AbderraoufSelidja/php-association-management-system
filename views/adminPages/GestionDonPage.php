<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');

class GestionDon {
    private $AdminComponents;
    private $user;

    public function __construct() {
        $this->AdminComponents = new AdminComponents();   
        $this->user = new UserController();  
    }

    public function titre() {
        echo '<h1 class="p-relative">Gestion des Dons & Bénévolats</h1>';
    }

    public function Don()
    { 
        $Dons = $this->user->getDons(); 
        
        echo '<div class="container">';
        echo '<h1 class="p-relative title">Dons</h1>';
        
        echo '<table id="donTable" class="table table-striped table-hover shadow-lg mx-auto" style="max-width: 100%;">';
        echo '<thead class="table-dark">
                <tr>
                    <th style="white-space: nowrap;">Nom</th>
                    <th style="white-space: nowrap;">Prénom</th>
                    <th style="white-space: nowrap;">Numéro de téléphone</th>
                    <th style="white-space: nowrap;">Montant du Don</th>
                    <th style="white-space: nowrap;">Date du Don</th>
                    <th style="white-space: nowrap;">Actions</th>
                </tr>
              </thead>';
        
        echo '<tbody>';
        
        if (!empty($Dons)) {
            foreach ($Dons as $don) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($don['nom']) . '</td>';
                echo '<td>' . htmlspecialchars($don['prenom']) . '</td>';
                echo '<td>' . htmlspecialchars($don['numero_tlpn']) . '</td>';
                echo '<td>' . htmlspecialchars($don['montant']) . ' DZD</td>';
                echo '<td>' . htmlspecialchars($don['date_don']) . '</td>';
                
                
                    // Si le don n'est pas encore accepté, afficher les boutons "Accepter" et "Refuser"
                    echo '<td>
                            <a href="/GestionAssociation/admin/don/details?idDon=' . htmlspecialchars($don['id_don']) . '" class="btn btn-outline-primary btn-sm">
                                Consulter
                            </a>
                          </td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="6" class="text-center">Aucun don trouvé</td></tr>';
        }
        
        echo '</tbody>';
        echo '</table>';
        echo '</div>';
    }

    
    public function newDon()
{ 
    $Dons = $this->user->getNewDons(); 

    echo '<div class="container">';
    echo '<h1 class="p-relative title">Nouvelles Dons</h1>';
    
    echo '<table id="donTable" class="table table-striped table-hover shadow-lg mx-auto" style="max-width: 100%;">';
    echo '<thead class="table-dark">
            <tr>
                <th style="white-space: nowrap;">Nom</th>
                <th style="white-space: nowrap;">Prénom</th>
                <th style="white-space: nowrap;">Numéro de téléphone</th>
                <th style="white-space: nowrap;">Montant du Don</th>
                <th style="white-space: nowrap;">Date du Don</th>
                <th style="white-space: nowrap;">Actions</th>
            </tr>
          </thead>';
    
    echo '<tbody>';
    
    if (!empty($Dons)) {
        foreach ($Dons as $don) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($don['nom']) . '</td>';
            echo '<td>' . htmlspecialchars($don['prenom']) . '</td>';
            echo '<td>' . htmlspecialchars($don['numero_tlpn']) . '</td>';
            echo '<td>' . htmlspecialchars($don['montant']) . ' DZD</td>';
            echo '<td>' . htmlspecialchars($don['date_don']) . '</td>';
            echo '<td>
                    <a href="/GestionAssociation/admin/don/details?idDon=' . htmlspecialchars($don['id_don']) . '" class="btn btn-outline-primary btn-sm">
                        Consulter
                    </a>
                    <a class="btn btn-outline-success btn-sm" id="accepterDon" data-id="' . htmlspecialchars($don['id_don']) . '">
                        Accepter
                    </a>
                    <a class="btn btn-outline-danger btn-sm" id="refuserDon" data-id="' . htmlspecialchars($don['id_don']) . '">
                        Refuser
                    </a>
                  </td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="7" class="text-center">Aucun don trouvé</td></tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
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
        $this->Don();
        $this->newDon();
        echo "</div></div></body></html>";
    }
}
?>
<script>
$(document).on('click', '#refuserDon', function(e) {
    e.preventDefault();
    const idDon = $(this).data('id');  
    if (confirm("Êtes-vous sûr de vouloir refuser cette don ?")) {
        const data = {
            idDon: idDon,
            action: "refuserDon"  
        };
        
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    window.location.href = '/GestionAssociation/admin/don'; 
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
                alert("Une erreur s'est produite lors de l'acceptation du don.");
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
$(document).on('click', '#accepterDon', function(e) {
    e.preventDefault();
    const idDon = $(this).data('id');  
    if (confirm("Êtes-vous sûr de vouloir accepter ce don ?")) {
        const data = {
            idDon: idDon,
            action: "accepterDon"  
        };
        
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    window.location.href = '/GestionAssociation/admin/don'; 
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
                alert("Une erreur s'est produite lors de l'acceptation du don.");
            }
        }).fail(function(err) {
            console.error("Erreur AJAX: " + err);
        });
    } else {
        console.log("Acceptation annulée");
    }
});
    </script>
