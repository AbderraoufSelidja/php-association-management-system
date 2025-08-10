<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/AvantageController.php');

class SignupSuccess {
    private $avantageController; 

    public function __construct() {
        $this->avantageController = new AvantageController();
    }

    private function pageSuccess() {
        ?>
        <?php 
            if (!isset($_SESSION['user']) && !isset($_SESSION['membre'])): ?>
                <div class="container mt-5 text-center">
                    <div class="alert alert-success" role="alert">
                        <h4 class="alert-heading">Inscription Réussie !</h4>
                        <p class="success">Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter en utilisant vos identifiants.</p>
                        <hr>
                        <p class="mb-0">
                            <a href="/GestionAssociation/login" class="success btn btn-primary btn-lg">Aller à la Connexion 
                                <i title="Connexion" class="fas fa-sign-in-alt" style="margin-left: 8px; font-size: 23px;"></i>
                            </a>
                        </p>
                    </div>
                </div>
            <?php 
            endif; ?>

        <?php
    
        $typesCartes = $this->avantageController->getTypesCartes();
    
        ?>
        <div class="container mt-5 text-center">
            <h4 class="alert-heading">Découvrez tous nos avantages et remises</h4>
            <p class="lead mb-3">Trouvez le type de carte qui vous convient le mieux et profitez de nos offres exclusives.</p>
            <div class="row justify-content-center">
                <?php foreach ($typesCartes as $typeCarte): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-lg rounded">
                                <div class="card-header bg-primary text-white p-3">
                                    <h5 class="card-title fw-semibold m-0 fs-3"><?php echo htmlspecialchars($typeCarte['titre']); ?></h5>
                                </div>
                                <div class="card-body">
                                <p class="card-text fs-2 my-2">
                                <span class="fw-semibold">Prix annuel : </span>
                                <br>
                                <span class="text-primary fw-bold"><?php echo number_format($typeCarte['annual_subscription'], 0, ',', ' '); ?> DZD</span>
                                </p>
                                <p class="card-text"><strong class="fs-6 text-primary">Avantages :</strong></p>
                                <ul class="list-group">
                                <?php
                                $avantages = $this->avantageController->getAvantagesByTypeCarte($typeCarte['id_type_carte']);
                                if (!empty($avantages)):
                                    foreach ($avantages as $avantage): ?>
                                        <li class="list-group-item">
                                            <strong><?php echo htmlspecialchars($avantage['partenaire_nom']); ?> :</strong>
                                            <?php echo htmlspecialchars($avantage['description']); ?>
                                        </li>
                                    <?php endforeach;
                                else: ?>
                                    <li class="list-group-item">Aucun avantage disponible.</li>
                                <?php endif; ?>
                            </ul>
    
                                <p class="card-text mt-3"><strong class="fs-6 text-primary">Remises :</strong></p>
                                <ul class="list-group">
                                <?php
                                $remises = $this->avantageController->getRemisesByTypeCarte($typeCarte['id_type_carte']);
                                if (!empty($remises)):
                                    foreach ($remises as $remise): ?>
                                        <li class="list-group-item">
                                            <strong><?php echo htmlspecialchars($remise['partenaire_nom']); ?> :</strong>
                                            <?php echo htmlspecialchars($remise['description']); ?>
                                        </li>
                                    <?php endforeach;
                                else: ?>
                                    <li class="list-group-item">Aucune remise disponible.</li>
                                <?php endif; ?>
                            </ul>
    
                                <div class="mt-4 text-center">
                                <a href="/GestionAssociation/signupMembre?idTypeCarte=<?php echo urlencode($typeCarte['id_type_carte']); ?>&idUser=<?php echo urlencode($_GET['idUser']); ?>" 
                                class="btn btn-primary btn-lg">Choisir cette carte
                                        <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
    

    // Générer la page complète
    public function getPage() {
        echo "<body>";
        $this->pageSuccess();
        echo "</body> </html>";
    }
}
?>
