<?php

session_start();

// DataBase essentielle pour la page de l'artiste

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


$artistId = validateIntInput($_GET['id'] ?? null);
if ($artistId === null) {
    handleError("Identifiant d'artiste invalide");
}

$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT *
        FROM artist
        WHERE id = :id
        SQL, ["id" => $artistId]);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération de l'artiste");
}

if (1 !== count($artists)) {
    handleError("Artiste introuvable");
}

$artist = $artists[0];

$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
        SELECT song.id, song.name, song.duration, song.note, album.cover
        FROM song
        INNER JOIN album ON song.album_id = album.id
        WHERE song.artist_id = :id
        ORDER BY song.note DESC
        LIMIT 5
        SQL, ["id" => $artistId]);
} catch (PDOException $e) {
    handleError("Imposible de lire les titres de l'artiste");
}

$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
        SELECT id, name, cover, release_date
        FROM album
        WHERE artist_id = :id
        ORDER BY release_date DESC
        SQL, ["id" => $artistId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les albums de l'artiste");
}


$topTitresHTML = afficherTopTitres($songs);
$albumsHTML = afficherAlbums($albums);
$artist['monthly_listeners'] = auditeursMensuelsConvertisseur((int) htmlspecialchars($artist['monthly_listeners']));
$artist['name'] = htmlspecialchars($artist['name'] ?? '');
$artist['cover'] = htmlspecialchars($artist['cover'] ?? '');
$artist['biography'] = htmlspecialchars($artist['biography'] ?? '');

$HTML = <<<HtmlArtist
<div class="container mt-2">
    <h1>
        {$artist['name']}
    </h1>
    <ul>
        <img src="{$artist['cover']}" alt="Cover de l'artiste">
        {$artist['monthly_listeners']} auditeurs mensuels
    </ul>
    <ul>
        <p>{$artist['biography']}</p>
    </ul>
    <h2>Top 5 des titres</h2>
    {$topTitresHTML}
    <h2>Albums</h2>
    {$albumsHTML}
</div>
HtmlArtist;

echo new HTMLPAGE("Lowify - " . $artist['name'])
    // ->setupBoostrap()
    // ->setupNavigationTransition()
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
