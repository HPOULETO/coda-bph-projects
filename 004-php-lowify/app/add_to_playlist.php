<?php

session_start();

// DataBase essentielle pour la page de l'album

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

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

verifyConnection();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $songID = validateIntInput($_POST['song_id'] ?? null);
        if ($songID === null) {
            handleError("Chanson non trouvée");
        }
    } catch (Exception $e) {
        handleError("Chanson non trouvée");
    }
    try {
        $playlistId = validateIntInput($_POST['playlist_id'] ?? null);
        if ($playlistId === null) {
            handleError("Playlist non trouvée");
        }
    } catch (Exception $e) {
        handleError("Playlist non trouvée");
    }
    try {
        $song = $db -> executeQuery(
            <<<SQL
        SELECT id 
        FROM song 
        WHERE id = :id
        SQL,
            ['id' => $songID],
        );
        if (empty($song)) {
            handleError("Chanson non trouvée");
        }
        $playlist = $db -> executeQuery(
            <<<SQL
    SELECT id 
    FROM playlist 
    WHERE id = :id 
    AND user_id = :user_id
    SQL,
            ['id' => $playlistId, 'user_id' => $_SESSION['user_id']],
        );
        if (empty($playlist)) {
            handleError("Playlist non trouvée");
        }
        $ExisteDansLaPlaylist = $db -> executeQuery(
            <<<SQL
    SELECT song_id 
    FROM playlist_song WHERE playlist_id = :playlist_id
    AND song_id = :song_id
    SQL,
            ['playlist_id' => $playlistId, 'song_id' => $songID],
        );
        if (!empty($ExisteDansLaPlaylist)) {
            handleError("La chanson est déjà dans la playlist");
        }
        $playlistUpdate = $db -> executeUpdate(
            <<<SQL
        INSERT INTO playlist_song (playlist_id, song_id)
        VALUES (:playlist_id, :song_id)
        SQL,
            ['playlist_id' => $playlistId, 'song_id' => $songID],
        );
        header("Location: /playlist.php?id={$playlistId}");
        exit;
    } catch (PDOException $e) {
        handleError("Problème d'ajout dans la playlist");
    }
} else {
    try {
        $songId = validateIntInput($_GET['id'] ?? null);
        if ($songId === null) {
            handleError("Chanson non trouvée");
        }
        $song = $db -> executeQuery(
            <<<SQL
        SELECT id, name 
        FROM song
        WHERE id = :id
        SQL,
            ['id' => $songId],
        );
        if (empty($song)) {
            handleError("Chanson non trouvée");
        } else {
            $song = $song[0];
        }
        $playlist = $db -> executeQuery(
            <<<SQL
        SELECT id, name 
        FROM playlist
        WHERE user_id = :id
        SQL,
            ['id' => $_SESSION['user_id']],
        );
    } catch (Exception $e) {
        handleError("Une erreur est survenue");
    }
}

$HTML = afficherAjouterPlaylist($playlist, $song);
$HTML = <<<HTML
<div class="container mt-2">
{$HTML}
</div>
HTML;











echo new HTMLPAGE("Lowify - Ajouter à une playlist")
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
