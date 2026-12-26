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

$errors = [];
$email = "";
$password = "";
$password_confirm = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresse email invalide";
    }
    try {
        $user = $db->executeQuery(
            <<<SQL
    SELECT id 
    FROM user 
    WHERE email = :email
    SQL,
            [':email' => $email],
        );
    } catch (pdoException $e) {
        $errors[] = "Impossible de créer un compte / L'adresse email possède déjà un compte";
    }
    if (!empty($user)) {
        $errors[] = "Adresse email déjà utilisée";
    }
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    if ($password !== $password_confirm) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }

    $errorArray = validatePassword($password);
    $errors = array_merge($errors, $errorArray);
    if (empty($errors)) {
        try {
            $db->executeUpdate(
                <<<SQL
              INSERT INTO user (email, password)
              VALUES (:email, :password)
              SQL,
                [':email' => $email, ':password' => password_hash($password, PASSWORD_DEFAULT)],
            );
            header("Location: /login.php?registered=1");
            exit;
        } catch (pdoException $e) {
            $errors[] = "Impossible de créer un compte";
        }
    }
}

$errorHTML = "<ul>";
foreach ($errors as $error) {
    $errorHTML .= "<li>$error</li>";
}
$errorHTML .= "</ul>";

$email = safeemail($email);



$HTML = <<<HTMLAccount
<div class="container mt-2">
  <h1 class="auth_page">Créer un compte</h1>
  <form action="register.php" method="POST">
    <div class="auth">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" value="$email" required>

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
  $errorHTML
</div>
HTMLAccount;


echo new HTMLPAGE("Lowify - Account")
    // ->setupBoostrap()
    // ->setupNavigationTransition()
    ->addcontent(NavBar() . $HTML)
    ->addStylesheet('/lowify.css')
    ->render();
