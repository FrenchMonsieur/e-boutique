<?php
/*
    ============================================================
    FICHIER : authController.php
    RÔLE DU FICHIER :
    Ce sous-contrôleur gère uniquement tout ce qui concerne
    l'authentification et l'inscription.

    CE QU'IL DOIT FAIRE :
    - afficher le formulaire de connexion
    - afficher le formulaire d'inscription
    - traiter la connexion d'un user ou d'un dealer
    - traiter l'inscription d'un user
    - gérer la déconnexion

    IMPORTANT :
    Ce fichier ne doit pas afficher les vues produits.
    Son rôle est limité à l'authentification.
    ============================================================
*/

/*
    On charge la connexion à la base de données.
*/
require_once 'config/database.php';

/*
    On charge le modèle pour accéder aux fonctions utiles
    comme la recherche d'utilisateur ou l'insertion.
*/
require_once 'models/authModel.php';


// ============================================================
// DETECTION D’UNE SOUMISSION DE FORMULAIRE
// ============================================================
// Si la requête est en POST, cela signifie qu'un formulaire
// a été envoyé. Sinon, il s'agit d'un affichage simple en GET.

$submitted = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submitted = true;
}

/*
    Variable qui contiendra un message d'erreur à afficher
    dans la vue si un problème survient.
*/
$errorMessage = '';


/*
    Variable utilisée pour récupérer le code d'état
    renvoyé par la fonction d'insertion en base.
*/
$errors = null;

/*
    Cette variable servira à stocker le mot de passe hashé
    une fois toutes les validations terminées.
*/
$password_hash = "";

/*
    Cette variable indique si les données du formulaire
    sont valides dans leur ensemble.
*/
$is_valid = false;

/*
    ============================================================
    1. GESTION DES ACTIONS EN GET
    ============================================================
    Ici, on gère uniquement l'affichage des vues d'authentification
    et la déconnexion.
*/
if (isset($_GET['action'])) {

    /*
        Si l'utilisateur demande la page de connexion,
        on affiche simplement la vue login.php.
    */
    if ($_GET['action'] == 'showLogin') {
        require_once 'view/users/login.php';
        exit();
    }

    /*
        Si l'utilisateur demande la page d'inscription,
        on affiche la vue sign_in.php.
    */
    if ($_GET['action'] == 'showSign_in') {
        require_once 'view/users/sign_in.php';
        exit();
    }

    /*
        Si l'utilisateur demande la déconnexion,
        on vide puis détruit la session avant
        de revenir à l'accueil.
    */ else if ($_GET['action'] == 'logout') {

        /*
            On vide toutes les données enregistrées
            dans la session courante.
        */
        $_SESSION = [];

        /*
            On détruit complètement la session.
        */
        session_destroy();

        /*
            On redirige ensuite vers la page d'accueil.
        */
        header('Location: index.php');
        exit();
    }
}

