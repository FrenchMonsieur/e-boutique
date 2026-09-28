<?php
/*
    ============================================================
    FICHIER : productController.php
    RÔLE DU FICHIER :
    Ce sous-contrôleur gère uniquement tout ce qui concerne
    les produits de la boutique.

    CE QU'IL DOIT FAIRE :
    - afficher la liste des produits
    - afficher le formulaire d'ajout
    - traiter l'ajout d'un produit
    - gérer le tri des produits

    IMPORTANT :
    Ce fichier ne doit pas gérer la connexion ou l'inscription.
    Il doit rester centré sur les produits.
    ============================================================
*/

/*
    On charge la connexion à la base de données.
*/
require_once 'config/database.php';

/*
    On charge le modèle pour accéder aux fonctions
    liées aux produits et aux catégories.
*/
require_once 'models/productModel.php';


// ============================================================
// DETECTION D’UNE SOUMISSION DE FORMULAIRE
// ============================================================
// Si la requête est en POST, cela signifie qu'un formulaire
// produit a été envoyé. Sinon, on est dans un affichage GET.

$submitted = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submitted = true;
}

/*
    Variable qui servira à afficher un message d'erreur
    dans les vues si un problème survient.
*/
$errorMessage = '';

/*
    Cette variable contiendra le chemin final de l'image.
    Si aucune image n'est envoyée, elle restera à null.
*/
$final_value_img = null;


