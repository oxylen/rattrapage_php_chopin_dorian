<?php
session_start();

include "utils/tools.php";
include "env.php";
include "utils/bdd.php";
include "model/note.php";

if (!isset($_SESSION["connected"])) {
    header("Location: index.php");
}

$idUser = $_SESSION["idUser"];

$notes = findAllNote($idUser);

?>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/style.css">
    <title>Liste des notes</title>
</head>

<body>
    <header>
        <?php include "navbar.php"; ?>
    </header>
    <main>
        <h2>Liste des notes</h2>
        <table>
            <thead>
                <th>Titre :</th>
                <th>Contenu :</th>
                <th>Date de création :</th>
            </thead>
            
            <?php foreach ($notes as $note): ?>
                <tr>
                    <td>
                        <?= $note["title"] ?>
                    </td>
                    <td>
                        <?= $note["content"] ?>
                    </td>
                    <td>
                        <?= $note["created_at"] ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </table>
    </main>
</body>

</html>