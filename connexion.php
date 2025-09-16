<?php
session_start();

include "utils/tools.php";
include "env.php";
include "utils/bdd.php";
include "model/user.php";

$message = connexion();

function connexion() {
    //test si le formulaire est soumis
    if (isset($_POST["submit"])) {
        //test si les champs sont tous remplis
        if (!empty($_POST["email"]) && !empty($_POST["password"])) {
            //nettoyage
            $email = sanitize($_POST["email"]);
            $password = sanitize($_POST["password"]);
            //test si le compte existe
            if (isUserExistByEmail($email)) {
                //récupération du compte
                $user = findUserByEmail($email);
                //test si le mot de passe est valide
                if (password_verify($password, $user["password"])) {
                    //création de la session
                    $_SESSION["idUser"] = $user["idUser"];
                    $_SESSION["connected"] = true;
                    //redirection vers la page d'accueil connecté
                    header('Location: index.php');
                } 
            }
            return "Les informations de connexion sont incorrectes";
        } else {
            return "Veuillez remplir tous les champs de formulaire";
        }
    }
    return "";
}
?>


<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/style.css">
    <title>Connexion</title>
</head>

<body>
    <header>
        <?php include "navbar.php"; ?>
    </header>
    <main>
        <form action="" method="post">
            <h2>Se connecter</h2>
            <input type="email" name="email" placeholder=" saisir votre mail" required>
            <input type="password" name="password" placeholder=" saisir votre mot de passe" required>
            <input type="submit" name="submit" value="connexion" class="submitButton">
            <p class="error"><?=$message??""?></p>
        </form>
    </main>
</body>

</html>