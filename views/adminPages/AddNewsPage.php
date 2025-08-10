<?php 
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/AdminComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/NewsController.php');

class AddNews {
    private $AdminComponents;
    private $newsctl;

    public function __construct()
    {
        $this->AdminComponents = new AdminComponents();   
        $this->newsctl = new NewsController();   
    }

    public function titre() 
    {
        echo '<h1 class="p-relative">Ajouter une News</h1>';
    }

    private function displayAddForm()
    {
        $categories = $this->newsctl->getCategories();
        
        echo '
        <div class="container m-20">
            <div id="alertAddNewsMessage" class="alert alert-danger d-none text-center"></div>
            <form id="add-news-form" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label for="image">Image</label>
                    <input type="file" id="imageNews" name="image" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label for="titre">Titre</label>
                    <input type="text" id="titreNews" name="titre" class="form-control" placeholder="Titre de la news">
                </div>
                <div class="form-group mb-3">
                    <label for="categorie">Catégorie</label>
                    <select name="categorie" class="form-control" id="categorieNewsId">
                        <option value="" selected disabled>Choisissez une catégorie</option>';
                        foreach ($categories as $categorie) {
                            echo "<option value='{$categorie['id_categorie_news']}'>{$categorie['titre']}</option>";
                        }
                    echo '
                    </select>
                <div class="form-group mb-3">
                    <label for="date_debut">Date de début</label>
                    <input type="date" id="date_debut" name="date_debut" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" id="date_fin" name="date_fin" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label for="description">Description</label>
                    <textarea id="descriptionNews" name="description" class="form-control" rows="3" placeholder="Description de la news"></textarea>
                </div>
                <div class="form-group mb-3">
                    <label for="text">Texte complet</label>
                    <textarea id="textNews" name="text" class="form-control" rows="3" placeholder="Texte complet de la news"></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success" id="ajouterNews">Ajouter</button>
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
        echo "</div></div></body></html>";
    }
}
?>
<script>
    $(document).ready(function() {
        $(document).on('click', '#ajouterNews', function(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('categorieNewsId', $("#categorieNewsId").val());
            formData.append('titre', $("#titreNews").val());
            const today = new Date().toISOString().split('T')[0];
            formData.append('date_creation', today);
            formData.append('date_debut', $("#date_debut").val());
            formData.append('date_fin', $("#date_fin").val());
            formData.append('description', $("#descriptionNews").val());
            formData.append('text', $("#textNews").val());
            formData.append('action', "saveNewNews");

            const file = $("#imageNews")[0].files[0];
            if (file) {
                console.log("Nom du fichier:", file.name);
                console.log("Chemin relatif du fichier:", file.name); 
            } else {
                console.log("Aucun fichier sélectionné");
            }

            if ($("#imageNews")[0].files.length > 0) {
                formData.append('image', file); 
            }

            const alert = $("#alertAddNewsMessage");
            $.ajax({
                url: '/GestionAssociation/views/pages/function.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    console.log("Réponse du serveur : ", response);
                    if (response.success) {
                        window.location.href = '/GestionAssociation/admin/news'; 
                    } else {
                        alert.removeClass("d-none").html(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert.removeClass("d-none").html(error);
                }
            }).fail(function(err) {
                alert.removeClass("d-none").html(err);
            });
        });

        // Annuler les modifications
        $(document).on('click', '#annulerAjout', function(e) {
            window.location.href = '/GestionAssociation/admin/news';
        });
    });
</script>
