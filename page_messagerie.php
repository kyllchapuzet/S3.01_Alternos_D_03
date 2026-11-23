<?php
require_once 'include.php';

$user_email = "ton_mail@exemple.fr";

$pdo = new PDO(
    "mysql:host=" . $GLOBALS['config']['bd']['host'] . ";dbname=" . $GLOBALS['config']['bd']['name'] . ";charset=utf8mb4",
    $GLOBALS['config']['bd']['user'],
    $GLOBALS['config']['bd']['password'],
);

// tous les messages envoyés ou reçus par l'utilisateur 
$sql = $pdo->prepare("
    SELECT emailExpediteur, emailDestinataire
    FROM Message
    WHERE emailExpediteur = ? OR emailDestinataire = ?
    ORDER BY dateEnvoi DESC
");
$sql->execute([$user_email, $user_email]);
$lignes = $sql->fetchAll(PDO::FETCH_ASSOC); // cree tableau associatif

// personnes  avec qui l'utilisateur a discuté
$conversations = [];
foreach ($lignes as $ligne) {

    // l'autre personne de la conversation
    if ($ligne['emailExpediteur'] === $user_email) {
        $autre = $ligne['emailDestinataire']; // emmail message envoyé
    } else {
        $autre = $ligne['emailExpediteur']; //  emmail message recu
    }

    // on range la personne dans la liste (la clé évite les doublons)
    $conversations[$autre] = ['email' => $autre, 'nom' => $autre];
}

echo $twig->render('page_messagerie.html.twig', [
    'user_email'    => $user_email,
    'conversations' => $conversations,
]);