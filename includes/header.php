<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MonSite</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>

    <a class="logo" href="#">
        MonSite
    </a>

    <div>

        <?php if(empty($_SESSION['utilisateur_id'])): ?>

            <a href="inscription.php">
                Inscription
            </a>

            <a href="connexion.php">
                Connexion
            </a>

        <?php else: ?>

            <span style="color:white; margin-right:15px;">

                Bonjour
                <?= htmlspecialchars($_SESSION['utilisateur_prenom']) ?>

            </span>

            <a href="accueil.php">
                Accueil
            </a>

            <a href="deconnexion.php">
                Déconnexion
            </a>

        <?php endif; ?>

    </div>

</nav>