<?php

function renderArtistList(array $artistData): string {
    $name = $artistData['name'];
    $cover = $artistData['cover'];
    
    return <<<HTML
        <div>
            <img src="$cover" alt="$name" />
            <p>$name</p>
        </div>

HTML;
}