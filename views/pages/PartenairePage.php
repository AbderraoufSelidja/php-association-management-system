<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/PartenaireController.php');

class PartenairePage {
    private $partenairectl;   
    private $UserComponents; 

    public function __construct() {
        $this->UserComponents = new UserComponents();
        $this->partenairectl = new PartenaireController();
    }

// Générer la carte d'un partenaire
public function partenaireCard($partenaire) {
    $remises = $this->partenairectl->getRemise($partenaire['id_partenaire']);
    $avantages = $this->partenairectl->getAvantage($partenaire['id_partenaire']);

    $username = isset($_SESSION['user'])
    ? $_SESSION['user']
    : (isset($_SESSION['membre']) ? $_SESSION['membre'] : null);

        $idUser = $this->partenairectl->getIdUser($username);  // Récupérer l'ID de l'utilisateur

    // Vérifiez si ce partenaire est déjà favori de l'utilisateur
    $isFavori = $this->partenairectl->isFavori($idUser, $partenaire['id_partenaire']) ? 'fa-solid fa-star' : 'fa-regular fa-star'; 

    echo "
    <div class='partenaire-card position-relative' style='display: flex; flex-direction: column;'>
        <i class='{$isFavori} favorite-star position-absolute top-0 end-0 p-2' data-partenaire-id='{$partenaire['id_partenaire']}' data-user-id='{$idUser}' style='cursor: pointer; font-size: 2rem; color: #FFD700;'></i>
        <img src='{$partenaire['image']}' alt='{$partenaire['nom']}' class='card-img-top'>
        <div class='content p-3' style='flex: 1; display: flex; flex-direction: column;'>
            <h3>{$partenaire['nom']}</h3>
            <p class='ville'><span>Ville : </span>{$partenaire['ville']}</p>";

    // Afficher les remises
    echo "<h4>Remise :</h4><ul>";
    if (!empty($remises)) {
        foreach ($remises as $remise) {
            echo "<li>{$remise['description']}</li>";
        }
    } else {
        echo "<li>Aucune remise disponible</li>";
    }
    echo "</ul>";

    // Afficher les avantages
    echo "<h4>Avantage :</h4><ul>";
    if (!empty($avantages)) {
        foreach ($avantages as $avantage) {
            echo "<li>{$avantage['description']}</li>";
        }
    } else {
        echo "<li>Aucun avantage disponible</li>";
    }
    echo "</ul>";

    echo "
        <div class='d-flex justify-content-center' style='flex: 1; align-items: flex-end'>
            <a href='/GestionAssociation/partenaireDetails?id_partenaire={$partenaire['id_partenaire']}' class='btn btn-primary'>Voir les détails</a>
        </div>
        </div>
    </div>";
}




    // Générer les partenaires d'une section
    public function partenaireCardsByCategoryVille($categoryId, $villeId) {
        $partenaires = $this->partenairectl->getPartenaires($categoryId, $villeId);
        echo "<h1 class='p-relative title'>{$this->partenairectl->getCategoryName($categoryId)}</h1>";
        echo "<div class='sections-container'>";
        foreach ($partenaires as $partenaire) {
            $this->partenaireCard($partenaire);
        }
        echo "</div>";  
    }

    // Afficher les sections par catégorie, filtrées par ville si nécessaire
    public function pageSections($villeId = null) {
        $categories = $this->partenairectl->getCategories();
        foreach ($categories as $category) {
            $this->partenaireCardsByCategoryVille($category['id_categorie_partenaire'], $villeId);
        }
    }

    // Formulaire de filtres
    public function renderFilters() {
        $categories = $this->partenairectl->getCategories();
        $villes = $this->partenairectl->getVilles();

        echo "<form id='filter-form'>
            <select name='categorie'>
                <option value='' selected>Toutes les catégories</option>";
        foreach ($categories as $cat) {
            echo "<option value='{$cat['id_categorie_partenaire']}'>" . htmlspecialchars($cat['titre']) . "</option>";
        }
        echo "</select>
            <select name='ville'>
                <option value='' selected>Toutes les villes</option>";
        foreach ($villes as $villeItem) {
            echo "<option value='{$villeItem['id_ville']}'>{$villeItem['titre']}</option>";
        }
        echo "</select>
            <button type='submit'>Filtrer</button>
        </form>";
    }

