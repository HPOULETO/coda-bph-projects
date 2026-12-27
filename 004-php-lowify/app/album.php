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

$albumId = validateIntInput($_GET['id'] ?? null);
if ($albumId === null) {
    handleError("Identifiant d'album invalide");
}

$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
        SELECT artist_id, id, name, cover, release_date
        FROM album
        WHERE id = :id
        ORDER BY id ASC
        SQL, ["id" => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les albums de l'artiste");
}
if (empty($albums)) {
    handleError("Aucun album trouvé pour cet artiste");
}
$album = $albums[0];

$artist = null;
try {
    $artist = $db->executeQuery(<<<SQL
        SELECT id, name, cover
        FROM artist
        WHERE id = :id
        SQL, ["id" => $album['artist_id']]);
} catch (PDOException $e) {
    handleError("Impossible de lire l'artiste");
}
if (empty($artist)) {
    handleError("Artiste introuvable");
}
$artist = $artist[0];

$song = [];
try {
    $song = $db->executeQuery(<<<SQL
        SELECT id, name, duration, note
        FROM song
        WHERE album_id = :id
        ORDER BY id ASC
        SQL, ["id" => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les pistes de l'album");
}
if (empty($song)) {
    handleError("Aucune chanson trouvée pour cet album");
}
$album['name'] = htmlspecialchars($album['name']);
$album['cover'] = htmlspecialchars($album['cover']);
$artist['name'] = htmlspecialchars($artist['name']);

$album['release_date'] = anneeDeSortieConvertisseur($album['release_date'] ?? '');

$likedSongIds = [];
if ($isLoggedIn = isset($_SESSION['user_id'])) {
    try {
        $likedSongIds = $db->executeQuery(<<<SQL
        SELECT song_id
        FROM song_like
        WHERE user_id = :user_id
        SQL, [':user_id' => $_SESSION['user_id']]);
        $likedSongIds = array_column($likedSongIds, 'song_id');

    } catch (PDOException $e) {
        handleError("Impossible de récupérer les chansons likées");
    }
}
$afficherTitres = afficherTitres($song, $isLoggedIn, $likedSongIds);



$HTML = <<<HTMLAlbum
<div class="container mt-2">
    <h1>
        {$album['name']}
    </h1>
    <ul>
        <img src="{$album['cover']}" alt="Cover de l'artiste">
        {$album['release_date']} 
       <a href="artist.php?id={$artist['id']}"><li>Nom de l'artiste : {$artist['name']}</li></a>
    </ul>
    <ul>
    <h2>Chansons</h2>
    {$afficherTitres}
    </ul>
</div>


HTMLAlbum;
echo new HTMLPAGE("Lowify - " . $album['name'])
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
