<?php
session_start();
require_once 'config/connexion.php';

/*
|--------------------------------------------------------------------------
| Vérifie si l'utilisateur est connecté
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| Récupération des informations utilisateur
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT prenom, photo_profil
    FROM utilisateurs
    WHERE id = :id
");

$stmt->execute([
    ':id' => $_SESSION['utilisateur_id']
]);

$user = $stmt->fetch();

/*
|--------------------------------------------------------------------------
| Traitement du formulaire
|--------------------------------------------------------------------------
*/

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nouveau_prenom = trim($_POST['prenom']);

  

    $photo = $user['photo_profil'];

    if (!empty($_FILES['photo']['name'])) {

        $photo = time() . '_' . $_FILES['photo']['name'];

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            'uploads/' . $photo
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Mise à jour utilisateur
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        UPDATE utilisateurs
        SET prenom = :prenom,
            photo_profil = :photo
        WHERE id = :id
    ");

    $stmt->execute([
        ':prenom' => $nouveau_prenom,
        ':photo' => $photo,
        ':id' => $_SESSION['utilisateur_id'],
    ]);

    /*
    |--------------------------------------------------------------------------
    | Actualisation des données
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        SELECT prenom, photo_profil
        FROM utilisateurs
        WHERE id = :id
    ");

    $stmt->execute([
        ':id' => $_SESSION['utilisateur_id']
    ]);

    $user = $stmt->fetch();

    $message = "Profil modifié avec succès ✔";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier profil</title>

    <style>
     
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f0f0f,#1c1c1c);
}

.profile-box{
    width:420px;
    background:#111111;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(255,255,255,0.05);
    border:1px solid #2a2a2a;
    animation:fade 0.5s ease;
}

@keyframes fade{
    from{
        opacity:0;
        transform:translateY(20px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

.profile-photo{
    width:110px;
    height:110px;
    border-radius:50%;
    overflow:hidden;
    margin:0 auto 20px;
    border:4px solid #ffffff;
}

.profile-photo img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.default-icon{
    width:100%;
    height:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#1f1f1f;
    color:white;
    font-size:40px;
    font-weight:bold;
}

h1{
    text-align:center;
    margin-bottom:10px;
    color:#ffffff;
}

.description{
    text-align:center;
    color:#b5b5b5;
    margin-bottom:30px;
}

.success{
    background:#1a1a1a;
    color:#ffffff;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
    font-weight:bold;
    border:1px solid #333;
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#f1f1f1;
}

input{
    width:100%;
    padding:14px;
    border:1px solid #333;
    border-radius:12px;
    outline:none;
    font-size:15px;
    background:#0d0d0d;
    color:white;
    transition:0.3s;
}

input:focus{
    border-color:#ffffff;
    box-shadow:0 0 10px rgba(255,255,255,0.15);
}

.btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#ffffff;
    color:#000000;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#d9d9d9;
    transform:translateY(-2px);
}
   
    </style>

</head>

<body>

<div class="profile-box">

    <div class="profile-photo">

        <?php if (!empty($user['photo_profil'])) : ?>

            <img src="uploads/<?= htmlspecialchars($user['photo_profil']) ?>">

        <?php else : ?>

            <div class="default-icon">
                <?= strtoupper(substr($user['prenom'], 0, 1)) ?>
            </div>

        <?php endif; ?>

    </div>

    <h1>Modifier mon profil</h1>

    <p class="description">
        Modifiez votre prénom et votre photo
    </p>

    <?php if (!empty($message)) : ?>

        <div class="success">
            <?= $message ?>
        </div>

    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">

        <div class="form-group">

            <label>Prénom</label>

            <input
                type="text"
                name="prenom"
                value="<?= htmlspecialchars($user['prenom']) ?>"
                required
            >

        </div>

        <div class="form-group">

            <label>Photo de profil</label>

            <input type="file" name="photo">

        </div>

        <button type="submit" class="btn">
            Modifier mon profil
        </button>

    </form>

</div>

</body>
</html>