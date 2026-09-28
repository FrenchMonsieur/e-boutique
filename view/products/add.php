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
<?php
if (isset($_SESSION['dealers'])) {
    ?>
    <main>
        <h2>Ajouter un nouvelle article</h2>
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
        ?>

        <form action="index.php" enctype="multipart/form-data" method="POST">
            <div>
                <label for="name">*nom :</label><br>
                <input type="text" id="name" name="name" required>
            </div>

            <br>

            <div>
                <label for="description">*Description :</label><br>
                <textarea id="description" name="description" rows="6" required></textarea>
            </div>

            <br>

            <div>
                <label for="file_img">image:</label><br>
                <input type="file" id="file_img" name="file_img" accept=".png">
            </div>

            <br>

            <div>
                <select id="categories" name="categories">
                    <label for="categories">*catégorie</label>
                    <option value="0">-- Sélectionner une catégorie --</option>
                    <?php foreach ($cat_nam_id as $cat) { ?>
                        <option value="<?php echo e($cat['id']); ?>">
                            <?php echo e($cat['nom']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <br>

            <div>
                <label for="prix">*prix:</label><br>
                <input type="number" id="prix" name="prix">
            </div>

            <br>

            <div>
                <label for="quantity">*quantity:</label><br>
                <input type="number" id="quantity" name="quantity">
            </div>

            <div>
                <button type="submit" name="action" value="add_product">ajouter</button>
            </div>
        </form>
    </main>

    <?php
    require_once 'view/partial/footer.php';
?>
<?php
} else {
    header('Location: index.php?action=showLogin');
    exit();
}
?>