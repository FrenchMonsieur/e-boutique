<?php
/*
    ============================================================
    FICHIER : sign_in.php
    RÔLE DU FICHIER :
    Cette vue affiche le formulaire d'Inscription.

    CE QUE CE FICHIER VA FAIRE :
    - Afficher le header
    - Afficher un formulaire d'Inscription
    - Afficher un message d'erreur si nécessaire

    IMPORTANT :

    ANALOGIE :
    ============================================================
*/

require_once 'view/partial/header.php';
?>

<main>
    <h2>Inscription</h2>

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

    <form action="index.php" method="POST">
        <div class="champ">
            <label for="username">name :</label>
            <input id="username" type="text" name="username" placeholder="Ex : Dupont">
        </div>

        <br>

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" placeholder="Ex : alice@mail.com">
        </div>

        <br>

        <div>
            <label for="email_confirmation">Confirmation email :</label>
            <input id="email_confirmation" type="email" name="email_confirmation" placeholder="Ex : alice@mail.com">
        </div>

        <div>
            <label for="password">Mot de passe :</label>
            <input id="password" type="password" name="password" placeholder="Ex : MonPasswordUltra9*">
        </div>

        <br>

        <div>
            <label for="password_confirmation">Confirmation mot de passe :</label>
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ex : MonPasswordUltra9*">
        </div>

        <div>
            <button type="submit" name="action" value="sign_in">S'inscrire</button>
        </div>
    </form>
</main>

<?php
require_once 'view/partial/footer.php';
?>