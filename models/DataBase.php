<?php 
class DataBaseModel{
    private $server = "localhost";
    private $user = "root";
    private $port = 4306;
    private $password = "";
    private $db = "gestionassociation";

    

    public function connexion() {
        try {
            $dsn = "mysql:host={$this->server};port={$this->port};dbname={$this->db}";
            $c = new PDO($dsn, $this->user, $this->password);
            return $c;
        } catch (PDOException $ex) {
            printf("Erreur de connexion à la base de données: %s", $ex->getMessage());
            exit();
        }
    }

        public function deconnexion(&$c) {
            $c = null;
        }

        public function requete($c, $query) {
                $stmt = $c->prepare($query);
                $stmt->execute();
                return $stmt;

        }
}
        
?>