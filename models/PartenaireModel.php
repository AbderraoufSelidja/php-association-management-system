<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/models/DataBase.php');

class PartenaireModel {
    private $db;
    public function __construct()
    {
        $this->db = new DataBaseModel();
    }

    // Récupérer la Remise d'un partenaire
    public function getRemiseByPartenaire($idPartenaire) {
    $conn = $this->db->connexion();
    $requet = "SELECT r.description 
                FROM remise r 
                WHERE r.id_partenaire = $idPartenaire
                LIMIT 1";
    $result = $this->db->requete($conn, $requet);
    $this->db->deconnexion($conn);
    return $result;
    }

    // Récupérer l'Avantage d'un partenaire
    public function getAvantageByPartenaire($idPartenaire) {
        $conn = $this->db->connexion();
        $requet = "SELECT a.description
                FROM avantage a 
                WHERE a.id_partenaire = $idPartenaire
                LIMIT 1";
         $result = $this->db->requete($conn, $requet);
         $this->db->deconnexion($conn);
         return $result;
    }

  
  // Récupérer les catégories des partenaires
public function getCategories() {
    $conn = $this->db->connexion();
    $requet = "SELECT id_categorie_partenaire, titre FROM categorie_partenaire ORDER BY titre ASC";
    $result = $this->db->requete($conn, $requet);
    $this->db->deconnexion($conn);
    return $result;
}

// Récupérer les villes où les partenaires sont présents
public function getVilles() {
    $conn = $this->db->connexion();
    $requet = "SELECT id_ville, titre FROM ville ORDER BY titre ASC";
    $result = $this->db->requete($conn, $requet);
    $this->db->deconnexion($conn);
    return $result;
}


    // Récupérer les partenaires avec des filtres
    public function getPartenaires($categorieId = null, $villeId = null) {
        $conn = $this->db->connexion();
        $requet = "SELECT p.*, v.titre AS ville 
                   FROM partenaire p
                   LEFT JOIN categorie_partenaire c ON p.id_categorie_partenaire = c.id_categorie_partenaire
                   LEFT JOIN ville v ON p.id_ville = v.id_ville WHERE 1=1";

        if ($categorieId) {
            $requet .= " AND p.id_categorie_partenaire = :categorieId";
        }

        if ($villeId) {
            $requet .= " AND p.id_ville = :villeId";
        }

        // Préparer et exécuter la requête
        $stmt = $conn->prepare($requet);

        if ($categorieId) {
            $stmt->bindParam(':categorieId', $categorieId, PDO::PARAM_INT);
        }
        if ($villeId) {
            $stmt->bindParam(':villeId', $villeId, PDO::PARAM_INT);
        }

        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->db->deconnexion($conn);
        return $result;
    }

    public function getLogoIdPartenaire() {
        $conn = $this->db->connexion();
        $requet = "SELECT id_partenaire, nom, logo FROM partenaire";
        $stmt = $conn->prepare($requet);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->db->deconnexion($conn);
        return $result;
    }
   

    // Ajout dans PartenaireModel
public function getFavorisPartenaires($username) {
    $conn = $this->db->connexion();
    $query = "
        SELECT p.*, v.titre AS ville
        FROM partenaire_favoris pf
        JOIN partenaire p ON pf.id_partenaire = p.id_partenaire
        JOIN user u ON u.id_user = pf.id_user
        LEFT JOIN ville v ON p.id_ville = v.id_ville
        WHERE u.username = :username";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);
    return $result;
}

// PartenaireModel.php

public function addFavoris($idPartenaire, $idUser) {
    $conn = $this->db->connexion();
    $query = "INSERT INTO partenaire_favoris (id_partenaire, id_user) VALUES (:idPartenaire, :idUser)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idPartenaire', $idPartenaire, PDO::PARAM_INT);
    $stmt->bindParam(':idUser', $idUser, PDO::PARAM_INT);
    $stmt->execute();
    $this->db->deconnexion($conn);
}

public function deleteFavoris($idPartenaire, $idUser) {
    $conn = $this->db->connexion();
    $query = "DELETE FROM partenaire_favoris WHERE id_user = :idUser AND id_partenaire = :idPartenaire";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idPartenaire', $idPartenaire, PDO::PARAM_INT);
    $stmt->bindParam(':idUser', $idUser, PDO::PARAM_INT);
    $stmt->execute();
    $this->db->deconnexion($conn);
}

 // Méthode pour vérifier si un partenaire est dans les favoris
public function isFavori($idUser, $idPartenaire) {
    $conn = $this->db->connexion();
    // Vérifier si l'utilisateur a déjà ajouté ce partenaire en favori
    $query = "SELECT COUNT(*) FROM partenaire_favoris WHERE id_user = :idUser AND id_partenaire = :idPartenaire";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idPartenaire', $idPartenaire, PDO::PARAM_INT);
    $stmt->bindParam(':idUser', $idUser, PDO::PARAM_INT);
    $stmt->execute();

    // Récupérer le nombre de résultats
    $count = $stmt->fetchColumn();
    $this->db->deconnexion($conn);
    
    return $count > 0;
}

