<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DataBase.php');

class UserModel {
    private $db;

    public function __construct() {
        $this->db = new DataBaseModel();
    }

// Méthode pour enregistrer un utilisateur
public function register($nom, $prenom, $telephone, $dateNaissance, $username, $password) {
    $conn = $this->db->connexion();
    $requet = "INSERT INTO user (nom, prenom, numero_tlpn, date_naissance, username, pwd) 
               VALUES (:nom, :prenom, :telephone, :date_naissance, :username, :pwd)";
    $stmt = $conn->prepare($requet);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':date_naissance', $dateNaissance);
    $stmt->bindParam(':username', $username);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt->bindParam(':pwd', $hashedPassword);
    
    if ($stmt->execute()) {
        $userId = $conn->lastInsertId(); 
        $this->db->deconnexion($conn);
        return $userId; 
    }
    
    $this->db->deconnexion($conn);
    return false;
}

    
    // Vérifier si un utilisateur existe par email
    public function userExistsByUsername($username) {
        $conn = $this->db->connexion();
        $query = "SELECT u.* FROM user u WHERE u.username = :username";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        
        $stmt->execute(); 
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->db->deconnexion($conn);
        
        return $result;
    }
    

    // Récupérer un utilisateur par username
    public function getUserByUsername($username) {
        $conn = $this->db->connexion();
        
        $requet = "SELECT u.*
        FROM user u
        WHERE u.username = :username";
         $stmt = $conn->prepare($requet);
         $stmt->bindParam(':username', $username, PDO::PARAM_STR);
         $stmt->execute(); 
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->db->deconnexion($conn);
        
        return $result;
    }
    // Récupérer un utilisateur par id
    public function getUserById($id) {
        $conn = $this->db->connexion();
        
        $requet = "SELECT u.*
        FROM user u
        WHERE u.id_user = :id";
         $stmt = $conn->prepare($requet);
         $stmt->bindParam(':id', $id, PDO::PARAM_INT);
         $stmt->execute(); 
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->db->deconnexion($conn);
        
        return $result;
    }

    // Récupérer les types de carte
public function getCarteTypes() {
    $conn = $this->db->connexion();
    $requet = "SELECT id_type_carte, titre FROM type_carte ORDER BY titre ASC";
    $result = $this->db->requete($conn, $requet);
    $this->db->deconnexion($conn);
    return $result;
}
public function registerMember($userId, $id_type_carte, $photoPath, $identitePath, $recuPath, $statusCarte = 'En Attente') {
    $conn = $this->db->connexion();

    $requete = "UPDATE user 
                SET photo = :photo, identite = :identite, avoir_carte = :avoirCarte, recu = :recu, status_carte = :statusCarte, id_type_carte = :idTypeCarte
                WHERE id_user = :userId";
    $stmt = $conn->prepare($requete);

    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT); 
    $stmt->bindParam(':photo', $photoPath, PDO::PARAM_STR);
    $stmt->bindParam(':identite', $identitePath, PDO::PARAM_STR);
    $stmt->bindParam(':avoirCarte', $avoirCarte, PDO::PARAM_INT);
    $stmt->bindParam(':recu', $recuPath, PDO::PARAM_STR);
    $stmt->bindParam(':statusCarte', $statusCarte, PDO::PARAM_STR);
    $stmt->bindParam(':idTypeCarte', $id_type_carte, PDO::PARAM_INT);
    $result = $stmt->execute();
    $this->db->deconnexion($conn);
    return $result;
}

public function addMembre($idMembre, $qrCodePath, $status, $avoirCarte, $isMembre, $date_creation, $date_expiration) {
    $conn = $this->db->connexion();
    
    $query = "UPDATE user 
              SET code_qr = :code_qr, 
                  status_carte = :status, 
                  avoir_carte = :avoirCarte, 
                  is_membre = :isMembre, 
                  date_creation = :date_creation,
                  date_expiration = :date_expiration
              WHERE id_user = :id_user";
    
    $stmt = $conn->prepare($query);
    
    $stmt->bindParam(':id_user', $idMembre, PDO::PARAM_INT);
    $stmt->bindParam(':code_qr', $qrCodePath, PDO::PARAM_STR);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    $stmt->bindParam(':avoirCarte', $avoirCarte, PDO::PARAM_INT);
    $stmt->bindParam(':isMembre', $isMembre, PDO::PARAM_INT);
    $stmt->bindParam(':date_creation', $date_creation, PDO::PARAM_STR);
    $stmt->bindParam(':date_expiration', $date_expiration, PDO::PARAM_STR);
    
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }
    $this->db->deconnexion($conn);
    return false;
}

