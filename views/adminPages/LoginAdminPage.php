<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');

class LoginAdminPage {
    private $user ;

    public function __construct()
    {
        $this->user = new UserController();

    }
    public function LoginForm()
    {?>
        <div class="SignupForm-container LoginForm_container">
            <h5 class='titles'>Connectez-Vous</h5>
            <div id="alertAdminLogin" class="alert alert-danger d-none"></div>
            <div class="SignupForm" > 
                <label for="UsernameLogin">UserName<span> *</span></label>
                <input type="text" id="UsernameLogin" placeholder='Entrez votre Username' required><br>

                <label for="PwdLogin">Mot de passe   <span> *</span></label>
                <input type="password" id="PwdLogin" placeholder='Entrez votre mot de passe' required><br>
                        
                <button id="LoginAdminBtn" type="button">Connexion</button>
            </div>
        </div>
        <img src="/GestionAssociation/assets/backgroundSignUp.jpg" />
    <?php
    }

    public function getPage(){
        echo "<body class='SignupBody'>";
        $this->LoginForm();
        echo "</body> </html>";
    }
}

?>

<!-- Script AJAX pour gérer l'envoi des données -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $("#LoginAdminBtn").on("click", function(event) {

        // Récupérer les données du formulaire
        const data = {
            username: $("#UsernameLogin").val(),
            password: $("#PwdLogin").val(),
            action: "loginAdmin",
        };
        const alert = $("#alertAdminLogin");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response );
                if (response.success) {
                        window.location.href = '/GestionAssociation/admin/partenaire'; 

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