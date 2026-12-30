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


$playlistId = validateIntInput($_GET['id'] ?? null);
if ($playlistId === null) {
    handleError("Playlist non trouvée");
}

$playlist = [];
try {
    $playlist = $db->executeQuery(
        <<<SQL
        SELECT playlist.id, playlist.name, COUNT(playlist_song.song_id) AS song_count, COALESCE(SUM(song.duration), 0) AS total_duration
        FROM playlist
        LEFT JOIN playlist_song ON playlist.id = playlist_song.playlist_id
        LEFT JOIN song ON playlist_song.song_id = song.id
        WHERE playlist.id = :id AND playlist.user_id = :user_id
        GROUP BY playlist.id, playlist.name
    SQL,
        [':id' => $playlistId, ':user_id' => $_SESSION['user_id']],
    );
    if (!$playlist) {
        handleError("Playlist non trouvée");
    }
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération de la playlist");
}
$playlist = $playlist[0];
try {
    $songs = $db->executeQuery(
        <<<SQL
        SELECT song.id, song.name AS song_name, song.duration, song.note, artist.name AS artist_name
        FROM playlist_song
        INNER JOIN song ON playlist_song.song_id = song.id
        INNER JOIN artist ON song.artist_id = artist.id
        WHERE playlist_song.playlist_id = :playlist_id
        ORDER BY playlist_song.added_at ASC
    SQL,
        [':playlist_id' => $playlistId],
    );
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des chansons de la playlist");
}

$playlistName = htmlspecialchars($playlist['name']);
$songCount = (int) $playlist['song_count'];
$totalDuration = FormatageDureePlaylist((int) $playlist['total_duration']);

$HTML = "";
if (empty($songs)) {
    $HTML .= "<p>Aucune chanson dans cette playlist.</p>";
} else {
    $HTML .= "<ul>";
    foreach ($songs as $song) {
        $songName = htmlspecialchars($song['song_name']);
        $artistName = htmlspecialchars($song['artist_name']);
        $duration = FormatageDureeSon((int) $song['duration']);
        $note = round((float) $song['note'], 2);
        $HTML .= <<<HTMLPlaylist
<li>
    {$songName} - {$artistName} ({$duration} - Note : {$note})
    <form method="POST" action="/remove_from_playlist.php">
        <input type="hidden" name="playlist_id" value="{$playlistId}">
        <input type="hidden" name="song_id" value="{$song['id']}">
        <button type="submit">Retirer</button>
    </form>
</li>
HTMLPlaylist;
    }
    $HTML .= "</ul>";
}
$HTML = <<<HTMLPlaylist
<div class="container mt-2">
<h1>{$playlistName}</h1>
<p>Nombre de chansons : {$songCount}</p>
<p>Durée totale : {$totalDuration}</p>
{$HTML}
<form method="POST" action="/delete_playlist.php">
    <input type="hidden" name="playlist_id" value="{$playlistId}">
    <button type="submit">Supprimer la Playlist</button>
</form>

</div>
HTMLPlaylist;

echo new HTMLPAGE("Lowify - {$playlistName}")
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
