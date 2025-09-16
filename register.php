<?php
session_start();

include "utils/tools.php";
include "env.php";
include "utils/bdd.php";
include "model/user.php";

$message = register();

function register(): string
{
    //test si le formulaire est soumis
    if (isset($_POST["submit"])) {
        //test si les champs sont tous remplis
        if (!empty($_POST["firstname"]) && !empty($_POST["lastname"]) && !empty($_POST["email"]) && !empty($_POST["password"])) {
            //nettoyage
            $firstname = sanitize($_POST["firstname"]);
            $lastname = sanitize($_POST["lastname"]);
            $email = sanitize($_POST["email"]);
            $password = sanitize($_POST["password"]);
            //test si le compte n'existe pas déjà
            if (!isUserExistByEmail($email)) {
                //hash du password
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $user = [];
                $user["firstname"] = $firstname;
                $user["lastname"] = $lastname;
                $user["email"] = $email;
                $user["password"] = $hash;
                //sauvegarde du compte en BDD
                saveUser($user);
                return "le compte " . $email . " a été ajouté en BDD";
            } else {
                return "Le compte existe déja";
            }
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
    <title>s'inscrire</title>
</head>

<body>
    <header>
        <?php include "navbar.php"; ?>
    </header>
    <main>
        <form action="" method="post" enctype="multipart/form-data">
            <h2>S'inscrire</h2>
            <input type="text" name="firstname" placeholder=" saisir votre prénom" required>
            <input type="text" name="lastname" placeholder=" saisir votre nom" required>
            <input type="email" name="email" placeholder=" saisir votre mail" required>
            <input type="password" name="password" placeholder=" saisir votre mot de passe" required>
            <input type="submit" name="submit" value="inscription" class="submitButton">
            <p class="error"><?= $message ?? "" ?></p>
        </form>
    </main>
</body>

</html>