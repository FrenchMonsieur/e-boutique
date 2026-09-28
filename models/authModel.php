<?php
/*
    ============================================================
    FICHIER : authModel.php
    RÔLE DU FICHIER :
    Ce modèle regroupe tout ce qui concerne
    l'authentification et l'inscription.

    CE QU'IL DOIT FAIRE :
    - rechercher un user par email
    - rechercher un dealer par email
    - insérer un nouvel utilisateur
    ============================================================
*/

/*
    ============================================================
    FONCTION : getUserByEmail
    RÔLE :
    Récupérer un utilisateur à partir de son email.
    ============================================================
*/
function getUserByEmail($pdo, $email)
{
    $sql = "SELECT * FROM users WHERE email = ?";

    $statement = $pdo->prepare($sql);
    $statement->execute([$email]);

    $user = $statement->fetch(PDO::FETCH_ASSOC);
    return $user;
}

/*
    ============================================================
    FONCTION : getDelealerByEmail
    RÔLE :
    Récupérer un dealer à partir de son email.
    ============================================================
*/
function getDelealerByEmail($pdo, $email)
{
    $sql = "SELECT * FROM dealers WHERE email = ?";

    $statement = $pdo->prepare($sql);
    $statement->execute([$email]);

    $dealers = $statement->fetch(PDO::FETCH_ASSOC);
    return $dealers;
}

/*
    ============================================================
    FONCTION : getdealerByEmail
    RÔLE :
    Récupérer un vendeur à partir de son email.
    ============================================================
*/
function getdealerByEmail($pdo, $email)
{
    $sql = "SELECT * FROM dealers WHERE email = ?";

    $statement = $pdo->prepare($sql);
    $statement->execute([$email]);

    $dealers = $statement->fetch(PDO::FETCH_ASSOC);
    return $dealers;
}

/*
    ============================================================
    FONCTION : insertnewusers
    RÔLE :
    Insérer un nouvel utilisateur si le formulaire est valide.
    ============================================================
*/
function insertnewusers($is_valid, $pdo, $username, $email, $password_hash, $errors)
{
    if ($is_valid === true) {
        $sql = "
            INSERT INTO users (username, email, password)
            VALUES (:username, :email, :password)
        ";

        try {
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":username" => $username,
                ":email" => $email,
                ":password" => $password_hash
            ]);

            $errors = 0;

        } catch (PDOException $e) {
            if (isset($e->errorInfo[0])) {
                if ($e->errorInfo[0] === "23000") {
                    $errors = 1;
                } else {
                    $errors = 2;
                }
            } else {
                $errors = 2;
            }
        }
    }

    return $errors;
}
?>