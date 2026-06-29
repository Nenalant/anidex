<?php
// db.php
$host = 'localhost';
$dbname = 'votre_nom_de_base_de_donnees'; // À remplacer par le vrai nom depuis le Manager Infomaniak
$user = 'votre_utilisateur_db';           // À remplacer
$pass = 'votre_mot_de_passe_db';          // À remplacer

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Démarrage de la session si ce n'est pas déjà fait
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>