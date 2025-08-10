<?php
require_once("./views/pages/LandingPage.php");
require_once("./views/pages/PartenairePage.php");
require_once("./views/pages/PartenaireDetailsPage.php");
require_once("./views/pages/NewsPage.php");
require_once("./views/pages/SignupPage.php");
require_once("./views/pages/LoginPage.php");
require_once("./views/pages/SignupSuccessPage.php");
require_once("./views/pages/SignupMembrePage.php");
require_once("./views/pages/SignupMemberSuccess.php");
require_once("./views/pages/ProfilePage.php");
require_once("./views/pages/ProfilePageDetails.php");
require_once("./views/pages/AvantagePage.php");
require_once("./views/pages/PartenaireFavorisPage.php");
require_once("./views/pages/VerificationPartenairePage.php");
require_once("./views/pages/UserCartePage.php");
require_once("./views/pages/FormDonPage.php");
require_once("./views/pages/DonSuccessPage.php");
require_once("./views/pages/ProfileDonPage.php");


require_once("./views/adminPages/LoginAdminPage.php");
require_once("./views/adminPages/GestionPartenairePage.php");
require_once("./views/adminPages/GestionMembrePage.php");
require_once("./views/adminPages/EditPartenairePage.php");
require_once("./views/adminPages/AddPartenairePage.php");
require_once("./views/adminPages/RemisePage.php");
require_once("./views/adminPages/AddRemisePage.php");
require_once("./views/adminPages/AddAvantagePage.php");
require_once("./views/adminPages/StatistiquePage.php");
require_once("./views/adminPages/GestionNewsPage.php");
require_once("./views/adminPages/AddNewsPage.php");
require_once("./views/adminPages/GestionMembrePage.php");
require_once("./views/adminPages/MembreDetailsPage.php");
require_once("./views/adminPages/GestionDonPage.php");
require_once("./views/adminPages/DonDetailsPage.php");

$request = $_SERVER['REQUEST_URI'];

// Créez une instance des pages
$LandingPage = new LandingPage();
$PartenairePage = new PartenairePage();
$PartenaireDetailsPage = new PartenaireDetailsPage();
$NewsPage = new NewsPage();
$SignupPage = new SignupPage();
$LoginPage = new LoginPage();
$SignupSuccessPage = new SignupSuccess();
$SignupMembrePage = new SignupMembrePage();
$SignupMemberSuccessPage = new SignupMemberSuccess();
$SignupMemberSuccessPage = new SignupMemberSuccess();
$ProfilePage = new ProfilePage();
$ProfilePageDetails = new ProfilePageDetails();
$AvantagePage = new AvantagePage();
$PartenaireFavorisPage = new PartenaireFavorisPage();
$VerificationPartenairePage = new VerificationPartenairePage();
$UserCartePage = new UserCarte();
$FormDonPage = new FormDon();
$DonSuccessPage = new DonSuccess();
$ProfileDonPage = new ProfileDon();


$LoginAdminPage = new LoginAdminPage();
$GestionPartenairePage = new GestionPartenaire();
$GestionMembrePage = new GestionMembre();
$EditPartenairePage = new EditPartenaire();
$AddPartenairePage = new AddPartenaire();
$RemisePage = new Remise();
$AddRemisePage = new AddRemise();
$AddAvantagePage = new AddAvantage();
$StatistiquePage = new Statistique();
$GestionNewsPage = new GestionNews();
$AddNewsPage = new AddNews();
$GestionMembrePage = new GestionMembre();
$MembreDetailsPage = new MembreDetails();
$GestionDonPage = new GestionDon();
$DonDetailsPage = new DonDetails();








// Si l'URL contient des paramètres, retirez tout après le "?"
if (strpos($request, "?")) {
    $request = substr($request, 0, strpos($request, "?"));
}

// Gestion des routes
switch ($request) {
    case '/GestionAssociation/':
        $LandingPage->getPage();
        break;
        
    case '/GestionAssociation/signup':
        $SignupPage->getPage();
        break;

    case '/GestionAssociation/signupsuccess':
        $SignupSuccessPage->getPage();
        break;
        
    case '/GestionAssociation/signupMembre':
        $SignupMembrePage->getPage();
        break;

    case '/GestionAssociation/signupsuccessmembre':
        $SignupMemberSuccessPage->getPage();
        break;

    case '/GestionAssociation/donsuccess':
        $DonSuccessPage->getPage();
        break;

    case '/GestionAssociation/login':
        $LoginPage->getPage();
        break;

    case '/GestionAssociation/partenaire':
        $PartenairePage->getPage();
        break;

    case '/GestionAssociation/partenaireDetails': 
        if (isset($_GET['id_partenaire'])) {
            $PartenaireDetailsPage->getPage();
        } else {
            http_response_code(400);
            echo "ID de partenaire manquant.";
        }
        break;

    case '/GestionAssociation/news':
        $NewsPage->getPage();
        break;

    case '/GestionAssociation/profile':
        $ProfilePage->getPage();
        break;

    case '/GestionAssociation/profiledetails':
        $ProfilePageDetails->getPage();
        break;

    case '/GestionAssociation/profiledon':
        $ProfileDonPage->getPage();
        break;
        
    case '/GestionAssociation/avantage':
        $AvantagePage->getPage();
        break;

    case '/GestionAssociation/partenairefavoris':
        $PartenaireFavorisPage->getPage();
        break;

    case '/GestionAssociation/verificationpartenaire':
        $VerificationPartenairePage->getPage();
        break;

    case '/GestionAssociation/usercarte':
        $UserCartePage->getPage();
        break;

    case '/GestionAssociation/formdon':
        $FormDonPage->getPage();
        break;









        case '/GestionAssociation/admin/login':
            $LoginAdminPage->getPage();
            break;

        case '/GestionAssociation/admin/partenaire':
            $GestionPartenairePage->getPage();
            break;

        case '/GestionAssociation/admin/partenaire/edit':
            $EditPartenairePage->getPage();
            break;

        case '/GestionAssociation/admin/partenaire/add':
            $AddPartenairePage->getPage();
            break;

        case '/GestionAssociation/admin/partenaire/remise/addremise':
            $AddRemisePage->getPage();
            break;

        case '/GestionAssociation/admin/partenaire/remise/addavantage':
            $AddAvantagePage->getPage();
            break;

        case '/GestionAssociation/admin/partenaire/statistique':
            $StatistiquePage->getPage();
            break;

        case '/GestionAssociation/admin/partenaire/remise':
            $RemisePage->getPage();
            break;

        case '/GestionAssociation/admin/membre':
            $GestionMembrePage->getPage();
            break;

        case '/GestionAssociation/admin/membre/details':
            $MembreDetailsPage->getPage();
            break;

        case '/GestionAssociation/admin/news':
            $GestionNewsPage->getPage();
            break;

        case '/GestionAssociation/admin/news/add':
            $AddNewsPage->getPage();
            break;

        case '/GestionAssociation/admin/don':
            $GestionDonPage->getPage();
            break;
            
        case '/GestionAssociation/admin/don/details':
            $DonDetailsPage->getPage();
            break;
    default:
        http_response_code(404);
        echo "Page non trouvée.";
        break;
}
?>
