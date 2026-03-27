<?php
require_once 'model.php';
function afficherPageArticles() {
    $get = filter_input_array(INPUT_GET, FILTER_SANITIZE_NUMBER_INT);
    
    if (isset($get)) {
        extract($get);
    }
    
    $categories = getCategories();
    if (isset($categorie)) {
        $articles = getArticlesByCategory($categorie); 
    } else {
        $articles = getArticlesByCategory(null); 
    }

    require 'view.php';
}
?>
