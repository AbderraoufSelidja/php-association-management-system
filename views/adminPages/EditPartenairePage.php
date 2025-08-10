<?php 
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php');




    class EditPartenaire {
        private $AdminComponents ;
        private $partenairectl;

        public function __construct()
        {
            $this->AdminComponents = new AdminComponents();   
            $this->partenairectl = new PartenaireController();   
    
        }
        public function titre() 
        {
            echo '<h1 class="p-relative">Modifier le Partenaire</h1>';
        }
        
        private function displayEditForm($partenaireDetails)
        {
            $villes = $this->partenairectl->getVilles();
            $categories = $this->partenairectl->getCategories();
            $currentImage = isset($partenaireDetails['image']) ? htmlspecialchars($partenaireDetails['image']) : 'chemin/vers/image/par_defaut.jpg';
            $currentLogo = isset($partenaireDetails['logo']) ? htmlspecialchars($partenaireDetails['logo']) : 'chemin/vers/logo/par_defaut.jpg';
        
            echo '
            <div class="container m-20">
                <div id="alertMessage" class="alert alert-danger d-none text-center"></div>
                <form id="edit-partenaire-form" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label for="image">Modifier l\'image</label>
                        <input type="file" id="image" name="image" class="form-control">
                        <div class="text-center mb-2 mt-2">
                            <img src="' . $currentImage . '" alt="Image du partenaire" style="max-width: 350px; max-height: 350px; padding: 0.12rem;">
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="logo">Modifier le logo</label>
                        <input type="file" id="logo" name="logo" class="form-control">
                        <div class="text-center mb-2 mt-2">
                            <img src="' . $currentLogo . '" alt="Logo du partenaire" style="max-width: 150px; max-height: 150px; padding: .25rem;">
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" class="form-control" value="' . htmlspecialchars(isset($partenaireDetails['nom']) ? $partenaireDetails['nom'] : '') . '">
                    </div>
                    <div class="form-group mb-3">
                        <label for="lieu">Lieu</label>
                        <input type="text" id="lieu" name="lieu" class="form-control" value="' . htmlspecialchars(isset($partenaireDetails['lieu']) ? $partenaireDetails['lieu'] : '') . '">
                    </div>
                    <div class="form-group mb-3">
                        <label for="ville">Ville</label>
                        <select name="ville" class="form-control" id="villePartenaireId">';
                        foreach ($villes as $ville) {
                            $selected = ($ville['id_ville'] == $partenaireDetails['id_ville']) ? 'selected' : '';
                            echo "<option value='{$ville['id_ville']}' {$selected}>{$ville['titre']}</option>";
                        }
                    echo '</select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="categorie">Catégorie</label>
                        <select name="categorie" class="form-control" id="categoriePartenaireId">';
                        foreach ($categories as $categorie) {
                            $selected = ($categorie['id_categorie_partenaire'] == $partenaireDetails['id_categorie_partenaire']) ? 'selected' : '';
                            echo "<option value='{$categorie['id_categorie_partenaire']}' {$selected}>{$categorie['titre']}</option>";
                        }
                    echo '</select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="tel">Téléphone</label>
                        <input type="text" id="tel" name="tel" class="form-control" value="' . htmlspecialchars($partenaireDetails['tel']) . '">
                    </div>
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="' . htmlspecialchars($partenaireDetails['email']) . '">
                    </div>
                    <div class="form-group mb-3">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="3">' . htmlspecialchars($partenaireDetails['description']) . '</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="text">Texte</label>
                        <textarea id="text" name="text" class="form-control" rows="3">' . htmlspecialchars($partenaireDetails['text']) . '</textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success" id="enregistrerModification">Enregistrer</button>
                        <button type="button" id="annulerEdit" class="btn btn-secondary">Annuler</button>
                    </div>
                </form>
            </div>';
        }
        
        
        public function getPage()
        {
        
            if (!isset($_SESSION['admin'])) {
                echo "<script>window.location.href = '/GestionAssociation/admin/login';</script>";
                exit();
            }
            $partenaireId = $_GET['partenaireId'];
            $partenaireProfile = $this->partenairectl->getPartenaireById($partenaireId);
            $this->AdminComponents->Header();
            echo "<div class='page d-flex'>";
            $this->AdminComponents->Sidebar();
            echo "<div class='content flex-1'>";
            $this->AdminComponents->NavBar();
            $this->titre();
            $this->displayEditForm($partenaireProfile);
            echo "<div>";
            echo "<div>";
            echo "<body>";
            echo "</body></html>";
        
        }
    }
    ?>

<script>
    // Lorsque le formulaire est soumis
    $(document).on('click', '#enregistrerModification', function(e) {
        e.preventDefault();
        const partenaireId = <?php echo json_encode($_GET['partenaireId'] ?? null); ?>;
        const formData = new FormData();
        formData.append('partenaireId', partenaireId);
        formData.append('categoriePartenaireId', $("#categoriePartenaireId").val());
        formData.append('villePartenaireId', $("#villePartenaireId").val());
        formData.append('nom', $("#nom").val());
        formData.append('lieu', $("#lieu").val());
        formData.append('categorie', $("#categorie").val());
        formData.append('tel', $("#tel").val());
        formData.append('email', $("#email").val());
        formData.append('description', $("#description").val());
        formData.append('text', $("#text").val());
        formData.append('action', "saveModifyPartenaire");
        if ($("#image")[0].files.length > 0) {
            formData.append('image', $("#image")[0].files[0]);
        }
        if ($("#logo")[0].files.length > 0) {
            formData.append('logo', $("#logo")[0].files[0]);
        }
        const alert = $("#alertMessage");
        $.ajax({
            url: '/GestionAssociation/views/pages/function.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                console.log("Réponse du serveur : ", response );
                if (response.success) {
                    window.location.href = '/GestionAssociation/admin/partenaire'; 
                } else {
                    alert
                        .removeClass("d-none")
                        .html(response.message)
                }
            },
            error: function(xhr, status, error) {
                alert
                    .removeClass("d-none")
                    .html(data.error)
            }
        }).fail(function(err) {
            alert
                    .removeClass("d-none")
                    .html(err)
        });
    });

    // Annuler les modifications
    $(document).on('click', '#annulerEdit', function(e) {
        window.location.href = '/GestionAssociation/admin/partenaire';
    });
// });
</script>


