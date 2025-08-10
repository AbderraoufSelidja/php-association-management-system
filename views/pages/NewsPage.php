<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/controllers/NewsController.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/GestionAssociation/views/components/UserComponents.php');


class NewsPage {
    private $newsctl;
    private $UserComponents;
    public function __construct() {
        $this->UserComponents = new UserComponents();
        $this->newsctl = new NewsController();
    }

    public function displayNews() {
        $newsList = $this->newsctl->getAllNews();

        echo "<div class='news-container'>";
        foreach ($newsList as $news) {
            echo "<div class='news-card'>";
            echo "<img src='{$news['image']}' alt='{$news['titre']}' class='news-image'>";
            echo "<div class='news-content'>";
            echo "<h3>{$news['titre']}</h3>";
            echo "<p class='news-date'>Publié le : " . date("d M Y", strtotime($news['date_creation'])) . "</p>";
            echo "<p class='news-categorie'>Catégorie : {$news['categorie']}</p>";
            echo "<p class='news-debut'>Date de début : " . date("d M Y", strtotime($news['date_debut'])) . "</p>"; // Affichage de la date_debut
            echo "<p class='news-fin'>Date de fin : " . date("d M Y", strtotime($news['date_fin'])) . "</p>"; // Affichage de la date_fin
            echo "<p class='news-text'>{$news['text']}</p>";
            echo "</div>";
            echo "</div>";
        }
        echo "</div>";
    }

     // Générer la page complète
     public function getPage() {
        $this->UserComponents->Header();
        echo "<body style='background-color: #f1f5f9;'>";
        $this->UserComponents->NavBar();
        $this->UserComponents->Menu();
        
        $this->displayNews();
        $this->UserComponents->footer();
        echo "</body> </html>";
    }
}
