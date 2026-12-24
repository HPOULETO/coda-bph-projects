<?php

function handleError(string $message): void
{
    header("Location: /error.php?message=" . urlencode($message) . "&redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

function validateIntInput(mixed $input): ?int
{
    // on nettoie l'input
    $sanitized = htmlspecialchars($input ?? "");
    // on vérifie si c'est un entier
    $validatedInt = filter_var($sanitized, FILTER_VALIDATE_INT);
    // si la validation échoue, filter_var retourne false
    return $validatedInt !== false
        ? (int) $validatedInt
        : null;
}

function auditeursMensuelsConvertisseur(int $monthlyListeners): string
{
    if ($monthlyListeners >= 1000000) {
        return round($monthlyListeners / 1000000, 1) . "M";
    }
    if ($monthlyListeners >= 1000) {
        return round($monthlyListeners / 1000, 1) . "k";
    }
    return (string) $monthlyListeners;
}

function FormatageDureeSon(int $duration): string
{
    $minutes = $duration / 60;
    $seconds = $duration % 60;
    return sprintf("%02d:%02d", $minutes, $seconds);
}

function anneeDeSortieConvertisseur(string $releaseDate): string
{
    $releaseYear = strtotime($releaseDate);
    return date("Y", $releaseYear);
}


function afficherTopTitres(array $songs): string
{
    $HTML = "<ul>";
    foreach ($songs as $song) {
        $HTML .= "<li> cover: <img src=\"{$song['cover']}\" alt=\"Cover\"> - " . htmlspecialchars($song['name']) . "\n (" . htmlspecialchars(FormatageDureeSon((int) $song['duration'])) . "\n" . ") - Note: " . htmlspecialchars($song['note']) . "</li>";
    }
    $HTML .= "</ul>";
    return $HTML;
}

function afficherAlbums(array $albums): string
{
    $HTML = "<ul>";
    foreach ($albums as $album) {
        $HTML .= "<a href=\"album.php?id={$album['id']}\"><li> cover: <img src=\"{$album['cover']}\" alt=\"Cover\"> - {$album['name']} (" . htmlspecialchars(anneeDeSortieConvertisseur($album['release_date'])) . ")</li></a>";
    }
    $HTML .= "</ul>";
    return $HTML;
}

function afficherTitres(array $songs): string
{
    $HTML = "<ul>";
    foreach ($songs as $song) {
        $HTML .= "<li>" . htmlspecialchars($song['name']) . "\n (" . htmlspecialchars(FormatageDureeSon((int) $song['duration'])) . "\n" . ") - Note: " . htmlspecialchars($song['note']) . "</li>";
    }
    $HTML .= "</ul>";
    return $HTML;
}

function top5Artists(array $artists): string
{
    $HTML = "<ul>";
    foreach ($artists as $artist) {
        $HTML .= "<li>" . htmlspecialchars($artist['name']) . " - " . htmlspecialchars(auditeursMensuelsConvertisseur((int) $artist['monthly_listeners'])) . " <img src=\"{$artist['cover']}\" alt=\"Cover\"> <a href=\"artist.php?id={$artist['id']}\">Voir l'artiste</a></li>";
    }
    $HTML .= "</ul>";
    return $HTML;
}

function top5RecentsAlbums(array $albums): string
{
    $HTML = "<ul>";
    foreach ($albums as $album) {
        $HTML .= "<li>" . htmlspecialchars($album['name']) . " (" . htmlspecialchars(anneeDeSortieConvertisseur($album['release_date'])) . ") <img src=\"{$album['cover']}\" alt=\"Cover\"> <a href=\"album.php?id={$album['id']}\">Voir l'album</a></li>";
    }
    $HTML .= "</ul>";
    return $HTML;
}

function top5Releases(array $albums): string
{
    $HTML = "<ul>";
    foreach ($albums as $album) {
        $HTML .= "<li>" . htmlspecialchars($album['name']) . " (" . htmlspecialchars(anneeDeSortieConvertisseur($album['release_date'])) . ") <img src=\"{$album['cover']}\" alt=\"Cover\"> <a href=\"album.php?id={$album['id']}\">Voir l'album</a></li>";
    }
    $HTML .= "</ul>";
    return $HTML;
}
