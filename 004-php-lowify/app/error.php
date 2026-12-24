<?php

require_once "inc/page.inc.php";

$erreurMessage = htmlspecialchars($_GET['message'] ?? "");
$erreurLien = htmlspecialchars($_GET['redirect'] ?? "index.php");

$html = <<<HTML
<h1>Une erreur est survenue</h1>
<p>$erreurMessage</p>
<a href="$erreurLien">Réessayer</a>
<p>Veuillez vérifier l'URL ou revenir à la page précédente.</p>
<p><a href="index.php">Retour à l'accueil</a></p>




HTML;

















echo new HTMLPAGE("Erreur")
    ->addcontent($html)
    ->addStylesheet('/lowify.css')
    ->render();
