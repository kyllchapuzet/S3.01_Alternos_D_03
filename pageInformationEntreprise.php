<?php

require_once "include.php";

//Récupération de l'adresse mail de l'entreprise 
$mailEntreprise = $_GET['email'];

//Connexion à la base de données
$pdo = new PDO("mysql:host={$GLOBALS['config']['bd']['host']};dbname={$GLOBALS['config']['bd']['name']}", $GLOBALS['config']['bd']['user'], $GLOBALS['config']['bd']['password']);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//Récupéation des informations de l'entreprise à partir de la base de données
$sql = $pdo->prepare("
    SELECT Entreprise.*, Adresse.Latitude, Adresse.Longitude 
    FROM Entreprise 
    INNER JOIN Annonce ON Entreprise.email = Annonce.emailEntreprise
    INNER JOIN Adresse ON Annonce.idAdresse = Adresse.id
    WHERE Entreprise.email = ?
");
$sql->execute([$mailEntreprise]);
$entreprise = $sql->fetch(PDO::FETCH_ASSOC);

//Transmission des données au template
echo $twig->render('pageInformationEntreprise.html.twig', [
    'entreprise' => $entreprise
]);

?>