<?php 
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/AvantageController.php');

    class Statistique {
        private $AdminComponents ;
        private $avantagectl;

        public function __construct()
        {
            $this->AdminComponents = new AdminComponents();   
            $this->avantagectl = new AvantageController();
        }

        public function titre() 
        {
            echo '<h1 class="p-relative">Statistiques Partenaire</h1>';
        }
        
        public function displayTotalBeneficitaires($idPartenaire) {
            $totalBeneficiaries = $this->avantagectl->countBenificitaire($idPartenaire);
                        echo '<div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Total des Bénéficiaires</h5>
                        <p class="card-text">' . $totalBeneficiaries . ' bénéficiaires</p>
                    </div>
                  </div>';
        }
        public function displayBeneficitaires($idPartenaire) {
            $beneficiaries = $this->avantagectl->getBenificitaire($idPartenaire);
        
            if (!empty($beneficiaries)) {
                echo '<div class="table-responsive">
                        <table class="table table-striped table-hover shadow-lg mx-auto">
                            <thead class="table-dark">
                                <tr>
                                    <th>Id</th>
                                    <th>Nom</th>
                                    <th>Prenom</th>
                                    <th>Date Naissance</th>
                                    <th>Téléphone</th>
                                </tr>
                            </thead>
                            <tbody>';
        
                foreach ($beneficiaries as $beneficiary) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($beneficiary['id_user']) . '</td>';
                    echo '<td>' . htmlspecialchars($beneficiary['nom']) . '</td>';
                    echo '<td>' . htmlspecialchars($beneficiary['prenom']) . '</td>';
                    echo '<td>' . htmlspecialchars($beneficiary['date_naissance']) . '</td>';
                    echo '<td>' . htmlspecialchars($beneficiary['numero_tlpn']) . '</td>';
                    echo '</tr>';
                }
        
                echo '</tbody>
                    </table>
                </div>';
            } else {
                echo '<p class="text-danger fs-5">Aucun bénéficiaire trouvé pour ce partenaire.</p>';
            }
        }
        
        
        public function getPage()
        {
            if (!isset($_SESSION['admin'])) {
                echo "<script>window.location.href = '/GestionAssociation/admin/login';</script>";
                exit();
            }

            $this->AdminComponents->Header();
            echo "<div class='page d-flex'>";
            $this->AdminComponents->Sidebar();
            echo "<div class='content flex-1'>";
            $this->AdminComponents->NavBar();
            echo "<div>";
            $this->titre();
            echo "<div class='container mt-4'>";
            
            // Récupérer l'ID du partenaire depuis l'URL
            if (isset($_GET['idPartenaire'])) {
                $idPartenaire = $_GET['idPartenaire'];
                
                // Afficher le total des bénéficiaires
                $this->displayTotalBeneficitaires($idPartenaire);

                // Afficher les bénéficiaires dans un tableau
                $this->displayBeneficitaires($idPartenaire);
            } else {
                echo "<p>Partenaire introuvable.</p>";
            }

            echo "</div>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
            echo "</body></html>";
        }
    }
?>
