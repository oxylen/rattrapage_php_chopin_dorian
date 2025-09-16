<nav>
    <!-- Menu commun -->
    <a href="index.php" data-tooltip="Page Accueil" class="accueil">Accueil</a>   

    <!-- Menu connecté -->
    <?php if (isset($_SESSION["connected"])) :?>

        <a href="showAllNote.php" data-tooltip="Afficher la liste des notes">Liste des notes</a>
        <a href="addNote.php" data-tooltip="Ajouter une note">Ajouter une note</a>
        <a href="deconnexion.php" data-tooltip="Déconnexion">Se déconnecter</a>

    <!-- Menu déconnecté -->    
    <?php else : ?>

        <a href="register.php" data-tooltip="S'inscrire">Inscription</a>
        <a href="connexion.php" data-tooltip="Se connecter">Connexion</a>
    <?php endif ?>
</nav>