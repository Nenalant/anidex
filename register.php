<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // Hachage sécurisé du mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, email, password_hash) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $password_hash]);
        echo "Compte créé ! Vous pouvez vous <a href='login.php'>connecter</a>.";
    } catch (PDOException $e) {
        echo "Erreur : Ce pseudo ou email existe déjà.";
    }
}
?>

<!-- Formulaire HTML simple -->
<form method="POST">
    <input type="text" name="username" placeholder="Pseudo" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <button type="submit">S'inscrire</button>
</form>