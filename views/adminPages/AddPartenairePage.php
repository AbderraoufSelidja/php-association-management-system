<?php 
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
    require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php');




    class AddPartenaire {
        private $AdminComponents ;
        private $partenairectl;

        public function __construct()
        {
            $this->AdminComponents = new AdminComponents();   
            $this->partenairectl = new PartenaireController();   
    
        }
        public function titre() 
        {
            echo '<h1 class="p-relative">Ajouter un Partenaire</h1>';
        }
        
        private function displayAddForm()
        {
            $villes = $this->partenairectl->getVilles();
            $categories = $this->partenairectl->getCategories();
        
            echo '
            <div class="container m-20">
                <div id="alertAddMessage" class="alert alert-danger d-none text-center"></div>
                <form id="add-partenaire-form" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label for="image">Image</label>
                        <input type="file" id="image" name="image" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label for="logo">Logo</label>
                        <input type="file" id="logo" name="logo" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" class="form-control" placeholder="Nom du partenaire">
                    </div>
                    <div class="form-group mb-3">
                        <label for="lieu">Lieu</label>
                        <input type="text" id="lieu" name="lieu" class="form-control" placeholder="Lieu">
                    </div>
                    <div class="form-group mb-3">
                        <label for="ville">Ville</label>
                        <select name="ville" class="form-control" id="villePartenaireId">
                            <option value="" selected disabled>Choisissez une ville</option>';
                            foreach ($villes as $ville) {
                                echo "<option value='{$ville['id_ville']}'>{$ville['titre']}</option>";
                            }
                        echo '
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="categorie">Catégorie</label>
                        <select name="categorie" class="form-control" id="categoriePartenaireId">
                            <option value="" selected disabled>Choisissez une catégorie</option>';
                            foreach ($categories as $categorie) {
                                echo "<option value='{$categorie['id_categorie_partenaire']}'>{$categorie['titre']}</option>";
                            }
                        echo '
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="tel">Téléphone</label>
                        <input type="text" id="tel" name="tel" class="form-control" placeholder="Téléphone">
                    </div>
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Adresse email">
                    </div>
                    <div class="form-group mb-3">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="3" placeholder="Description du partenaire"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="text">Texte</label>
                        <textarea id="text" name="text" class="form-control" rows="3" placeholder="Texte supplémentaire"></textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success" id="ajouterPartenaire">Ajouter</button>
                        <button type="button" id="annulerAjout" class="btn btn-secondary">Annuler</button>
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
            $this->AdminComponents->Header();
            echo "<div class='page d-flex'>";
            $this->AdminComponents->Sidebar();
            echo "<div class='content flex-1'>";
            $this->AdminComponents->NavBar();
            $this->titre();
            // -----------
            $this->displayAddForm();
            echo "<div>";
            echo "<div>";
            echo "<body>";
            echo "</body></html>";
        
        }
    }
    ?>

<script>
    // Lorsque le formulaire est soumis
    $(document).on('click', '#ajouterPartenaire', function(e) {
        e.preventDefault();
        const formData = new FormData();
        formData.append('categoriePartenaireId', $("#categoriePartenaireId").val());
        formData.append('villePartenaireId', $("#villePartenaireId").val());
        formData.append('nom', $("#nom").val());
        formData.append('lieu', $("#lieu").val());
        formData.append('tel', $("#tel").val());
        formData.append('email', $("#email").val());
        formData.append('description', $("#description").val());
        formData.append('text', $("#text").val());
        formData.append('action', "saveNewPartenaire");

        if ($("#image")[0].files.length > 0) {
            formData.append('image', $("#image")[0].files[0]);
        }

        if ($("#logo")[0].files.length > 0) {
            formData.append('logo', $("#logo")[0].files[0]);
        }

        const alert = $("#alertAddMessage");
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
    $(document).on('click', '#annulerAjout', function(e) {
        window.location.href = '/GestionAssociation/admin/partenaire';
    });
// });
</script>

