<?php

/*********************************/
//appeler la base de donnée db.php/
/*********************************/
require_once 'db.php';

/*********************************/
//Vérifier si le email existe déjà/
/*********************************/
if ($_SERVER["REQUEST_METHOD"] === 'POST') { 
    
    //récupérer information du formulaire HTML en bas
    $email = $_POST["email"];                //creation variable pour reutiliser les données envoyés par le formulaire html (email dans ce cas)
    $password = $_POST["password"];            //creation variable pour reutiliser les données envoyés par le formulaire html (password dans ce cas)


    //sécurité contre les injections SQL malveillante
    $control = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $control->execute([":email" => $email]);

    //
    $result = $control->fetch();

    //Boucle sur le resultat
    if($result) {
        echo "cet email est déjà pris"; //affiche email si déjà pris
    }
    else{
        $hash = password_hash($password,PASSWORD_ARGON2ID); //hasher le mot de passe
        $insert = $pdo->prepare("INSERT INTO users (email,password)Values(:email,:password)");//
        $insert->execute([":email"=>$email,":password"=>$hash]);
        
        header("Location: login.php");// redirection vers une autre page
        exit; //IMPORTANT!Sinon le code continuera de s'éxécuter après
    }
}

?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'inscription</title>
</head>

<body>
    <form method="post">
        <h1>Formulaire d'inscription</h1>
        <input type="email" name="email" id="" placeholder="email" required>
        <input type="password" name="password" id="" placeholder="motdepasse" required>
        <input type="submit" value="Envoyer">

    </form>
</body>

</html>