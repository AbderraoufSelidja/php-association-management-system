<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/PartenaireComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/AvantageController.php');

class VerificationPartenairePage {
    private $UserController;
    private $UserComponents;
    private $PartenaireComponents;
    private $avantagectl;

    public function __construct()
    {
        $this->UserController = new UserController();
        $this->UserComponents = new UserComponents();
        $this->PartenaireComponents = new PartenaireComponents();
        $this->avantagectl = new AvantageController();
    }
    
    public function afficherSearch() {
        ?>
        <div>
            <h1 class="p-relative title">Vérification de l'utilisateur</h1>
            <div class="search-input input-group mb-3 justify-content-center" style="max-width: 600px;">
                <input 
                    type="number" 
                    id="idSearch" 
                    class="form-control" 
                    placeholder="Entrez un id d'utilisateur" 
                    aria-label="Nom d'utilisateur" 
                    style="font-size: 20px; height: 50px; background-color: #f1f5f9;"
                >
                <button 
                    class="btn btn-primary" 
                    id="verifyBtn" 
                    type="button" 
                    style="font-size: 18px; height: 50px;"
                >
                    Vérifier
                </button>
            </div>
            <div id="resultMessage" class="alert alert-danger d-none text-center" style='max-width: 514px; margin: 0 auto; '></div>
            <div class="text-center mt-4">
                <button class="btn btn-secondary" id="scanQRCodeBtn">Scanner le QR Code   <i class="fas fa-qrcode"></i></button>
            </div>
            <video id="qrVideo" style="width: 100%; height: 400px;display:none;margin-top: 20px;"></video>
            <div id="qrReader" style="width: 100%; height: 400px; display: none;" class="mt-4"></div>
        </div>
        <?php
    }
    
    private function afficherCard($userDetails)
    {
        echo '
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-5"> 
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h4 class="mb-0">Carte de Membre</h4>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="text-left">
                                    <a class="logo text-primary font-weight-bold h5 text-decoration-none">
                                        Elmountada
                                    </a>
                                </div>
                                <div class="text-center">
                                    <img src="' . ($userDetails['photo'] ? htmlspecialchars($userDetails['photo']) : '/GestionAssociation/assets/user.png') . '" 
                                         class="rounded-circle border border-primary" 
                                         alt="Photo de profil" 
                                         width="75" height="75">
                                </div>
                            </div>
                            <div class="mt-4">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Nom :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['nom']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Prénom :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['prenom']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Identifiant du Membre :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['id_user']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Type de Carte :</strong></span>
                                        <span>' . htmlspecialchars($userDetails['type_carte']) . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Statut de la Carte :</strong></span>
                                        <span class="' . ($userDetails['status_carte'] == 'Active' ? 'text-success' : 'text-danger') . ' font-weight-bold">
                                            ' . htmlspecialchars($userDetails['status_carte']) . '
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Date de Création :</strong></span>
                                        <span>' . (!empty($userDetails['date_creation']) ? htmlspecialchars($userDetails['date_creation']) : '/') . '</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><strong>Date d\'Expiration :</strong></span>
                                        <span>' . (!empty($userDetails['date_expiration']) ? htmlspecialchars($userDetails['date_expiration']) : '/') . '</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-end mt-3">
                                <img src="' . htmlspecialchars($userDetails['code_qr']) . '" 
                                     alt="QR Code" 
                                     class="img-fluid rounded shadow" 
                                     style="max-width: 80px;">
                            </div>
                        </div>
                        <div class="card-footer bg-primary text-white text-center py-2">
                            <small>© Elmountada Association - Tous droits réservés</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
    }

