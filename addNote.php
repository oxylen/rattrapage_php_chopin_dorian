<?php
session_start();

include "utils/tools.php";
include "env.php";
include "utils/bdd.php";
include "model/note.php";

$message = addNote();

function addNote(): string
{
    //test si l'utilisateur n'est pas connecté
    if (!isset($_SESSION["connected"])) {
        header("Location: index.php");
    }

    //test si le formulaire est soumis
    if (isset($_POST["submit"])) {
        //test si les champs sont remplis
        if (!empty($_POST["title"]) && !empty($_POST["content"])) {
            //récupération du user depuis la session
            $idUser = sanitize($_SESSION["idUser"]);
            //nettoyage des données
            $title = sanitize($_POST["title"]);
            $content = sanitize($_POST["content"]);
            //tableau de la note
            $note = [];
            $note["title"] = $title;
            $note["content"] = $content;
            $note["idUser"] = $idUser;
            //appel de la méthode pour ajouter une note
            saveNote($note);
            return "La note a été ajoutée en BDD";
        } else {
            return "Veuillez remplir tous les champs du formulaire";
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
    <title>Ajouter une note</title>
</head>

<body>
    <header>
        <?php include "navbar.php"; ?>
    </header>
    <main>
        <form action="" method="post" enctype="multipart/form-data">
            <h2>Ajouter une note</h2>
            <p class="error"><?= $message ?? "" ?></p>
            <input type="text" name="title" placeholder=" saisir le titre" required>
            <textarea name="content" placeholder=" saisir le contenu" required></textarea>
            <input type="submit" value="Ajouter" name="submit" class="submitButton">
        </form>
    </main>
</body>

</html>