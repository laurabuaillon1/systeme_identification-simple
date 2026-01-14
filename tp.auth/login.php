<?php

session_start();

//insertion de la base de donnée
require_once 'db.php';

//
if($_SERVER["REQUEST_METHOD"]=== "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $control = $pdo->prepare('SELECT * FROM users where email = :email');//Donne moi tout les emails de tout les utilisateurs
    $control->execute([':email'=> $email]);

    $user = $control->fetch();

    if($user && password_verify($password,$user["password"])){
         $_SESSION['user_id']= $user['id']; //Stocker l'identifiant
         $_SESSION['user_email']=$user['email'];//Stocker l'email

         header("Location: dashboard.php");
         exit;

    }else{
       echo "Vos identifiants sont invalides";

    }
      


}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
</head>
<body>
    <h1>Page de connexion</h1>
    <form method="POST">
        <input type="email" name="email" id="" placeholder="email">
        <input type="password" name="password" id="" placeholder="motdepasse">
        <input type="submit" value="envoyer">
    </form>
    
</body>
</html>