    // Générer la page complète
    public function getPage() {
        // Vérifier si la requête est AJAX ou bien un chargement normal

        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
            $categorie = !empty($_GET['categorie']) ? $_GET['categorie'] : null;
            $ville = !empty($_GET['ville']) ? $_GET['ville'] : null;
            if (($categorie && $ville) || $categorie)  {
                // Filtrer par catégorie, et par ville si c'est définie
                $this->partenaireCardsByCategoryVille($categorie,$ville);
            } else if ($ville) {
            // Filtrer uniquement par ville, afficher les sections par catégorie (afficher tout les categories)
            $this->pageSections($ville);
            } else  {
            //Afficher tout les partenaire dans tout les sections par catégorie(pas de filtre)
            $this->pageSections();
        }
            exit; // On termine l'exécution pour éviter d'afficher le reste de la page
        }

        // Si la requête n'est pas AJAX, afficher la page complète
        $this->UserComponents->Header();
        echo "<body style='background-color: #f1f5f9;'>";
        $this->UserComponents->NavBar();
        $this->UserComponents->Menu();
        
        $this->renderFilters(); 
        // Conteneur qui va afficher les partenaires filtrés (mis à jour via AJAX)
        echo "<div id='partenaires-container' class='page-container'>";
        $this->pageSections();
        echo "</div>"; 
        $this->UserComponents->footer();
        echo "</body> </html>";
    }
}
?>

<!-- Script AJAX pour gérer le filtrage des partenaires au clic sur le bouton "Filtrer" -->
<script>
 $(document).ready(function() {
     $("#filter-form").on('submit', function(event) {
         event.preventDefault(); 

         // Récupérer les valeurs des filtres
         var categorie = $("select[name='categorie']").val();
         var ville = $("select[name='ville']").val();

         $.ajax({
             url: '/GestionAssociation/partenaire', 
            type: 'GET',
             data: { categorie: categorie, ville: ville }, 
            success: function(response) {
                console.log("Réponse du serveur:", response);
                // Mettre à jour le conteneur des partenaires avec la réponse
                 $('#partenaires-container').html(response);
             },
            error: function(xhr, status, error) {
                console.error("Erreur AJAX: " + error);
            }
        });
     });
});
</script>



<script>
    $(document).ready(function() {
        $('.favorite-star').on('click', function() {
            var idPartenaire = $(this).data('partenaire-id');
            var idUser = $(this).data('user-id');
            var icon = $(this);
            console.log(idPartenaire);
            console.log(idUser);
            
            if (icon.hasClass('fa-solid fa-star')) {
                icon.removeClass('fa-solid fa-star').addClass('fa-regular fa-star');
                
                // Effectuer une requête AJAX pour supprimer le favori
                $.ajax({
                    url: '/GestionAssociation/views/pages/function.php',
                    method: 'POST',
                    data: {
                        action: 'deleteFavoris', 
                        idPartenaire: idPartenaire,
                        idUser: idUser
                    },
                    success: function(response) {
                        console.log('Partenaire supprimé des favoris');
                    },
                    error: function() {
                        alert('Erreur lors de la suppression des favoris');
                    }
                });
            } else {
                icon.removeClass('fa-regular fa-star').addClass('fa-solid fa-star');
                
                $.ajax({
                    url: '/GestionAssociation/views/pages/function.php',
                    method: 'POST',
                    data: {
                        action: 'addFavoris', 
                        idPartenaire: idPartenaire,
                        idUser: idUser
                    },
                    success: function(response) {
                        console.log('Partenaire ajouté aux favoris');
                    },
                    error: function() {
                        alert('Erreur lors de l\'ajout aux favoris');
                    }
                });
            }
        });
    });
</script>
