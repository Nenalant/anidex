<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // Connexion réussie : on stocke l'ID dans la session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php"); // Redirection vers l'accueil
        exit;
    } else {
        echo "Pseudo ou mot de passe incorrect.";
    }
}
?>

<form method="POST">
    <input type="text" name="username" placeholder="Pseudo" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <button type="submit">Se connecter</button>
</form>
<a href="register.php">Pas encore de compte ? S'inscrire</a>