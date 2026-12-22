<?php

function handleError(string $message): void
{
    echo $message;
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

function monthlyListenersCountConverter(int $monthlyListeners): string
{
    if ($monthlyListeners >= 1000000) {
        return round($monthlyListeners / 1000000, 1) . "M";
    }
    if ($monthlyListeners >= 1000) {
        return round($monthlyListeners / 1000, 1) . "K";
    }
    return (string) $monthlyListeners;
}
