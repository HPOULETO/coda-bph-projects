<?php

// DataBase essentielle pour la page de search

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword",
    );
} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base de données");
}
//Fin de la Database







$HTML = <<<HTMLAccont
<div class="container mt-2">
  <h1 class="auth_page">Créer un compte</h1>
  <form action="register.php" method="POST">
    <div class="auth">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="auth">
      <label for="password" class="form-label">Mot de passe</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <div class="auth">
      <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
      <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
    </div>
    <button type="submit" class="btn-primary auth-submit">S'inscrire</button>
  </form>
</div>
HTMLAccont;


echo new HTMLPAGE("Lowify - Account")
    // ->setupBoostrap()
    // ->setupNavigationTransition()
    ->addcontent($HTML)
    ->addStylesheet('/lowify.css')
    ->render();
