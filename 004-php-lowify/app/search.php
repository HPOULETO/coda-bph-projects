<?php

session_start();

// DataBase essentielle pour la page de search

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


$query = Rechercher($_GET['query'] ?? '');
$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT name AS artist_name, id, cover
        FROM artist
        WHERE MATCH(name) AGAINST(:search IN NATURAL LANGUAGE MODE)
            OR name LIKE :like
        SQL, ["search" => $query, "like" => "%$query%"]);
} catch (PDOException $e) {
    handleError("Impossible de trouver l'artiste");
}

$albums = [];
try {
    $albums = $db->executeQuery(<<<SQL
        SELECT album.id, album.name AS album_name, album.cover, album.release_date, artist.name AS artist_name 
        FROM album
        INNER JOIN artist ON album.artist_id = artist.id
        WHERE MATCH(album.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
            OR album.name LIKE :like
        SQL, ["search" => $query, "like" => "%$query%"]);
} catch (PDOException $e) {
    handleError("Impossible de trouver l'album");
}

$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
        SELECT song.id, song.name AS song_name, song.duration, song.note, album.name AS album_name, artist.name AS artist_name
        FROM song
        INNER JOIN album ON song.album_id = album.id
        INNER JOIN artist ON album.artist_id = artist.id
        WHERE MATCH(song.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
            OR song.name LIKE :like
        SQL, ["search" => $query, "like" => "%$query%"]);
} catch (PDOException $e) {
    handleError("Impossible de trouver la chanson");
}

$query = htmlspecialchars($query);

$artists = afficherRechercheArtistes($artists);
$albums = afficherRechercheAlbums($albums);
$songs = afficherRechercheChansons($songs);
$HTML = <<<HTMLsearch
<div class="container mt-2">
  <h1>Résultats de recherche pour $query</h1>
 
Artists:
    <ul>
    $artists
    </ul>
Albums:
    <ul>
    $albums
    </ul>
Songs:
    <ul>
    $songs
    </ul>
</div>









HTMLsearch;











echo new HTMLPAGE("Lowify - Recherche")
    // ->setupBoostrap()
    // ->setupNavigationTransition()
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
