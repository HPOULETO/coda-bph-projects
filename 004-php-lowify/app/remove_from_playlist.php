<?php

session_start();

// DataBase essentielle pour la page de l'album

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

verifyConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /index.php");
    exit;
}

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


try {
    if (!isset($_POST['playlist_id']) || $_POST['playlist_id'] === null) {
        handleError("Playlist non trouvée");
    }
    $playlistId = validateIntInput($_POST['playlist_id'] ?? null);
} catch (PDOException $e) {
    handleError("Playlist non trouvée");
}
try {
    if (!isset($_POST['song_id']) || $_POST['song_id'] === null) {
        handleError("Chanson non trouvée");
    }
    $songId = validateIntInput($_POST['song_id'] ?? null);
} catch (PDOException $e) {
    handleError("Chanson non trouvée");
}

$playlistId = "";
try {
    $SiAppartientAUser = $db ->executeQuery(
        <<<SQL
    SELECT id FROM playlist WHERE id = :id AND user_id = :user_id
    SQL,
        [
            'id' => $playlistId,
            'user_id' => $_SESSION['user_id'],
        ],
    );
    if (empty($SiAppartientAUser)) {
        handleError("Playlist non trouvée");
    }
} catch (PDOException $e) {
    handleError("Erreur lors de la vérification de la playlist");
}

try {
    $db -> executeUpdate(
        <<<SQL
    DELETE 
    FROM playlist_song
    WHERE playlist_id = :playlist_id
    AND song_id = :song_id
    SQL,
        [
            'playlist_id' => $playlistId,
            'song_id' => $songId,
        ],
    );
} catch (PDOException $e) {
    handleError("Erreur lors de la suppression de la chanson de la playlist");
} header("Location: /playlist.php?id=$playlistId");
exit;