 // Méthode pour récupérer l'ID de l'utilisateur en fonction de son nom d'utilisateur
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


 // Méthode pour récupérer l'ID de l'utilisateur en fonction de son nom d'utilisateur
public function getPartenaireId($username) {
    $conn = $this->db->connexion();
    $query = "SELECT id_partenaire FROM user WHERE username = :username";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $this->db->deconnexion($conn);

    return $result ? $result['id_partenaire'] : null;
}

public function getPartenaireById($partenaireId) {
    $conn = $this->db->connexion();
    
    $query = "
        SELECT 
        p.*, 
        v.titre AS ville,
        c.titre AS categorie
        FROM partenaire p
        LEFT JOIN ville v ON p.id_ville = v.id_ville
        LEFT JOIN categorie_partenaire c ON p.id_categorie_partenaire = c.id_categorie_partenaire
        WHERE p.id_partenaire = :idPartenaire
        LIMIT 1
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idPartenaire', $partenaireId, PDO::PARAM_INT);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $this->db->deconnexion($conn);
    
    return $result ?: null;
}


public function getPartenairesTrie($critere) {
    $conn = $this->db->connexion();
    $query = "SELECT 
                p.*, 
                c.titre AS categorie, 
                v.titre AS ville
              FROM partenaire p
              LEFT JOIN categorie_partenaire c ON p.id_categorie_partenaire = c.id_categorie_partenaire
              LEFT JOIN ville v ON p.id_ville = v.id_ville";
    if ($critere === 'ville') {
        $query .= " ORDER BY v.titre ASC";
    } elseif ($critere === 'categorie') {
        $query .= " ORDER BY c.titre ASC"; 
    }

    try {
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $this->db->deconnexion($conn);
        throw new Exception("Erreur dans la requête SQL : " . $e->getMessage());
    }

    $this->db->deconnexion($conn);
    return $result;
}



public function deletePartenaire($idPartenaire) {
    $conn = $this->db->connexion();
    $query = "DELETE FROM partenaire WHERE id_partenaire = :idPartenaire";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':idPartenaire', $idPartenaire, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }
    
    $this->db->deconnexion($conn);
    return false;
}


public function updatePartenaireProfile($id_partenaire, $imagePath, $logoPath, $nom, $lieu, $tel, $email, $description, $text, $categoriePartenaireId, $villePartenaireId) {
    $conn = $this->db->connexion();

    $query = "UPDATE partenaire SET 
                nom = :nom, 
                lieu = :lieu, 
                tel = :tel, 
                email = :email, 
                description = :description, 
                text = :text, 
                id_categorie_partenaire = :categoriePartenaireId, 
                id_ville = :villePartenaireId";
    
    if (!empty($imagePath)) {
        $query .= ", image = :image";
    }
    if (!empty($logoPath)) {
        $query .= ", logo = :logo";
    }
    $query .= " WHERE id_partenaire = :id_partenaire";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindParam(':lieu', $lieu, PDO::PARAM_STR);
    $stmt->bindParam(':tel', $tel, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':text', $text, PDO::PARAM_STR);
    $stmt->bindParam(':categoriePartenaireId', $categoriePartenaireId, PDO::PARAM_INT);
    $stmt->bindParam(':villePartenaireId', $villePartenaireId, PDO::PARAM_INT);
    $stmt->bindParam(':id_partenaire', $id_partenaire, PDO::PARAM_INT);

    if (!empty($imagePath)) {
        $stmt->bindParam(':image', $imagePath, PDO::PARAM_STR);
    }
    if (!empty($logoPath)) {
        $stmt->bindParam(':logo', $logoPath, PDO::PARAM_STR);
    }

    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}


public function createPartenaire(
    $categoriePartenaireId,
    $villePartenaireId,
    $nom,
    $lieu,
    $tel,
    $email,
    $description,
    $text,
    $imagePath,
    $logoPath
) {
    $conn = $this->db->connexion();

    $query = "INSERT INTO partenaire (
                nom,
                lieu,
                tel,
                email,
                description,
                text,
                id_categorie_partenaire,
                id_ville,
                image,
                logo
            ) VALUES (
                :nom,
                :lieu,
                :tel,
                :email,
                :description,
                :text,
                :categoriePartenaireId,
                :villePartenaireId,
                :image,
                :logo
            )";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindParam(':lieu', $lieu, PDO::PARAM_STR);
    $stmt->bindParam(':tel', $tel, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':text', $text, PDO::PARAM_STR);
    $stmt->bindParam(':categoriePartenaireId', $categoriePartenaireId, PDO::PARAM_INT);
    $stmt->bindParam(':villePartenaireId', $villePartenaireId, PDO::PARAM_INT);
    $stmt->bindParam(':image', $imagePath, PDO::PARAM_STR);
    $stmt->bindParam(':logo', $logoPath, PDO::PARAM_STR);

    if ($stmt->execute()) {
        $this->db->deconnexion($conn);
        return true;
    }

    $this->db->deconnexion($conn);
    return false;
}



}
