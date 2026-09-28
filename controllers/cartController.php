<?php
/*
    ============================================================
    FICHIER : postControllers.php
    RÔLE DU FICHIER :
    Ce fichier joue le rôle de contrôleur principal.

    CE QUE CE FICHIER VA FAIRE :
    - Charger la connexion à la base
    - Charger les fonctions du modèle
    - Gérer les actions de l'utilisateur
    - Afficher la bonne vue au bon moment

    IMPORTANT :
    Le contrôleur organise le travail.
    Il ne doit pas contenir tout le HTML, et il ne doit pas
    contenir directement toute la logique SQL.

    ANALOGIE :
    Si l'application était un restaurant, ce fichier serait
    le serveur. Il reçoit la demande du client, va en cuisine,
    récupère le résultat, puis l'apporte à la bonne table.
    ============================================================
*/

/*
    On charge la connexion à la base de données.
*/
require_once 'config/database.php';

/*
    On charge le modèle.
*/
require_once 'models/cartModel.php';

$cart_product = [];

$cart_cost = [];

$errorMessage = '';
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'cart') {
        if (isset($_SESSION['user'])) {
            $user_id = $_SESSION['user']['id'];
            $user_cart = findusercart($pdo, $user_id);
            if ($user_cart === false) {
                createcart($pdo, $user_id);
                $user_cart = findusercart($pdo, $user_id);
                if ($user_cart === false) {
                    $errorMessage = "il y a une erreur à la création du panier";
                    require_once 'view/products/cart.php';
                    exit();
                } else {
                    $cart_id = $user_cart['id'];
                    $cart_cost = selectcost($pdo, $cart_id);
                    require_once 'view/products/cart.php';
                    exit();
                }
            } elseif ($user_cart['id']) {
                $cart_id = $user_cart['id'];
                $cart = selectcartproduct($pdo, $cart_id);
                $cart_product = $cart;
                $cart_cost = selectcost($pdo, $cart_id);
                require_once 'view/products/cart.php';
                exit();
            }
        } else {
            header('Location: index.php?action=showLogin');
            exit();
        }
    }
}
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'add_to_cart') {
        if (isset($_SESSION['user'])) {
            $product_id = $_POST['id_prod_detail'];
            $user_id = $_SESSION['user']['id'];
            $user_cart = findusercart($pdo, $user_id);
            if ($user_cart === false) {
                createcart($pdo, $user_id);
                $user_cart = findusercart($pdo, $user_id);
                $quantity = takeproduct($pdo, $product_id);
                if ($quantity['quantity'] > 0) {
                    if ($user_cart === false) {
                        $errorMessage = "il y a une erreur à la création du panier";
                    } else {
                        $cart_id = $user_cart['id'];
                        $find = findcartproduct($pdo, $product_id, $cart_id);
                        if ($find === false) {
                            insertintocart($pdo, $cart_id, $product_id);
                        } else {
                            updateproductcart($pdo, $cart_id, $product_id);
                        }
                        $cart_id = $user_cart['id'];
                        $cart = selectcartproduct($pdo, $cart_id);
                        $cart_product = $cart;
                        removeproductfromstock($pdo, $product_id);
                        $cart_cost = selectcost($pdo, $cart_id);
                        require_once 'view/products/cart.php';
                        exit();
                    }
                } else {
                    $errorMessage = "les stocks pour ce produit sont vide";
                    require_once 'view/products/cart.php';
                    exit();
                }
            } elseif ($user_cart['id']) {
                $cart_id = $user_cart['id'];
                $find = findcartproduct($pdo, $product_id, $cart_id);
                $quantity = takeproduct($pdo, $product_id);
                if ($quantity['quantity'] > 0) {
                    if ($find === false) {
                        insertintocart($pdo, $cart_id, $product_id);
                        removeproductfromstock($pdo, $product_id);
                        $cart_id = $user_cart['id'];
                        $cart = selectcartproduct($pdo, $cart_id);
                        $cart_product = $cart;
                        $cart_cost = selectcost($pdo, $cart_id);
                        require_once 'view/products/cart.php';
                        exit();
                    } elseif ($find !== false) {
                        $update = updateproductcart($pdo, $cart_id, $product_id);
                        if ($update !== false) {
                            removeproductfromstock($pdo, $product_id);
                            $cart_id = $user_cart['id'];
                            $cart = selectcartproduct($pdo, $cart_id);
                            $cart_product = $cart;
                            $cart_cost = selectcost($pdo, $cart_id);
                            require_once 'view/products/cart.php';
                            exit();
                        } elseif ($update === false) {
                            $errorMessage = "il y a une erreur à l'ajout du produit au panier";
                        }
                    }
                } else {
                    $errorMessage = "les stocks pour ce produit sont vide";
                    require_once 'view/products/cart.php';
                    exit();
                }
            } else {
                require_once 'view/products/cart.php';
                exit();
            }
        }
    } elseif ($_POST['action'] == 'delete') {
        if (isset($_SESSION['user'])) {
            $product_id = $_POST['id_prod'];
            $user_id = $_SESSION['user']['id'];
            $user_cart = findusercart($pdo, $user_id);
            $cart_id = $user_cart['id'];
            if ($user_cart['id']) {
                $find = findcartproduct($pdo, $product_id, $cart_id);
                if ($find !== false) {
                    if ($find['quantity'] > 1) {
                        $remove = removeproductcart($pdo, $cart_id, $product_id);
                        if ($remove === false) {
                            $errorMessage = "il y a une erreur à la suppresion du produit dans panier";
                        } else {
                            updateproductfromstock($pdo, $product_id);
                        }
                    } elseif ($find['quantity'] === 1) {
                        $remove = deleteproductfromcart($pdo, $product_id, $cart_id);
                        if ($remove === false) {
                            $errorMessage = "il y a une erreur à la suppresion du produit dans panier";
                        } else {
                            updateproductfromstock($pdo, $product_id);
                        }
                    }
                    $cart_product = selectcartproduct($pdo, $cart_id);
                    $cart_cost = selectcost($pdo, $cart_id);
                    require_once 'view/products/cart.php';
                    exit();
                } else{
                    $errorMessage = "le produit est introuvable dans le panier";
                    require_once 'view/products/cart.php';
                    exit();
                }
            } else {
                header('Location: index.php?action=showLogin');
                exit();
            }
        }
    } else {
        header('Location: index.php?action=showLogin');
        exit();
    }
}

?>