<?php

session_start();

require_once 'config/connexion.php';


// ───────── Protection de la page ─────────

if (empty($_SESSION['utilisateur_id'])) {

    header('Location: connexion.php');
    exit;
}


// ───────── Récupération utilisateur ─────────

$stmt = $pdo->prepare("
    SELECT prenom, email, date_inscription
    FROM utilisateurs
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $_SESSION['utilisateur_id']
]);

$user = $stmt->fetch();


// ───────── Vérification utilisateur ─────────

if (!$user) {

    session_destroy();

    header('Location: connexion.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Accueil - MonSite</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>


<nav>

    <a class="logo" href="#">
        MonSite
    </a>

    <div>

        <span style="color:#a8d8ea; margin-right:10px;">

            Bonjour,
            <?= htmlspecialchars($user['prenom']) ?> !

        </span>
        <a href="profil.php">Modifer mon profil</a>
        <a href="deconnexion.php">
            Se déconnecter
        </a>

    </div>

</nav>


<div class="welcome-box">

    <h1>
       FELICITATION VOUS ETES CONNECTÉ !
    </h1>

    <div style="margin:20px 0;">

    <img 
        src="image/(1) Instagram.jpg"
        alt="Photo profil"

        style="
            width:120px;
            height:120px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid #f3f1ff;
            box-shadow:0 5px 15px rgba(0,0,0,0.2);
        "
    >

</div>

    <div class="badge-email">

        <?= htmlspecialchars($user['email']) ?>

    </div>


    <p>

        Bonjour
        <strong>
            <?= htmlspecialchars($user['prenom']) ?>
        </strong>,

        vous êtes connecté avec succès.
        Vous avez accès à toutes les fonctionnalités de l'application.

    </p>


    <p style="color:#aaa; font-size:0.85rem;">

        Membre depuis le

        <?= date('d/m/Y', strtotime($user['date_inscription'])) ?>

    </p>


    <a
        href="deconnexion.php"
        class="btn"
        style="max-width:200px; display:inline-block;"
    >

        Se déconnecter

    </a>

</div>


</body>
</html>