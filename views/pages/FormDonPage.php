<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');

class FormDon {
    private $user;

    public function __construct() {
        $this->user = new UserController();
    }
    public function pageHeader() {
            echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">';
    }

    public function FormDonate() { 
        $selectedCardId = isset($_GET['idTypeCarte']) ? $_GET['idTypeCarte'] : null;
        ?>
        <div class="SignupForm-container LoginForm_container">
            <h5 class='titles'>Faire un Don</h5>
            <div id="alertDon" class="alert alert-danger d-none"></div>
            <div class="SignupForm">
                <div class="mt-3 mb-3">
                    <label for="MontantDon">Montant du don <span>*</span></label>
                <input type="number" id="MontantDon" class="form-control" placeholder="Entrez le montant en DZD" required>
                </div>
                <div class="custom-file mt-3 mb-3">
                    <label for="PhotoSignup" class='custom-file-label'>Reçu de don <span>*</span></label>
                    <input type="file" id="RecuDon" class="custom-file-input" required>
                </div>
                <button type="button" id="DonateBtn" class="mt-3 btn btn-primary">Soumettre</button>
            </div>
        </div>
        <img src="/GestionAssociation/assets/backgroundSignupMembre.png" />
    <?php
    }

    public function getPage() {
        $this->pageHeader();
        echo "<body class='SignupBody'>";
        $this->FormDonate();
        echo "</body> </html>";
    }
}
?>


<!-- Script AJAX pour gérer l'envoi des données -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $("#DonateBtn").on("click", function(event) {
            var currentDate = new Date().toISOString().slice(0, 10);
            console.log(currentDate);
            var username = "<?php echo isset($_SESSION['user']) ? $_SESSION['user'] : (isset($_SESSION['membre']) ? $_SESSION['membre'] : ''); ?>";        var formData = new FormData();
            console.log(username);
            const alert = $("#alertDon");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: {action: 'getUserIdByUsername', username: username},
            success: function(response) {
                console.log("Réponse du serveur : ", response);
                if (response && response.userId) {
                    var userId = response.userId;   
                    console.log(userId);       
                    formData.append('montant', $('#MontantDon').val());
                    formData.append('recu', $('#RecuDon')[0].files[0]);
                    formData.append('userId', userId);
                    formData.append('action', 'faireDon');
                    formData.append('date_don', currentDate);
                    $.ajax({
                        url: '/GestionAssociation/views/pages/function.php',
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            console.log("Réponse du serveur : ", response);
                            if (response.success) {
                                window.location.href = '/GestionAssociation/donsuccess';
                            } else {
                                alert.removeClass("d-none").html(response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            alert.removeClass("d-none").html("Une erreur est survenue : " + error);
                        }
                    }).fail(function(err) {
                        alert.removeClass("d-none").html("Erreur lors de la soumission des données.");
                    });
                } else {
                    alert("Erreur : Impossible de récupérer l'ID utilisateur.");
                }
            },
            error: function(xhr, status, error) {
                alert
                    .removeClass("d-none")
                    .html("Une erreur est survenue : " + error);
            }
        }).fail(function(err) {
            alert
                .removeClass("d-none")
                .html("Erreur lors de la soumission des données.");
        });
    });
});
</script>

<script>
    // Fonction pour mettre à jour dynamiquement les labels des champs de fichier
    document.addEventListener("DOMContentLoaded", function() {
        const fileInputs = document.querySelectorAll(".custom-file-input");

        fileInputs.forEach(input => {
            input.addEventListener("change", function() {
                const fileName = this.files.length > 0 ? this.files[0].name : "Aucun fichier sélectionné";
                const label = this.nextElementSibling; 
                if (label) {
                    label.textContent = fileName;
                }
            });
        });
    });
</script>
