<?php

//protection de la page
session_start();

//base de donnée
require_once 'db.php';

//vérifier que l'utilisateur est connecté
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}


//vérifier $_get['ID']
if (empty($_GET['id'])){
    header("Location: dashboard.php");
    exit;
}

// Valider et convertir l'ID en entier
$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if($id === false){
    echo "ID invalide";
    exit;
}


//Vérifier que l'utilisateur ne tente pas de se supprimer lui-même (comparer $_GET['id'] avec $_SESSION['user_id']).
if($_GET['id'] == $_SESSION['user_id']){
    echo 'ERREUR: vous ne pouvez pas supprimer votre propre compte';
    exit;
}

//Requête SQL : DELETE FROM users WHERE id = ?.
$stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
$stmt ->execute([$id]);


//Vérifie si la suppression est réussi
if($stmt ->rowCount()>0){
    header("Location: list_users.php?success=deleted");
    exit;
}else{
    echo 'erreur:utilisateur non trouvé';
}












?>