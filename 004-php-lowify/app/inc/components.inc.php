<?php

function renderArtistList(array $artistData): string
{
    $name = $artistData['name'];
    $cover = $artistData['cover'];

    return <<<HTML
        <div>
            <a href="/artist.php?id={$artistData['id']}"><img src="$cover" alt="$name" /></a>
            <a href="/artist.php?id={$artistData['id']}"><p>$name</p></a>
        </div>
HTML;
}
