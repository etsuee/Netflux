<?php
session_start();

if (isset($_GET['logout'])) {

  $_SESSION = [];
  session_destroy();
}

$alertSuccess = null;
$alertError = null;

try {

  $db= new PDO("mysql:host=localhost;dbname=netflux;charset=utf8",
    "root","",
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
  );

} catch (PDOException $e) { 
    echo "Erreur : " . $e->getMessage();
}



?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link rel="stylesheet" href="details.css">
</head>
<body>

