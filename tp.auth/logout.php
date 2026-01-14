<?php

//deconnexion
session_destroy();

//fais retourner l'utilisateur à la page de connexion
header("Location: login.php");


?>