/*
    ============================================================
    2. GESTION DES FORMULAIRES EN POST
    ============================================================
    Ici, on traite les données envoyées par les formulaires
    de connexion et d'inscription.
*/ elseif (isset($_POST['action'])) {

    /*
        --------------------------------------------------------
        TRAITEMENT DU FORMULAIRE DE CONNEXION
        --------------------------------------------------------
    */
    if ($_POST['action'] == 'login') {

        /*
            On récupère les champs du formulaire.
            trim() permet d'enlever les espaces inutiles.
        */
        $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
        $password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

        /*
            On recherche d'abord un user avec cet email.
        */
        $user = getUserByEmail($pdo, $email);

        /*
            On recherche ensuite un dealer avec ce même email.
        */
        $dealers = getDelealerByEmail($pdo, $email);

        /*
            Si un user a été trouvé, on vérifie
            si le mot de passe correspond.
        */
        if ($user) {

            /*
                On compare le mot de passe saisi
                avec le hash stocké en base.
            */
            if (password_verify($password, $user['password'])) {

                /*
                    Si tout est correct, on enregistre
                    les informations du user en session.
                */
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];

                /*
                    Puis on redirige vers l'accueil.
                */
                header('Location: index.php');
                exit();
            } else {
                /*
                    Si le mot de passe est faux,
                    on réaffiche le formulaire avec une erreur.
                */
                $errorMessage = 'Mot de passe ou email incorrect.';
                require_once 'view/users/login.php';
                exit();
            }
        }

        /*
            Si aucun user n'a été trouvé mais qu'un dealer existe,
            on vérifie son mot de passe.
        */
        if ($dealers) {

            /*
                On compare le mot de passe saisi
                avec le hash du dealer.
            */
            if (password_verify($password, $dealers['password'])) {

                /*
                    Si les identifiants sont bons,
                    on stocke le dealer en session.
                */
                $_SESSION['dealers'] = [
                    'id' => $dealers['id'],
                    'username' => $dealers['username'],
                    'company_name' => $dealers['company_name'],
                    'email' => $dealers['email'],
                    'role' => $dealers['role']
                ];

                /*
                    Puis on redirige vers l'accueil.
                */
                header('Location: index.php');
                exit();
            } else {
                /*
                    Si le mot de passe ne correspond pas,
                    on renvoie vers login avec un message d'erreur.
                */
                $errorMessage = 'Mot de passe ou email incorrect.';
                require_once 'view/users/login.php';
                exit();
            }
        } else {
            /*
                Si aucun compte n'a été trouvé avec cet email,
                on réaffiche le formulaire de connexion.
            */
            $errorMessage = "Mot de passe ou email incorrect.";
            require_once 'view/users/login.php';
            exit();
        }
    }
    /*
        --------------------------------------------------------
        TRAITEMENT DU FORMULAIRE D'INSCRIPTION
        --------------------------------------------------------
        Ici, on valide les données puis on crée
        un nouveau user si tout est correct.
    */ else if ($_POST['action'] == 'sign_in') {

        // --------------------------------------------------------
        // RECUPERATION DES DONNEES DU FORMULAIRE
        // --------------------------------------------------------

        $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
        $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
        $email_confirmation = isset($_POST["email_confirmation"]) ? trim($_POST["email_confirmation"]) : "";
        $password = isset($_POST["password"]) ? trim($_POST["password"]) : "";
        $password_confirmation = isset($_POST["password_confirmation"]) ? trim($_POST["password_confirmation"]) : "";

        // --------------------------------------------------------
        // VALIDATION DU USERNAME
        // --------------------------------------------------------

        if ($username === "") {
            $errorMessage = 'Le username ne doit pas être vide.';
            require_once 'view/users/sign_in.php';
            exit();
        } else if (mb_strlen($username) < 3) {
            $errorMessage = 'Le username doit faire plus de 3 character.';
            require_once 'view/users/sign_in.php';
            exit();
        }

        // --------------------------------------------------------
        // VALIDATION DE L'EMAIL
        // --------------------------------------------------------

        if ($email === "") {
            $errorMessage = 'L’adresse email ne doit pas être vide.';
            require_once 'view/users/sign_in.php';
            exit();
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage = 'Le format de l’adresse email n’est pas valide.';
            require_once 'view/users/sign_in.php';
            exit();
        }

        // --------------------------------------------------------
        // VALIDATION DE LA CONFIRMATION D'EMAIL
        // --------------------------------------------------------

        if ($email_confirmation === "") {
            $errorMessage = 'L’adresse email ne doit pas être vide.';
            require_once 'view/users/sign_in.php';
            exit();
        } else if ($email_confirmation !== $email) {
            $errorMessage = 'L’adresse email ne correspond pas.';
            require_once 'view/users/sign_in.php';
            exit();
        }

        // --------------------------------------------------------
        // VALIDATION DU MOT DE PASSE
        // --------------------------------------------------------

        $str = "/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{15,}$/";
        if ($password === "") {
            $errorMessage = 'le password ne doit pas être vide.';
            require_once 'view/users/sign_in.php';
            exit();
        } else if (mb_strlen($password) < 15) {
            $errorMessage = 'Le password doit contenir au moins 15 caractères.';
            require_once 'view/users/sign_in.php';
            exit();
        } else if (!preg_match($str, $password)) {
            $errorMessage = 'Le mot de passe doit contenir un character spéciale, une majuscule, une miniscule et un chiffre';
            require_once 'view/users/sign_in.php';
            exit();
        }

        // --------------------------------------------------------
        // VALIDATION DE LA CONFIRMATION DU MOT DE PASSE
        // --------------------------------------------------------

        if ($password_confirmation === "") {
            $errorMessage = 'le mot de passe ne doit pas être vide.';
            require_once 'view/users/sign_in.php';
            exit();
        } else if ($password_confirmation !== $password) {
            $errorMessage = 'le mot de passe ne correspond pas.';
            require_once 'view/users/sign_in.php';
            exit();
        }

        // --------------------------------------------------------
        // VALIDATION GLOBALE DU FORMULAIRE
        // --------------------------------------------------------

        if ($errorMessage === '') {
            $is_valid = true;
        } else {
            $is_valid = false;
        }

        // ============================================================
        // HACHAGE DU MOT DE PASSE
        // ============================================================
        // Si toutes les validations sont passées, on hash
        // le mot de passe avant insertion en base.

        if ($is_valid === true) {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
        }

        // --------------------------------------------------------
        // INSERTION EN BASE SI LE FORMULAIRE EST VALIDE
        // --------------------------------------------------------

        if ($is_valid === true) {

            /*
                On appelle la fonction du modèle pour créer
                un nouveau user dans la base.
            */
            $newuser = insertnewusers($is_valid, $pdo, $username, $email, $password_hash, $errors);

            $is_valid = false;
            if ($newuser === 0) {
                header('Location: index.php?action=showLogin');
                exit();
            } elseif ($newuser === 2) {

                $errorMessage = "Une erreur est survenue lors de l’enregistrement en base.";
                require_once 'view/users/sign_in.php';
                exit();
            } elseif ($newuser === 1) {

                $errorMessage = "Cet email est déjà utilisé. Utiliser une autre adresse email.";
                require_once 'view/users/sign_in.php';
                exit();
            }
        }
    }
}
?>