<?php

session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: /index.php");
    exit;
}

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

$email = "";
$afficherReponse = "";

if (($_GET['registered'] ?? '') === '1') {
    $afficherReponse = "Votre compte a été créé, vous pouvez vous connecter.";
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $user = $db->executeQuery(<<<SQL
        SELECT id, email, password 
        FROM user 
        WHERE email = :email
        SQL,
        [':email' => $email],
        );
    } catch (PDOException $e) {
        handleError("Impossible de récupérer l'utilisateur");
    }
    if (!empty($user) && password_verify($password, $user[0]['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user[0]['id'];
        $_SESSION['user_email'] = $user[0]['email'];
        header("Location: /index.php");
        exit;
    } else {
        $afficherReponse = "E-mail ou mot de passe incorrect";
    }
}



$email = safeemail($email);


$HTML = <<<HTMLLogin
<div class="container mt-2">
  <h1 class="auth_page">Se connecter</h1>
  $afficherReponse
  <form action="login.php" method="POST">
    <div class="auth">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" value="$email" required>

    </div>
    <div class="auth">
      <label for="password" class="form-label">Mot de passe</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <button type="submit" class="btn-primary auth-submit">Se connecter</button>
  </form>
</div>
HTMLLogin;

echo new HTMLPAGE("Lowify - Login")
    // ->setupBoostrap()
    // ->setupNavigationTransition()
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
