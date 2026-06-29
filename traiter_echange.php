<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $demandeur_id = $_SESSION['user_id'];
    $obs_proposee_id = $_POST['obs_proposee_id'];
    $obs_demandee_id = $_POST['obs_demandee_id'];

    // Récupérer le propriétaire de l'animal demandé
    $stmt = $pdo->prepare("SELECT user_id FROM observations WHERE id = ?");
    $stmt->execute([$obs_demandee_id]);
    $receveur_id = $stmt->fetchColumn();

    if ($receveur_id) {
        // Insérer la demande d'échange
        $sql = "INSERT INTO echanges (demandeur_id, receveur_id, obs_proposee_id, obs_demandee_id) VALUES (?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([$demandeur_id, $receveur_id, $obs_proposee_id, $obs_demandee_id]);
        
        echo "Proposition envoyée ! L'ami doit accepter pour débloquer les cartes.";
    } else {
        echo "Erreur : Animal introuvable.";
    }
    echo "<br><a href='index.php'>Retour</a>";
}
?>