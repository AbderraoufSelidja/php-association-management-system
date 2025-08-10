<?php
class AdminComponents {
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
        <div class="head bg-white p-15 d-flex" style="justify-content: right; align-items: center;box-shadow: 11px 0px 10px #ddd;">
            <div class="d-flex align-items-center justify-content-between">
                    <span class="notification position-relative me-2" style="color: black; font-size: 17px;">
                        <i class="fa-regular fa-bell fa-lg"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                            <span class="visually-hidden">New alerts</span>
                        </span>
                    </span>

                    <a id="FavoriteA" href="#" class="d-flex align-items-center me-3">
                        <img 
                            class="rounded-circle border border-primary" 
                            src="/GestionAssociation/assets/user.png" 
                            style="width: 37px;" 
                            alt="Photo de profil">
                    </a>

                    <a class="btn btn-primary d-flex align-items-center" id="LogoutAdminBtn" href="#">
                        Déconnexion <i class="fas fa-sign-out-alt ms-2" style="font-size: 18px;"></i>
                    </a>
            </div>
        </div>
        <?php
    }
    


    public function Sidebar()
{
    $currentUrl = $_SERVER['REQUEST_URI'];
    ?> 
    <div class="sidebar p-20 bg-white">
        <a class='logo' style='padding: 0 20px 10px;'>
            Elmountada
        </a>
        <ul id="menu">
            <li class='mb-3'>
                <a
                    style="font-weight: 600;"
                    class="fs-5 fw-bold d-flex align-center p-10 fs-14 c-black rad-6 <?php echo (strpos($currentUrl, '/admin/partenaire') !== false) ? 'active' : ''; ?>"
                    href="/GestionAssociation/admin/partenaire"
                >
                    <i class="fa-solid fa-handshake fa-fw"></i>
                    <span class="ml-10 hide-mobile">Partenaires</span>
                </a>
            </li>
            <li class='mb-3'>
                <a
                    style="font-weight: 600;"
                    class="fs-5 d-flex align-center p-10 fs-14 c-black rad-6 <?php echo (strpos($currentUrl, '/admin/news') !== false) ? 'active' : ''; ?>"
                    href="/GestionAssociation/admin/news"
                >
                    <i class="fa-solid fa-newspaper fa-fw"></i>
                    <span class="ml-10 hide-mobile">News</span>
                </a>
            </li>
            <li class='mb-3'>
                <a
                    style="font-weight: 600;"
                    class="fs-5 d-flex align-center p-10 fs-14 c-black rad-6 <?php echo (strpos($currentUrl, '/admin/membre') !== false) ? 'active' : ''; ?>"
                    href="/GestionAssociation/admin/membre"
                >
                    <i class="fa-solid fa-users fa-fw"></i>
                    <span class="ml-10 hide-mobile">Membres</span>
                </a>
            </li>
            <li class='mb-3'>
                <a
                    style="font-weight: 600;"
                    class="fs-5 d-flex align-center p-10 fs-14 c-black rad-6 <?php echo (strpos($currentUrl, '/admin/don') !== false) ? 'active' : ''; ?>"
                    href="/GestionAssociation/admin/don"
                >
                    <i class="fa-solid fa-gift fa-fw"></i>
                    <span class="ml-10 hide-mobile">Dons & Bénévolats</span>
                </a>
            </li>
        </ul>
    </div>
    <?php
}

    
    
}
?>


<script>
    $(document).ready(function() {
        $('#LogoutAdminBtn').click(function(event) {
            event.preventDefault();
            // Demander à l'utilisateur de confirmer la déconnexion
            const userConfirmed = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
            if (userConfirmed) {
                window.location.href = '/GestionAssociation/views/adminPages/logoutAdmin.php';
            }
        });
    });
</script>