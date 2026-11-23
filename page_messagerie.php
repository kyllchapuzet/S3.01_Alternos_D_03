<?php
require_once 'include.php';

$user_email = "alalisse@caks";

$pdo = new PDO(
    "mysql:host=" . $GLOBALS['config']['bd']['host'] . ";dbname=" . $GLOBALS['config']['bd']['name'] . ";charset=utf8mb4",
    $GLOBALS['config']['bd']['user'],
    $GLOBALS['config']['bd']['password'],
);

echo $twig->render('page_messagerie.html.twig', [
    'user_email' => $user_email,
]);