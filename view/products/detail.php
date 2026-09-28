<?php
/*
    ============================================================
    FICHIER : post.php
    RÔLE DU FICHIER :
    Cette vue affiche la liste des publications du blog.

    CE QUE CE FICHIER VA FAIRE :
    - Afficher le header
    - Parcourir les posts envoyés par le contrôleur
    - Afficher chaque publication
    - Afficher un message si aucun post n'existe

    IMPORTANT :
    Cette vue ne récupère pas les données elle-même.
    Elle se contente d'afficher ce qu'elle reçoit.

    ANALOGIE :
    Si l'application était un restaurant, cette vue
    serait l'assiette servie au client.
    ============================================================
*/

require_once 'view/partial/header.php';
?>

<?php var_dump($prod_detail) ?>

<main>
    <h2>détaile du produit</h2>

    <article>
        <h3><?php echo htmlspecialchars($prod_detail['nom']); ?></h3>

        <p class="meta">
            Publié le <?php echo htmlspecialchars($prod_detail['created_at']); ?>
        </p>

        <p>
            <?php echo nl2br(htmlspecialchars($prod_detail['description'])); ?>
        </p>

        <p>
            <?php echo nl2br(htmlspecialchars($prod_detail['prix'])); ?>€ 
        </p>

        <p>
            <?php echo nl2br(htmlspecialchars(number_format(($prod_detail['prix'] / 1.20), 2))); ?>€ hors taxe
        </p>

        <p>
            stock disponible :<?php echo nl2br(htmlspecialchars($prod_detail['quantity'])); ?>
        </p>

        <?php
        if ($prod_detail['image_path'] != null && $prod_detail['image_path'] != '') {
            ?>
            <img src="<?php echo htmlspecialchars($prod_detail['image_path']); ?>" alt="Image du produit">
            <?php
        }
        ?>

        <br>

        <form action="index.php" enctype="multipart/form-data" method="POST">

            <br>

            <div>
                <input type="hidden" name="id_prod_detail" id="id_prod_detail" value="<?= $prod_detail['id'] ?>" />
                <button type="submit" name="action" value="add_to_cart">ajouter au panier</button>
            </div>
        </form>
    </article>
    <?php
    ?>
</main>

<?php
require_once 'view/partial/footer.php';
?>