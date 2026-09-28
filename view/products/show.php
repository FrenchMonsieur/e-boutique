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

<main>
    <h2>Liste des produits</h2>
    <form action="index.php" method="POST">
        <div>
            <button type="submit" name="action" value="sort_new">trier : recent</button>
        </div>

        <br>

        <div>
            <button type="submit" name="action" value="sort_old">trier : ancien</button>
        </div>
    </form>

    <?php
    if (count($all_products) > 0) {

        /*
            On parcourt tous les posts.
        */
        foreach ($all_products as $products) {
            ?>
            <article>
                <form action="index.php" enctype="multipart/form-data" method="POST">

                    <h3><?php echo htmlspecialchars($products['nom']); ?></h3>

                    <p class="meta">
                        Publié le <?php echo htmlspecialchars($products['created_at']); ?>
                    </p>

                    <p>
                        <?php echo nl2br(htmlspecialchars(number_format(($products['prix'] / 1.20), 2))); ?>€ hors taxe
                    </p>

                    <p>
                        <?php echo nl2br(htmlspecialchars($products['prix'])); ?>€
                    </p>

                    <p>
                        stock disponible :<?php echo nl2br(htmlspecialchars($products['quantity'])); ?>
                    </p>

                    <?php
                    if ($products['image_path'] != null && $products['image_path'] != '') {
                        ?>
                        <img src="<?php echo htmlspecialchars($products['image_path']); ?>" alt="Image du produit">
                        <?php
                    }
                    ?>

                    <br>

                    <div>
                        <input type="hidden" name="id_prod" id="id_prod" value="<?= $products['id'] ?>" />
                        <button type="submit" name="action" value="detail">détail</button>
                    </div>

                </form>

            </article>
            <?php
        }

    } else {
        ?>
        <div class="empty-message">
            <p>Aucun produit n'est disponible pour le moment.</p>
        </div>
        <?php
    }
    ?>
</main>

<?php
require_once 'view/partial/footer.php';
?>