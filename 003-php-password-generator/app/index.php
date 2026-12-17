<?php

const DEFAULT_PASSWORD_SIZE = 10;

function generateSelectOptions(int $selected = DEFAULT_PASSWORD_SIZE): string
{
    $options = "";

    foreach (range(8, 32) as $value) {
        $selectedAttr = ($selected === $value) ? " selected" : "";

        $options .= <<<HTML
            <option value="$value"$selectedAttr>$value</option>
        HTML;
    }

    return $options;
}

function PrendreCaractèreAuHasard(string $chaine): string {
    $index = rand(0, strlen($chaine) - 1);
    return $chaine[$index];
}

function générer_mot_de_passe($longueur, $Majuscules, $Minuscules, $Chiffres, $Speciaux): string
{
    $Password = "";
    // on crée un tableau de séquence vide
    $Sequences = [];
    // Pour chaque type de caractère sélectionné, on ajoute la séquence correspondante au tableau
    if ($Majuscules == 1) {
        $Sequences[] = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    }
    // Même chose pour minuscules, chiffres, symboles
    if ($Minuscules == 1) {
        $Sequences[] = "abcdefghijklmnopqrstuvwxyz";
    }
    if ($Chiffres == 1) {
        $Sequences[] = "0123456789";
    }
    if ($Speciaux == 1) {
        $Sequences[] = "!@#$%^&*()_+-=[]{}|;:,.<>?";
    }

    if (empty($Sequences)) {
        die(header("Location: http://localhost"));
    }

    // on s'assure qu'au moins un caractère de chaque type sélectionné soit présent :
    // un caractère au hasard dans chaque séquence du tableau
    foreach ($Sequences as $Sequence) {
        $Password .= PrendreCaractèreAuHasard($Sequence);
    }

    // puis on remplit le reste du mot de passe jusqu'à TAILLE
    $LimiteBoucle = $longueur - count($Sequences);
    for ($i = 1; $i <= $LimiteBoucle; $i++) {
        // on choisit une séquence au hasard dans le tableau
        $SequenceAuHasard = $Sequences[ rand(0, count($Sequences) - 1) ];
        $Password .= PrendreCaractèreAuHasard($SequenceAuHasard);
    }

    // et on mélange le mot de passe pour éviter que les caractères obligatoires soient toujours au début
    $Password = str_shuffle($Password);

    return $Password;
}

// Valeurs par défaut (GET)
$possedeDesMajuscules = 1;
$possedeDesMinuscules = 1;
$possedeDesChiffres = 1;
$possedeDesSymboles = 1;
$longueur = DEFAULT_PASSWORD_SIZE;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $possedeDesMajuscules = isset($_POST['Majuscules']);
    $possedeDesMinuscules = isset($_POST['Minuscules']);
    $possedeDesChiffres = isset($_POST['Chiffres']);
    $possedeDesSymboles = isset($_POST['Speciaux']);
    $longueur = (int) ($_POST['longueur'] ?? DEFAULT_PASSWORD_SIZE) ?: DEFAULT_PASSWORD_SIZE;
}

$checkedMajuscules = $possedeDesMajuscules ? 'checked' : '';
$checkedMinuscules = $possedeDesMinuscules ? 'checked' : '';
$checkedChiffres = $possedeDesChiffres ? 'checked' : '';
$checkedSpeciaux = $possedeDesSymboles ? 'checked' : '';

if($longueur < 8 || $longueur > 32) {
    $longueur = DEFAULT_PASSWORD_SIZE;
}

$Password = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Password = htmlspecialchars(générer_mot_de_passe($longueur, $possedeDesMajuscules, $possedeDesMinuscules, $possedeDesChiffres, $possedeDesSymboles), ENT_QUOTES, 'UTF-8');
}

$sizeOptions = generateSelectOptions($longueur);

$html = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css">
  <title>PassWord Generator</title>
</head>
<body>
  <h1>Mot de passe</h1>
  <p>Générez un mot de passe :</p>
  <p id="msg">$Password</p>
    <input type="text" name="length" placeholder="Longueur">
  <form action="/" method="post">
    <label><input type="checkbox" name="Majuscules" value="1" {$checkedMajuscules}> Majuscules</label>
    <label><input type="checkbox" name="Minuscules" value="1" {$checkedMinuscules}> Minuscules</label>
    <label><input type="checkbox" name="Chiffres" value="1" {$checkedChiffres}> Chiffres</label>
    <label><input type="checkbox" name="Speciaux" value="1" {$checkedSpeciaux}> Spéciaux</label>
    <label for="longueur">
      Longueur :
      <select id="longueur" name="longueur">
        $sizeOptions
      </select>
    </label>
    <button id="btn" type="submit">Générer le mot de passe</button>
  </form>
</body>
</html>
HTML;

echo $html;