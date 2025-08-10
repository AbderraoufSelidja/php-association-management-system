<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');   

class ProfilePageDetails {
    private $UserComponents;
    private $UserController;

    public function __construct()
    {
        $this->UserComponents = new UserComponents();
        $this->UserController = new UserController();
    }

    private function displayDetails($userDetails)
    {
        $username = isset($_SESSION['user']) ? $_SESSION['user'] : $_SESSION['membre'];
        $userDetails = $this->UserController->getUserProfile($username);
        $userPhoto = !empty($userDetails['photo']) ? $userDetails['photo'] : '/GestionAssociation/assets/user.png';
        
        echo '
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-lg">
                        <div class="card-header text-center bg-primary text-white">
                            <h4>Profil de l\'Utilisateur</h4>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <!-- Affichage de l\'image avec la variable $userPhoto -->
                                <img src="' . htmlspecialchars($userPhoto) . '" class="rounded-circle border border-primary" alt="Photo de profil" width="120" height="120">
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Nom:</strong> ' . htmlspecialchars($userDetails['nom']) . '
                                </li>
                                <li class="list-group-item">
                                    <strong>Prénom:</strong> ' . htmlspecialchars($userDetails['prenom']) . '
                                </li>
                                <li class="list-group-item">
                                    <strong>Date de Naissance:</strong> ' . htmlspecialchars($userDetails['date_naissance']) . '
                                </li>
                                 <li class="list-group-item">
                                    <strong>Numéro de Téléphone:</strong> ' . htmlspecialchars($userDetails['numero_tlpn']) . '
                                </li>
                                <li class="list-group-item">
                                    <strong>Nom d\'Utilisateur:</strong> ' . htmlspecialchars($userDetails['username']) . '
                                </li>
                                <li class="list-group-item">
                                     <strong>Mot de Passe:</strong> <span class="text-success">Sécurisé</span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer text-center bg-light">
                            <button class="btn btn-primary" id="modier">Modifier le Profil</button>
                            <button class="btn btn-danger" id="supprimer">Supprimer le Profil</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
    }
    

    private function displayEditForm($userDetails)
    {
        echo '
        <div class="prof-page container d-flex justify-content-center align-items-center mt-5" style="min-height: 100vh;">
            <div class="card shadow-lg p-4" style="width: 50%; max-width: 600px;">
                <h2 class="title text-center mb-4">Modifier le Profil</h2>
            <div id="alertMessage" class="alert alert-danger d-none text-center"></div>
                <form id="edit-profile-form">
                    <div class="form-group mb-3">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" class="form-control" value="' . htmlspecialchars($userDetails['nom']) . '">
                    </div>
                    <div class="form-group mb-3">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" class="form-control" value="' . htmlspecialchars($userDetails['prenom']) . '">
                    </div>
                    <div class="form-group mb-3">
                        <label for="date_naissance">Date de Naissance</label>
                        <input type="date" id="date_naissance" name="date_naissance" class="form-control" value="' . htmlspecialchars($userDetails['date_naissance']) . '">
                    </div>
                    <div class="form-group mb-3">
                        <label for="numero_tlpn">Numéro de Téléphone</label>
                        <input type="text" id="numero_tlpn" name="numero_tlpn" class="form-control" value="' . htmlspecialchars($userDetails['numero_tlpn']) . '">
                    </div>
                    <div class="form-group mb-3">
                        <label for="username">Nom d\'Utilisateur</label>
                        <input type="text" id="username" name="username" class="form-control" value="' . htmlspecialchars($userDetails['username']) . '" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="password">Mot de Passe</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Entrez votre nouveau mot de pass">
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success" id="enregistrer">Enregistrer</button>
                        <button type="button" id="annuler" class="btn btn-secondary">Annuler</button>
                    </div>
                </form>
            </div>
        </div>';
    }
    

    public function getPage()
    {
         if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
         if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $username = $username = isset($_SESSION['user']) ? $_SESSION['user'] : $_SESSION['membre'];
            $userProfile = $this->UserController->getUserProfile($username);
            $this->displayEditForm($userProfile);
            exit; 
        }
    }

        $this->UserComponents->Header();
        echo "<body style='background-color: #f1f5f9;'>";
        $this->UserComponents->NavBar();
        $this->UserComponents->Menu();

        $username = $username = isset($_SESSION['user']) ? $_SESSION['user'] : $_SESSION['membre'];
        $userProfile = $this->UserController->getUserProfile($username);

        echo "<div id='profile-cont'>";
        $this->displayDetails($userProfile);
        echo "</div>"; 
        $this->UserComponents->footer(); 
        echo "</body></html>";
    }
}
?>


<script>
$(document).on('click', '#modier', function(event) {
        $.ajax({
            url: '/GestionAssociation/profiledetails',
            type: 'GET',
            success: function (response) {
                console.log("Réponse du serveur:", response);
                $('#profile-cont').html(response);
            },
            error: function (xhr, status, error) {
                console.error("Erreur AJAX: " + error);
            }
        });
    });
</script>
<script>
    $(document).on('click', '#enregistrer', function(e) {
        e.preventDefault();
         const data = {
            nom: $("#nom").val(),
            prenom: $("#prenom").val(),
            date_naissance: $("#date_naissance").val(),
            numero_tlpn: $("#numero_tlpn").val(),
            username: $("#username").val(),
            password: $("#password").val(), 
            action: "modifyProfile" 
        };
        const alert = $("#alertMessage");

        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response );
                if (response.success) {
                    window.location.href = '/GestionAssociation/profiledetails'; 
                } else {
                    alert
                        .removeClass("d-none")
                        .html(response.message)
                }
            },
            error: function(xhr, status, error) {
                alert
                    .removeClass("d-none")
                    .html(data.error)
            }
        }).fail(function(err) {
            alert
                    .removeClass("d-none")
                    .html(err)
        });
    });

    // Annuler les modifications
    $(document).on('click', '#annuler', function(e) {
        location.reload();
    });
// });
</script>

<script>
   $(document).on('click', '#supprimer', function(e) {
    e.preventDefault();
    if (confirm("Êtes-vous sûr de vouloir supprimer votre profil ? Cette action est irréversible.")) {
        const data = {
            action: "deleteProfile" 
        };
        
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response.success) {
                    window.location.href = '/GestionAssociation/views/pages/logout.php';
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

