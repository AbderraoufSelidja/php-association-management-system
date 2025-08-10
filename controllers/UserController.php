<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/GestionAssociation/vendor/autoload.php');
use Endroid\QrCode\QrCode;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;

require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/UserModel.php');

class UserController {
    private $userModel;
    public function __construct() {
         $this->userModel = new UserModel();
    }

    
    public function register() {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $telephone = $_POST['telephone'];
        $dateNaissance = $_POST['dateNaissance'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (empty($nom) || empty($prenom) || empty($telephone) || empty($dateNaissance) || empty($username) || empty($password)) {
            $response = [
                "message" => "Tous les champs doivent être remplis.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    
        // Vérification si le username existe déjà
        if ($this->userModel->userExistsByUsername($username)) {
            $response = [
                "message" => "Le nom d'utilisateur est déjà utilisé.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    
        // Enregistrer l'utilisateur
            $userId = $this->userModel->register($nom, $prenom, $telephone, $dateNaissance, $username, $password);
            if ($userId) {
                $response = [
                    "message" => "Inscription réussie.",
                    "success" => true,
                    "id" => $userId
                ];
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            } else {
            $response = [
                "message" => "Une erreur est survenue lors de l'inscription.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }
    

    // Connexion d'un utilisateur
    public function login() {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (empty($username) || empty($password)) {
            $response = [
                "message" => "Tous les champs doivent être remplis.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }


        // Récupérer l'utilisateur par username
        $user = $this->userModel->getUserByUsername($username);

        // Vérifier si l'utilisateur existe
        if (!$user) {
            $response = [
                "message" => "Utilisateur non enregistré.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }

        // Vérification du mot de passe
        if (password_verify($password, $user['pwd'])) {
             // Démarrer la session et enregistrer l'utilisateur
             if ($user['is_partenaire'] == 1) {
                $response = [
                    "message" => "Connexion réussie.",
                    "success" => true,
                    "is_partenaire" => true
                ];
                $_SESSION['partenaire'] = $username; 
             } else if ($user['is_membre'] == 1) {
                $response = [
                    "message" => "Connexion réussie.",
                    "success" => true,
                    "is_partenaire" => false
                ];
                $_SESSION['membre'] = $username; 
             } else {
                $response = [
                    "message" => "Connexion réussie.",
                    "success" => true,
                    "is_partenaire" => false
                ];
                $_SESSION['user'] = $username;
             }
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        } else {
            $response = [
                "message" => "Mot de passe incorrect.",
                "success" => false
            ];
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }

    
    
    // Obtenir les types de carte
    public function getCarteTypes() {
        return $this->userModel->getCarteTypes();
    }

    // Inscripption d'un utilisateur pour obtenir une carte
public function registerMembre() {
    $photo = $_FILES['photo'] ?? null; 
    $identite = $_FILES['identite'] ?? null;
    $recu = $_FILES['recu'] ?? null;
    $id_type_carte = $_POST['id_type_carte'] ?? null;
    $userId = $_POST['userId'] ?? null;  

    // Validation des champs
    if (empty($photo) || empty($identite) || empty($recu) || empty($id_type_carte)) {
        $response = [
            "message" => "Tous les champs doivent être remplis.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Répertoire d'upload
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GestionAssociation/uploads/';
    $relativeDir = '/GestionAssociation/uploads/';

    // Déplacement des fichiers téléchargés
    $photoPathAbsolute = $uploadDir . basename($photo['name']);
    $identitePathAbsolute = $uploadDir . basename($identite['name']);
    $recuPathAbsolute = $uploadDir . basename($recu['name']);

    if (!move_uploaded_file($photo['tmp_name'], $photoPathAbsolute) || 
        !move_uploaded_file($identite['tmp_name'], $identitePathAbsolute) || 
        !move_uploaded_file($recu['tmp_name'], $recuPathAbsolute)) {
        $response = [
            "message" => "Erreur lors du déplacement des fichiers.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    $photoPath = $relativeDir . basename($photo['name']);
    $identitePath = $relativeDir . basename($identite['name']);
    $recuPath = $relativeDir . basename($recu['name']);

   

    // Insérer les données dans la base de données
    $result = $this->userModel->registerMember($userId, $id_type_carte, $photoPath, $identitePath, $recuPath);    
    if ($result) {
        $response = [
            "message" => "Inscription réussie.",
            "success" => true
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } else {
        $response = [
            "message" => "Erreur lors de l'inscription.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}


public function accepterMembre($idMembre) {
    // Génération du QR code
    $qr_code = new \Endroid\QrCode\QrCode($idMembre); 
    $writer = new \Endroid\QrCode\Writer\PngWriter();
    $qrCodeDir = $_SERVER['DOCUMENT_ROOT'] . '/GestionAssociation/qr/';
    $qrCodeRelativeDir = '/GestionAssociation/qr/';
    $result = $writer->write($qr_code);
    $qrCodePathAbsolute = $qrCodeDir . $idMembre . '.png';
    $result->saveToFile($qrCodePathAbsolute);

    $qrCodePath = $qrCodeRelativeDir . $idMembre . '.png';
    
    $date_creation = date('Y-m-d');
    $date_expiration = date('Y-m-d', strtotime('+1 year', strtotime($date_creation)));

    $result = $this->userModel->addMembre($idMembre, $qrCodePath, "Active", 1, 1, $date_creation, $date_expiration);
    
    if ($result) {
        $response = [
            "message" => "Inscription réussie.",
            "success" => true
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } else {
        $response = [
            "message" => "Erreur lors de l'inscription.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}


public function accepterDon($idDon) {
    $result = $this->userModel->accepterDon($idDon, "Accepte");
    if ($result) {
       $response = [
           "message" => "Acceptation de don réussie.",
           "success" => true
       ];
       header('Content-Type: application/json');
       echo json_encode($response);
       exit;
   } else {
       $response = [
           "message" => "Erreur lors de l'acceptation de don.",
           "success" => false
       ];
       header('Content-Type: application/json');
       echo json_encode($response);
       exit;
   }
}

public function refuserMembre($idMembre) {
    $result = $this->userModel->refuserMembre($idMembre,NULL);
    if ($result) {
       $response = [
           "message" => "Refus réussie.",
           "success" => true
       ];
       header('Content-Type: application/json');
       echo json_encode($response);
       exit;
   } else {
       $response = [
           "message" => "Erreur lors de Refus.",
           "success" => false
       ];
       header('Content-Type: application/json');
       echo json_encode($response);
       exit;
   }
}


public function refuserDon($idDon) {
    $result = $this->userModel->refuserDon($idDon);
    if ($result) {
       $response = [
           "message" => "Refus réussie.",
           "success" => true
       ];
       header('Content-Type: application/json');
       echo json_encode($response);
       exit;
   } else {
       $response = [
           "message" => "Erreur lors de Refus.",
           "success" => false
       ];
       header('Content-Type: application/json');
       echo json_encode($response);
       exit;
   }
}

     // Obtenir les information de l'utilisateur
    public function getUserProfile($username) {
        return $this->userModel->getUserProfile($username);
    }
     // Obtenir les information de l'utilisateur
    public function getUserProfileId($id) {
        return $this->userModel->getUserProfileId($id);
    }



    public function modifyProfile() {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['numero_tlpn'];
    $dateNaissance = $_POST['date_naissance'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    if (empty($nom) || empty($prenom) || empty($telephone) || empty($dateNaissance) || empty($username) || empty($password)) {
        $response = [
            "message" => "Tous les champs doivent être remplis.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    $success = $this->userModel->updateUserProfile($nom, $prenom, $telephone, $dateNaissance, $username, $password);
    // Réponse en fonction du résultat
    if ($success) {
        $response = [
            "success" => true,
            "message" => "Profil mis à jour avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de la mise à jour du profil."
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

public function deleteProfile() {
    $username = $_SESSION['user'];
    $success = $this->userModel->deleteUserByusername($username);

    // Si la suppression est réussie
    if ($success) {
        $response = [
            "success" => true,
            "message" => "Compte supprimé avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors de la suppression du compte."
        ];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


 // Méthode pour vérifier si un nom d'utilisateur existe déjà
public function verifyUsername() {
    $id = $_POST['id'];

    // Vérification si le nom d'utilisateur est vide
    if (empty($id)) {
        $response = [
            "message" => "Veuillez entrer un id d'utilisateur.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Vérifier si l'utilisateur existe
    $user = $this->userModel->getUserById($id);

    if ($user) {
        if ($user['id_partenaire'] !== null) {
            $response = [
                "message" => "Le id d'utilisateur n'existe pas !",
                "success" => false,
            ];
        } 
        else if ($user['avoir_carte'] == 1) {
            $response = [
                "message" => "L'utilisateur possède une carte.",
                "success" => true,
            ];
        } else {
            $response = [
                "message" => "L'utilisateur ne possède pas de carte.",
                "success" => false,
            ];
        }
    } else {
        $response = [
            "message" => "Le id d'utilisateur n'existe pas !",
            "success" => false
        ];
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


 // Connexion d'un admin
 public function loginAdmin() {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if (empty($username) || empty($password)) {
        $response = [
            "message" => "Tous les champs doivent être remplis.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }


    // Récupérer l'admin par username
    $admin = $this->userModel->getAdminByUsername($username);

    // Vérifier si l'utilisateur existe
    if (!$admin) {
        $response = [
            "message" => "Admin non enregistré.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Vérification du mot de passe
    if ($password == $admin['pwd']) {
         // Démarrer la session et enregistrer l'admin
        $response = [
            "message" => "Connexion réussie.",
            "success" => true,
        ];
        $_SESSION['admin'] = $username; 
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } else {
        $response = [
            "message" => "Mot de passe incorrect.",
            "success" => false
        ];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

public function getMembre($critere = null) {
    return $this->userModel->getMembre($critere);
}
public function getNewMembre() {
    return $this->userModel->getNewMembre();
}


public function getUserInfosId($isUser) {
    return $this->userModel->getUserInfosId($isUser);
}

public function getDonInfosId($idDon) {
    return $this->userModel->getDonInfosId($idDon);
}
 
public function bloquerMembre() {
    $userId = $_POST['idMembre'];
    $success = $this->userModel->bloquerMembre($userId);
    if ($success) {
        $response = [
            "success" => true,
            "message" => "L'utilisateur a été bloqué avec succès."
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Erreur lors du blocage de l'utilisateur."
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


public function saveDon() {
    $userId = $_POST['userId'] ?? null;
    $montant = $_POST['montant'] ?? null;
    $recu = $_FILES['recu'] ?? null;
    $date_don = $_POST['date_don'] ?? null;

    if  (empty($recu) || empty($userId) || empty($montant)) {
        $response = ["message" => "Tous les champs doivent être remplis.", "success" => false];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/GestionAssociation/uploads/';
    $relativeDir = '/GestionAssociation/uploads/';
    $recuPathAbsolute = $uploadDir . basename($recu['name']);

    if (!move_uploaded_file($recu['tmp_name'], $recuPathAbsolute)) {
        $response = ["message" => "Erreur lors du téléchargement du reçu.", "success" => false];
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    $recuPath = $relativeDir . basename($recu['name']);
    $result = $this->userModel->saveDon($userId, $montant, $date_don, $recuPath, 'En Attente');

    if ($result) {
        $response = ["message" => "Don enregistré avec succès.", "success" => true];
    } else {
        $response = ["message" => "Erreur lors de l'enregistrement du don.", "success" => false];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


public function getUserIdByUsername() {
    if (isset($_POST['username']) && !empty($_POST['username'])) {
        $username = $_POST['username'];
        $userDetails = $this->userModel->getUserByUsername($username);
        
        if ($userDetails) {
            $response = [
                "success" => true,
                "userId" => $userDetails['id_user']
            ];
        } else {
            $response = [
                "success" => false,
                "message" => "Utilisateur non trouvé"
            ];
        }
    } else {
        $response = [
            "success" => false,
            "message" => "Nom d'utilisateur manquant"
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

public function getNewDons() {
    return $this->userModel->getNewDons();
}

public function getDons() {
    return $this->userModel->getDons();
}

public function getUserDons($userId) {
    return $this->userModel->getUserDons($userId);
}


public function getIdUserByUsername($username) {
    return $this->userModel->getIdUserByUsername($username);
}

}
?>
