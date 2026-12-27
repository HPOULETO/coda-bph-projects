<?php

session_start();

require_once 'inc/database.inc.php';
require_once 'inc/page.inc.php';
require_once 'inc/utils.inc.php';
require_once 'inc/components.inc.php';

$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword",
    );
} catch (pdoException $e) {
    handleError("Impossible de se connecter à la base de données."); //gestion des erreurs lors de la connexion à la base de données
}



$top5Artists = [];
try {
    $top5Artists = $db->executeQuery(<<<SQL
        SELECT id, name, monthly_listeners, cover
        FROM artist
        ORDER BY monthly_listeners DESC
        LIMIT 5
        SQL, []);
} catch (PDOException $e) {
    handleError("Impossible de connaitre les artistes populaires");
}
if (empty($top5Artists)) {
    handleError("Aucun artiste trouvé");
}

$top5RecentsAlbums = [];
try {
    $top5RecentsAlbums = $db->executeQuery(<<<SQL
        SELECT artist_id, id, name, cover, release_date
        FROM album
        ORDER BY release_date DESC
        LIMIT 5
        SQL, []);
} catch (PDOException $e) {
    handleError("Impossible de connaitre les albums récents");
}
if (empty($top5RecentsAlbums)) {
    handleError("Aucun album trouvé");
}


$top5Releases = [];
try {
    $top5Releases = $db->executeQuery(<<<SQL
        SELECT album.artist_id, album.id, album.name, album.cover, album.release_date, AVG(note) as average_note
        FROM album
        INNER JOIN song ON album.id = song.album_id
        GROUP BY album.artist_id, album.id, album.name, album.cover, album.release_date
        ORDER BY average_note DESC
        LIMIT 5
        SQL, []);
} catch (PDOException $e) {
    handleError("Impossible de connaitre les sorties récentes");
}
if (empty($top5Releases)) {
    handleError("Aucun album trouvé");
}

$topArtists = top5Artists($top5Artists);
$topRecentsAlbums = top5RecentsAlbums($top5RecentsAlbums);
$topReleases = top5Releases($top5Releases);

$placeholderArtist = htmlspecialchars($top5Artists[array_rand($top5Artists)]['name']);
$HTML = <<<HTMLIndex
<div class="container mt-2">
    <form method="GET" action="/search.php">
        <input type="text" name="query" placeholder="Rechercher {$placeholderArtist}...">
        <button type="submit">Rechercher</button>
    </form>
    
    <h2>Top 5 Artists </h2>
    $topArtists
    <h2>Top 5 Recent Albums </h2>
    $topRecentsAlbums
    <h2>Top 5 Releases </h2>
    $topReleases
    <p><a href="/artists.php">Voir tous les artistes</a></p>
</div>
HTMLIndex;
echo new HTMLPAGE("Lowify - Accueil")
    // ->setupBoostrap()
    // ->setupNavigationTransition()
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
