<?php

//Protection de la page
session_start();

//connexion de la base de donnée
require_once "db.php";


//verification session
if (!isset($_SESSION['user_id'])) { //traduction: Si la variable $_SESSION['user_id] n'existe pas
    header('Location: login.php');  //redirige vers la page login.php
    exit;                           //arrète l'éxécution du script
}

//Requête SQL : SELECT id, email, created_at FROM users.
$stmt = $pdo->prepare('SELECT id,email,created_at from users');
$stmt ->execute();
$users = $stmt->fetchAll();


// echo "<a href='profile.php?id=" . $user['id'] . "'>Voir le profil</a>";

?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de tous les inscrits</title>
</head>

<body>
    <h1>Liste de tout les utilisateurs</h1>
    <thead>
        <tr>
            <th>Liste des utilisateurs:</th>
        </tr>
        <tr>
            <th>identifiant</th>
            <th>Email</th>
            <th>Date de création</th>
        </tr>
    </thead>
    <tbody>
        <!--Boucle FOREACH-->
        <?php foreach ($users as $user) ?>
        <tr>
            <td><?= htmlspecialchars($user['id']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['created_at']) ?></td>
            <!--lien $_GET-->
            <td><?php echo "<a href='profile.php?id=" . $user['id'] . "'>Voir le profil</a>" ?></td>
            <td><?php echo "<a href='delete.php?id=" . $user['id'] . "'>Supprimer</a>" ?></td>
        </tr>
    </tbody>
    
    
</body>

</html>