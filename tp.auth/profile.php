<?php

//appel de la base de donnée
require_once 'db.php';


//Récupération:Vérifier si $_GET['id] existe et n'est pas vide
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Préparation PDO classique
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Afficher les infos
    } else {
        echo "Aucun utilisateur trouvé.";
    }
} else {
    echo "ID manquant.";
}


//Sécurité : S'assurer que l'ID est bien un nombre (ex: filter_var ou cast (int)).
$id = filter_var($_GET['id'],FILTER_VALIDATE_INT);
if($id === false){
    echo "ID pas validé";
    exit;
}

//Requête SQL : SELECT email, created_at FROM users WHERE id = ?.
$stmt= $pdo->prepare('SELECT email,created_at FROM users Where id = ?');
$stmt->execute([$id]);
$user=$stmt->fetch();

//Logique :
if($user){
    echo 'profil de ' . htmlspecialchars($user['email']);
    echo "date d'inscription :" . $user['created_at'];
}else{
    echo 'Utilisateur introuvable';
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page du profil</title>
</head>
<body>
    
</body>
</html>