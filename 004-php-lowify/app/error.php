<?php

session_start();

require_once "inc/page.inc.php";
require_once "inc/utils.inc.php";

$erreurMessage = htmlspecialchars($_GET['message'] ?? "");
$erreurLien = ($_GET['redirect'] ?? ("/index.php"));
if (!str_starts_with($erreurLien, '/') || str_starts_with($erreurLien, '//')) {
    $erreurLien = '/index.php';
}
$erreurLien = htmlspecialchars($erreurLien, ENT_QUOTES, 'UTF-8');

$HTML = <<<HTML
<h1>Une erreur est survenue</h1>
<p>$erreurMessage</p>
<a href="$erreurLien">Réessayer</a>
<p>Veuillez vérifier l'URL ou revenir à la page précédente.</p>
<p><a href="index.php">Retour à l'accueil</a></p>




HTML;

















echo new HTMLPAGE("Lowify - Erreur")
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