public function refuserMembre($idMembre, $status) {
    $conn = $this->db->connexion();
        $query = "UPDATE user 
              SET status_carte = :status
              WHERE id_user = :id_user";
        $stmt = $conn->prepare($query);
    $stmt->bindParam(':id_user', $idMembre, PDO::PARAM_INT);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);    
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true; 
    }
        $this->db->deconnexion($conn);
    return false;
}






public function getUserProfile($username) {
    $conn = $this->db->connexion();
    $query = "
    SELECT 
        u.id_user, u.nom, u.prenom, u.numero_tlpn, u.date_naissance, u.username, u.pwd, 
        u.photo, u.identite, u.avoir_carte, u.recu, u.status_carte, u.id_type_carte, 
        u.date_creation, u.date_expiration, u.code_qr, u.is_partenaire,
        c.titre AS type_carte
    FROM 
        user u
    LEFT JOIN 
        type_carte c ON u.id_type_carte = c.id_type_carte
    WHERE 
        u.username = :username";
$stmt = $conn->prepare($query);
$stmt->bindParam(':username', $username, PDO::PARAM_STR);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);   
$this->db->deconnexion($conn);
return $result;
}
public function getUserProfileId($id) {
    $conn = $this->db->connexion();
    $query = "
    SELECT 
        u.id_user, u.nom, u.prenom, u.numero_tlpn, u.date_naissance, u.username, u.pwd, 
        u.photo, u.identite, u.avoir_carte, u.recu, u.status_carte, u.id_type_carte, 
        u.date_creation, u.date_expiration, u.code_qr, u.is_partenaire, u.id_partenaire,
        c.titre AS type_carte
    FROM 
        user u
    LEFT JOIN 
        type_carte c ON u.id_type_carte = c.id_type_carte
    WHERE 
        u.id_user = :id_user
";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id_user', $id, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
    $this->db->deconnexion($conn);
    
    return $result;
}

public function updateUserProfile($nom, $prenom, $telephone, $dateNaissance, $username, $password) {
    $conn = $this->db->connexion();
    $requet = "UPDATE user SET 
                nom = :nom, 
                prenom = :prenom, 
                numero_tlpn = :telephone, 
                date_naissance = :date_naissance, 
                pwd = :pwd 
               WHERE username = :username";

    $stmt = $conn->prepare($requet);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':date_naissance', $dateNaissance);
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt->bindParam(':pwd', $hashedPassword);

    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true; 
    }

    $this->db->deconnexion($conn);
    return false;
}



public function deleteUserByusername($username) {
    $conn = $this->db->connexion();
    
    $query = "DELETE FROM user WHERE username = :username";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }
    
    $this->db->deconnexion($conn);
    return false;
}

// ----------------------------------------------------------------------------------

  // Récupérer un admin par username
  public function getAdminByUsername($username) {
    $conn = $this->db->connexion();
    
    $requet = "SELECT a.*
    FROM admin a
    WHERE a.username = :username";
     $stmt = $conn->prepare($requet);
     $stmt->bindParam(':username', $username, PDO::PARAM_STR);
     $stmt->execute(); 
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $this->db->deconnexion($conn);
    
    return $result;
}

public function getMembre($critere = 'date_creation') {
    $conn = $this->db->connexion();
    
    $query = "SELECT u.*, c.titre AS type_carte
              FROM user u
              LEFT JOIN type_carte c ON u.id_type_carte = c.id_type_carte
              WHERE u.is_membre = 1"; 
    
    if ($critere === 'date_creation') {
        $query .= " ORDER BY u.date_creation ASC";
    } elseif ($critere === 'type_carte') {
        $query .= " ORDER BY c.titre ASC"; 
    } elseif ($critere === 'nom') {
        $query .= " ORDER BY u.nom ASC"; 
    } elseif ($critere === 'prenom') {
        $query .= " ORDER BY u.prenom ASC"; 
    }

    $stmt = $conn->prepare($query);
    $stmt->execute(); 
    
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $this->db->deconnexion($conn);
    
    return $result;
}

public function getUserInfosId($id) {
    $conn = $this->db->connexion();
    $query = "
    SELECT 
        u.id_user, u.nom, u.prenom, u.numero_tlpn, u.date_naissance, u.username, u.pwd, 
        u.photo, u.identite, u.avoir_carte, u.recu, u.status_carte, u.id_type_carte, 
        u.date_creation, u.date_expiration, u.code_qr, u.is_partenaire, u.id_partenaire,
        c.titre AS type_carte
    FROM 
        user u
    LEFT JOIN 
        type_carte c ON u.id_type_carte = c.id_type_carte
    WHERE 
        u.id_user = :id_user
    ";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id_user', $id, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
    $this->db->deconnexion($conn);
    
    return $result;
}

