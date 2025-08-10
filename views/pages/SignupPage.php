<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');

class SignupPage {
    private $user;
    private $UserComponents;

    public function __construct() {
        $this->user = new UserController();
        $this->UserComponents = new UserComponents();
    }

    public function SignupForm() { ?>
        <div class="SignupForm-container">
            <h5 class='titles'>Créez un compte</h5>
            <div id="alertSignup" class="alert alert-danger d-none"></div>
            <div class="SignupForm">
    <label for="NomSignup">Nom <span>*</span></label>
    <input type="text" id="NomSignup" placeholder="Entrez votre nom" required><br>
    
    <label for="PrenomSignup">Prénom <span>*</span></label>
    <input type="text" id="PrenomSignup" placeholder="Entrez votre prénom" required><br>

    <label for="TelSignup">Numéro de téléphone <span>*</span></label>
    <input type="tel" id="TelSignup" placeholder="Entrez votre numéro de téléphone" required><br>

    <label for="DateSignup">Date de naissance <span>*</span></label>
    <input type="date" id="DateSignup" required><br>
    
    <label for="UsernameSignup">Nom d'utilisateur <span>*</span></label>
    <input type="text" id="UsernameSignup" placeholder="Entrez votre nom d'utilisateur" required><br>

    <label for="PwdSignup">Mot de passe <span>*</span></label>
    <input type="password" id="PwdSignup" placeholder="Entrez votre mot de passe" required><br>
    
    <p>Vous avez déjà un compte ? Allez à <a href="/GestionAssociation/login">Connexion</a></p>
    
    <button type="button" id="InscriptionBtn">Inscription</button>
</div>

        </div>
        <img src="/GestionAssociation/assets/backgroundSignUp.jpg" />
    <?php
    }

    public function getPage() {
        echo "<body class='SignupBody'>";
        $this->SignupForm();
        echo "</body> </html>";
    }
}
?>

<!-- Script AJAX pour gérer l'envoi des données -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $("#InscriptionBtn").on("click", function(event) {
        // Récupérer les données du formulaire
        const data = {
            nom: $("#NomSignup").val(),
            prenom: $("#PrenomSignup").val(),
            telephone: $("#TelSignup").val(),
            dateNaissance: $("#DateSignup").val(),
            username: $("#UsernameSignup").val(),
            password: $("#PwdSignup").val(),
            action: "signup",
        };
        const alert = $("#alertSignup");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response );
                if (response.success) {
                    window.location.href = '/GestionAssociation/signupsuccess?idUser=' + response.id; 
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
});
</script>
