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

try {
    $sessionUserId = $_SESSION['user_id'] ?? null;
    $likedSongs = $db->executeQuery(
        <<<SQL
    SELECT song.id, song.name AS song_name, song.duration, album.name AS album_name, artist.name AS artist_name
    FROM song_like
    INNER JOIN song ON song_like.song_id = song.id
    INNER JOIN album ON song.album_id = album.id
    INNER JOIN artist ON song.artist_id = artist.id
    WHERE song_like.user_id = :user_id
    ORDER BY song_like.liked_at DESC
    SQL,
        ["user_id" => $sessionUserId],
    );
} catch (PDOException $e) {
    handleError("Impossible de récupérer les chansons likées");
}


$likedSongsHTML = afficherChansonsLikees($likedSongs);




$HTML = <<<HTML
<div class="container mt-2">
    <h1>Titres likés</h1>
    {$likedSongsHTML}
</div>
HTML;


echo new HTMLPAGE("Lowify - Chansons Likées")
    // ->setupBoostrap()
    // ->setupNavigationTransition()
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
