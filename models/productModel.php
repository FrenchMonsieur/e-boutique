<?php
/*
    ============================================================
    FICHIER : productModel.php
    RÔLE DU FICHIER :
    Ce modèle regroupe tout ce qui concerne les produits
    et les catégories.

    CE QU'IL DOIT FAIRE :
    - récupérer tous les produits
    - récupérer les catégories
    - trier les produits
    - ajouter un produit
    - supprimer un produit
    ============================================================
*/

/*
    ============================================================
    FONCTION : getallproducts
    RÔLE :
    Récupérer tous les produits enregistrés dans la base.
    ============================================================
*/
function getallproducts($pdo)
{
    $sql = "
        SELECT
            products.id,
            products.nom,
            products.description,
            products.prix,
            products.quantity,
            products.image_path,
            products.created_at,
            products.updated_at
        FROM products
        INNER JOIN dealers ON products.dealer_name = dealers.company_name
        ORDER BY products.created_at DESC;
    ";

    $statement = $pdo->query($sql);
    $all_products = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $all_products;
}

/*
    ============================================================
    FONCTION : getallcategories
    RÔLE :
    Récupérer toutes les catégories.
    ============================================================
*/
function getallcategories($pdo)
{
    $sql = "
        SELECT
            categories.id,
            categories.nom,
            categories.description,
            categories.created_at
        FROM categories
        ORDER BY categories.created_at DESC;
    ";

    $statement = $pdo->query($sql);
    $categories = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $categories;
}

/*
    ============================================================
    FONCTION : categories_name_id
    RÔLE :
    Récupérer uniquement l'id et le nom des catégories.
    ============================================================
*/
function categories_name_id($pdo)
{
    $sql = "
        SELECT
            categories.id,
            categories.nom
        FROM categories
        ORDER BY categories.id ASC;
    ";

    $statement = $pdo->query($sql);
    $categories_name_id = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $categories_name_id;
}

/*
    ============================================================
    FONCTION : sortnew
    RÔLE :
    Trier les produits du plus récent au plus ancien.
    ============================================================
*/
function sortnew($pdo)
{
    $sql = "
        SELECT
            products.id,
            products.nom,
            products.description,
            products.prix,
            products.quantity,
            products.image_path,
            products.created_at
        FROM products
        ORDER BY products.created_at DESC;
    ";

    $statement = $pdo->query($sql);
    $products = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $products;
}

/*
    ============================================================
    FONCTION : sortold
    RÔLE :
    Trier les produits du plus ancien au plus récent.
    ============================================================
*/
function sortold($pdo)
{
    $sql = "
        SELECT
            products.id,
            products.nom,
            products.description,
            products.prix,
            products.quantity,
            products.image_path,
            products.created_at
        FROM products
        ORDER BY products.created_at ASC;
    ";

    $statement = $pdo->query($sql);
    $products = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $products;
}

/*
    ============================================================
    FONCTION : takeproduct
    RÔLE :
    Recuper le produits.
    ============================================================
*/
function takeproduct($pdo, $id_prod)
{
    $sql = "
        SELECT
            id,
            nom,
            description,
            prix,
            quantity,
            image_path,
            created_at
        FROM products
        WHERE id = ?;
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$id_prod]);
    $prod_id = $statement->fetch(PDO::FETCH_ASSOC);
    return $prod_id;
}

/*
    ============================================================
    FONCTION : addproduct
    RÔLE :
    Ajouter un nouveau produit dans la base.
    ============================================================
*/
function addproduct($pdo, $categorie_id, $dealer_name, $name, $description, $prix, $quantity, $final_value_img)
{
    $sql = "
        INSERT INTO products (category_id, dealer_name, nom, description, prix, quantity, image_path)
        VALUES (?, ?, ?, ?, ?, ?, ?);
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$categorie_id, $dealer_name, $name, $description, $prix, $quantity, $final_value_img]);
}

/*
    ============================================================
    FONCTION : deleteproduct
    RÔLE :
    Supprimer un produit de la base.
    ============================================================
*/
function deleteproduct($pdo, $products_id)
{
    $sql = "
        DELETE FROM products WHERE id = ?;
    ";

    $statement = $pdo->prepare($sql);
    $statement->execute([$products_id]);
}
?>