<?php

session_start();

require_once 'config/connexion.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);


    $stmt = $pdo->prepare("
        SELECT *
        FROM utilisateurs
        WHERE email = :email
    ");

    $stmt->execute([
        ':email' => $email
    ]);

    $user = $stmt->fetch();


    if (!$user) {

        $_SESSION['erreur_mdp'] = "Email introuvable";

        header('Location: mdp_oublie.php');

        exit;
    }


    $token = bin2hex(random_bytes(32));

    

    $stmt = $pdo->prepare("
        UPDATE utilisateurs
        SET reset_token = :token
        WHERE email = :email
    ");

    $stmt->execute([
        ':token' => $token,
        ':email' => $email
    ]);



    $_SESSION['succes_mdp'] =
    "Lien de réinitialisation généré avec succès.";


    $_SESSION['lien_reset'] =
    "http://localhost/basephp/reset.php?token=" . $token;

    header('Location: mdp_oublie.php');

    exit;
}
?>