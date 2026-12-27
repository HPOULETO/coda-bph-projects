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

function FormatageDureePlaylist(int $totalDuration): string
{
    $hours = intdiv($totalDuration, 3600);
    $minutes = intdiv($totalDuration % 3600, 60);
    $seconds = $totalDuration % 60;
    return sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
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
        $addToPlaylistLink = isset($_SESSION['user_id']) ? "<a href=\"/add_to_playlist.php?id={$song['id']}\">Ajouter à une playlist</a>" : "";
        $HTML .= "<li> <img src=\"{$song['cover']}\" alt=\"Cover\">" . htmlspecialchars($song['name']) . "\n" . " <br> (" . htmlspecialchars(FormatageDureeSon((int) $song['duration'])) . " ) - Note: " . htmlspecialchars($song['note']) . " {$addToPlaylistLink}</li>";
    }
    $HTML .= "</ul>";
    return $HTML;
}

function afficherAlbums(array $albums): string
{
    $HTML = "<ul>";
    foreach ($albums as $album) {
        $HTML .= "<a href=\"album.php?id={$album['id']}\"><li> <img src=\"{$album['cover']}\" alt=\"Cover\">" . htmlspecialchars($album['name']) . " (" . htmlspecialchars(anneeDeSortieConvertisseur($album['release_date'])) . ")</li></a>";
    }
    $HTML .= "</ul>";
    return $HTML;
}

function afficherTitres(array $songs, bool $isLoggedIn = false, array $likedSongIds = []): string
{
    if ($isLoggedIn === false) {
        $HTML = "<ul>";
        foreach ($songs as $song) {
            $HTML .= "<li>" . htmlspecialchars($song['name']) . "\n (" . htmlspecialchars(FormatageDureeSon((int) $song['duration'])) . "\n" . ") - Note: " . htmlspecialchars($song['note']) . "</li>";
        }
        $HTML .= "</ul>";
        return $HTML;
    } else {
        $isLoggedIn = isset($_SESSION['user_id']);
        $HTML = "<ul>";
        foreach ($songs as $song) {
            $songDuration = htmlspecialchars(FormatageDureeSon((int) $song['duration']));
            $songName = htmlspecialchars($song['name']);
            $songNote = htmlspecialchars($song['note']);
            $label = in_array($song['id'], $likedSongIds) ? "Ne plus liker" : "Liker";
            $addToPlaylistLink = "<a href=\"/add_to_playlist.php?id={$song['id']}\">Ajouter à une playlist</a>";
            $HTML .= <<<HTML
    <li>
        {$songName} ({$songDuration}) - Note: {$songNote} {$addToPlaylistLink}

    <form method="POST" action="like_song.php">
        <input type="hidden" name="song_id" value="{$song['id']}">
        <button type="submit">{$label}</button>
    </form>
</li>
HTML;
        }
        $HTML .= "</ul>";
        return $HTML;

    }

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
        $HTML .= "<li>" . htmlspecialchars($album['name']) . " (" . htmlspecialchars(anneeDeSortieConvertisseur($album['release_date'])) . ") <img src=\"{$album['cover']}\" alt=\"Cover\"> <a href=\"album.php?id={$album['id']}\">Voir l'album</a> </li>";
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
        $addToPlaylistLink = isset($_SESSION['user_id']) ? "<a href=\"/add_to_playlist.php?id={$song['id']}\">Ajouter à une playlist</a>" : "";
        $HTML .= "<li>" . htmlspecialchars($song['song_name']) . " (" . htmlspecialchars($song['artist_name']) . " - " . htmlspecialchars($song['album_name']) . " - " . FormatageDureeSon((int) $song['duration']) . " - " . htmlspecialchars($song['note']) . ") {$addToPlaylistLink}</li>";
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
    <li><a href="/playlists.php">Playlists</a></li>
    <li><a href="/liked_songs.php">Chansons likées</a></li>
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

function verifyConnection(): bool
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: /login.php");
        exit;
    } else {
        return true;
    }
}

function afficherChansonsLikees(array $likedSongs): string
{
    if (empty($likedSongs)) {
        return "<p>Aucune chanson likée pour le moment.</p>";
    } else {
        $HTML = "<ul>";
        foreach ($likedSongs as $song) {
            $songDuration = htmlspecialchars(FormatageDureeSon((int) $song['duration']));
            $songName = htmlspecialchars($song['song_name']);
            $song['artist_name'] = htmlspecialchars($song['artist_name']);
            $song['album_name'] = htmlspecialchars($song['album_name']);
            $addToPlaylistLink = "<a href=\"/add_to_playlist.php?id={$song['id']}\">Ajouter à une playlist</a>";
            $HTML .= <<<HTML
    <li>
        {$songName} ({$songDuration}) - Album: {$song['album_name']} - Artiste: {$song['artist_name']} {$addToPlaylistLink}

    <form method="POST" action="like_song.php">
        <input type="hidden" name="song_id" value="{$song['id']}">
        <button type="submit">Ne plus liker</button>
    </form>
</li>
HTML;
        }
        $HTML .= "</ul>";
        return $HTML;

    }

}


function afficherPlaylists(array $playlists): string
{
    if (empty($playlists)) {
        return "<p>Vous n'avez aucune playlist pour le moment.</p>";
    } else {
        $HTML = "<ul>";
        foreach ($playlists as $playlist) {
            $playlistName = htmlspecialchars($playlist['name']);
            $songCount = (int) $playlist['song_count'];
            $totalDuration = htmlspecialchars(FormatageDureePlaylist((int) $playlist['total_duration']));
            $HTML .= <<<HTML
    <li>
        <a href="playlist.php?id={$playlist['id']}">{$playlistName}</a> - {$songCount} chansons - Durée totale: {$totalDuration}
    </li>
HTML;
        }
        $HTML .= "</ul>";
        return $HTML;
    }
}

function afficherAjouterPlaylist(array $playlists, array $song): string
{
    $options = "";
    foreach ($playlists as $playlist) {
        $PlaylistName = htmlspecialchars($playlist['name']);
        $options .= "<option value=\"{$playlist['id']}\">{$PlaylistName}</option>";
    }


    if (empty($playlists)) {
        return "<p>Aucune playlist pour le moment.</p><a href=\"/playlists.php\">Créer une playlist</a>";
    } else {
        $songName = htmlspecialchars($song['name']);
        $HTML = <<<HTML
        <h1>{$songName}</h1>
        <form method="POST" action="add_to_playlist.php">
            <input type="hidden" name="song_id" value="{$song['id']}">
            <select name="playlist_id">
            {$options}
            </select>
            <button type="submit">Ajouter</button>
        </form>
HTML;
        return $HTML;
    }
}
