<?php
        require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/SectionController.php');
        require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
        require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/ContactController.php');

        class PartenaireComponents {  
            private $user;   

            private $Sconctrl;   
            private $Cconctrl ; 
            public function __construct()
            {
                // $this->Cconctrl = new ContactController();
                $this->Sconctrl = new SectionController();
                $this->Conctrl = new ContactController();
                $this->user = new UserController();
            }
        
            public function Header()
            {
                echo '<!DOCTYPE html>
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>GestionAssociation</title>
                </head>';
            }
            public function NavBar()
            {
                ?> 
                <div class='NavBar'>
                    <div class='container'>
                        <a class='logo'>
                            Elmountada
                        </a>
                        <div class='social-container'>
                            <div class="phone-container">
                                <i class="fas fa-phone-alt" style="font-size: 23px;"></i>
                                <span class="phone-number">+213 21 74 82 52</span>
                                <span class="phone-number two">+213 21 74 52 24</span>
                            </div>
            
                            <div class="contacts-container">
                            <?php
                            if (isset($_SESSION["partenaire"])) { ?>
                                <div class="button-container">
                                <?php 
                                $username = $_SESSION['partenaire'];
                                $userDetails = $this->user->getUserProfile($username);
                                $userPhoto = !empty($userDetails['photo']) ? $userDetails['photo'] : '/GestionAssociation/assets/user.png';
                                ?>
                                <a id="FavoriteA" href="/GestionAssociation/profile">
                                    <img 
                                        src="<?php echo htmlspecialchars($userPhoto); ?>" 
                                        style="width: 48px;" 
                                        alt="Photo de profil">
                                </a>
                                <a class="deconnect btn btn-primary" id="LogoutPartenaireBtn" href="#">
                                    Déconnexion <i class="fas fa-sign-out-alt" style="font-size: 18px;"></i>
                                </a>
                            </div>

                            <?php } else { ?>
                                <div class="button-container">
                                    <a class="deconnect btn btn-primary" href="/GestionAssociation/login">
                                        Connexion <i title="Connexion" class="fas fa-sign-in-alt" style="font-size: 18px;"></i> 
                                    </a>
                                    <a class="deconnect btn btn-primary" href="/GestionAssociation/signup">
                                        Inscription <i title="Inscription" class="fas fa-user-plus" style="font-size: 18px;"></i> 
                                    </a>
                                </div>
                            <?php }
                            // Affichage des contacts
                            $contacts = $this->Conctrl->getContacts();
                            foreach ($contacts as $ct) {
                                ?>
                                <a href="<?php echo $ct['url'] ?>" target="_blank">
                                    <i class="fab fa-<?php echo $ct['logo']; ?> social-icon" style="font-size: 23px;"></i>
                                </a>
                                <?php
                            }
                            ?>
                        </div>
                        </div>
                    </div> 
                </div>
                <?php
            }

            public function footer()
            {
            ?>
            <footer style="position: relative; bottom: -29px;">
                <div class="footer-container">
                    <div class="contacte-container">
                    <h2 class='contacte'>Contactez nous :</h2>
                    <div class="contacts-container">
                    <?php
                    $contacts = $this->Conctrl->getContacts();
                    foreach($contacts as $ct)
                    {
                        ?>
                            <a  href="<?php echo $ct['url'] ?>" target="_blank" >
                            <i class="fab fa-<?php echo $ct['logo']; ?> social-icon" style="font-size: 23px;"></i>
                            </a>
                            <?php
                    }
                    ?>
                    </div>
                    </div>
                <p class="copyright">El Mountada © 2024</p>
                </div>
            </footer>
            <?php
            }


    }
    ?>

<script>
    $(document).ready(function() {
        $('#LogoutPartenaireBtn').click(function(event) {
            event.preventDefault();
            const userConfirmed = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
            if (userConfirmed) {
                window.location.href = '/GestionAssociation/views/pages/logout.php';
            }
        });
    });
</script>

