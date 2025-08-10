<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DataBase.php');

class AvantageModel {
    private $db;

    public function __construct() {
        $this->db = new DataBaseModel();
    }

    // Méthode pour récupérer les avantages avec pagination
    public function getAvantages($limit, $offset) {
        $conn = $this->db->connexion();
        $requet = "SELECT a.id_avantage, a.description, p.nom AS partenaire_nom, t.titre AS type_carte
                  FROM avantage a
                  LEFT JOIN partenaire p ON a.id_partenaire = p.id_partenaire
                  LEFT JOIN type_carte t ON a.id_type_carte = t.id_type_carte
                  LIMIT $limit OFFSET $offset"; 

        $result = $this->db->requete($conn, $requet);
        $this->db->deconnexion($conn);
        return $result;
    }

  // Méthode pour compter le nombre total d'avantages
public function countAvantages() {
    $conn = $this->db->connexion();
    $requet = "SELECT COUNT(*) as total FROM avantage";
    $stmt = $conn->prepare($requet);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    
    return $result ? (int)$result['total'] : 0;
}

 // Récupérer les types de cartes
 public function getTypesCartes() {
    $conn = $this->db->connexion();
    $requet = "SELECT id_type_carte, titre, annual_subscription FROM type_carte";
    $result = $this->db->requete($conn, $requet);
    $this->db->deconnexion($conn);
    return $result;
}