/*
    --------------------------------------------------------
    GESTION DES ACTIONS EN POST
    --------------------------------------------------------
    Ici, on traite les formulaires liés aux produits :
    ajout d'article et tri de l'affichage.
*/
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'detail') {
        if (isset($_SESSION['user'])) {
            $id_prod = (int) $_POST['id_prod'];
            $prod_id = takeproduct($pdo, $id_prod);
            $prod_detail = $prod_id;
            // $prod_taxe = $prod_detail['prix'] × 20 / 100
            require_once 'view/products/detail.php';
            exit();
        } else {
            /*
                Si un visiteur non connecté tente d'accéder
                à détail, on le redirige vers la connexion.
            */
            header('Location: index.php?action=showLogin');
            exit();
        }
    } elseif ($_POST['action'] == 'add_product') {

        /*
            L'ajout de produit est réservé aux dealers connectés.
        */
        if (isset($_SESSION['dealers'])) {
            /*
                On récupère les données envoyées par le formulaire.
            */
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);
            $file_img = $_FILES['file_img'];
            $categories = (int) $_POST['categories'];
            $prix = (float) $_POST['prix'];
            $quantity = (int) $_POST['quantity'];
            $dealer_name = $_SESSION['dealers']['company_name'];

            // truc

            /*
                Si aucune image n'a été envoyée,
                on laisse la valeur à null.
            */
            if ($_FILES['file_img']['size'] === 0) {
                $file_img = null;
            }

            //Assigner la valeur du tableau associatif aux variables
            $file_name_img = $_FILES['file_img']['name'];
            $file_tmp_name_img = $_FILES['file_img']['tmp_name'];
            $file_size_img = $_FILES['file_img']['size']; // est en octets
            $file_error_img = $_FILES['file_img']['error'];
            $file_type_img = $_FILES['file_img']['type'];
            $file_path_img = $_FILES['file_img']['full_path'];

            /*
                On vérifie que les champs obligatoires sont corrects
                avant d'insérer le produit.
            */
            if ($name != '' && $description != '' && !empty($prix) && $categories !== 0 && $quantity >= 0) {
                if (is_null($file_img) === true) {
                    /*
                        S'il n'y a pas d'image, on insère simplement
                        le produit avec image_path à null.
                    */
                    addproduct($pdo, $categories, $dealer_name, $name, $description, $prix, $quantity, $final_value_img);
                    /*
                        Puis on redirige vers l'accueil.
                    */
                    header('Location: index.php');
                    exit();
                } elseif (is_null($file_img) === false) {

                    // Extraction de l’extension du fichier
                    $arr_img = explode('.', $file_name_img);
                    $ext_img = end($arr_img);
                    $ext_img = strtolower($ext_img);
                    $n_img = strlen($ext_img);
                    $name_img = substr($file_name_img, 0, -$n_img - 1);
                    $unique_name_img = $name_img . " " . uniqid('+', false) . "." . $ext_img;
                    $path_img = 'uploads/' . trim($unique_name_img);
                    $files_exts_img = array('png', 'jpeg', 'jpg', 'webp');
                    $final_value_img = $path_img;

                    if (in_array($ext_img, $files_exts_img)) {
                        if ($file_error_img === 0) {
                            if (($file_size_img / 1024) < 2048) { // convertis en Ko et limite a environ 2 Mo
                                move_uploaded_file($file_tmp_name_img, $path_img);
                            } elseif (($file_size_img / 1024) > 2048) {
                                $errorMessage = "fichier trop gros";
                                $cat_nam_id = categories_name_id($pdo);
                                require_once 'view/products/add.php';
                                exit();
                            }
                        } elseif (move_uploaded_file($file_tmp_name_img, $path_img) === false) {
                            $errorMessage = "il y a une erreur dans le fichier de téléchargement";
                            $cat_nam_id = categories_name_id($pdo);
                            require_once 'view/products/add.php';
                            exit();
                        }
                    } elseif (in_array($ext_img, $files_exts_img) === false) {
                        $errorMessage = "ce type de fichier n'est pas accepté";
                        $cat_nam_id = categories_name_id($pdo);
                        require_once 'view/products/add.php';
                        exit();
                    }
                    /*
                        Si le fichier est valide, on insère le produit
                        avec le chemin de l'image en base.
                    */
                    addproduct($pdo, $categories, $dealer_name, $name, $description, $prix, $quantity, $final_value_img);
                    /*
                        Puis on redirige vers l'accueil.
                    */
                    header('Location: index.php');
                    exit();
                }
            } elseif ($name === '') {
                $errorMessage = "le produit doit avoir un nom";
                $cat_nam_id = categories_name_id($pdo);
                require_once 'view/products/add.php';
                exit();
            } elseif ($description === '') {
                $errorMessage = "le produit doit avoir une description";
                $cat_nam_id = categories_name_id($pdo);
                require_once 'view/products/add.php';
                exit();
            } elseif ($categories === 0) {
                $errorMessage = "le produit doit faire partie d'une catégorie";
                $cat_nam_id = categories_name_id($pdo);
                require_once 'view/products/add.php';
                exit();
            } elseif ($quantity < 0) {
                $errorMessage = "le produit a besoin d'une quantité";
                $cat_nam_id = categories_name_id($pdo);
                require_once 'view/products/add.php';
                exit();
            } elseif ($prix < 0.99) {
                $errorMessage = "le produit à besoin d'un prix supérieure a 0";
                $cat_nam_id = categories_name_id($pdo);
                require_once 'view/products/add.php';
                exit();
            } else {
                /*
                    Si un cas non prévu survient dans la validation,
                    on réaffiche le formulaire avec une erreur générique.
                */
                $errorMessage = "veuillez remplir tous les champs possedant un '*'";
                $cat_nam_id = categories_name_id($pdo);
                require_once 'view/products/add.php';
                exit();
            }
        } else {
            /*
                Si aucun dealer n'est connecté,
                on renvoie vers la page de connexion.
            */
            header('Location: index.php?action=showLogin');
            exit();
        }
    } elseif ($_POST['action'] == 'sort_new') {
        /*
            Trie la liste des produits du plus récent
            vers le plus ancien puis affiche la vue catalogue.
        */
        $all_products = sortnew($pdo);
        require_once 'view/products/show.php';
        exit();
    } elseif ($_POST['action'] == 'sort_old') {
        /*
            Trie la liste des produits du plus ancien
            vers le plus récent puis affiche la vue catalogue.
        */
        $all_products = sortold($pdo);
        require_once 'view/products/show.php';
        exit();
    }
    /*
        --------------------------------------------------------
        GESTION DES ACTIONS EN GET
        --------------------------------------------------------
        Ici, on gère l'affichage du formulaire d'ajout
        et l'affichage standard du catalogue.
    */
} elseif (isset($_GET['action'])) {
    if ($_GET['action'] == 'add') {
        if (isset($_SESSION['dealers'])) {
            /*
                Pour afficher le formulaire d'ajout,
                on récupère la liste des catégories.
            */
            $cat_nam_id = categories_name_id($pdo);
            require_once 'view/products/add.php';
            exit();
        } else {
            /*
                Si un visiteur non connecté tente d'accéder
                à l'ajout, on le redirige vers la connexion.
            */
            header('Location: index.php?action=showLogin');
            exit();
        }
    } else {
        /*
            Pour toute autre action GET qui arrive ici,
            on affiche simplement la liste complète des produits.
        */
        $all_products = getallproducts($pdo);
        require_once 'view/products/show.php';
    }
} else {
    /*
        Cas par défaut : aucune action particulière,
        on affiche la liste complète des produits.
    */
    $all_products = getallproducts($pdo);
    require_once 'view/products/show.php';
}
?>