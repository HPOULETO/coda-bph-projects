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

$playlists = [];
try {
    $playlists = $db->executeQuery(
        <<<SQL
        SELECT playlist.id, playlist.name, COUNT(playlist_song.song_id) AS song_count, COALESCE(SUM(song.duration), 0) AS total_duration
        FROM playlist
        LEFT JOIN playlist_song ON playlist.id = playlist_song.playlist_id
        LEFT JOIN song ON playlist_song.song_id = song.id
        WHERE playlist.user_id = :user_id
        GROUP BY playlist.id, playlist.name
        SQL,
        ["user_id" => $_SESSION['user_id']],
    );
} catch (PDOException $e) {
    handleError("Impossible de récupérer les playlists");
}

$playlists = afficherPlaylists($playlists);

$HTML = <<<HTMLPlaylists
<div class="container mt-2">

<form method="POST" action="create_playlist.php">
    <h1>Mes Playlists</h1>  
    $playlists
    <input type="text" name="name" placeholder="Nom de la playlist" required>
    <button type="submit">Créer la playlist</button>
</form>

</div>
HTMLPlaylists;

echo new HTMLPAGE("Lowify - Playlists")
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