 // Récupérer les avantages pour un type de carte spécifique
 public function getAvantagesByTypeCarte($id_type_carte) {
    $conn = $this->db->connexion();
    $requet = "
        SELECT a.description, p.nom AS partenaire_nom
        FROM avantage a
        LEFT JOIN partenaire p ON a.id_partenaire = p.id_partenaire
        WHERE a.id_type_carte = :id_type_carte
    ";
    $stmt = $conn->prepare($requet);
    $stmt->bindParam(':id_type_carte', $id_type_carte, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    return $result;
}


 // Récupérer les remises pour un type de carte spécifique
 public function getRemisesByTypeCarte($id_type_carte) {
    $conn = $this->db->connexion();
    $requet = "
        SELECT r.description, p.nom AS partenaire_nom
        FROM remise r
        LEFT JOIN partenaire p ON r.id_partenaire = p.id_partenaire
        WHERE r.id_type_carte = :id_type_carte
    ";
    $stmt = $conn->prepare($requet);
    $stmt->bindParam(':id_type_carte', $id_type_carte, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    return $result;
}

// Récupérer les avantages et les remises
public function getAvantagesEtRemises($limit, $offset) {
    $conn = $this->db->connexion();
    $requet = "
        (SELECT a.id_avantage AS id, a.description, p.nom AS partenaire_nom, t.titre AS type_carte, 'avantage' AS type
        FROM avantage a
        LEFT JOIN partenaire p ON a.id_partenaire = p.id_partenaire
        LEFT JOIN type_carte t ON a.id_type_carte = t.id_type_carte)
        UNION ALL
        (SELECT r.id_remise AS id, r.description, p.nom AS partenaire_nom, t.titre AS type_carte, 'remise' AS type
        FROM remise r
        LEFT JOIN partenaire p ON r.id_partenaire = p.id_partenaire
        LEFT JOIN type_carte t ON r.id_type_carte = t.id_type_carte)
        ORDER BY type, id
        LIMIT $limit OFFSET $offset";
    
    $result = $this->db->requete($conn, $requet);
    $this->db->deconnexion($conn);
    return $result;
}

public function countAvantagesRemises() {
    $conn = $this->db->connexion();

    $requete = "
        SELECT COUNT(*) as total 
        FROM (
            (SELECT id_avantage AS id FROM avantage)
            UNION ALL
            (SELECT id_remise AS id FROM remise)
        ) AS combined
    ";

    $stmt = $conn->prepare($requete);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $this->db->deconnexion($conn);

    return $result ? (int)$result['total'] : 0;
}


// Méthode pour récupérer les avantages et les remises par type de carte
public function getAvantagesEtRemisesByIdTypeCarte($id_type_carte) {
    $conn = $this->db->connexion();
    $requete = "
        (SELECT a.id_avantage AS id, a.description, p.nom AS partenaire_nom, p.id_partenaire, t.titre AS type_carte, 'avantage' AS type
        FROM avantage a
        LEFT JOIN partenaire p ON a.id_partenaire = p.id_partenaire
        LEFT JOIN type_carte t ON a.id_type_carte = t.id_type_carte
        WHERE a.id_type_carte = :id_type_carte)
        UNION ALL
        (SELECT r.id_remise AS id, r.description, p.nom AS partenaire_nom, p.id_partenaire, t.titre AS type_carte, 'remise' AS type
        FROM remise r
        LEFT JOIN partenaire p ON r.id_partenaire = p.id_partenaire
        LEFT JOIN type_carte t ON r.id_type_carte = t.id_type_carte
        WHERE r.id_type_carte = :id_type_carte)
        ORDER BY type, id";
    
    $stmt = $conn->prepare($requete);
    $stmt->bindParam(':id_type_carte', $id_type_carte, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    return $result;
}

// Méthode pour récupérer les avantages et remises d'un partenaire spécifique
public function getAvantagesEtRemisesByIdPart($idPartenaire) {
    $conn = $this->db->connexion();
    $requete = "
        (SELECT a.id_avantage AS id, a.description, p.nom AS partenaire_nom, t.titre AS type_carte, 'avantage' AS type
        FROM avantage a
        LEFT JOIN partenaire p ON a.id_partenaire = p.id_partenaire
        LEFT JOIN type_carte t ON a.id_type_carte = t.id_type_carte
        WHERE a.id_partenaire = :id_partenaire)
        UNION ALL
        (SELECT r.id_remise AS id, r.description, p.nom AS partenaire_nom, t.titre AS type_carte, 'remise' AS type
        FROM remise r
        LEFT JOIN partenaire p ON r.id_partenaire = p.id_partenaire
        LEFT JOIN type_carte t ON r.id_type_carte = t.id_type_carte
        WHERE r.id_partenaire = :id_partenaire)
        ORDER BY type, id";
    
    $stmt = $conn->prepare($requete);
    $stmt->bindParam(':id_partenaire', $idPartenaire, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    return $result;
}


public function deleteRemise($idRemise) {
    $conn = $this->db->connexion();
    $query = "DELETE FROM remise WHERE id_remise = :idRemise";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idRemise', $idRemise, PDO::PARAM_INT);

    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}

public function deleteAvantage($idAvantage) {
    $conn = $this->db->connexion();
    $query = "DELETE FROM avantage WHERE id_avantage = :idAvantage";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idAvantage', $idAvantage, PDO::PARAM_INT);

    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}


public function getRemiseById($idRemise) {
    $conn = $this->db->connexion();
    $query = "SELECT * FROM remise WHERE id_remise = :idRemise";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idRemise', $idRemise, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    return $result;
}

public function getAvantageById($idAvantage) {
    $conn = $this->db->connexion();
    $query = "SELECT * FROM avantage WHERE id_avantage = :idAvantage";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idAvantage', $idAvantage, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    return $result;
}


public function updateRemise($idRemise, $remise, $description) {
    $conn = $this->db->connexion();
    $query = "UPDATE remise SET remise = :remise, description = :description WHERE id_remise = :idRemise";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':remise', $remise);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':idRemise', $idRemise, PDO::PARAM_INT);
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}




public function updateAvantage($idAvantage, $description) {
    $conn = $this->db->connexion();
    $query = "UPDATE avantage SET description = :description WHERE id_avantage = :idAvantage";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':idAvantage', $idAvantage, PDO::PARAM_INT);
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}

public function createRemise($remise, $description, $idPartenaire, $idTypeCarte) {
    $conn = $this->db->connexion();
    $query = "INSERT INTO remise (remise, description, id_partenaire, id_type_carte) VALUES (:remise, :description, :idPartenaire, :idTypeCarte)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':remise', $remise);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':idPartenaire', $idPartenaire);
    $stmt->bindParam(':idTypeCarte', $idTypeCarte);
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}


public function addAvantage($description, $idPartenaire, $idTypeCarte) {
    $conn = $this->db->connexion();
    $query = "INSERT INTO avantage (description, id_partenaire, id_type_carte) VALUES (:description, :idPartenaire, :idTypeCarte)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':idPartenaire', $idPartenaire);
    $stmt->bindParam(':idTypeCarte', $idTypeCarte);
    
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}
public function addBeneficierOffre($userId, $partenaireId) {
    $conn = $this->db->connexion();
    $query = "INSERT INTO beneficier_offre (id_user, id_partenaire) VALUES (:userId, :partenaireId)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':userId', $userId);
    $stmt->bindParam(':partenaireId', $partenaireId);
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}



public function getBenificitaire($partenaireId) {
    $conn = $this->db->connexion();
        $requete = "
        SELECT u.id_user, u.nom, u.prenom, u.numero_tlpn, u.date_naissance
        FROM beneficier_offre b
        INNER JOIN user u ON b.id_user = u.id_user
        WHERE b.id_partenaire = :partenaireId
    ";
    $stmt = $conn->prepare($requete);
    $stmt->bindParam(':partenaireId', $partenaireId, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    return $result;
}

public function countBenificitaire($partenaireId) {
    $conn = $this->db->connexion();
    
    $requete = "
        SELECT COUNT(*) as total
        FROM beneficier_offre b
        WHERE b.id_partenaire = :partenaireId
    ";
    
    $stmt = $conn->prepare($requete);
    $stmt->bindParam(':partenaireId', $partenaireId, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->db->deconnexion($conn);
    
    return $result ? (int)$result['total'] : 0;
}



public function checkExistingBeneficier($userId, $partenaireId) {
    $conn = $this->db->connexion();
    
    $requete = "
        SELECT COUNT(*) as total
        FROM beneficier_offre
        WHERE id_user = :userId AND id_partenaire = :partenaireId
    ";
    
    $stmt = $conn->prepare($requete);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':partenaireId', $partenaireId, PDO::PARAM_INT);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    
    return $result && (int)$result['total'] > 0;
}


}