public function bloquerMembre($id) {
    $conn = $this->db->connexion();
    $conn->beginTransaction();
    try {
        $query = "UPDATE user 
                  SET is_membre = 0, 
                      avoir_carte = 0, 
                      status_carte = NULL,
                      code_qr = NULL
                  WHERE id_user = :id";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            $conn->commit();
            $this->db->deconnexion($conn);
            return true; 
        } else {
            $conn->rollBack();
            $this->db->deconnexion($conn);
            return false;
        }
    } catch (Exception $e) {
        $conn->rollBack();
        $this->db->deconnexion($conn);
        return false;
    }
}


public function getNewMembre() {
    $conn = $this->db->connexion();
        $query = "
    SELECT 
        u.id_user, u.nom, u.prenom, u.numero_tlpn, u.date_naissance, u.username, u.pwd, 
        u.photo, u.identite, u.avoir_carte, u.recu, u.status_carte, u.id_type_carte, 
        u.date_creation, u.date_expiration, u.code_qr, u.is_partenaire, u.id_partenaire,
        c.titre AS type_carte
    FROM 
        user u
    LEFT JOIN 
        type_carte c ON u.id_type_carte = c.id_type_carte
    WHERE 
        u.status_carte = 'En Attente'";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $this->db->deconnexion($conn);
    
    return $result; 
}


public function saveDon($userId, $montant,$date_don, $recuPath, $status) {
    $conn = $this->db->connexion();
    $query = "INSERT INTO don (id_user, montant, date_don, status, recu_path) VALUES (:id_user, :montant, :date_don, :status, :recu_path)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id_user', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':montant', $montant, PDO::PARAM_STR);
    $stmt->bindParam(':date_don', $date_don, PDO::PARAM_STR);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    $stmt->bindParam(':recu_path', $recuPath, PDO::PARAM_STR);
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }
    
    $this->db->deconnexion($conn);
    return false;
}


public function getNewDons() {
    $conn = $this->db->connexion();
    $query = "
        SELECT 
            d.id_don, d.montant, d.date_don, d.status, d.recu_path, u.nom, u.prenom, u.username, u.numero_tlpn
        FROM 
            don d
        LEFT JOIN 
            user u ON d.id_user = u.id_user
        WHERE 
            d.status = 'En Attente'
        ORDER BY 
            d.date_don ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $this->db->deconnexion($conn);

    return $result;
}

public function getDons() {
    $conn = $this->db->connexion();
    $query = "
        SELECT 
            d.id_don, d.montant, d.date_don, d.status, d.recu_path, u.nom, u.prenom, u.username, u.numero_tlpn
        FROM 
            don d
        LEFT JOIN 
            user u ON d.id_user = u.id_user
        WHERE 
            d.status = 'Accepte'
        ORDER BY 
            d.date_don ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $this->db->deconnexion($conn);

    return $result;
}

public function accepterDon($idDon, $status) {
    $conn = $this->db->connexion();
    $query = "UPDATE don SET status = :status WHERE id_don = :id_don";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':status', $status, PDO::PARAM_STR);
    $stmt->bindParam(':id_don', $idDon, PDO::PARAM_INT);
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }
    $this->db->deconnexion($conn);
    return false;
}



public function refuserDon($idDon) {
    $conn = $this->db->connexion();
    $query = "DELETE FROM don WHERE id_don = :id_don";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id_don', $idDon, PDO::PARAM_INT);
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }
    $this->db->deconnexion($conn);
    return false;
}


public function getDonInfosId($idDon) {
    $conn = $this->db->connexion();
    $query = "
    SELECT 
        d.id_don, d.montant, d.date_don, d.status, d.recu_path, u.nom, u.prenom, u.username, u.numero_tlpn
    FROM 
        don d
    LEFT JOIN 
        user u ON d.id_user = u.id_user
    WHERE 
        d.id_don = :id_don";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id_don', $idDon, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
    $this->db->deconnexion($conn);
    
    return $result;
}

public function getUserDons($userId) {
    $conn = $this->db->connexion();
    $query = "
        SELECT 
            d.id_don, d.montant, d.date_don, d.status, d.recu_path
        FROM 
            don d
        WHERE 
            d.id_user = :id_user AND d.status = 'Accepte'
        ORDER BY 
            d.date_don DESC";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id_user', $userId, PDO::PARAM_INT);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $this->db->deconnexion($conn);

    return $result;
}

public function getIdUserByUsername($username) {
    $conn = $this->db->connexion();
    $query = "SELECT id_user FROM user WHERE username = :username";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $this->db->deconnexion($conn);
    
    return $result ? $result['id_user'] : null;
}



}
?>
