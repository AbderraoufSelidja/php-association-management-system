<?php
        require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/SectionController.php');
        require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/UserController.php');
        require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/ContactController.php');

        class UserComponents {  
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
                                <span class="phone-number">+213 21 74 82</span>
                                <span class="phone-number two">+213 21 74 52</span>
                            </div>
            
                            <div class="contacts-container">
                            <?php
                            if (isset($_SESSION['user']) || isset($_SESSION['membre']) || isset($_SESSION["partenaire"])) { 
                                // Si l'utilisateur est connecté (membre ou partenaire)
                                $username = isset($_SESSION['user']) ? $_SESSION['user'] : (isset($_SESSION['membre']) ? $_SESSION['membre'] : $_SESSION['partenaire']);
                                $userDetails = $this->user->getUserProfile($username);
                                $userPhoto = !empty($userDetails['photo']) ? $userDetails['photo'] : '/GestionAssociation/assets/user.png';
                            
                                // Affichage de l'image et du bouton de déconnexion
                                ?>
                                <div class="button-container">
                                    <a id='FavoriteA' href='/GestionAssociation/profile'>
                                        <img class="<?php echo isset($_SESSION['partenaire']) ? '' : 'rounded-circle border border-primary'; ?>" src="<?php echo htmlspecialchars($userPhoto); ?>" style="width: 48px;" alt="Photo de profil">
                                    </a>
                                    <a style="text-wrap: nowrap;" class="deconnect btn btn-primary" id="LogoutBtn" href="#">Déconnexion <i class="fas fa-sign-out-alt" style="font-size: 18px;"></i></a>
                                </div>
                                <?php
            
                                // Vérifier si l'utilisateur est un membre ou s'il a besoin de devenir membre
                                if (is_null($userDetails['status_carte']) && !isset($_SESSION['partenaire']) ) {
                                    ?>
                                    <div class="button-container">
                                    <a class="deconnect btn btn-primary" style="text-wrap: nowrap;" href="/GestionAssociation/signupsuccess?idUser=<?php echo htmlspecialchars($userDetails['id_user']); ?>">
                                     + Carte <i title="Acheter une carte membre" class="fas fa-id-card" style="font-size: 18px;"></i>

                                    </a>

                                    </div>
                                    <?php
                                }
            
                            } else { 
                                // Si l'utilisateur n'est pas connecté
                                ?>
                                <div class="button-container">
                                    <a style="text-wrap: nowrap;" class="deconnect btn btn-primary" href="/GestionAssociation/login">
                                        Connexion <i title="Connexion" class="fas fa-sign-in-alt" style="font-size: 18px;"></i> 
                                    </a>
                                    <a style="text-wrap: nowrap;" class="deconnect btn btn-primary" href="/GestionAssociation/signup">
                                        Inscription <i title="Inscription" class="fas fa-user-plus" style="font-size: 18px;"></i> 
                                    </a>
                                </div>
                            <?php }
            
                            // Bouton de dons (visible pour tous les utilisateurs)
                            ?>
                            <?php
                            if (isset($_SESSION['user']) || isset($_SESSION['membre'])) { 
                            ?>
                                <div class="button-container">
                                    <a style="text-wrap: nowrap;" class="btn btn-primary" href="/GestionAssociation/formdon">
                                        + Donate <i class="fas fa-hand-holding-heart" style="font-size: 18px;"></i>
                                    </a>
                                </div>
                            <?php } ?>
                            <?php
            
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
            
            
          

            
            public function Menu() {
                ?> 
                <div class="menu">
                <ul class='main'>
                <?php
                $sections = $this->Sconctrl->getSections();
                foreach ($sections as $sc) {
                    echo "<li><a href='" . $sc['url'] . "'>" . $sc['name'] . "</a></li>";
                }
                ?> 
                </ul>
                </div>
                <?php
            }

            public function footer()
            {
            ?>
            <footer>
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
        $('#LogoutBtn').click(function(event) {
            event.preventDefault();
            const userConfirmed = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
            if (userConfirmed) {
                window.location.href = '/GestionAssociation/views/pages/logout.php';
            }
        });
    });
</script>

