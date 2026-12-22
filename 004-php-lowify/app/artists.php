<?php

require_once 'inc/database.inc.php';
require_once 'inc/page.inc.php';
require_once 'inc/utils.inc.php';
require_once 'inc/components.inc.php';

$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );
} catch (pdoException $e) {
        handleError("Impossible de se connecter à la base de données."); //gestion des erreurs lors de la connexion à la base de données
    }
$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
    SELECT * FROM artist
    SQL);

} catch (pdoException $e) {
    handleError("Impossible de récupérer les artistes."); //gestion des erreurs lors de la récupération des artistes
}

$artistlist = "";
foreach ($artists as $artist) {
    $name = $artist['name'];
   $artistlist .= renderArtistList($artist);
}


$html = <<<HTML
<div class="container mt-2">
    <h1>
        Artistes
    </h1>
    <ul>
        $artistlist
    </ul>
    <a href="/add-artist.php" class="btn btn-primary mt-3">Ajouter un artiste</a>

</div>
HTML;

echo new HTMLPAGE("Lowify - Artistes")
    // ->setupBoostrap()
    // ->setupNavigationTransition()
    ->addcontent($html)
    ->addStylesheet('/lowify.css')
    ->render();
