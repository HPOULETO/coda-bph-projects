<?php

session_start();

// DataBase essentielle pour la page de l'album

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

verifyConnection();

$db = null;

try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword",
    );
} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base de données");
}
//Fin de la Database

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /index.php");
    exit;
}
$name = trim($_POST['name'] ?? '');
if ($name === '' || iconv_strlen($name) > 255) {
    handleError("Le nom de la playlist doit contenir entre 1 et 255 caractères");
}
try {
    $db->executeUpdate(
        <<<SQL
                INSERT INTO playlist (name, user_id) 
                VALUES (:name, :user_id)
                SQL,
        ["name" => $name, "user_id" => $_SESSION['user_id']],
    );
    header("Location: playlists.php");
    exit;
} catch (PDOException $e) {
    handleError("Impossible de créer la playlist");
}
