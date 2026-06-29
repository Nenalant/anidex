<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$my_id = $_SESSION['user_id'];

// 1. Récupérer toutes les observations de MES AMIS
// On joint la table amities pour trouver les IDs des amis acceptés
$sql = "SELECT o.*, u.username as owner_name 
        FROM observations o 
        JOIN utilisateurs u ON o.user_id = u.id 
        JOIN amities a ON (a.user_id_1 = ? AND a.user_id_2 = o.user_id) OR (a.user_id_2 = ? AND a.user_id_1 = o.user_id)
        WHERE a.statut = 'accepte'
        ORDER BY o.date_obs DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$my_id, $my_id]);
$observations_amis = $stmt->fetchAll();

// 2. Récupérer MES propres observations (pour les proposer en échange)
$stmt = $pdo->prepare("SELECT * FROM observations WHERE user_id = ? ORDER BY date_obs DESC");
$stmt->execute([$my_id]);
$mes_observations = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Pokédex Partagé</title>
    <style>
        .card { border: 1px solid #ccc; padding: 10px; margin: 10px; display: inline-block; width: 200px; text-align: center; }
        .shadow { filter: grayscale(100%) blur(2px); opacity: 0.6; }
        .btn-echange { background: #ff9800; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 10% auto; padding: 20px; width: 300px; }
    </style>
</head>
<body>

<h1>Bienvenue <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
<a href="ajouter.php">+ Ajouter une observation</a> | <a href="amis.php">Gérer mes amis</a> | <a href="logout.php">Déconnexion</a>

<h2>Observations de vos amis</h2>

<?php foreach ($observations_amis as $obs): ?>
    <?php
    // Vérifier si j'ai déjà débloqué cette carte
    $check = $pdo->prepare("SELECT * FROM cartes_debloquees WHERE user_id = ? AND observation_id = ?");
    $check->execute([$my_id, $obs['id']]);
    $is_debloquee = $check->fetch();

    $photo = $is_debloquee ? $obs['photo_path'] : 'assets/img/silhouette.png'; // Image ombre par défaut
    $nom = $is_debloquee ? $obs['nom_animal'] : "???";
    $details = $is_debloquee ? "<p>Taille: {$obs['taille_cm']}cm | Poids: {$obs['poids_g']}g</p>" : "<p>Observation mystère</p>";
    $classe = $is_debloquee ? '' : 'shadow';
    ?>

    <div class="card">
        <img src="<?php echo $photo; ?>" alt="Animal" style="width:100%; height:150px; object-fit:cover;" class="<?php echo $classe; ?>">
        <h3><?php echo $nom; ?></h3>
        <p><small>Par <?php echo htmlspecialchars($obs['owner_name']); ?></small></p>
        <?php echo $details; ?>
        
        <?php if (!$is_debloquee): ?>
            <button class="btn-echange" onclick="ouvrirEchange(<?php echo $obs['id']; ?>, '<?php echo htmlspecialchars($obs['owner_name']); ?>')">Échanger pour voir</button>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<!-- Modal d'échange -->
<div id="modalEchange" class="modal">
    <div class="modal-content">
        <h3>Proposer un échange</h3>
        <p>Pour voir l'animal de <span id="nomAmi"></span>, choisissez une de vos observations à lui donner :</p>
        <form id="formEchange" method="POST" action="traiter_echange.php">
            <input type="hidden" name="obs_demandee_id" id="obs_demandee_id">
            <select name="obs_proposee_id" required>
                <option value="">-- Choisissez une de vos cartes --</option>
                <?php foreach ($mes_observations as $myObs): ?>
                    <!-- On pourrait filtrer ici pour ne montrer que celles que l'ami n'a pas -->
                    <option value="<?php echo $myObs['id']; ?>">
                        <?php echo $myObs['nom_animal']; ?> (<?php echo $myObs['type_animal']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>
            <button type="submit">Envoyer la proposition</button>
            <button type="button" onclick="document.getElementById('modalEchange').style.display='none'">Annuler</button>
        </form>
    </div>
</div>

<script>
function ouvrirEchange(idAnimal, nomAmi) {
    document.getElementById('modalEchange').style.display = 'block';
    document.getElementById('obs_demandee_id').value = idAnimal;
    document.getElementById('nomAmi').innerText = nomAmi;
}
</script>

</body>
</html>