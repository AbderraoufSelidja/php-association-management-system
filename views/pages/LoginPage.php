<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');

class LoginPage {
    private $user ;
    private $UserComponents ;

 

    public function __construct()
    {
        $this->user = new UserController();
        $this->UserComponents = new UserComponents();

    }
    public function LoginForm()
    {?>
        <div class="SignupForm-container LoginForm_container">
            <h5 class='titles'>Connectez-Vous</h5>
            <div id="alertLogin" class="alert alert-danger d-none"></div>
            <div class="SignupForm" > 
                <label for="UsernameLogin">UserName<span> *</span></label>
                <input type="text" id="UsernameLogin" placeholder='Entrez votre Username' required><br>

                <label for="PwdLogin">Mot de passe   <span> *</span></label>
                <input type="password" id="PwdLogin" placeholder='Entrez votre mot de passe' required><br>
            
                <p>Vous n'avez pas un compte ? allez à<a href='/GestionAssociation/signup'> Inscription</a></p>
                
                <button id="LoginBtn" type="button">Connexion</button>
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
    $("#LoginBtn").on("click", function(event) {

        // Récupérer les données du formulaire
        const data = {
            username: $("#UsernameLogin").val(),
            password: $("#PwdLogin").val(),
            action: "login",
        };
        const alert = $("#alertLogin");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: data,
            success: function(response) {
                console.log("Réponse du serveur : ", response );
                if (response.success) {
                    if (response.is_partenaire) {
                        window.location.href = '/GestionAssociation/verificationpartenaire'; 
                    } else {
                        window.location.href = '/GestionAssociation/'; 
                    }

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