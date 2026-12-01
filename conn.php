<?php
require_once 'import.php';
session_start();

// Instanciation de DatabaseAccess (variables DB_* en Docker, sinon config.local.php)
$cfg = db_config();
$db = new DatabaseAccess($cfg['host'], $cfg['user'], $cfg['password'], $cfg['name']);

// Instanciation de Auth
$auth = new Auth("ASETAR 08", "Connexion", "Identifiant :", "Mot de passe :", "", "", "", $db);

// Instanciation du Header et du Footer
$head = new Header();
$foot = new Footer();

// Affiche le haut de page
echo $head->getHeader();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $pw = $_POST['pw'] ?? '';


    $userData = $db->SelectLogin($login);


    if ($userData) {
        if (password_verify($pw, $userData['pw'])) {
            // Connexion réussie : nouvel identifiant de session (contre la fixation de session)
            session_regenerate_id(true);
            $_SESSION['login'] = $login;
            $_SESSION['type_acces'] = $userData['type_acces'];
            header("Location: index.php");
            exit;
        } else {
            echo "Identifiant ou mot de passe incorrect.";
        }
    } else {
        echo "Identifiant ou mot de passe incorrect.";
    }
}

// Affiche le formulaire de connexion
echo $auth->Connection();

// Affiche le bas de page
echo $foot->getFooter();
