<?php

session_start();

//Vérifier si session existe
if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); //Sinon,dégagez!
    exit;
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page du Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Bienvenue <?php echo $_SESSION["user_email"] ?></p>


    <a href="logout.php">Deconnexion</a>

    
</body>
</html>