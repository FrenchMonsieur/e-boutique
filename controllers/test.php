<?php
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'add_to_cart') {
        $product_id = $_POST['id_prod_detail'];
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
                $find = findcartproduct($pdo, $product_id, $cart_id);
                if ($find === false) {
                    $quantity = takeproduct($pdo, $product_id);
                    if ($quantity['quantity'] > 0) {
                        insertintocart($pdo, $cart_id, $product_id);
                        removeproductfromstock($pdo, $product_id);
                        $cart_id = $user_cart['id'];
                        $cart = selectcartproduct($pdo, $cart_id);
                        $cart_product = $cart;
                    } else {
                        $errorMessage = "les stocks pour ce produit sont vide";
                        require_once 'view/products/cart.php';
                        exit();
                    }
                } else {
                    $quantity = takeproduct($pdo, $product_id);
                    if ($quantity['quantity'] > 0) {
                        updateproductcart($pdo, $cart_id, $product_id);
                        removeproductfromstock($pdo, $product_id);
                        $cart_id = $user_cart['id'];
                        $cart = selectcartproduct($pdo, $cart_id);
                        $cart_product = $cart;
                    } else {
                        $errorMessage = "les stocks pour ce produit sont vide";
                        require_once 'view/products/cart.php';
                        exit();
                    }
                }
                require_once 'view/products/cart.php';
                exit();
            }
        } elseif ($user_cart['id']) {
            $cart_id = $user_cart['id'];
            $find = findcartproduct($pdo, $product_id, $cart_id);
            if ($find === false) {
                $quantity = takeproduct($pdo, $product_id);
                if ($quantity['quantity'] > 0) {
                    insertintocart($pdo, $cart_id, $product_id);
                    removeproductfromstock($pdo, $product_id);
                    $cart_id = $user_cart['id'];
                    $cart = selectcartproduct($pdo, $cart_id);
                    $cart_product = $cart;
                    require_once 'view/products/cart.php';
                    exit();
                } else {
                    $errorMessage = "les stocks pour ce produit sont vide";
                    require_once 'view/products/cart.php';
                    exit();
                }
            } elseif ($find !== false) {
                $quantity = takeproduct($pdo, $product_id);
                if ($quantity['quantity'] > 0) {
                    $update = updateproductcart($pdo, $cart_id, $product_id);
                    if ($update !== false) {
                        removeproductfromstock($pdo, $product_id);
                        $cart_id = $user_cart['id'];
                        $cart = selectcartproduct($pdo, $cart_id);
                        $cart_product = $cart;
                        require_once 'view/products/cart.php';
                        exit();
                    } elseif ($update === false) {
                        $errorMessage = "il y a une erreur à l'ajout du produit au panier";
                        require_once 'view/products/cart.php';
                        exit();
                    }
                } else {
                    $errorMessage = "les stocks pour ce produit sont vide";
                    require_once 'view/products/cart.php';
                    exit();
                }
            }
        } else {
            require_once 'view/products/cart.php';
            exit();
        }
    } else {
        header('Location: index.php?action=showLogin');
        exit();
    }
}
?>