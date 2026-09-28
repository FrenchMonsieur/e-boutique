<?php
/*
    ============================================================
    FICHIER : create.php
    RÔLE DU FICHIER :
    Cette vue affiche le formulaire de création d'un post.

    CE QUE CE FICHIER VA FAIRE :
    - Afficher le header
    - Afficher un formulaire HTML
    - Envoyer les données au contrôleur

    IMPORTANT :
    Cette vue affiche le formulaire, mais elle ne traite
    pas le formulaire. Le traitement est fait dans le contrôleur.

    ANALOGIE :
    Si l'application était un restaurant, cette vue serait
    le bon de commande rempli par le client.
    ============================================================
*/

require_once 'view/partial/header.php';
?>


<main>
    <h2>Panier</h2>
    <?php
    /*
        Si un message d'erreur existe, on l'affiche.
    */
    if ($errorMessage != '') {
        ?>
        <div class="error-message">
            <p><?php echo htmlspecialchars($errorMessage); ?></p>
        </div>
        <?php
    }
    /*
        On vérifie s'il existe au moins un post.
    */
    if (count($cart_product) > 0) {

        /*
            On parcourt tous les posts.
        */
        foreach ($cart_product as $product) {
            ?>
            <article>
                <h3><?php echo htmlspecialchars($product['nom']); ?></h3>

                <p>
                    <?php echo nl2br(htmlspecialchars($product['prix'])); ?>€
                </p>

                <p>
                    <?php echo nl2br(htmlspecialchars(number_format(($product['prix'] / 1.20), 2))); ?>€ hors taxe
                </p>

                <p>
                    quantiter choissie :<?php echo nl2br(htmlspecialchars($product['quantity'])); ?>
                </p>

                <?php
                /*
                    Si une image existe, on l'affiche.
                    Cela prépare déjà l'évolution future vers l'ajout d'images.
                */
                if ($product['image_path'] != null && $product['image_path'] != '') {
                    ?>
                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="Image du produit">
                    <?php
                }
                ?>
                <form action="index.php" enctype="multipart/form-data" method="POST">
                    <div>
                        <input type="hidden" name="id_prod" id="id_prod" value="<?= $product['product_id'] ?>" />
                        <button type="submit" name="action" value="delete">suprimer</button>
                    </div>
                </form>
            </article>
            <?php
        }
        ?>
        <?php
        $total_cost = 0;
        foreach ($cart_cost as $cost) {
            $total_cost = $total_cost + $cost['quantity'] * $cost['prix'];
        }
        ?>
        <p>
            le prix total du panier :<?php echo nl2br(htmlspecialchars($total_cost)); ?>€
        </p>
        <?php

    } else {
        /*
            Si aucun post n'existe, on affiche un message.
        */
        ?>
        <div class="empty-message">
            <p>Le panier est vide.</p>
        </div>
        <?php
    }
    ?>
</main>


<?php
require_once 'view/partial/footer.php';
?>