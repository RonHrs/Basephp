<?php
session_start();
require_once 'config/connexion.php';


if (empty($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}



$stmt = $pdo->prepare("
    SELECT role
    FROM utilisateurs
    WHERE id = :id
");

$stmt->execute([
    ':id' => $_SESSION['utilisateur_id']
]);

$user = $stmt->fetch();


if (!$user || $user['role'] !== 'admin') {
    die('Accès refusé');
}


$stmt = $pdo->query("
    SELECT prenom, nom, email, role
    FROM utilisateurs
");

$utilisateurs = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Administration</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f5f6fa;
            padding:40px;
        }

        .container{
            max-width:1000px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        h1{
            text-align:center;
            margin-bottom:30px;
            color:#2d3436;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#6c5ce7;
            color:white;
            padding:15px;
            text-align:left;
        }

        td{
            padding:15px;
            border-bottom:1px solid #dfe6e9;
        }

        tr:hover{
            background:#f1f2f6;
        }

        .admin{
            color:#27ae60;
            font-weight:bold;
        }

        .utilisateur{
            color:#636e72;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Liste des utilisateurs</h1>

    <table>

        <tr>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
        </tr>

        <?php foreach($utilisateurs as $u): ?>

            <tr>

                <td>
                    <?= htmlspecialchars($u['prenom']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($u['nom']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($u['email']) ?>
                </td>

                <td class="<?= $u['role'] ?>">
                    <?= htmlspecialchars($u['role']) ?>
                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>