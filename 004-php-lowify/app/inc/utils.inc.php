<?php

function handleError(string $message): void
{
    header("Location: /error.php?message=" . urlencode($message) . "&redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

function Rechercher(string $query): string
{
    $query = trim($query); // Ca sert à enlever le superflu de la recherche
    if ($query === '') {
        header("Location: /index.php");
        exit;
    }
    return $query;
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
        $HTML .= "<a href=\"album.php?id={$album['id']}\"><li> cover: <img src=\"{$album['cover']}\" alt=\"Cover\"> - " . htmlspecialchars($album['name']) . " (" . htmlspecialchars(anneeDeSortieConvertisseur($album['release_date'])) . ")</li></a>";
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

function afficherRechercheArtistes(array $artists): string
{
    $HTML = "";
    if (empty($artists)) {
        return "<p>Aucun artiste trouvé.</p>";
    }
    foreach ($artists as $artist) {
        $HTML .= "<li>" . htmlspecialchars($artist['artist_name']) . " <img src=\"{$artist['cover']}\" alt=\"Cover\"> <a href=\"artist.php?id={$artist['id']}\">Voir l'artiste</a></li>";
    }
    return $HTML;
}

function afficherRechercheAlbums(array $albums): string
{
    $HTML = "";
    if (empty($albums)) {
        return "<p>Aucun album trouvé.</p>";
    }
    foreach ($albums as $album) {
        $HTML .= "<li>" . htmlspecialchars($album['album_name']) . " (" . htmlspecialchars($album['artist_name']) . " - " . htmlspecialchars(anneeDeSortieConvertisseur($album['release_date'])) . ") <img src=\"{$album['cover']}\" alt=\"Cover\"> <a href=\"album.php?id={$album['id']}\">Voir l'album</a></li>";
    }
    return $HTML;
}

function afficherRechercheChansons(array $songs): string
{
    $HTML = "";
    if (empty($songs)) {
        return "<p>Aucune chanson trouvée.</p>";
    }
    foreach ($songs as $song) {
        $HTML .= "<li>" . htmlspecialchars($song['song_name']) . " (" . htmlspecialchars($song['artist_name']) . " - " . htmlspecialchars($song['album_name']) . " - " . FormatageDureeSon((int) $song['duration']) . " - " . htmlspecialchars($song['note']) . ")</li>";
    }
    return $HTML;
}

function safeemail(string $email): string
{
    return htmlspecialchars(trim($email));
}

/**
 * Valide un mot de passe selon des critères de sécurité selon les règles de la CNIL.
 * @param string $password Le mot de passe à valider.
 * @return array Un tableau qui sert à contenir les erreurs de validation d'un mot de passe si par exemple il manque un caractère spécial etc...
 */
function validatePassword(string $password): array
{
    $errors = [];
    if (iconv_strlen($password) < 12) {
        $errors[] = "Le mot de passe doit contenir au moins 12 caractères";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une lettre majuscule";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une lettre minuscule";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un chiffre";
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un caractère spécial";
    }
    // la documentation php = https://www.php.net/manual/fr/function.preg-match.php
    return $errors;
}

function NavBar(): string
{
    $HTML = "";
    if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
        $email = htmlspecialchars($_SESSION['user_email'], ENT_QUOTES, 'UTF-8');
        $HTML = <<<HTMLNav
<nav>
  <ul>
    <li>Connecté en tant que {$email}</li>
    <li><a href="/index.php">Accueil</a></li>
    <li><a href="/artists.php">Artistes</a></li>
    <li><a href="/logout.php">Se déconnecter</a></li>
  </ul>
</nav>
HTMLNav;
    } else {
        $HTML = <<<HTMLNav
<nav>
  <ul>
    <li><a href="/index.php">Accueil</a></li>
    <li><a href="/artists.php">Artistes</a></li>
    <li><a href="/login.php">Se connecter</a></li>
    <li><a href="/register.php">S'inscrire</a></li>
  </ul>
</nav>
HTMLNav;
    }
    return $HTML;
}
