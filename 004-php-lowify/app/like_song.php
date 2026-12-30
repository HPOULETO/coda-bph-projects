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
$sessionUserId = validateIntInput($_SESSION['user_id'] ?? null);
$songId = validateIntInput($_POST['song_id'] ?? null);
if ($songId === null) {
    handleError("Chanson non trouvée");
}

if (!empty($songId)) {
    try {
        $song = $db->executeQuery(
            <<<SQL
            SELECT id
            FROM song
            WHERE id = :songId
            SQL,
            [':songId' => $songId],
        );
    } catch (PDOException $e) {
        handleError("Chanson non trouvée");

    } if (empty($song)) {
        handleError("Chanson non trouvée");
    }
}

try {
    $like = $db->executeQuery(
        <<<SQL
        SELECT song_id 
        FROM song_like 
        WHERE user_id = :user_id 
        AND song_id = :song_id
        SQL,
        [':user_id' => $sessionUserId, ':song_id' => $songId],
    );
} catch (PDOException $e) {
    handleError("Impossible de vérifier le like de la chanson");
}

if (!empty($like)) {
    try {
        $like = $db->executeUpdate(
            <<<SQL
        DELETE
        FROM song_like
        WHERE user_id = :user_id
        AND song_id = :song_id            
        SQL,
            [':user_id' => $sessionUserId, ':song_id' => $songId],
        );
    } catch (PDOException $e) {
        handleError("Impossible de supprimer le like de la chanson");
    }
} else {
    try {
        $like = $db->executeUpdate(
            <<<SQL
            INSERT INTO song_like (user_id, song_id) 
            VALUES (:user_id, :song_id)
            SQL,
            [':user_id' => $sessionUserId, ':song_id' => $songId],
        );
    } catch (PDOException $e) {
        handleError("Impossible d'ajouter le like de la chanson");
    }
}
$referer = $_SERVER['HTTP_REFERER'] ?? '';
$redirect = '/index.php';
if (!empty($referer) && parse_url($referer, PHP_URL_HOST) === $_SERVER['HTTP_HOST']) {
    $path = parse_url($referer, PHP_URL_PATH) ?: '/index.php';
    $query = parse_url($referer, PHP_URL_QUERY);
    $redirect = $query ? "{$path}?{$query}" : $path;
}
header("Location: {$redirect}");
exit;
