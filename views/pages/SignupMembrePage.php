<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');

class SignupMembrePage {
    private $user;

    public function __construct() {
        $this->user = new UserController();
    }
    public function pageHeader() {
        if (isset($_GET['idTypeCarte'])) {
            echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">';
        }
    }

    public function SignupMembreForm() { 
        // Récupérer l'ID du type de carte à partir de l'URL
        $selectedCardId = isset($_GET['idTypeCarte']) ? $_GET['idTypeCarte'] : null;
        ?>
        <div class="SignupForm-container LoginForm_container">
            <h5 class='titles'>Complétez votre inscription</h5>
            <div id="alertSignupMembre" class="alert alert-danger d-none"></div>
            <div class="SignupForm">
                <label for="TypeCarteSignup">Type de carte <span>*</span></label>
                <select id="TypeCarteSignup" disabled>
                    <?php
                        $types_carte = $this->user->getCarteTypes(); 
                        foreach ($types_carte as $type) {
                            // Vérifiez si l'ID du type de carte correspond à l'ID dans l'URL
                            $selected = ($selectedCardId == $type['id_type_carte']) ? 'selected' : '';
                            echo "<option value='{$type['id_type_carte']}' {$selected}>{$type['titre']}</option>";
                        }
                    ?>
                </select><br>

                <div class="custom-file mt-3 mb-3">
                    <input type="file" id="PhotoSignup" class="custom-file-input" required>
                    <label for="PhotoSignup" class='custom-file-label'>Photo <span>*</span></label>
                </div>
                <div class="custom-file mt-3 mb-3">
                    <input type="file" class="custom-file-input" id="IdentiteSignup">
                    <label for="IdentiteSignup" class='custom-file-label'>Pièce d'identité <span>*</span></label>
                </div>
                <div class="custom-file mt-3 mb-3">
                    <input type="file" id="RecuSignup" class="custom-file-input" required>
                    <label for="RecuSignup" class='custom-file-label'>Reçu de paiement <span>*</span></label>
                </div>

                <button type="button" id="InscriptionBtn" class="mt-3 btn btn-primary">Soumettre</button>
            </div>
        </div>
        <img src="/GestionAssociation/assets/backgroundSignupMembre.png" />
    <?php
    }

    public function getPage() {
        $this->pageHeader();
        echo "<body class='SignupBody'>";
        $this->SignupMembreForm();
        echo "</body> </html>";
    }
}
?>


<!-- Script AJAX pour gérer l'envoi des données -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $("#InscriptionBtn").on("click", function(event) {
        var userId = new URLSearchParams(window.location.search).get('idUser');
        // Récupérer le type de carte et les fichiers du formulaire
        var formData = new FormData();
        formData.append('photo', $('#PhotoSignup')[0].files[0]);
        formData.append('identite', $('#IdentiteSignup')[0].files[0]);
        formData.append('recu', $('#RecuSignup')[0].files[0]);
        formData.append('id_type_carte', $("#TypeCarteSignup").val());
        formData.append('userId', userId); 
        formData.append('action', 'signupMembre');
        const alert = $("#alertSignupMembre");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                console.log("Réponse du serveur : ", response );
                if (response.success) {
                    window.location.href = '/GestionAssociation/signupsuccessmembre'; 
                } else {
                    alert
                        .removeClass("d-none")
                        .html(response.message)
                }
            },
            error: function(xhr, status, error) {
                alert
                    .removeClass("d-none")
                    .html(error)
            }
        }).fail(function(err) {
            alert
                    .removeClass("d-none")
                    .html(err);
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