    public function afficherAvantagesEtRemises($avantagesRemisesData) {
        echo '<div class="container" style="margin-top: 20px;">';
        
        echo '<h1 class="special p-relative title text-center mb-4">Avantages et Remises Offerts aux Membres</h1>';
        echo '
        <div class="mb-4">
            <form id="searchForm" class="d-flex justify-content-center">
                <input type="text" id="searchInput" class="form-control w-50" placeholder="Rechercher une offre..." aria-label="Recherche">
                <button type="submit" class="btn btn-primary ms-2">Rechercher</button>
            </form>
        </div>
    ';
        echo '<table id="offersTable" class="table table-striped table-hover shadow-lg mx-auto">';
        echo '<thead class="table-dark">
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Partenaire</th>
                    <th>Carte</th>
                    <th>Action</th>
                </tr>
              </thead>';
        echo '<tbody>';
        
        foreach ($avantagesRemisesData as $item) {
            echo '<tr>';
            echo '<td>' . ucfirst($item['type']) . '</td>';  
            echo '<td>' . $item['description'] . '</td>';
            echo '<td>' . $item['partenaire_nom'] . '</td>';
            echo '<td>' . $item['type_carte'] . '</td>';
            echo '<td><button class="btn btn-outline-primary" id="beneficierOffre" data-id-partenaire="' . $item['id_partenaire'] . '">Bénéficier</button></td>';
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '</table>';
        echo '</div>'; 
    }

    public function getPage(){
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
            $id = $_GET['id'];
            $userDetails = $this->UserController->getUserProfileId($id);
            $id_type_carte = $userDetails["id_type_carte"];
            $avantagesRemisesData = $this->avantagectl->getAvantagesEtRemisesByIdTypeCarte($id_type_carte); 
            $this->afficherCard($userDetails);
            $this->afficherAvantagesEtRemises($avantagesRemisesData);
            exit;
        }
        $this->UserComponents->Header();
        echo "<body style='background-color: #f1f5f9;'>";
        $this->UserComponents->NavBar();
        echo "<div style='padding: 25px; max-width: 80%;' class='page-container search-container container mt-5 container'>";
        $this-> afficherSearch();
        echo "<div id='search-container'>";
        echo "</div>";
        echo "</div>";
        $this->PartenaireComponents->footer();
        echo "</body> </html>";
    }
}
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $("#offersTable").on("click", "#beneficierOffre", function(event) {
        const userId = document.getElementById("idSearch").value;
        const partenaireId = $(this).data("id-partenaire");  
        console.log(userId);
        console.log(partenaireId);
        const alert = $("#resultMessage");

        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: {
                action: 'beneficierOffre',
                userId: userId,
                partenaireId: partenaireId
            },
            success: function(response) {
                if (response.success) {
                    console.log(response.message);
                    console.log(response.message);
                    $(event.target).replaceWith('<span class="text-success">Vous avez bénéficié de l\'offre!</span>');
                } else {
                    alert.removeClass("d-none").html(response.message);
                }
            },
            error: function(xhr, status, error) {
                alert.removeClass("d-none").html("Une erreur est survenue lors de la demande.");
            }
        }).fail(function(err) {
            alert.removeClass("d-none").html("Une erreur est survenue : " + err);
        });
    });
});
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
$(document).ready(function() {
    $("#verifyBtn").on("click", function(event) {
        const data = {
            id: $("#idSearch").val(),
            action: "verifyUsername",
        };
        const alert = $("#resultMessage");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                if (response.success) {
                    var id = $("#idSearch").val();
                    $.ajax({
                        url: '/GestionAssociation/verificationpartenaire', 
                        type: 'GET',
                        data: { id: id }, 
                        success: function(response) {
                            $('#search-container').html(response);
                        },
                        error: function(xhr, status, error) {
                            console.error("Erreur AJAX: " + error);
                        }
                    });
                } else {
                    alert.removeClass("d-none").html(response.message);
                }
            },
            error: function(xhr, status, error) {
                alert.removeClass("d-none").html(data.error);
            }
        }).fail(function(err) {
            alert.removeClass("d-none").html(err);
        });
    });

   

});
</script>

<script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("scanQRCodeBtn").addEventListener("click", function() {
        console.log("hello");
        
        const videoElement = document.getElementById("qrVideo");

        videoElement.style.display = 'block';
        videoElement.style.width = "100%";   
        videoElement.style.height = "400px"; 

        const scanner = new Instascan.Scanner({ video: videoElement });

        Instascan.Camera.getCameras().then(function(cameras) {
            if (cameras.length > 0) {
                console.log("hi - Caméra trouvée !");
                scanner.start(cameras[0]);  
            } else {
                alert("Aucune caméra trouvée.");
            }
        }).catch(function(e) {
            console.error("Erreur lors de l'accès à la caméra : ", e);
        });

        scanner.addListener('scan', function(content) {
            console.log("QR Code Scanné : " + content);
            document.getElementById("idSearch").value = content;
            document.getElementById("verifyBtn").click();
            scanner.stop();
            videoElement.style.display = 'none';
        });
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