<?php
$Resultat = NULL; //Pour mettre à null le résultat au départ
$choix_joueur = "Vous pouvez jouer."; $PHP = "en attende de votre coup";  //Etat initial
$NombreGagne = 0; //Initialisation
$NombrePerdu = 0; //Initialisation
$NombreEgalite = 0; //Initialisation


//Fonctionnement du jeu
if (isset($_GET['coup']) && !empty($_GET['coup'])) {
$choix_joueur = $_GET['coup']; //Choix du joueur
$choices = ['Pierre', 'Feuille', 'Ciseaux', 'Lezard', 'Spock']; //Les choix possibles
$PHP = $choices[array_rand($choices)]; //Choix aléatoire du PHP

if ($choix_joueur === $PHP) {
    $Resultat = 'Egalité'; // Si égalité
    $NombreEgalite++;
} elseif (
    ($choix_joueur === 'Pierre'  && ($PHP === 'Ciseaux' || $PHP === 'Lezard')) ||
    ($choix_joueur === 'Feuille' && ($PHP === 'Pierre'  || $PHP === 'Spock'))  || 
    ($choix_joueur === 'Ciseaux' && ($PHP === 'Feuille' || $PHP === 'Lezard')) ||    //Tableau de réussite 
    ($choix_joueur === 'Lezard'  && ($PHP === 'Spock'   || $PHP === 'Feuille')) ||
    ($choix_joueur === 'Spock'   && ($PHP === 'Ciseaux' || $PHP === 'Pierre'))
) {
    $Resultat = 'Gagné <img src="cat-cat-dance.gif">'; // Si victoire
    $NombreGagne++;
} else {
    $Resultat = 'Perdu TROP LA LOOSE'; // Si défaite
    $NombrePerdu++;
}
$played = (int) ($_GET['played'] ?? 0); 
$played++;
}




$html = <<<HTML
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chifoumi</title>
  </head>
  <body>
    <link rel="stylesheet" href="style.css">
    <h1>Jeu, Pierre, Feuille, Ciseaux</h1>
    <p>PHP - $PHP</p>
    <p>Joueur - $choix_joueur</p>
    <p>Résultat : $Resultat</p>
    <p>Choisissez votre coup :</p>
    <form method="get">
        <input type="submit" name="coup" value="Pierre" > 
        <input type="submit" name="coup" value="Feuille" >
        <input type="submit" name="coup" value="Ciseaux">
        <input type="submit" name="coup" value="Lezard">
        <input type="submit" name="coup" value="Spock">
        <a class="reset-btn" href="http://localhost">Reset</a>
    </form>
    <h2>Statistiques</h2>
    <form method="get">
         <p>Gagné : $NombreGagne</p>
        <p>Perdu : $NombrePerdu</p>
        <p>Egalité : $NombreEgalite</p>
        <p>Total : $NombreGagne+$NombrePerdu+$NombreEgalite</p>
        <p> coups joués : $played</p>
    </form>
   
  </body>
</html>
HTML;
echo $html;



