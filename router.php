<?php
/*
    On charge la connexion à la base de données.
    Cela permet d’avoir accès à $pdo dans les contrôleurs.
*/
require_once 'config/database.php';

/*
    On vérifie si la requête envoyée est de type POST.
    POST est utilisé quand un formulaire envoie des données au serveur.
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /*
        On vérifie qu’une action a bien été envoyée dans $_POST.
        Cette action sert à savoir quel traitement exécuter.
    */
    if (isset($_POST['action'])) {

        /*
            Si l’action vaut 'login',
            on charge le contrôleur d’authentification.
        */
        if ($_POST['action'] == 'login') {
            require_once 'controllers/authController.php';

            /*
                Si l’action vaut 'sign_in',
                on charge aussi le contrôleur d’authentification.
            */
        } elseif ($_POST['action'] == 'sign_in') {
            require_once 'controllers/authController.php';

            /*
                Si l’action vaut 'add_product',
                on charge le contrôleur des produits.
            */
        } elseif ($_POST['action'] == 'add_product') {
            require_once 'controllers/productController.php';

            /*
                Si l’action vaut 'sort_new',
                on charge le contrôleur des produits
                pour gérer le tri du plus récent au plus ancien.
            */
        } elseif ($_POST['action'] == 'sort_new') {
            require_once 'controllers/productController.php';

            /*
                Si l’action vaut 'sort_old',
                on charge le contrôleur des produits
                pour gérer le tri du plus ancien au plus récent.
            */
        } elseif ($_POST['action'] == 'sort_old') {
            require_once 'controllers/productController.php';
        }

        /*
            Si l’action vaut 'sort_old',
            on charge le contrôleur des produits
            pour gérer le tri du plus ancien au plus récent.
        */ elseif ($_POST['action'] == 'add_to_cart') {
            require_once 'controllers/cartController.php';
        } elseif ($_POST['action'] == 'detail') {
            require_once 'controllers/productController.php';
        } elseif ($_POST['action'] == 'delete') {
            require_once 'controllers/cartController.php';
        }
    }

    /*
        Si la requête n’est pas en POST, on vérifie si elle est en GET.
        GET est utilisé pour afficher une page ou demander une action via l’URL.
    */
} elseif ($_SERVER["REQUEST_METHOD"] === "GET") {

    /*
        On vérifie qu’une action a bien été envoyée dans $_GET.
    */
    if (isset($_GET['action'])) {

        /*
            Si l’action vaut 'cart',
            on charge le contrôleur du panier.
        */
        if ($_GET['action'] == 'cart') {
            require_once 'controllers/cartController.php';

            /*
                Si l’action vaut 'add',
                on charge le contrôleur des produits.
            */
        } elseif ($_GET['action'] == 'add') {
            require_once 'controllers/productController.php';

            /*
                Si l’action vaut 'showLogin',
                on charge le contrôleur d’authentification
                pour afficher la page de connexion.
            */
        } elseif ($_GET['action'] == 'showLogin') {
            require_once 'controllers/authController.php';

            /*
                Si l’action vaut 'showSign_in',
                on charge le contrôleur d’authentification
                pour afficher la page d’inscription.
            */
        } elseif ($_GET['action'] == 'showSign_in') {
            require_once 'controllers/authController.php';

            /*
                Si l’action vaut 'logout',
                on charge le contrôleur d’authentification
                pour gérer la déconnexion.
            */
        } elseif ($_GET['action'] == 'logout') {
            require_once 'controllers/authController.php';

            /*
            Si l’action vaut 'detail',
            on charge le contrôleur du produit
            pour gérer la page du détail.
            */
        }
    } else {
        require_once 'controllers/productController.php';
    }

    /*
        Si aucune action n’est présente dans l’URL,
        on charge par défaut le contrôleur des produits.
    */
} else {
    require_once 'controllers/productController.php';
}
?>