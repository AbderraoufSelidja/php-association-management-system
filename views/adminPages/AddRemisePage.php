<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/AvantageController.php');

class AddRemise {
    private $AdminComponents;
    private $partenairectl;
    private $avantageCtl;

    public function __construct() {
        $this->AdminComponents = new AdminComponents();   
        $this->partenairectl = new PartenaireController();   
        $this->avantageCtl = new AvantageController();  
    }

    public function titre() {
        echo '<h1 class="p-relative">Ajouter une Remise</h1>';
    }
    
    private function displayAddForm() {
        $typesCartes = $this->avantageCtl->getTypesCartes();
        echo '
        <div class="container m-20">
            <div id="alertAddRemiseMessage" class="alert alert-danger d-none text-center"></div>
            <form id="add-remise-form" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label for="remise">Remise (%)</label>
                    <input type="number" id="remise" name="remise" class="form-control" placeholder="Exemple : 10" min="1" max="100" required>
                </div>
                <div class="form-group mb-3">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3" placeholder="Description de la remise"></textarea>
                </div>
                <div class="form-group mb-3">
                    <label for="typeCarte">Type de carte</label>
                    <select name="typeCarte" class="form-control" id="typeCarteId" required>
                        <option value="" selected disabled>Choisissez un type de carte</option>';
                        foreach ($typesCartes as $typeCarte) {
                            echo "<option value='{$typeCarte['id_type_carte']}'>{$typeCarte['titre']}</option>";
                        }
        echo '      </select>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success" id="ajouterRemise">Ajouter</button>
                    <button type="button" id="annulerAjoutRemise" class="btn btn-secondary">Annuler</button>
                </div>
            </form>
        </div>';
    }

    public function getPage() {
        if (!isset($_SESSION['admin'])) {
            echo "<script>window.location.href = '/GestionAssociation/admin/login';</script>";
            exit();
        }
        $this->AdminComponents->Header();
        echo "<div class='page d-flex'>";
        $this->AdminComponents->Sidebar();
        echo "<div class='content flex-1'>";
        $this->AdminComponents->NavBar();
        $this->titre();
        $this->displayAddForm();
        echo "</div></div></body></html>";
    }
}
?>

<script>
     function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }
    $(document).on('click', '#ajouterRemise', function(e) {
        e.preventDefault();
        const partenaireId = getQueryParam('idPartenaire');
        console.log(partenaireId);
        const formData = new FormData();
        formData.append('remise', $("#remise").val());
        formData.append('description', $("#description").val());
        formData.append('partenaireId', partenaireId);
        formData.append('typeCarteId', $("#typeCarteId").val());
        formData.append('action', "saveNewRemise");
        for (let pair of formData.entries()) {
    console.log(pair[0] + ': ' + pair[1]);
}
        const alert = $("#alertAddRemiseMessage");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    const partenaireId = getQueryParam('idPartenaire');
                    window.location.href = '/GestionAssociation/admin/partenaire/remise?idPartenaire=' + partenaireId; 
                } else {
                    alert.removeClass("d-none").html(response.message);
                }
            },
            error: function(xhr, status, error) {
                alert.removeClass("d-none").html("Une erreur est survenue : " + error);
            }
        });
    });

    $(document).on('click', '#annulerAjoutRemise', function(e) {
    const urlParams = new URLSearchParams(window.location.search);
    const partenaireId = urlParams.get('idPartenaire');
    window.location.href = '/GestionAssociation/admin/partenaire/remise?idPartenaire=' + partenaireId;
    });
</script>
