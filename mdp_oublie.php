<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>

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

.container{
    width:420px;
    background:#111111;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(255,255,255,0.05);
    border:1px solid #2a2a2a;
}

h1{
    text-align:center;
    margin-bottom:10px;
    color:#ffffff;
}

.subtitle{
    text-align:center;
    color:#b5b5b5;
    margin-bottom:25px;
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
    border:1px solid #333333;
    border-radius:12px;
    outline:none;
    transition:0.3s;
    font-size:15px;
    background:#0d0d0d;
    color:white;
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
}

.alerte{
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
    font-weight:bold;
    border:1px solid #333;
}

.alerte-erreur{
    background:#1a0f0f;
    color:#ffb3b3;
}

.alerte-succes{
    background:#101a12;
    color:#b7f5c6;
}

    </style>

</head>

<body>

<div class="container">

    <h1>Réinitialisation</h1>

    <p class="subtitle">
        Entrez votre adresse email
    </p>

    <?php if (!empty($_SESSION['erreur_mdp'])): ?>

        <div class="alerte alerte-erreur">
            <?= $_SESSION['erreur_mdp'] ?>
        </div>

        <?php unset($_SESSION['erreur_mdp']); ?>

    <?php endif; ?>

    <?php if (!empty($_SESSION['succes_mdp'])): ?>

        <div class="alerte alerte-succes">
            <?= $_SESSION['succes_mdp'] ?>
        </div>

        <?php unset($_SESSION['succes_mdp']); ?>

    <?php endif; ?>

    <form action="traitement_mdp.php" method="POST">

        <div class="form-group">

            <label>Email</label>

            <input 
                type="email" 
                name="email"
                placeholder="Entrez votre email"
                required
            >

        </div>

        <button type="submit" class="btn">
            Envoyer le lien
        </button>

    </form>

</div>

</body>
</html>