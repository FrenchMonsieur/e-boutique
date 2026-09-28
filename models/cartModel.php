<?php
/*
    ============================================================
    FICHIER : cartModel.php
    RÔLE DU FICHIER :
    Ce modèle regroupe tout ce qui concerne le panier.

    CE QU'IL DOIT FAIRE :
    - retrouver le panier d'un utilisateur
    - récupérer les produits contenus dans un panier
    ============================================================
*/

/*
    ============================================================
    FONCTION : findusercart
    RÔLE :
    Retrouver le panier d'un utilisateur à partir de son id.
    ============================================================
*/
function findusercart($pdo, $user_id)
{
    $sql = "
        SELECT
            cart.id,
            cart.user_id,
            cart.created_at
        FROM cart
        INNER JOIN users ON cart.user_id = users.id
        WHERE cart.user_id = ?
        ORDER BY cart.created_at DESC;
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$user_id]);

    $findusercart = $statement->fetch(PDO::FETCH_ASSOC);
    return $findusercart;
}

/*
    ============================================================
    FONCTION : selectcartproduct
    RÔLE :
    Récupérer tous les produits d'un panier.
    ============================================================
*/
function selectcartproduct($pdo, $cart_id)
{
    $sql = "
        SELECT
            cart_items.id,
            cart_items.cart_id,
            cart_items.product_id,
            cart_items.quantity,
            cart_items.created_at,
            products.nom,
            products.description,
            products.prix,
            products.image_path
        FROM cart_items
        INNER JOIN products ON cart_items.product_id = products.id
        INNER JOIN cart ON cart_items.cart_id = cart.id
        WHERE cart_items.cart_id = ?
        ORDER BY cart_items.created_at DESC;
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$cart_id]);

    $cart_list = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $cart_list;
}

/*
    ============================================================
    FONCTION : selectcost
    RÔLE :
    Récupérer tous les produits d'un panier.
    ============================================================
*/
function selectcost($pdo, $cart_id)
{
    $sql = "
        SELECT
            products.prix,
            cart_items.quantity
        FROM cart_items
        INNER JOIN products ON cart_items.product_id = products.id
        WHERE cart_id = ?;
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$cart_id]);

    $cart_cost = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $cart_cost;
}

/*
    ============================================================
    FONCTION : takeproduct
    RÔLE :
    Récupérer un produits.
    ============================================================
*/
function takeproduct($pdo, $id_prod)
{
    $sql = "
        SELECT
        id,
        quantity
        FROM products
        WHERE id = ?;
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$id_prod]);

    $prod_quantity = $statement->fetch(PDO::FETCH_ASSOC);
    return $prod_quantity;
}

/*
    ============================================================
    FONCTION : createcart
    RÔLE :
    Créer un panier.
    ============================================================
*/
function createcart($pdo, $user_id)
{
    $sql = "
        INSERT INTO cart(
            user_id)
        VALUES (?);
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$user_id]);
}

/*
    ============================================================
    FONCTION : insertintocart
    RÔLE :
    Ajouter un article au panier.
    ============================================================
*/
function insertintocart($pdo, $cart_id, $product_id)
{
    $sql = "
        INSERT INTO cart_items(
            cart_id,
            product_id)
        VALUES (?, ?);
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$cart_id, $product_id]);
}

/*
    ============================================================
    FONCTION : findcartproduct
    RÔLE :
    Trouver un article dans le panier.
    ============================================================
*/
function findcartproduct($pdo, $product_id, $cart_id)
{
    $sql = "
        SELECT
            cart_items.id,
            cart_items.cart_id,
            cart_items.product_id,
            cart_items.quantity,
            cart_items.created_at,
            products.nom,
            products.description,
            products.prix,
            products.image_path
        FROM cart_items
        INNER JOIN products ON cart_items.product_id = products.id
        INNER JOIN cart ON cart_items.cart_id = cart.id
        WHERE cart_items.product_id = ? AND cart_items.cart_id = ?;
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$product_id, $cart_id]);

    $cart_check = $statement->fetch(PDO::FETCH_ASSOC);
    return $cart_check;
}

/*
    ============================================================
    FONCTION : updateproductcart
    RÔLE :
    Rajouter un article déja existant dans le panier.
    ============================================================
*/
function updateproductcart($pdo, $cart_id, $product_id)
{
    try {
        $sql = "
        UPDATE cart_items
        SET quantity = quantity + 1
        WHERE cart_id = ? AND product_id = ?;
    ";
        $statement = $pdo->prepare($sql);
        $statement->execute([$cart_id, $product_id]);
        $update = true;
        return $update;
    } catch (Exception $e) {
        $update = false;
        return $update;
    }
}

/*
    ============================================================
    FONCTION : updateproductcart
    RÔLE :
    Rajouter un article déja existant dans le panier.
    ============================================================
*/
function removeproductcart($pdo, $cart_id, $product_id)
{
    try {
        $sql = "
        UPDATE cart_items
        SET quantity = quantity - 1
        WHERE cart_id = ? AND product_id = ?;
    ";
        $statement = $pdo->prepare($sql);
        $statement->execute([$cart_id, $product_id]);
        $remove = true;
        return $remove;
    } catch (Exception $e) {
        $remove = false;
        return $remove;
    }
}

/*
    ============================================================
    FONCTION : deleteproductfromcart
    RÔLE :
    suprimer un article du panier.
    ============================================================
*/
function deleteproductfromcart($pdo, $product_id, $cart_id)
{
    try {
        $sql = "
        DELETE FROM cart_items
        WHERE product_id = ? AND cart_id = ?;
    ";

        $statement = $pdo->prepare($sql);
        $statement->execute([$product_id, $cart_id]);
        $remove = true;
        return $remove;
    } catch (Exception $e) {
        $remove = false;
        return $remove;
    }
}

/*
    ============================================================
    FONCTION : updateproductcart
    RÔLE :
    Retire un article déja existant dans le panier.
    ============================================================
*/
function removeproductfromstock($pdo, $product_id)
{
    try {
        $sql = "
        UPDATE products
        SET quantity = quantity - 1
        WHERE id = ?;
    ";
        $statement = $pdo->prepare($sql);
        $statement->execute([$product_id]);
        $update = true;
        return $update;
    } catch (Exception $e) {
        $update = false;
        return $update;
    }
}

/*
    ============================================================
    FONCTION : updateproductcart
    RÔLE :
    Retire un article déja existant dans le panier.
    ============================================================
*/
function updateproductfromstock($pdo, $product_id)
{
    try {
        $sql = "
        UPDATE products
        SET quantity = quantity + 1
        WHERE id = ?;
    ";
        $statement = $pdo->prepare($sql);
        $statement->execute([$product_id]);
        $update = true;
        return $update;
    } catch (Exception $e) {
        $update = false;
        return $update;
    }
}

/*
    ============================================================
    FONCTION : deleteproductfromcart
    RÔLE :
    suprimer un article du panier.
    ============================================================
*/
function deleteproduct($pdo, $product_id)
{
    $sql = "
        DELETE FROM cart_items
        WHERE cart_id = ?;
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$product_id]);
}
?>